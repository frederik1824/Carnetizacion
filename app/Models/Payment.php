<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $guarded = [];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($payment) {
            $payment->payment_code = 'PAY-' . strtoupper(uniqid());
            $payment->created_by = auth()->id() ?? 1; // Fallback for seeds/tinker
        });
    }

    public function messenger()
    {
        return $this->belongsTo(Messenger::class);
    }

    public function carnets()
    {
        return $this->hasMany(Carnet::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
