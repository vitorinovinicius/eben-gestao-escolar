<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany as BelongsToManyRelation;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'active' => 'boolean',
        ];
    }

    public function person(): HasOne
    {
        return $this->hasOne(Person::class);
    }

    public function roles(): BelongsToMany
    {
        $relation = $this->belongsToMany(Role::class)->withPivot(['assigned_by', 'tenant_id'])->withTimestamps();
        $currentTenant = app(\App\Support\CurrentTenant::class);

        if ($currentTenant->resolved()) {
            $relation->wherePivot('tenant_id', $currentTenant->id());
        }

        return $relation;
    }

    public function tenants(): BelongsToManyRelation
    {
        return $this->belongsToMany(Tenant::class)->withPivot(['status', 'invited_by'])->withTimestamps();
    }

    public function hasRole(string $role): bool
    {
        return $this->roles()->where('roles.name', $role)->exists();
    }

    public function hasPermission(string $permission): bool
    {
        return $this->active
            && $this->roles()->whereHas('permissions', fn ($query) => $query->where('permissions.name', $permission))->exists();
    }
}
