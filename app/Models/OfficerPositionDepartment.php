<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfficerPositionDepartment extends Model
{
    protected $table = 'officer_position_departments';

    protected $fillable = [
        'officer_id',
        'position_id',
        'department_id',
        'start_date',
        'end_date',
    ];

    public function officer()
    {
        return $this->belongsTo(Officer::class);
    }
    public function position()
    {
        return $this->belongsTo(Position::class);
    }
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
