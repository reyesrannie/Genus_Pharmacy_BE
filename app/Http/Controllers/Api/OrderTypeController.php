<?php

namespace App\Http\Controllers\Api;

use App\Models\OrderType;
use App\Response\Message;
use Illuminate\Http\Request;
use App\Function\ReturnFunction;
use App\Http\Controllers\Controller;
use App\Http\Requests\DisplayRequest;
use App\Http\Requests\OrderType\StoreRequest;

class OrderTypeController extends Controller
{
    public function index(DisplayRequest $request)
    {
        $status = $request->status;

        $uom = OrderType::when($status === "inactive", function ($query) {
            $query->onlyTrashed();
        })
            ->useFilters()
            ->dynamicPaginate();

        if ($uom->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        return ReturnFunction::response_function(Message::DISPLAY, $uom);
    }

    public function store(StoreRequest $request)
    {
        $uom = OrderType::create([
            "name" => $request->name,
        ]);
        return ReturnFunction::save(Message::SAVE, $uom);
    }

    public function update(StoreRequest $request, $id)
    {
        $uom = OrderType::find($id);

        $not_found = OrderType::where("id", $id)->get();

        if ($not_found->isEmpty()) {
            return GlobalFunction::not_found(Status::NOT_FOUND);
        }
        $uom->update([
            "name" => $request["name"],
        ]);

        return ReturnFunction::response_function(Message::UPDATE, $uom);
    }

    public function destroy($id)
    {
        $uom = OrderType::where("id", $id)
            ->withTrashed()
            ->get();

        if ($uom->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        $uom = OrderType::withTrashed()->find($id);
        $is_active = OrderType::withTrashed()
            ->where("id", $id)
            ->first();
        if (!$is_active) {
            return $is_active;
        } elseif (!$is_active->deleted_at) {
            $uom->delete();
            $message = Message::ARCHIVE_STATUS;
        } else {
            $uom->restore();
            $message = Message::RESTORE_STATUS;
        }
        return ReturnFunction::response_function($message, $uom);
    }

    public function import(ImportRequest $request)
    {
        $import = $request->all();
        $uom = OrderType::upsert($import, ["code"], ["description"]);
        return ReturnFunction::save(Message::IMPORT, $import);
    }
}
