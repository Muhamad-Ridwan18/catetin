<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGoalRequest;
use App\Models\Goal;
use App\Models\GoalMember;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class GoalController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load('partner');
        $goals = Goal::query()
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhereHas('members', function ($m) use ($user) {
                        $m->where('user_id', $user->id)->where('status', 'accepted');
                    });
            })
            ->with(['owner.partner', 'members.user'])
            ->orderByDesc('updated_at')
            ->get();

        $pendingInvites = $user->goalMemberships()
            ->where('status', 'pending')
            ->with('goal.owner')
            ->orderByDesc('created_at')
            ->get();

        return view('goals.index', [
            'goals' => $goals,
            'pendingInvites' => $pendingInvites,
            'hasPartner' => $user->hasLinkedPartner(),
        ]);
    }

    public function store(StoreGoalRequest $request): JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $goal = DB::transaction(function () use ($data, $user) {
            $goal = Goal::query()->create([
                'user_id' => $user->id,
                'name' => $data['name'],
                'target_amount' => $data['target_amount'],
                'deadline' => $data['deadline'] ?? null,
                'type' => $data['type'],
                'current_amount' => 0,
            ]);

            if ($data['type'] === 'shared') {
                $user->load('partner');
                $partner = $user->partner;
                if ($partner) {
                    GoalMember::query()->create([
                        'goal_id' => $goal->id,
                        'user_id' => $partner->id,
                        'invited_email' => $partner->email,
                        'status' => 'accepted',
                    ]);
                }
            }

            return $goal->fresh(['owner', 'members.user']);
        });

        return response()->json([
            'success' => true,
            'data' => $this->goalListPayload($goal),
        ]);
    }

    public function show(Request $request, Goal $goal): View
    {
        $this->ensureAccess($request, $goal);
        $goal->load(['owner', 'members.user']);

        $bundle = $this->goalBundle($goal, $request->user());

        return view('goals.show', [
            'initial' => $bundle,
        ]);
    }

    public function data(Request $request, Goal $goal): JsonResponse
    {
        $this->ensureAccess($request, $goal);
        $goal->load(['owner', 'members.user']);

        return response()->json([
            'success' => true,
            'data' => $this->goalBundle($goal, $request->user()),
        ]);
    }

    private function ensureAccess(Request $request, Goal $goal): void
    {
        if (! $goal->canAccess($request->user())) {
            abort(403);
        }
    }

    private function goalBundle(Goal $goal, User $user): array
    {
        $contributions = $goal->contributions()
            ->with('user')
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();

        $expenses = $goal->expenses()
            ->with('payer')
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();

        $payers = $goal->eligibleParticipants();

        return [
            'goal' => $this->goalHeadPayload($goal),
            'members' => $goal->members->map(fn (GoalMember $m) => $this->memberPayload($m, $user))->values()->all(),
            'contributions' => $contributions->map(fn ($c) => $this->contributionPayload($c))->values()->all(),
            'expenses' => $expenses->map(fn ($e) => $this->expensePayload($e))->values()->all(),
            'payers' => $payers->map(fn (User $u) => [
                'id' => $u->id,
                'name' => $u->name,
            ])->values()->all(),
            'is_owner' => $goal->isOwner($user),
            'can_invite' => $goal->canInvite($user),
        ];
    }

    private function goalHeadPayload(Goal $goal): array
    {
        return [
            'id' => $goal->id,
            'name' => $goal->name,
            'type' => $goal->type,
            'target_amount' => (string) $goal->target_amount,
            'current_amount' => (string) $goal->current_amount,
            'deadline' => $goal->deadline?->format('Y-m-d'),
            'deadline_label' => $goal->deadline?->format('M j, Y'),
            'progress_percent' => $goal->progressPercent(),
            'owner_name' => $goal->owner->name ?? '',
            'faces' => $goal->displayProfiles(),
        ];
    }

    private function goalListPayload(Goal $goal): array
    {
        return array_merge($this->goalHeadPayload($goal), [
            'show_url' => route('goals.show', $goal),
        ]);
    }

    private function memberPayload(GoalMember $m, User $viewer): array
    {
        $row = [
            'id' => $m->id,
            'user_id' => $m->user_id,
            'name' => $m->user->name ?? '',
            'email' => $m->invited_email,
            'status' => $m->status,
            'accept_url' => null,
            'reject_url' => null,
        ];

        if ($m->status === 'pending' && (int) $m->user_id === (int) $viewer->id) {
            $row['accept_url'] = route('goal-members.accept', $m);
            $row['reject_url'] = route('goal-members.reject', $m);
        }

        return $row;
    }

    private function contributionPayload($c): array
    {
        return [
            'id' => $c->id,
            'amount' => (string) $c->amount,
            'note' => $c->note,
            'user_name' => $c->user->name ?? '',
            'created_at' => $c->created_at->toIso8601String(),
            'created_at_label' => $c->created_at->format('M j, Y g:i A'),
        ];
    }

    private function expensePayload($e): array
    {
        return [
            'id' => $e->id,
            'amount' => (string) $e->amount,
            'description' => $e->description,
            'paid_by_name' => $e->payer->name ?? '',
            'created_at_label' => $e->created_at->format('M j, Y'),
        ];
    }

}
