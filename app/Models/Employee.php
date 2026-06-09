<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    public function services()
    {
        return $this->belongsToMany(Service::class, 'employee_services');
    }

    public function employeeServices()
    {
        return $this->hasMany(EmployeeService::class);
    }
}
