<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use App\Models\PartnerInvite;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load('partner');
        $summary = $this->buildSummary($user->id);

        $recentTransactions = Transaction::query()
            ->where('user_id', $user->id)
            ->orderByDesc('occurred_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $goals = $this->accessibleGoalsQuery($user->id)
            ->orderByDesc('updated_at')
            ->limit(5)
            ->get();

        $pendingInvites = $user->goalMemberships()
            ->where('status', 'pending')
            ->with('goal.owner')
            ->orderByDesc('created_at')
            ->get();

        $partnerInvitesIncoming = PartnerInvite::query()
            ->where('to_user_id', $user->id)
            ->where('status', 'pending')
            ->with('fromUser')
            ->orderByDesc('created_at')
            ->get();

        return view('dashboard.index', [
            'summary' => $summary,
            'recentTransactions' => $recentTransactions,
            'goals' => $goals,
            'pendingInvites' => $pendingInvites,
            'partnerInvitesIncoming' => $partnerInvitesIncoming,
            'hasPartner' => $user->hasLinkedPartner(),
            'categories' => config('finance.categories', []),
        ]);
    }

    public function summary(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->buildSummary($request->user()->id),
        ]);
    }

    private function buildSummary(int|string $userId): array
    {
        $start = Carbon::now()->startOfMonth()->toDateString();
        $end = Carbon::now()->endOfMonth()->toDateString();

        $base = Transaction::query()
            ->where('user_id', $userId)
            ->whereBetween('occurred_at', [$start, $end]);

        $income = (clone $base)->where('type', 'income')->sum('amount');
        $expense = (clone $base)->where('type', 'expense')->sum('amount');

        return [
            'income' => (string) $income,
            'expense' => (string) $expense,
            'balance' => (string) ((float) $income - (float) $expense),
        ];
    }

    private function accessibleGoalsQuery(int|string $userId)
    {
        return Goal::query()
            ->where(function ($q) use ($userId) {
                $q->where('user_id', $userId)
                    ->orWhereHas('members', function ($m) use ($userId) {
                        $m->where('user_id', $userId)->where('status', 'accepted');
                    });
            });
    }
}
