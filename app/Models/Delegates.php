<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Delegates extends Model
{
    protected $fillable = [
        'last_name',
        'first_name',
        'middle_name',
        'church',
        'circuit',
        'age',
        'concerns'

    ];

//    protected static function boot()
//    {
//        parent::boot();
//
//        static::creating(function ($delegate) {
//            $delegate->delegate_id = static::generateDelegateId();
//        });
//    }

//    private static function generateDelegateId()
//    {
//        $year = date('Y');
//        $prefix = 'DEL';
//        $lastDelegate = static::orderBy('id', 'desc')->first();
//
//        if (!$lastDelegate) {
//            $number = 1;
//        } else {
//            $number = intval(substr($lastDelegate->delegate_id, -4)) + 1;
//        }
//
//        return $prefix . $year . str_pad($number, 4, '0', STR_PAD_LEFT);
//    }
}
