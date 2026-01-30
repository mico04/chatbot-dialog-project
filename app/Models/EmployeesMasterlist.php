<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeMasterlist extends Model
{
    protected $connection = 'employee_db';
    protected $table = 'employee_emp_masterlist';
    protected $primaryKey = 'emp_pms_id';
    public $incrementing = false;
    public $timestamps = false;
}
