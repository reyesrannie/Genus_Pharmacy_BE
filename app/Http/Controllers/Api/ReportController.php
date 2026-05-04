<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use App\Models\Order;
use App\Models\Report;
use App\Response\Message;
use Illuminate\Http\Request;
use App\Function\ReturnFunction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Report\ViewRequest;
use App\Http\Resources\TransactionResource;

class ReportController extends Controller
{
    public function index(ViewRequest $request)
    {
        $status = $request->status;
        $report = Report::with("orders")
            ->useFilters()
            ->dynamicPaginate();
        if ($report->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        TransactionResource::collection($report);

        return ReturnFunction::response_function(Message::DISPLAY, $report);
    }

    public function serve(Request $request, $id)
    {
        $serve = Report::where("id", $id);

        $not_found = $serve->get()->first();
        if (!$not_found) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        $serve->update([
            "status" => "POSTED",
            "date_served" => Carbon::now()
                ->timeZone("Asia/Manila")
                ->format("Y-m-d"),
            "date_posted" => Carbon::now()
                ->timeZone("Asia/Manila")
                ->format("Y-m-d"),
        ]);

        $serve = new TransactionResource($serve->get()->first());

        return ReturnFunction::response_function(
            Message::TRANSACTION_SERVE,
            $serve
        );
    }

    public function update(Request $request, $id)
    {
        $transaction = Transaction::find($id);
        $user = Auth()->user();
        $orders = $request->order;

        $not_found = Transaction::where("id", $id)->get();
        if ($not_found->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        $invalid = Transaction::where("id", $id)
            ->whereNotNull("date_served")
            ->exists();
        if ($invalid) {
            return ReturnFunction::not_found(Message::INVALID_ACTION);
        }

        $transaction->update([
            "updated_by" => $user->account_name,
        ]);

        $newOrders = collect($orders)
            ->pluck("id")
            ->toArray();

        foreach ($orders as $index => $value) {
            Order::withTrashed()->updateOrCreate(
                [
                    "id" => $value["id"] ?? null,
                ],
                [
                    "quantity" => $value["quantity"],
                    "quantity_from" => $value["quantity_from"],
                ]
            );
        }

        $order_collection = new TransactionResource($transaction);

        return ReturnFunction::response_function(
            Message::TRANSACTION_UPDATE,
            $order_collection
        );
    }
}
