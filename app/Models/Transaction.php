<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    public function users()
    {
        return $this->belongsTo(User::class);
    }

    protected $table = 'transactions';
    protected $primaryKey = 'id';
    public $timestamps = true;
    
    protected $fillable = [
        'user_sender',
        'user_reciver',
        'value'
    ];

    protected $casts = [
        'value' => 'decimal:2'
    ];
}
