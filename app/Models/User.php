<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property float $balance - баланс пользователя
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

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
        ];
    }

    /**
     * Текущий баланс пользователя
     *
     * @return float
     */
    public function getBalanceAttribute(): float
    {
        return (float) $this->hasMany(Transaction::class)
            ->getQuery()
            ->selectRaw("SUM(CASE
                WHEN type IN ('deposit', 'transfer_in') THEN amount
                WHEN type IN ('withdraw', 'transfer_out') THEN -amount
                ELSE 0
            END) as balance")
            ->value('balance') ?? 0;
    }
}
