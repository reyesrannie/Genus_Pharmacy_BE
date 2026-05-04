<?php

namespace App\Http\Controllers\Api;

use App\Models\Role;
use App\Response\Message;
use Illuminate\Http\Request;
use App\Function\ReturnFunction;
use App\Http\Controllers\Controller;
use App\Http\Resources\RoleResource;
use App\Http\Requests\DisplayRequest;
use App\Http\Requests\Role\RoleRequest;

class RoleController extends Controller
{
    public function index(DisplayRequest $request)
    {
        $status = $request->status;

        $role = Role::when($status === "inactive", function ($query) {
            $query->onlyTrashed();
        })
            ->useFilters()
            ->dynamicPaginate();

        if ($role->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        RoleResource::collection($role);

        return ReturnFunction::response_function(Message::DISPLAY, $role);
    }

    public function store(RoleRequest $request)
    {
        $access_permission = $request->access_permission;
        $accessConvertedToString = implode(", ", $access_permission);

        $role = Role::create([
            "name" => $request->name,
            "access_permission" => $accessConvertedToString,
        ]);
        return ReturnFunction::save(Message::SAVE, $role);
    }

    public function update(RoleRequest $request, $id)
    {
        $role = Role::find($id);

        $access_permission = $request->access_permission;
        $accessConvertedToString = implode(", ", $access_permission);

        $not_found = Role::where("id", $id)->get();

        if ($not_found->isEmpty()) {
            return ReturnFunction::not_found(Status::NOT_FOUND);
        }
        $role->update([
            "name" => $request["name"],
            "access_permission" => $accessConvertedToString,
        ]);

        return ReturnFunction::response_function(Message::UPDATE, $role);
    }

    public function destroy($id)
    {
        $role = Role::where("id", $id)
            ->withTrashed()
            ->get();

        if ($role->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        $role = Role::withTrashed()->find($id);
        $is_active = Role::withTrashed()
            ->where("id", $id)
            ->first();
        if (!$is_active) {
            return $is_active;
        } elseif (!$is_active->deleted_at) {
            $role->delete();
            $message = Message::ARCHIVE_STATUS;
        } else {
            $role->restore();
            $message = Message::RESTORE_STATUS;
        }
        return ReturnFunction::response_function($message, $role);
    }
}
