<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalWhiteLabelDiary extends Model
{
    protected $table = 'b0637_diary';

    protected $fillable = ['attachment_ref', 'cost_impact', 'happened_on', 'happened_at', 'follow_up_on', 'severity'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_on' => 'date', 'happened_at' => 'datetime', 'follow_up_on' => 'date'];
}
