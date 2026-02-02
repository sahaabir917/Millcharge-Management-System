<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class credit extends Model
{
   protected $fillable = ['credit_date','credit_amount','credit_description','notes','credit_month','credit_year','creditedBy','credit_image','creditedBy'];
}
