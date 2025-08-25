<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PreRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'last_name',
        'first_name',
        'middle_name',
        'church_id',
        'circuit_id',
        'zone_id',
        'age',
        'role',
        'concerns',
        'status',
        'submission_date',
        'proof_of_payment',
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
