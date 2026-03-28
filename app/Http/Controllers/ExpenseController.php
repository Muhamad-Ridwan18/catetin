<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGoalExpenseRequest;
use App\Models\Goal;
use App\Models\GoalExpense;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class ExpenseController extends Controller
{
    public function store(StoreGoalExpenseRequest $request, Goal $goal): JsonResponse
    {
        if (! $goal->canAccess($request->user())) {
            abort(403);
        }

        if (! $goal->canContributeAs($request->user())) {
            abort(403);
        }

        $allowedIds = $goal->eligibleParticipants()->map(fn (User $u) => (int) $u->id)->all();
        $paidBy = (int) $request->validated('paid_by');

        if (! in_array($paidBy, $allowedIds, true)) {
            return response()->json([
                'success' => false,
                'errors' => ['paid_by' => [__('Invalid payer for this goal.')]],
            ], 422);
        }

        $data = $request->validated();

        $expense = GoalExpense::query()->create([
            'goal_id' => $goal->id,
            'paid_by' => $paidBy,
            'amount' => $data['amount'],
            'description' => $data['description'],
        ]);

        $expense->load('payer');

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $expense->id,
                'amount' => (string) $expense->amount,
                'description' => $expense->description,
                'paid_by_name' => $expense->payer->name ?? '',
                'created_at_label' => $expense->created_at->format('M j, Y'),
            ],
        ]);
    }

}
