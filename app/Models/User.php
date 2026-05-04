<?php

namespace App\Models;

use App\Filters\UserFilters;
use Laravel\Sanctum\HasApiTokens;
use Essa\APIToolKit\Filters\Filterable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, Filterable;

    protected string $default_filters = UserFilters::class;

    protected $table = "user";

    protected $fillable = [
        "account_code",
        "account_name",
        "mobile_no",
        "username",
        "password",
        "charging_id",
        "charging_code",
        "charging_name",
        "company_id",
        "company_code",
        "company_name",
        "business_unit_id",
        "business_unit_code",
        "business_unit_name",
        "department_id",
        "department_code",
        "department_name",
        "department_unit_id",
        "department_unit_code",
        "department_unit_name",
        "sub_unit_id",
        "sub_unit_code",
        "sub_unit_name",
        "location_id",
        "location_code",
        "location_name",
        "order_type_id",
        "order_type_code",
        "order_type_name",
        "role_id",
    ];

    protected $hidden = ["password", "remember_token"];

    function role()
    {
        return $this->belongsTo(Role::class);
    }

    function customer()
    {
        return $this->hasMany(TagCustomer::class);
    }
}
