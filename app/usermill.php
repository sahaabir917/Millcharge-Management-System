<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class usermill extends Model
{
    protected $fillable = ['milluser','millamount','mill_date','mill_month','mill_year',];
}
