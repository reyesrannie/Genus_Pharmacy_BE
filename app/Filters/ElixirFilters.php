<?php

namespace App\Filters;

use Carbon\Carbon;
use Essa\APIToolKit\Filters\QueryFilters;

class ElixirFilters extends QueryFilters
{
    protected array $allowedFilters = [];

    protected array $columnSearch = [
        "charging_id",
        "charging_code",
        "charging_name",
    ];

    public function status($status)
    {
        $date_today = Carbon::now()
            ->timeZone("Asia/Manila")
            ->format("Y-m-d H:i");

        $this->builder->when($status === "approved_elixir", function ($query) {
            $query
                ->whereNotNull("date_approved")
                ->where("status", "Ready to Sync");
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
