<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogActivity extends Model
{
    protected $guarded = ['id'];

    protected $fillable = [
        'subject',
        'status',
        'url',
        'method',
        'ip',
        'agent',
        'employee_id',
        'message',
    ];

    public function employee_masterlist(){
        return $this->belongsTo(EmployeeMasterlist::class, 'employee_id', 'emp_pms_id');
    }
}
