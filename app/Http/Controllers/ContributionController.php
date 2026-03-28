<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContributionRequest;
use App\Models\Contribution;
use App\Models\Goal;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ContributionController extends Controller
{
    public function store(StoreContributionRequest $request, Goal $goal): JsonResponse
    {
        if (! $goal->canAccess($request->user())) {
            abort(403);
        }

        if (! $goal->canContributeAs($request->user())) {
            abort(403);
        }

        $data = $request->validated();

        $contribution = DB::transaction(function () use ($data, $request, $goal) {
            $c = Contribution::query()->create([
                'goal_id' => $goal->id,
                'user_id' => $request->user()->id,
                'amount' => $data['amount'],
                'note' => $data['note'] ?? null,
            ]);

            $goal->increment('current_amount', $data['amount']);

            $user = $request->user();
            if ($user->sync_contributions_to_transactions) {
                $note = 'Goal: '.$goal->name;
                if (! empty($data['note'])) {
                    $note .= ' — '.$data['note'];
                }

                Transaction::query()->create([
                    'user_id' => $user->id,
                    'contribution_id' => $c->id,
                    'type' => 'expense',
                    'amount' => $data['amount'],
                    'category' => 'goal_contribution',
                    'note' => Str::limit($note, 500, ''),
                    'occurred_at' => $c->created_at->toDateString(),
                ]);
            }

            return $c->load('user');
        });

        $goal->refresh();

        return response()->json([
            'success' => true,
            'data' => [
                'contribution' => [
                    'id' => $contribution->id,
                    'amount' => (string) $contribution->amount,
                    'note' => $contribution->note,
                    'user_name' => $contribution->user->name ?? '',
                    'created_at' => $contribution->created_at->toIso8601String(),
                    'created_at_label' => $contribution->created_at->format('M j, Y g:i A'),
                ],
                'goal' => [
                    'current_amount' => (string) $goal->current_amount,
                    'progress_percent' => $goal->progressPercent(),
                ],
            ],
        ]);
    }

}
