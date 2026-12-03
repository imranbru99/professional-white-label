<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalWhiteLabelRecord extends Model
{
    protected $table = 'b0637_record';

    protected $fillable = ['matter_code', 'opened_on', 'hours_logged', 'fee_amount', 'tax_amount', 'renewal_on'];

    protected $casts = ['opened_on' => 'date', 'hours_logged' => 'decimal:2', 'fee_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'renewal_on' => 'date'];
}
