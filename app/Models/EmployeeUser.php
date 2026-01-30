<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeUser extends Model
{
    protected $connection='employee_db';
    protected $table = 'sys_usertb';
    protected $primaryKey = 'username';
    public $incrementing = false;
    public $timestamps = false;

}
