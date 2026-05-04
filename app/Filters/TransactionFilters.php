<?php

namespace App\Filters;

use Carbon\Carbon;
use Essa\APIToolKit\Filters\QueryFilters;

class TransactionFilters extends QueryFilters
{
    protected array $allowedFilters = ["date_needed"];

    protected array $columnSearch = [
        "date_ordered",
        "date_needed",
        "date_approved",
        "date_served",
        "cip_no",
        "helpdesk_no",
        "charging_id",
        "charging_code",
        "charging_name",
        "requestor_id",
        "requestor_name",
        "approver_id",
        "approver_name",
    ];

    public function status($status)
    {
        $date_today = Carbon::now()
            ->timeZone("Asia/Manila")
            ->format("Y-m-d H:i");
        $user_id = Auth()->user()->id;

        $this->builder
            ->when($status === "pending", function ($query) use ($user_id) {
                $query
                    ->where("requestor_id", $user_id)
                    ->where("status", "PENDING");
            })
            ->when($status === "posted", function ($query) use ($user_id) {
                $query
                    ->where("requestor_id", $user_id)
                    ->where("status", "POSTED");
            })
            ->when($status === "all", function ($query) use ($user_id) {
                $query->where("requestor_id", $user_id)->withTrashed();
            })
            ->when($status === "today", function ($query) use (
                $date_today,
                $user_id
            ) {
                $query
                    ->whereDate("date_needed", $date_today)
                    ->where("requestor_id", $user_id);
            });
    }

    public function date_from($date_from)
    {
        $this->builder->whereDate("date_needed", ">=", $date_from);
    }

    public function date_to($date_to)
    {
        $this->builder->whereDate("date_needed", "<=", $date_to);
    }
}
