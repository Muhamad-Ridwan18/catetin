<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Goal extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'target_amount',
        'current_amount',
        'deadline',
        'type',
    ];

    protected function casts(): array
    {
        return [
            'target_amount' => 'decimal:2',
            'current_amount' => 'decimal:2',
            'deadline' => 'date',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(GoalMember::class);
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(Contribution::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(GoalExpense::class);
    }

    public function isOwner(User $user): bool
    {
        return (string) $this->user_id === (string) $user->id;
    }

    public function canAccess(User $user): bool
    {
        if ($this->isOwner($user)) {
            return true;
        }

        if ($this->type !== 'shared') {
            return false;
        }

        if ($user->partner_id && (int) $this->user_id === (int) $user->partner_id) {
            return true;
        }

        return $this->members()
            ->where('user_id', $user->id)
            ->where('status', 'accepted')
            ->exists();
    }

    public function canInvite(User $user): bool
    {
        return false;
    }

    public function canContributeAs(User $user): bool
    {
        if ($this->isOwner($user)) {
            return true;
        }

        if ($this->type !== 'shared') {
            return false;
        }

        if ($this->members()
            ->where('user_id', $user->id)
            ->where('status', 'accepted')
            ->exists()) {
            return true;
        }

        return (bool) ($user->partner_id && (int) $this->user_id === (int) $user->partner_id);
    }

    public function eligibleParticipants(): Collection
    {
        $ids = collect([(int) $this->user_id]);
        $memberIds = $this->members()
            ->where('status', 'accepted')
            ->pluck('user_id');
        $ids = $ids->merge($memberIds);
        if ($this->type === 'shared') {
            $this->loadMissing('owner.partner');
            $owner = $this->owner;
            if ($owner && $owner->partner_id) {
                $ids->push((int) $owner->partner_id);
            }
        }

        return User::query()
            ->whereIn('id', $ids->unique()->filter())
            ->orderBy('name')
            ->get();
    }

    public function progressPercent(): float
    {
        $target = (float) $this->target_amount;
        if ($target <= 0) {
            return 0;
        }

        return min(100, round(((float) $this->current_amount / $target) * 100, 1));
    }

    /**
     * @return array{show_love: bool, left: array, right: array|null}
     */
    public function displayProfiles(): array
    {
        $this->loadMissing('owner.partner', 'members.user');
        $owner = $this->owner;
        $left = User::facePayload($owner);
        $right = null;
        $showLove = false;

        if ($this->type === 'shared' && $owner) {
            $partner = $owner->partner;
            if ($partner && (int) $partner->partner_id === (int) $owner->id) {
                $right = User::facePayload($partner);
                $showLove = true;
            } else {
                $other = $this->members->first(function ($m) {
                    return $m->status === 'accepted'
                        && $m->user
                        && (int) $m->user_id !== (int) $this->user_id;
                });
                if ($other?->user) {
                    $right = User::facePayload($other->user);
                    $showLove = true;
                }
            }
        }

        return [
            'show_love' => $showLove,
            'left' => $left,
            'right' => $right,
        ];
    }
}
