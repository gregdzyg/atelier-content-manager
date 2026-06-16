<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{

    protected $fillable = [
    'first_name',
    'last_name',
    'email',
    'phone_number',
    'position',
    'description',
    'image_path',
    'is_active'
 ];

    public function services()
    {
        return $this->belongsToMany(Service::class, 'employee_services');
    }

    public function employeeServices()
    {
        return $this->hasMany(EmployeeService::class);
    }
}
