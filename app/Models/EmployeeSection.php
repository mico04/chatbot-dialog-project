<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeSection extends Model
{
    protected $connection = 'employee_db';
    protected $table = 'pms_employee_section';
    protected $primaryKey = 'id';
    public $incrementing = false;
}
