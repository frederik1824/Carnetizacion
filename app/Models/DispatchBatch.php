<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DispatchBatch extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'dispatched_at' => 'datetime',
        'returned_at' => 'datetime'
    ];

    public function messenger()
    {
        return $this->belongsTo(User::class, 'messenger_id');
    }

    public function carnets()
    {
        return $this->belongsToMany(Carnet::class, 'carnet_dispatch_batch')->withTimestamps();
    }
}
