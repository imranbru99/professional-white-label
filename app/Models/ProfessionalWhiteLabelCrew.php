<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalWhiteLabelCrew extends Model
{
    protected $table = 'b0637_crew';

    protected $fillable = ['role_title', 'shift_name', 'hourly_rate', 'skill_name', 'badge_code', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2'];
}
