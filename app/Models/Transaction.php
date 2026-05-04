<?php

namespace App\Models;

use App\Filters\TransactionFilters;
use Essa\APIToolKit\Filters\Filterable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaction extends Model
{
    use Filterable, HasFactory, SoftDeletes;

    protected string $default_filters = TransactionFilters::class;

    protected $table = "transaction";

    protected $fillable = [
        "order_no",
        "date_ordered",
        "date_needed",
        "date_served",
        "date_posted",
        "batch_no",
        "charging_id",
        "charging_code",
        "charging_name",
        "customer_charging_id",
        "customer_charging_code",
        "customer_charging_name",
        "charge_company_id",
        "charge_company_code",
        "charge_company_name",
        "charge_business_unit_id",
        "charge_business_unit_code",
        "charge_business_unit_name",
        "charge_department_id",
        "charge_department_code",
        "charge_department_name",
        "charge_department_unit_id",
        "charge_department_unit_code",
        "charge_department_unit_name",
        "charge_sub_unit_id",
        "charge_sub_unit_code",
        "charge_sub_unit_name",
        "charge_location_id",
        "charge_location_code",
        "charge_location_name",
        "type_id",
        "type_name",
        "requestor_id",
        "requestor_id",
        "requestor_name",
        "status",
        "rush",
        "updated_by",
        "reason",
    ];

    public function orders()
    {
        return $this->hasMany(
            Order::class,
            "transaction_id",
            "id"
        )->withTrashed();
    }
}
