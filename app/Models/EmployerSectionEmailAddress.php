<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Dyrynda\Database\Support\CascadeSoftDeletes;
class EmployerSectionEmailAddress extends Model
{
    use SoftDeletes, CascadeSoftDeletes;

    protected $cascadeDeletes = ['email_address'];

    protected $guarded = ['id'];
    protected $fillable = [
        'section_code',
        'employer_email_address',
    ];

    public function email_address(){
        return $this->belongsTo(EmailAddress::class, 'id', 'employer_section_email_address_id');
    }

}
