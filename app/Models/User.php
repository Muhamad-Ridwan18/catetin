<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar_path',
        'sync_contributions_to_transactions',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'sync_contributions_to_transactions' => 'boolean',
        ];
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'partner_id');
    }

    public function partnerInvitesSent(): HasMany
    {
        return $this->hasMany(PartnerInvite::class, 'from_user_id');
    }

    public function partnerInvitesReceived(): HasMany
    {
        return $this->hasMany(PartnerInvite::class, 'to_user_id');
    }

    public function hasLinkedPartner(): bool
    {
        if (! $this->partner_id) {
            return false;
        }

        $p = $this->relationLoaded('partner') ? $this->partner : $this->partner()->first();

        return $p && (int) $p->partner_id === (int) $this->id;
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function ownedGoals(): HasMany
    {
        return $this->hasMany(Goal::class, 'user_id');
    }

    public function goalMemberships(): HasMany
    {
        return $this->hasMany(GoalMember::class);
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(Contribution::class);
    }

    protected static function booted(): void
    {
        static::deleting(function (User $user) {
            if ($user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
            }
        });
    }

    public function getAvatarUrlAttribute(): ?string
    {
        if (! $this->avatar_path) {
            return null;
        }

        return Storage::disk('public')->url($this->avatar_path);
    }

    public function profileInitial(): string
    {
        $n = trim((string) $this->name);

        return $n !== '' ? mb_strtoupper(mb_substr($n, 0, 1)) : '?';
    }

    /**
     * @return array{name: string, avatar_url: string|null, initial: string}
     */
    public static function facePayload(?self $user): array
    {
        if (! $user) {
            return ['name' => '', 'avatar_url' => null, 'initial' => '?'];
        }

        return [
            'name' => $user->name ?? '',
            'avatar_url' => $user->avatar_url,
            'initial' => $user->profileInitial(),
        ];
    }
}
