<?php

namespace App\Filters;

use Carbon\Carbon;
use Essa\APIToolKit\Filters\QueryFilters;

class ReportFilters extends QueryFilters
{
    protected array $allowedFilters = [];

    protected array $columnSearch = [
        "date_ordered",
        "date_needed",
        // "date_approved",
        "date_served",
        // "cip_no",
        // "helpdesk_no",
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
        "requestor_id",
        "requestor_id",
        "requestor_name",
        // "approver_id",
        // "approver_name",
        "status",
        "updated_by",
    ];

    public function status($status)
    {
        $date_today = Carbon::now()
            ->timeZone("Asia/Manila")
            ->format("Y-m-d");

        $this->builder
            ->when($status === "today", function ($query) use ($date_today) {
                $query
                    ->whereNotNull("date_posted")
                    ->whereDate("date_posted", "=", $date_today)
                    ->whereIn("status", ["POSTED", "CONSOLIDATED"]);
            })
            ->when($status === "pending", function ($query) use ($date_today) {
                $query
                    ->whereNotNull("date_posted")
                    ->whereDate("date_posted", ">", $date_today)
                    ->whereIn("status", ["POSTED", "CONSOLIDATED"]);
            })
            ->when($status === "history", function ($query) {
                $query
                    ->whereNotNull("date_posted")
                    ->whereIn("status", ["POSTED", "CONSOLIDATED"]);
            })
            ->when($status === "posted", function ($query) {
                $query->whereNotNull("date_posted")->where("status", "POSTED");
            })
            ->when($status === "archive", function ($query) {
                $query->onlyTrashed();
            })
            ->when($status === "all", function ($query) {
                $query->withTrashed();
            });
    }
}
