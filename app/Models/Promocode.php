<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promocode extends Model
{
    /** @use HasFactory<\Database\Factories\PromocodeFactory> */
    use HasFactory;
    protected $fillable = [
        'code',
        'discount_percent',
        'expires_at',
        'is_active',
    ];
    protected $dates = ['expires_at'];
    public function isValid()
    {
        return $this->is_active && (!$this->expires_at || $this->expires_at->isFuture());
    }
}
