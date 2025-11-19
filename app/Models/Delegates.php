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
        'suffix',
        'nickname',
        'church_id',
        'circuit_id',
        'zone_id',
        'age',
        'role',
        'is_pk',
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

    public function church()
    {
        return $this->belongsTo(Church::class);
    }

}
