<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RobotResponse extends Model
{
    use SoftDeletes;
    protected $guarded = ['id'];

    protected $fillable = [
        'robot_response',
        'created_by',
        'end_robot_response'
    ];
}
