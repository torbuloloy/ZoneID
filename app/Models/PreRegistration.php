<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class PreRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'age',
        'church',
        'zone',
        'circuit',
        'health_conditions',
        'contact_number',
        'amount_paid',
        'reference_number',
        'middle_name',
        'concerns',
        'role',
        'church_id',
        'zone_id',
        'circuit_id',
        'status',
        'submission_date',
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
