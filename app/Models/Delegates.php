<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Delegates extends Model
{
    use HasFactory;
    protected $fillable = [
        'last_name',
        'first_name',
        'middle_name',
        'church',
        'circuit',
        'circuit_id',
        'zone_id',
        'age',
        'concerns'

    ];

    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }

    public function circuit()
    {
        return $this->belongsTo(Circuit::class);
    }

}
