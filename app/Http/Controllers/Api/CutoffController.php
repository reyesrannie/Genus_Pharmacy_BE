<?php

namespace App\Http\Controllers\Api;

use App\Models\Cutoff;
use App\Response\Message;
use Illuminate\Http\Request;
use App\Function\ReturnFunction;
use App\Http\Controllers\Controller;
use App\Http\Requests\DisplayRequest;
use App\Http\Requests\Cutoff\CutoffRequest;

class CutoffController extends Controller
{
    public function index(DisplayRequest $request)
    {
        $status = $request->status;

        $cutoff = Cutoff::when($status === "inactive", function ($query) {
            $query->onlyTrashed();
        })
            ->useFilters()
            ->dynamicPaginate();

        if ($cutoff->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        return ReturnFunction::response_function(Message::DISPLAY, $cutoff);
    }

    public function store(CutoffRequest $request)
    {
        $cutoff = Cutoff::create([
            "name" => $request->name,
            "time" => $request->time,
        ]);
        return ReturnFunction::save(Message::SAVE, $cutoff);
    }

    public function update(CutoffRequest $request, $id)
    {
        $cutoff = Cutoff::find($id);

        $not_found = Cutoff::where("id", $id)->get();

        if ($not_found->isEmpty()) {
            return GlobalFunction::not_found(Status::NOT_FOUND);
        }
        $cutoff->update([
            "name" => $request["name"],
            "time" => $request["time"],
        ]);

        return ReturnFunction::response_function(Message::UPDATE, $cutoff);
    }

    public function destroy($id)
    {
        $cutoff = Cutoff::where("id", $id)
            ->withTrashed()
            ->get();

        if ($cutoff->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        $cutoff = Cutoff::withTrashed()->find($id);
        $is_active = Cutoff::withTrashed()
            ->where("id", $id)
            ->first();
        if (!$is_active) {
            return $is_active;
        } elseif (!$is_active->deleted_at) {
            $cutoff->delete();
            $message = Message::ARCHIVE_STATUS;
        } else {
            $cutoff->restore();
            $message = Message::RESTORE_STATUS;
        }
        return ReturnFunction::response_function($message, $cutoff);
    }
}
