<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
    'service_category_id',
    'name',
    'description',
    'price',
    'duration_minutes',
    'is_home_service',
    'home_service_extra_price',
    'is_active'
 ];
    public function category()
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function employees()
    {
        return $this->belongsToMany(Employee::class, 'employee_services');
    }

    public function employeeServices()
    {
        return $this->hasMany(EmployeeService::class);
    }
}
