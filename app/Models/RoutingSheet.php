<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoutingSheet extends Model
{
    protected $guarded = [];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($sheet) {
            $sheet->sheet_code = 'ROUTE-' . strtoupper(uniqid());
            $sheet->created_by = auth()->id() ?? 1;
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
