<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PathWeek extends Model
{
    protected $table = 'path_weeks';

    protected $fillable = ['week_label', 'week_of', 'tradition', 'minutes', 'obstacle', 'kept', 'review'];

    protected $casts = ['week_of' => 'date', 'kept' => 'boolean'];
}
