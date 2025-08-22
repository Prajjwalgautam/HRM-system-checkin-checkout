<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'date',
        'check_in',
        'check_out',
        'status',
        'working_hours',
    ];

    protected $casts = [
        'date'      => 'date',
        'check_in'  => 'datetime',
        'check_out' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    // Auto-calc working hours when setting check_out directly
    public function setCheckOutAttribute($value)
    {
        $this->attributes['check_out'] = $value;

        if ($this->check_in && $value) {
            $in  = \Carbon\Carbon::parse($this->check_in);
            $out = \Carbon\Carbon::parse($value);
            $this->attributes['working_hours'] = round($out->diffInMinutes($in) / 60, 2);
        }
    }
}
