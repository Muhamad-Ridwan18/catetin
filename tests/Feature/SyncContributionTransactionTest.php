<?php

namespace Tests\Feature;

use App\Models\Contribution;
use App\Models\Goal;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SyncContributionTransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_contribution_creates_matching_expense_transaction_when_enabled(): void
    {
        $user = User::factory()->create([
            'sync_contributions_to_transactions' => true,
            'email_verified_at' => now(),
        ]);
        $goal = Goal::query()->create([
            'user_id' => $user->id,
            'name' => 'Liburan',
            'target_amount' => 1_000_000,
            'type' => 'personal',
            'current_amount' => 0,
        ]);

        $this->actingAs($user)->postJson(route('goals.contributions.store', $goal), [
            'amount' => 150_000,
            'note' => 'Cicilan 1',
        ])->assertOk();

        $this->assertSame('150000.00', $goal->fresh()->current_amount);

        $contribution = Contribution::query()->where('goal_id', $goal->id)->first();
        $this->assertNotNull($contribution);

        $tx = Transaction::query()->where('contribution_id', $contribution->id)->first();
        $this->assertNotNull($tx);
        $this->assertSame('expense', $tx->type);
        $this->assertSame('goal_contribution', $tx->category);
        $this->assertSame('150000.00', $tx->amount);
        $this->assertStringContainsString('Liburan', $tx->note ?? '');
        $this->assertStringContainsString('Cicilan 1', $tx->note ?? '');
    }

    public function test_contribution_does_not_create_transaction_when_disabled(): void
    {
        $user = User::factory()->create([
            'sync_contributions_to_transactions' => false,
            'email_verified_at' => now(),
        ]);
        $goal = Goal::query()->create([
            'user_id' => $user->id,
            'name' => 'Dana',
            'target_amount' => 500_000,
            'type' => 'personal',
            'current_amount' => 0,
        ]);

        $this->actingAs($user)->postJson(route('goals.contributions.store', $goal), [
            'amount' => 50_000,
        ])->assertOk();

        $this->assertSame(0, Transaction::query()->count());
    }
}
