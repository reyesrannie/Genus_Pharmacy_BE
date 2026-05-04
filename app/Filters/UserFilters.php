<?php

namespace App\Filters;

use Essa\APIToolKit\Filters\QueryFilters;

class UserFilters extends QueryFilters
{
    protected array $allowedFilters = [];

    protected array $columnSearch = [
        "account_code",
        "account_name",
        "mobile_no",
        "username",
        "password",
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
    ];
}
