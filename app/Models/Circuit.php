<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Circuit extends Model
{
    use HasFactory;
    protected $fillable = [
        'circuit_name',
        'zone_id'
    ];

    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }
    public function churches()
    {
        return $this->hasMany(Church::class);
    }
}
