<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prescription extends Model
{
    protected $fillable = [
        'order_item_id',
        'right_sph',
        'right_cyl',
        'right_axis',
        'right_vision',
        'left_sph',
        'left_cyl',
        'left_axis',
        'left_vision',
        'add_value',
        'pd',
        'prescription_file',
    ];

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }
}
