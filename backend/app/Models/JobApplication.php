<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    protected $fillable = [
    'user_id',
    'company_name',
    'job_title',
    'job_description',
    'status',
    'application_date',
    'match_score',
];
}
