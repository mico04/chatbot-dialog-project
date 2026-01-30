<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeSysAuthorityModule extends Model
{
    protected $connection = 'employee_db';
    protected $table = 'sys_authoritymoduletb';
    protected $primaryKey = 'id';
    protected $fillable = [
        'statid',
        'userid',
        'moduleid',
        'modulecategoryid',
        'datecreated',
        'createdby_userid',
        'remarks',
    ];
    public $incrementing = true;
    public $timestamps = false;
}
