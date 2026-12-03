<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalWhiteLabelCash extends Model
{
    protected $table = 'b0637_cash';

    protected $fillable = ['payer_name', 'issued_on', 'due_on', 'tax_amount', 'paid_amount', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
