<?php

namespace App\Http\Controllers\Api;

use App\Models\Uom;
use App\Response\Message;
use Illuminate\Http\Request;
use App\Function\ReturnFunction;
use App\Http\Controllers\Controller;
use App\Http\Requests\DisplayRequest;
use App\Http\Requests\Uom\UomRequest;
use App\Http\Requests\Uom\ImportRequest;

class UomController extends Controller
{
    public function index(DisplayRequest $request)
    {
        $status = $request->status;

        $uom = Uom::when($status === "inactive", function ($query) {
            $query->onlyTrashed();
        })
            ->useFilters()
            ->dynamicPaginate();

        if ($uom->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        return ReturnFunction::response_function(Message::DISPLAY, $uom);
    }

    public function store(UomRequest $request)
    {
        $uom = Uom::create([
            "code" => $request->code,
            "description" => $request->description,
        ]);
        return ReturnFunction::save(Message::SAVE, $uom);
    }

    public function update(UomRequest $request, $id)
    {
        $uom = Uom::find($id);

        $not_found = Uom::where("id", $id)->get();

        if ($not_found->isEmpty()) {
            return GlobalFunction::not_found(Status::NOT_FOUND);
        }
        $uom->update([
            "code" => $request["code"],
            "description" => $request["description"],
        ]);

        return ReturnFunction::response_function(Message::UPDATE, $uom);
    }

    public function destroy($id)
    {
        $uom = Uom::where("id", $id)
            ->withTrashed()
            ->get();

        if ($uom->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        $uom = Uom::withTrashed()->find($id);
        $is_active = Uom::withTrashed()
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
        $uom = Uom::upsert($import, ["code"], ["description"]);
        return ReturnFunction::save(Message::IMPORT, $import);
    }
}
