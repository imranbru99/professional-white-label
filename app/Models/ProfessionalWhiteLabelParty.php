<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalWhiteLabelParty extends Model
{
    protected $table = 'b0637_party';

    protected $fillable = ['account_name', 'contact_name', 'reference_code', 'handler_name', 'approved_flag', 'sequence_no'];

    protected $casts = ['approved_flag' => 'boolean'];
}
