<?php

namespace App\Http\Controllers;

use App\Models\PartnerInvite;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PartnerController extends Controller
{
    public static function isValidInviteToken(?string $token): bool
    {
        return is_string($token) && preg_match('/^[a-zA-Z0-9]{48}$/', $token) === 1;
    }

    public function edit(Request $request): View
    {
        $user = $request->user()->load('partner');

        $incoming = PartnerInvite::query()
            ->where('to_user_id', $user->id)
            ->where('status', 'pending')
            ->with('fromUser')
            ->orderByDesc('created_at')
            ->get();

        $outgoing = PartnerInvite::query()
            ->where('from_user_id', $user->id)
            ->where('status', 'pending')
            ->with('toUser')
            ->first();

        $inviteUrl = null;
        if ($outgoing && $outgoing->token) {
            $inviteUrl = route('partner.join', ['token' => $outgoing->token], absolute: true);
        }

        return view('partner.edit', [
            'user' => $user,
            'incoming' => $incoming,
            'outgoing' => $outgoing,
            'inviteUrl' => $inviteUrl,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        if ($user->partner_id) {
            return back()->withErrors(['link' => __('Kamu sudah terhubung dengan pasangan.')]);
        }

        if (PartnerInvite::query()
            ->where('from_user_id', $user->id)
            ->where('status', 'pending')
            ->exists()) {
            return back()->withErrors(['link' => __('Undangan sebelumnya masih menunggu. Batalkan dulu atau tunggu jawaban.')]);
        }

        PartnerInvite::query()->create([
            'from_user_id' => $user->id,
            'to_user_id' => null,
            'token' => Str::random(48),
            'status' => 'pending',
        ]);

        return back()->with('status', __('Link undangan sudah dibuat. Salin dan kirim ke pasanganmu.'));
    }

    public function join(Request $request, string $token): View|RedirectResponse
    {
        if (! self::isValidInviteToken($token)) {
            abort(404);
        }

        $invite = PartnerInvite::query()
            ->where('token', $token)
            ->where('status', 'pending')
            ->with('fromUser')
            ->first();

        if (! $invite) {
            abort(404);
        }

        $user = $request->user();

        if ($user && (int) $user->id === (int) $invite->from_user_id) {
            return redirect()
                ->route('partner.edit')
                ->with('status', __('Ini link undanganmu sendiri — bagikan ke pasangan, bukan dibuka sendiri.'));
        }

        return view('partner.join', [
            'invite' => $invite,
            'token' => $token,
            'isAuthenticated' => (bool) $user,
            'registerUrl' => route('register', ['partner_token' => $token]),
            'loginUrl' => route('login', ['partner_token' => $token]),
        ]);
    }

    public function joinAccept(Request $request, string $token): RedirectResponse
    {
        if (! self::isValidInviteToken($token)) {
            abort(404);
        }

        $user = $request->user();
        $invite = PartnerInvite::query()
            ->where('token', $token)
            ->where('status', 'pending')
            ->first();

        if (! $invite) {
            abort(404);
        }

        if ((int) $user->id === (int) $invite->from_user_id) {
            return redirect()
                ->route('partner.join', ['token' => $token])
                ->withErrors(['join' => __('Ini undangan dari akunmu sendiri.')]);
        }

        if ($user->partner_id) {
            return redirect()
                ->route('partner.join', ['token' => $token])
                ->withErrors(['join' => __('Kamu sudah punya pasangan.')]);
        }

        $from = $invite->fromUser;
        if (! $from || $from->partner_id) {
            return redirect()
                ->route('partner.join', ['token' => $token])
                ->withErrors(['join' => __('Undangan tidak valid lagi.')]);
        }

        $this->linkPartnerUsers($user, $from, $invite);

        return redirect()
            ->route('partner.edit')
            ->with('status', __('Kalian sekarang terhubung sebagai pasangan.'));
    }

    public function destroyOutgoing(Request $request): RedirectResponse
    {
        $invite = PartnerInvite::query()
            ->where('from_user_id', $request->user()->id)
            ->where('status', 'pending')
            ->first();

        if ($invite) {
            $invite->delete();
        }

        return back()->with('status', __('Undangan dibatalkan.'));
    }

    public function accept(Request $request, PartnerInvite $partnerInvite): RedirectResponse
    {
        $user = $request->user();
        if ((int) $partnerInvite->to_user_id !== (int) $user->id || $partnerInvite->status !== 'pending') {
            abort(403);
        }

        if ($user->partner_id) {
            return back()->withErrors(['invite' => __('Kamu sudah punya pasangan.')]);
        }

        $from = $partnerInvite->fromUser;
        if (! $from || $from->partner_id) {
            return back()->withErrors(['invite' => __('Undangan tidak valid lagi.')]);
        }

        $this->linkPartnerUsers($user, $from, $partnerInvite);

        return back()->with('status', __('Kalian sekarang terhubung sebagai pasangan.'));
    }

    public function reject(Request $request, PartnerInvite $partnerInvite): RedirectResponse
    {
        $user = $request->user();
        if ((int) $partnerInvite->to_user_id !== (int) $user->id || $partnerInvite->status !== 'pending') {
            abort(403);
        }

        $partnerInvite->update(['status' => 'rejected']);

        return back()->with('status', __('Undangan ditolak.'));
    }

    private function linkPartnerUsers(User $accepter, User $from, PartnerInvite $invite): void
    {
        DB::transaction(function () use ($accepter, $from, $invite) {
            $accepter->forceFill(['partner_id' => $from->id])->save();
            $from->forceFill(['partner_id' => $accepter->id])->save();
            $invite->forceFill([
                'status' => 'accepted',
                'to_user_id' => $accepter->id,
            ])->save();

            PartnerInvite::query()
                ->where('status', 'pending')
                ->where('id', '!=', $invite->id)
                ->where(function ($q) use ($accepter, $from) {
                    $q->where('from_user_id', $accepter->id)
                        ->orWhere('to_user_id', $accepter->id)
                        ->orWhere('from_user_id', $from->id)
                        ->orWhere('to_user_id', $from->id);
                })
                ->delete();
        });
    }
}
