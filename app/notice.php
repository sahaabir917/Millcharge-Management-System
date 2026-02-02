<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class notice extends Model
{
    protected $fillable = ["notice_description",
"notice_date",
"notice_month",
"notice_year",
"notice_status",
"notedBy",
"note_hostel_id"];
}
