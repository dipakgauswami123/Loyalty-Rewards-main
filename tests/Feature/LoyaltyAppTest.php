<?php

namespace Tests\Feature;

use App\Models\Batch;
use App\Models\Code;
use App\Models\Reward;
use App\Models\Redemption;
use App\Models\User;
use App\Services\CodeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class LoyaltyAppTest extends TestCase
{
    use RefreshDatabase;

    /** Helper to create a user (admin flag optional). */
    protected function user(bool $admin = false): User
    {
        return User::factory()->create(['is_admin' => $admin]);
    }

    /** Helper to generate a single code for a batch. */
    protected function generateCode(Batch $batch, int $quantity = 1): string
    {
        $service = app(CodeService::class);
        $codes = $service->generate($batch, $quantity);
        return $codes[0];
    }

    /** @test */
    public function valid_code_claim_adds_points_to_the_ledger()
    {
        $user = $this->user();
        $batch = Batch::factory()->create(['points_per_code' => 15]);
        $plain = $this->generateCode($batch);

        $response = $this->actingAs($user)
            ->post(route('claim.store'), ['code' => $plain]);

        $response->assertSessionHas('status');
        $this->assertDatabaseHas('ledger', [
            'user_id' => $user->id,
            'delta'   => 15,
            'reason'  => 'claim',
        ]);
    }

    /** @test */
    public function same_code_claimed_twice_is_rejected_and_points_added_only_once()
    {
        $user = $this->user();
        $batch = Batch::factory()->create(['points_per_code' => 20]);
        $plain = $this->generateCode($batch);

        // first claim – should succeed
        $this->actingAs($user)
            ->post(route('claim.store'), ['code' => $plain])
            ->assertSessionHas('status');

        // second claim – should fail
        $this->actingAs($user)
            ->post(route('claim.store'), ['code' => $plain])
            ->assertSessionHasErrors(['code']);

        // ledger should have exactly one entry
        $this->assertEquals(1, \App\Models\Ledger::where('user_id', $user->id)->count());
    }

    /** @test */
    public function different_user_claiming_already_claimed_code_is_rejected()
    {
        $user1 = $this->user();
        $user2 = $this->user();
        $batch = Batch::factory()->create(['points_per_code' => 10]);
        $plain = $this->generateCode($batch);

        $this->actingAs($user1)
            ->post(route('claim.store'), ['code' => $plain])
            ->assertSessionHas('status');

        $this->actingAs($user2)
            ->post(route('claim.store'), ['code' => $plain])
            ->assertSessionHasErrors(['code']);

        // user2 should have no ledger entry
        $this->assertDatabaseMissing('ledger', ['user_id' => $user2->id]);
    }

    /** @test */
    public function code_from_voided_batch_is_rejected()
    {
        $user = $this->user();
        $batch = Batch::factory()->create(['points_per_code' => 12, 'voided' => true]);
        $plain = $this->generateCode($batch);

        $this->actingAs($user)
            ->post(route('claim.store'), ['code' => $plain])
            ->assertSessionHasErrors(['code']);
    }

    /** @test */
    public function five_wrong_attempts_triggers_lockout_and_sixth_attempt_is_blocked_even_if_valid()
    {
        $user = $this->user();
        $batch = Batch::factory()->create(['points_per_code' => 5]);
        $validPlain = $this->generateCode($batch);

        // 5 failed attempts
        for ($i = 0; $i < 5; $i++) {
            $this->actingAs($user)
                ->post(route('claim.store'), ['code' => 'WRONGCODE' . $i])
                ->assertSessionHasErrors(['code']);
        }

        // now the lockout should be in place
        $response = $this->actingAs($user)
            ->post(route('claim.store'), ['code' => $validPlain]);
        $response->assertSessionHasErrors(['code']); // the message for too many attempts
    }

    /** @test */
    public function redemption_with_insufficient_points_fails_and_creates_nothing()
    {
        $user = $this->user();
        $reward = Reward::factory()->create(['points_cost' => 50, 'stock' => 5]);

        $this->actingAs($user)
            ->post(route('redeem.store', $reward), [])
            ->assertSessionHasErrors();

        $this->assertDatabaseMissing('redemptions', ['user_id' => $user->id]);
        $this->assertDatabaseHas('rewards', ['id' => $reward->id, 'stock' => 5]);
    }

    /** @test */
    public function redemption_of_out_of_stock_reward_fails()
    {
        $user = $this->user();
        // give the user enough points via ledger directly
        \App\Models\Ledger::create([
            'user_id' => $user->id,
            'delta'   => 100,
            'reason'  => 'claim',
        ]);

        $reward = Reward::factory()->create(['points_cost' => 30, 'stock' => 0]);

        $this->actingAs($user)
            ->post(route('redeem.store', $reward), [])
            ->assertSessionHasErrors();

        $this->assertDatabaseMissing('redemptions', ['user_id' => $user->id]);
        $this->assertEquals(0, $reward->fresh()->stock);
    }

    /** @test */
    public function non_admin_user_gets_403_on_admin_routes()
    {
        $user = $this->user();
        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertStatus(403);
    }

    /** @test */
    public function database_stores_only_hashes_not_plaintext_codes()
    {
        $batch = Batch::factory()->create();
        $plain = $this->generateCode($batch);

        $stored = Code::first();
        $this->assertNotEquals($plain, $stored->code_hash);
        $this->assertEquals(64, strlen($stored->code_hash)); // SHA256 hex length
    }

    /** @test */
    public function code_can_be_claimed_without_hyphen_or_with_lowercase()
    {
        $user = $this->user();
        $batch = Batch::factory()->create(['points_per_code' => 25]);
        $plain = $this->generateCode($batch);
        $noHyphenLower = strtolower(str_replace('-', '', $plain));

        $this->actingAs($user)
            ->post(route('claim.store'), ['code' => $noHyphenLower])
            ->assertSessionHas('status');

        $this->assertEquals(25, $user->balance());
    }

    /** @test */
    public function successful_redemption_deducts_points_decrements_stock_and_admin_can_fulfill()
    {
        $customer = $this->user(false);
        $admin = $this->user(true);

        \App\Models\Ledger::create([
            'user_id' => $customer->id,
            'delta'   => 100,
            'reason'  => 'claim',
        ]);

        $reward = Reward::factory()->create([
            'name'        => 'Branded Mug',
            'points_cost' => 40,
            'stock'       => 3,
        ]);

        $this->actingAs($customer)
            ->post(route('redeem.store', $reward))
            ->assertSessionHas('status');

        $this->assertEquals(60, $customer->fresh()->balance());
        $this->assertEquals(2, $reward->fresh()->stock);

        $redemption = Redemption::first();
        $this->assertEquals('pending', $redemption->status);

        $this->actingAs($admin)
            ->post(route('admin.redemptions.fulfill', $redemption))
            ->assertSessionHas('status');

        $this->assertEquals('fulfilled', $redemption->fresh()->status);
    }

    /** @test */
    public function admin_can_create_reward_with_description_and_generate_batch_csv()
    {
        $admin = $this->user(true);

        $this->actingAs($admin)
            ->post(route('admin.rewards.store'), [
                'name'        => 'Sticker Pack',
                'description' => 'Vinyl logo stickers',
                'points_cost' => 15,
                'stock'       => 20,
            ])
            ->assertRedirect(route('admin.rewards.index'));

        $this->assertDatabaseHas('rewards', [
            'name'        => 'Sticker Pack',
            'description' => 'Vinyl logo stickers',
        ]);

        $response = $this->actingAs($admin)
            ->post(route('admin.batches.store'), [
                'name'            => 'Spring Launch 2026',
                'points_per_code' => 10,
                'quantity'        => 5,
            ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('batches', ['name' => 'Spring Launch 2026']);
        $this->assertEquals(5, Code::count());
    }

    /** @test */
    public function all_public_customer_and_admin_views_render_cleanly()
    {
        $customer = $this->user(false);
        $admin = $this->user(true);
        $reward = Reward::factory()->create(['description' => 'Sample description']);
        $batch = Batch::factory()->create();

        // Guest routes
        $this->get('/')->assertStatus(200);
        $this->get(route('login'))->assertStatus(200);
        $this->get(route('register'))->assertStatus(200);

        // Customer routes
        $this->actingAs($customer)->get('/')->assertStatus(200);
        $this->actingAs($customer)->get(route('claim.form'))->assertStatus(200);
        $this->actingAs($customer)->get(route('points.index'))->assertStatus(200);
        $this->actingAs($customer)->get(route('rewards.index'))->assertStatus(200);
        $this->actingAs($customer)->get(route('redemptions.index'))->assertStatus(200);

        // Admin routes
        $this->actingAs($admin)->get('/')->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.batches.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.batches.create'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.rewards.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.rewards.create'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.rewards.edit', $reward))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.redemptions.index'))->assertStatus(200);
    }
}
