<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Enum\TypeUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Validation\Rules\Enum;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function sentTransactions()
    {
        return $this->hasMany(Transaction::class, 'user_sender');
    }

    public function receivedTransactions()
    {
        return $this->hasMany(Transaction::class, 'user_reciver');
    }

    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $dates = ['deleted_at'];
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
