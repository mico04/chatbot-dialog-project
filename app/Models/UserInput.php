<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserInput extends Model
{
    use SoftDeletes;
    protected $guarded = ['id'];

    protected $fillable = [
        'user_input',
        'created_by',
    ];

    public function user_input_email_send(){
        return $this->hasOne(UserInputEmailSend::class, 'user_input_id', 'id');
    }
}
