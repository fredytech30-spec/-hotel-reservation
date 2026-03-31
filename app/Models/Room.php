<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'number',
        'type',
        'price',
        'status',
        'description',
        'capacity',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = Str::uuid();
            }
        });
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function scopeAvailable($query, $dateFrom = null, $dateTo = null)
    {
        $query->where('status', 'available');
        if ($dateFrom && $dateTo) {
            $query->whereDoesntHave('bookings', function ($q) use ($dateFrom, $dateTo) {
                $q->where(function ($sub) use ($dateFrom, $dateTo) {
                    $sub->where('check_out', '>=', $dateFrom)
                        ->where('check_in', '<=', $dateTo);
                });
            });
        }
        return $query;
    }
}

