<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Crew;

class CrewSkills extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'crew_skill';
    protected $fillable = [
        'company_id',
        'skill_name',
        'crew_type',
        'created_by',
        'updated_by',
        'deleted_by',
        'status',

    ];


    public function crew(): BelongsTo
    {
        return $this->belongsTo(Crew::class, 'crew_id', 'crew_id');
    }

    
}
