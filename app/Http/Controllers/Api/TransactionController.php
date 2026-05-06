<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Order;
use App\Models\Elixir;
use App\Response\Message;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\ApproverSetup;
use App\Function\ReturnFunction;
use App\Http\Controllers\Controller;
use App\Http\Requests\DisplayRequest;
use App\Http\Resources\TransactionResource;
use App\Http\Requests\Requestor\ViewRequest;
use App\Http\Requests\Transaction\StoreRequest;
use App\Http\Requests\Transaction\ElixirRequest;

class TransactionController extends Controller
{
    public function index(ViewRequest $request)
    {
        $status = $request->status;

        $transaction = Transaction::with("orders")
            ->when($status === "disapproved", function ($query) {
                $query->whereNotNull("date_approved")->onlyTrashed();
            })
            ->useFilters()
            ->dynamicPaginate();

        if ($transaction->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        TransactionResource::collection($transaction);

        return ReturnFunction::response_function(
            Message::DISPLAY,
            $transaction
        );
    }
    // public function elixir_order(Request $request)
    // {
    //     $status = $request->status;
    //     $order = Elixir::with([
    //         "orders" => function ($query) {
    //             return $query->whereNull("deleted_at");
    //         },
    //         "orders",
    //     ])
    //         ->whereNotNull("date_approved")
    //         ->whereNotNull("date_served")

    //         ->useFilters()
    //         ->dynamicPaginate();

    //     if ($order->isEmpty()) {
    //         return ReturnFunction::not_found(Message::NOT_FOUND);
    //     }

    //     return ReturnFunction::response_function(Message::DISPLAY, $order);
    // }

    public function um_pharmacy(Request $request)
    {
        $status = $request->status;
        $order = Elixir::with([
            "orders" => function ($query) {
                return $query->whereNull("deleted_at");
            },
            "orders",
        ])
            // ->whereNotNull("date_approved")
            ->whereNotNull("date_served")
            ->where("status", "POSTED")
            ->useFilters()
            ->dynamicPaginate();

        if ($order->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        return ReturnFunction::response_function(Message::DISPLAY, $order);
    }

    public function store(StoreRequest $request)
    {
        $requestor = Auth()->user();

        $transaction = new Transaction([
            "order_no" => $request->order_no,
            "batch_no" => $request["batch_no"],
            "date_ordered" => Carbon::now()
                ->timeZone("Asia/Manila")
                ->format("Y-m-d H:i"),
            "date_needed" => $request->date_needed,
            "customer_charging_id" => $request["customer"]["id"],
            "customer_charging_code" => $request["customer"]["code"],
            "customer_charging_name" => $request["customer"]["name"],
            "charging_id" => $request["charging"]["id"],
            "charging_code" => $request["charging"]["code"],
            "charging_name" => $request["charging"]["name"],
            "charge_company_id" => $request["company"]["id"],
            "charge_company_code" => $request["company"]["code"],
            "charge_company_name" => $request["company"]["name"],
            "charge_business_unit_id" => $request["business_unit"]["id"],
            "charge_business_unit_code" => $request["business_unit"]["code"],
            "charge_business_unit_name" => $request["business_unit"]["name"],
            "charge_department_id" => $request["department"]["id"],
            "charge_department_code" => $request["department"]["code"],
            "charge_department_name" => $request["department"]["name"],
            "charge_department_unit_id" => $request["department_unit"]["id"],
            "charge_department_unit_code" =>
                $request["department_unit"]["code"],
            "charge_department_unit_name" =>
                $request["department_unit"]["name"],
            "charge_sub_unit_id" => $request["sub_unit"]["id"],
            "charge_sub_unit_code" => $request["sub_unit"]["code"],
            "charge_sub_unit_name" => $request["sub_unit"]["name"],
            "charge_location_id" => $request["location"]["id"],
            "charge_location_code" => $request["location"]["code"],
            "charge_location_name" => $request["location"]["name"],

            "type_id" => $request["type"]["id"],
            "type_name" => $request["type"]["name"],

            "requestor_id" => $requestor->id,
            "requestor_name" => $requestor->account_name,
            "status" => "PENDING",
            "rush" => $request->rush,
            "reason" => $request->reason,
        ]);

        $transaction->save();

        foreach ($request->order as $key => $value) {
            Order::create([
                "transaction_id" => $transaction->id,
                "requestor_id" => $transaction->requestor_id,

                "order_no" => $request["order_no"],

                "material_id" => $request["order"][$key]["material"]["id"],
                "material_code" => $request["order"][$key]["material"]["code"],
                "material_name" => $request["order"][$key]["material"]["name"],
                "account_title_id" =>
                    $request["order"][$key]["account_title"]["id"],
                "account_title_code" =>
                    $request["order"][$key]["account_title"]["code"],
                "account_title_name" =>
                    $request["order"][$key]["account_title"]["name"],
                "uom_id" => $request["order"][$key]["uom"]["id"],
                "uom_code" => $request["order"][$key]["uom"]["code"],
                "uom_description" =>
                    $request["order"][$key]["uom"]["description"],

                "category_id" => $request["order"][$key]["category"]["id"],
                "category_name" => $request["order"][$key]["category"]["name"],

                "quantity" => $request["order"][$key]["quantity"],
                "remarks" => $request["order"][$key]["remarks"],
            ]);
        }

        new TransactionResource($transaction);

        return ReturnFunction::save(Message::SAVE, $transaction);
    }

    public function update(Request $request, $id)
    {
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        $invalid_approved = $transaction
            ->where("id", $id)
            ->whereNull("date_approved")
            ->get();

        $invalid_serve = $transaction
            ->where("id", $id)
            ->whereNull("date_served")
            ->get();

        if ($invalid_approved->isEmpty()) {
            return ReturnFunction::invalid(Message::INVALID_UPDATE);
        }

        if ($invalid_serve->isEmpty()) {
            return ReturnFunction::invalid(Message::INVALID_UPDATE_SERVE);
        }

        $orders = $request->order;

        $transaction->update([
            "date_needed" => $request["date_needed"],
            "batch_no" => $request["batch_no"],
            "customer_charging_id" => $request["customer"]["id"],
            "customer_charging_code" => $request["customer"]["code"],
            "customer_charging_name" => $request["customer"]["name"],
            "charging_id" => $request["charging"]["id"],
            "charging_code" => $request["charging"]["code"],
            "charging_name" => $request["charging"]["name"],
            "charge_company_id" => $request["company"]["id"],
            "charge_company_code" => $request["company"]["code"],
            "charge_company_name" => $request["company"]["name"],
            "charge_business_unit_id" => $request["business_unit"]["id"],
            "charge_business_unit_code" => $request["business_unit"]["code"],
            "charge_business_unit_name" => $request["business_unit"]["name"],
            "charge_department_id" => $request["department"]["id"],
            "charge_department_code" => $request["department"]["code"],
            "charge_department_name" => $request["department"]["name"],
            "charge_department_unit_id" => $request["department_unit"]["id"],
            "charge_department_unit_code" =>
                $request["department_unit"]["code"],
            "charge_department_unit_name" =>
                $request["department_unit"]["name"],
            "charge_sub_unit_id" => $request["sub_unit"]["id"],
            "charge_sub_unit_code" => $request["sub_unit"]["code"],
            "charge_sub_unit_name" => $request["sub_unit"]["name"],
            "charge_location_id" => $request["location"]["id"],
            "charge_location_code" => $request["location"]["code"],
            "charge_location_name" => $request["location"]["name"],
            "type_id" => $request["type"]["id"],
            "type_name" => $request["type"]["name"],
            "updated_by" => $request->updated_by,
            "status" => $request->status,
        ]);

        $newOrders = collect($orders)
            ->pluck("id")
            ->toArray();
        $currentOrders = Order::where("transaction_id", $id)
            ->get()
            ->pluck("id")
            ->toArray();

        foreach ($currentOrders as $order_id) {
            if (!in_array($order_id, $newOrders)) {
                Order::where("id", $order_id)->forceDelete();
            }
        }

        foreach ($orders as $index => $value) {
            Order::withTrashed()->updateOrCreate(
                [
                    "id" => $value["id"] ?? null,
                ],
                [
                    "transaction_id" => $transaction->id,
                    "requestor_id" => $transaction->requestor_id,

                    "order_no" => $request["order_no"],

                    "material_id" => $value["material"]["id"],
                    "material_code" => $value["material"]["code"],
                    "material_name" => $value["material"]["name"],

                    "account_title_id" => $value["account_title"]["id"],
                    "account_title_code" => $value["account_title"]["code"],
                    "account_title_name" => $value["account_title"]["name"],

                    "uom_id" => $value["uom"]["id"],
                    "uom_code" => $value["uom"]["code"],
                    "uom_description" => $value["uom"]["description"],

                    "category_id" => $value["category"]["id"],
                    "category_name" => $value["category"]["name"],

                    "quantity" => $value["quantity"],
                    "remarks" => $value["remarks"],
                ]
            );
        }

        new TransactionResource($transaction);

        return ReturnFunction::response_function(Message::UPDATE, $transaction);
    }

    public function to_post(Request $request, $id)
    {
        $user = Auth()->user();
        $transaction = Transaction::where("id", $id)->get();

        if ($transaction->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        $transaction = Transaction::where("id", $id);

        // $not_allowed = $transaction
        //     ->when($user->role_id == 2, function ($query) use ($user) {
        //         return $query->where("requestor_id", $user->id);
        //     })
        //     ->get();
        // if ($not_allowed->isEmpty()) {
        //     return GlobalFunction::denied(Status::ACCESS_DENIED);
        // }

        $transaction->update([
            "date_served" => date("Y-m-d H:i:s"),
            "date_posted" => date("Y-m-d H:i:s"),
            "status" => "POSTED",
        ]);

        return ReturnFunction::response_function(
            Message::TRANSACTION_POSTED,
            $transaction
        );
    }

    // public function elixir_update(ElixirRequest $request)
    // {
    //     $data = $request->all();
    //     $orders = array_reduce(
    //         $data,
    //         function ($carry, $item) {
    //             $carry = [...$carry, ...$item["orders"]];
    //             return $carry;
    //         },
    //         []
    //     );
    //     foreach ($data as $transactions) {
    //         $mir_id = $transactions["mir_id"];
    //         $status = $transactions["status"];
    //         Transaction::withTrashed()->updateOrCreate(
    //             [
    //                 "id" => $mir_id,
    //             ],
    //             [
    //                 "status" => $status,
    //             ]
    //         );
    //     }

    //     foreach ($orders as $order) {
    //         Order::withTrashed()->updateorCreate(
    //             ["id" => $order["order_id"]],
    //             ["quantity_serve" => $order["quantity_serve"]],
    //             ["deleted_at" => $order["deleted_at"]]
    //         );
    //     }
    //     return ReturnFunction::response_function(Message::DATA_SYNC, $data);
    // }

    public function destroy($id)
    {
        $transaction = Transaction::with("orders")
            ->where("id", $id)
            ->get();

        if ($transaction->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        if ($transaction->whereNotNull("date_served")) {
            return ReturnFunction::invalid(Message::INVALID_CANCEL);
        }

        Transaction::where("id", $id)->delete();
        Order::withTrashed()
            ->where("transaction_id", $id)
            ->delete();

        return ReturnFunction::response_function(
            "Data successfully deleted.",
            $transaction
        );
    }
}
