<?php

namespace App\Http\Controllers\Api;

use App\Models\Warehouse;
use App\Response\Message;
use Illuminate\Http\Request;
use App\Function\ReturnFunction;
use App\Http\Controllers\Controller;
use App\Http\Requests\DisplayRequest;
use App\Http\Requests\Warehouse\ImportRequest;
use App\Http\Requests\Warehouse\WarehouseRequest;

class WarehouseController extends Controller
{
    public function index(DisplayRequest $request)
    {
        $status = $request->status;

        $warehouse = Warehouse::when($status === "inactive", function ($query) {
            $query->onlyTrashed();
        })
            ->useFilters()
            ->dynamicPaginate();

        if ($warehouse->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        return ReturnFunction::response_function(Message::DISPLAY, $warehouse);
    }

    public function store(WarehouseRequest $request)
    {
        $warehouse = Warehouse::create([
            "code" => $request->code,
            "name" => $request->name,
        ]);
        return ReturnFunction::save(Message::SAVE, $warehouse);
    }

    public function update(WarehouseRequest $request, $id)
    {
        $warehouse = Warehouse::find($id);

        $not_found = Warehouse::where("id", $id)->get();

        if ($not_found->isEmpty()) {
            return GlobalFunction::not_found(Status::NOT_FOUND);
        }
        $warehouse->update([
            "code" => $request["code"],
            "name" => $request["name"],
        ]);

        return ReturnFunction::response_function(Message::UPDATE, $warehouse);
    }

    public function destroy($id)
    {
        $warehouse = Warehouse::where("id", $id)
            ->withTrashed()
            ->get();

        if ($warehouse->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        $warehouse = Warehouse::withTrashed()->find($id);
        $is_active = Warehouse::withTrashed()
            ->where("id", $id)
            ->first();
        if (!$is_active) {
            return $is_active;
        } elseif (!$is_active->deleted_at) {
            $warehouse->delete();
            $message = Message::ARCHIVE_STATUS;
        } else {
            $warehouse->restore();
            $message = Message::RESTORE_STATUS;
        }
        return ReturnFunction::response_function($message, $warehouse);
    }
    public function import(ImportRequest $request)
    {
        $import = $request->all();
        $warehouse = Warehouse::upsert($import, ["code"], ["name"]);
        return ReturnFunction::save(Message::IMPORT, $import);
    }
}
