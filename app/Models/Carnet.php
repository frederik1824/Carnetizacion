<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Carnet extends Model
{
    use HasFactory;
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    const DELIVERY_TYPE_DOCUMENTED = 'Documentada';
    const DELIVERY_TYPE_SIMPLE = 'Acuse';

    const COST_DOCUMENTED = 225;
    const COST_SIMPLE = 150;

    protected $guarded = [];

    protected $casts = [
        'delivered_at' => 'datetime',
        'paid_at' => 'datetime',
        'payment_requested_at' => 'datetime',
        'paid' => 'boolean',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function messenger()
    {
        return $this->belongsTo(Messenger::class);
    }

    public function histories()
    {
        return $this->hasMany(CarnetHistory::class);
    }

    public function attachments()
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    public function routingSheet()
    {
        return $this->belongsTo(RoutingSheet::class);
    }
}
