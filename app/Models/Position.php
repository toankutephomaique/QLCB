<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    protected $table = 'positions';

    protected $fillable = [
        'ten_chuc_danh',
        'cap',
        'la_lanh_dao_phong',
        'la_chi_huy_doi',
        'bao_cao_cho',
        'thu_tu_hien_thi',
        'mo_ta'
    ];

    public function parent()
    {
        return $this->belongsTo(Position::class, 'bao_cao_cho');
    }
    public function children()
    {
        return $this->hasMany(Position::class, 'bao_cao_cho');
    }
    public function officers()
    {
        return $this->hasMany(Officer::class, 'chuc_danh_id');
    }
    public function officerPositionDepartments()
    {
        return $this->hasMany(OfficerPositionDepartment::class, 'position_id');
    }
}
