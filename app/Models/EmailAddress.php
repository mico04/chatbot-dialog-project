<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Dyrynda\Database\Support\CascadeSoftDeletes;

class EmailAddress extends Model
{
    use SoftDeletes, CascadeSoftDeletes;

    protected $guarded = ['id'];

    protected $cascadeDeletes = ['user_input_email_send'];

    protected $fillable = [
        'employer_section_email_address_id',
        'section_id'
    ];

    public function section(){
        return $this->hasOne(Section::class, 'id', 'section_id');
    }

    public function employer_section_email_address(){
        return $this->hasOne(EmployerSectionEmailAddress::class, 'id', 'employer_section_email_address_id');
    }

    public function user_input_email_send(){
        return $this->belongsTo(UserInputEmailSend::class, 'id', 'email_address_id');
    }
}
