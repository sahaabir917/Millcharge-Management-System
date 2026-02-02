<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class debit extends Model
{
     protected $fillable = ['debit_date','debit_amount','debit_description','debit_notes','debit_month','debit_year','debitedBy','debit_image'];
}
