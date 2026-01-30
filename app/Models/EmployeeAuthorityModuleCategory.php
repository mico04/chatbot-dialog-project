<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeAuthorityModuleCategory extends Model
{
    protected $connection = 'employee_db';
    protected $table = 'sys_authoritymodulecategorytb';
    protected $primaryKey = 'id';
    protected $fillable = [
        'userid',
        'modulecategoryid',
        'createdby',
        'status',
        'datecreated',
        'remarks'
    ];
    public $incrementing = true;
    public $timestamps = false;
}
