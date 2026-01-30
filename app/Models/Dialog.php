<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Dialog extends Model
{
    use SoftDeletes;
    protected $guarded = ['id'];

    protected $fillable = [
        'user_input_id',
        'robot_response_id',
        'parent_dialog_id',
        'section_id',
        'for_recovery'
    ];

    public function user_input(){
        return $this->hasOne(UserInput::class, 'id', 'user_input_id');
    }

    public function robot_response(){
        return $this->hasOne(RobotResponse::class, 'id', 'robot_response_id');
    }

    public function parent_dialog(){
        return $this->hasOne(Dialog::class, 'id', 'parent_dialog_id');
    }
}
