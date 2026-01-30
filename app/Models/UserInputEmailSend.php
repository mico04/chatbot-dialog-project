<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserInputEmailSend extends Model
{
    use SoftDeletes;
    protected $guarded = ['id'];

    protected $fillable = [
        'tag_id',
        'email_address_id',
        'required_input_label',
    ];

    public function email_send_email_address(){
        return $this->hasOne(EmailAddress::class, 'id', 'email_address_id');
    }

}
