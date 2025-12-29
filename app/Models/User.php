<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Enum\TypeUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Validation\Rules\Enum;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'name',
        'email',
        'type',
        'balance'
    ];

   protected $hidden = ['created_at', 'updated_at'];

    protected function casts(): array
    {
        return [
            'name' => 'string',
            'email' => 'string',
            'type' => TypeUser::class,
            'balance' => 'decimal:2'
        ];
    }
}
