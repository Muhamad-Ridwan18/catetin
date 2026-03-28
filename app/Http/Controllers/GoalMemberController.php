<?php

namespace App\Http\Controllers;

use App\Models\GoalMember;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GoalMemberController extends Controller
{
    public function accept(Request $request, GoalMember $goalMember): JsonResponse
    {
        $this->ensurePendingInvitee($request, $goalMember);

        $goalMember->update(['status' => 'accepted']);
        $goalMember->load('user');

        return response()->json([
            'success' => true,
            'data' => $this->memberPayload($goalMember),
        ]);
    }

    public function reject(Request $request, GoalMember $goalMember): JsonResponse
    {
        $this->ensurePendingInvitee($request, $goalMember);

        $goalMember->update(['status' => 'rejected']);
        $goalMember->load('user');

        return response()->json([
            'success' => true,
            'data' => $this->memberPayload($goalMember),
        ]);
    }

    private function ensurePendingInvitee(Request $request, GoalMember $goalMember): void
    {
        if ((int) $goalMember->user_id !== (int) $request->user()->id || $goalMember->status !== 'pending') {
            abort(403);
        }
    }

    private function memberPayload(GoalMember $m): array
    {
        return [
            'id' => $m->id,
            'user_id' => $m->user_id,
            'name' => $m->user->name ?? '',
            'email' => $m->invited_email,
            'status' => $m->status,
        ];
    }
}
