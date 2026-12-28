<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use PragmaRX\Google2FA\Google2FA;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_secret' => 'encrypted',
            'two_factor_recovery_codes' => 'encrypted:array',
            'two_factor_confirmed_at' => 'datetime',
            'kyc_verified_at' => 'datetime',
        ];
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'rj_user_role', 'user_id', 'role_id');
    }

    public function isAdmin(): bool
    {
        if (in_array($this->role, ['admin', 'super-admin', 'super_admin'], true)) {
            return true;
        }

        return $this->hasRole('super-admin') || $this->hasRole('admin');
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function hasRole(string $slug): bool
    {
        if ($this->relationLoaded('roles')) {
            return $this->roles->contains('slug', $slug);
        }

        return $this->roles()->where('slug', $slug)->exists();
    }

    public function hasAnyRole(array $slugs): bool
    {
        if ($this->relationLoaded('roles')) {
            return $this->roles->whereIn('slug', $slugs)->isNotEmpty();
        }

        return $this->roles()->whereIn('slug', $slugs)->exists();
    }

    public function hasPermission(string $slug): bool
    {
        if ($this->hasRole('super-admin')) {
            return true;
        }

        if (in_array($this->role, ['admin', 'super-admin', 'super_admin'], true)) {
            return true;
        }

        $roles = $this->relationLoaded('roles') ? $this->roles : $this->roles()->with('permissions')->get();

        foreach ($roles as $role) {
            if ($role->hasPermission($slug)) {
                return true;
            }
        }

        return false;
    }

    public function assignRole(string|int|Role $role): void
    {
        $id = $role instanceof Role ? $role->id : (is_int($role) ? $role : Role::where('slug', $role)->value('id'));

        if (!$id) {
            return;
        }

        if (!$this->roles()->where('role_id', $id)->exists()) {
            $this->roles()->attach($id);
            $this->load('roles');
        }
    }

    public function removeRole(string|int|Role $role): void
    {
        $id = $role instanceof Role ? $role->id : (is_int($role) ? $role : Role::where('slug', $role)->value('id'));

        if (!$id) {
            return;
        }

        $this->roles()->detach($id);
        $this->load('roles');
    }

    public function syncRoles(array $ids): void
    {
        $this->roles()->sync($ids);
        $this->load('roles');
    }

    public function kycVerifications()
    {
        return $this->hasMany(KycVerification::class);
    }

    public function latestKyc()
    {
        return $this->hasOne(KycVerification::class)->latestOfMany();
    }

    public function hasEnabledTwoFactorAuthentication(): bool
    {
        return !is_null($this->two_factor_secret) && !is_null($this->two_factor_confirmed_at);
    }

    public function generateTwoFactorSecret(): void
    {
        if ($this->two_factor_secret) {
            return;
        }

        $this->forceFill([
            'two_factor_secret' => app(Google2FA::class)->generateSecretKey(),
        ])->save();
    }

    public function generateRecoveryCodes(): void
    {
        if (! $this->hasEnabledTwoFactorAuthentication()) {
            return;
        }

        $this->forceFill([
            'two_factor_recovery_codes' => collect(range(1, 8))->map(function () {
                return Str::random(10) . '-' . Str::random(10);
            })->all(),
        ])->save();
    }

    public function confirmTwoFactorAuthentication(): void
    {
        $this->forceFill([
            'two_factor_confirmed_at' => now(),
        ])->save();

        $this->generateRecoveryCodes();
    }

    public function disableTwoFactorAuthentication(): void
    {
        $this->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();
    }
}