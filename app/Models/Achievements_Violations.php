<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Traits\HandlesFileStorage;

class Achievements_Violations extends Model
{
    use HasFactory, HandlesFileStorage;

    protected $table = 'achievements_violations';

    protected $fillable = [
        'officer_id',
        'type',
        'description',
        'year',
        'document_reference',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by'
    ];

    public function officer()
    {
        return $this->belongsTo(Officer::class, 'officer_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function getDocumentReferenceUrlAttribute()
    {
        return $this->getFileUrl($this->document_reference);
    }
}
