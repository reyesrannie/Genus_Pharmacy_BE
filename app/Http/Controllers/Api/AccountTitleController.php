<?php

namespace App\Http\Controllers\Api;

use App\Response\Message;
use App\Models\AccountTitle;
use Illuminate\Http\Request;
use App\Function\ReturnFunction;
use App\Http\Controllers\Controller;
use App\Http\Requests\DisplayRequest;
use App\Http\Requests\AccountTitle\AccountTitleRequest;
use App\Http\Requests\AccountTitle\ImportAccountTitleRequest;

class AccountTitleController extends Controller
{
    public function index(DisplayRequest $request)
    {
        $status = $request->status;

        $account_title = AccountTitle::when($status === "inactive", function (
            $query
        ) {
            $query->onlyTrashed();
        })
            ->useFilters()
            ->dynamicPaginate();

        if ($account_title->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        return ReturnFunction::response_function(
            Message::DISPLAY,
            $account_title
        );
    }

    public function store(AccountTitleRequest $request)
    {
        $account_title = AccountTitle::create([
            "code" => $request->code,
            "name" => $request->name,
        ]);
        return ReturnFunction::save(Message::SAVE, $account_title);
    }

    public function update(AccountTitleRequest $request, $id)
    {
        $account_title = AccountTitle::find($id);

        $not_found = AccountTitle::where("id", $id)->get();

        if ($not_found->isEmpty()) {
            return GlobalFunction::not_found(Status::NOT_FOUND);
        }
        $account_title->update([
            "code" => $request["code"],
            "name" => $request["name"],
        ]);

        return ReturnFunction::response_function(
            Message::UPDATE,
            $account_title
        );
    }

    public function destroy($id)
    {
        $account_title = AccountTitle::where("id", $id)
            ->withTrashed()
            ->get();

        if ($account_title->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        $account_title = AccountTitle::withTrashed()->find($id);
        $is_active = AccountTitle::withTrashed()
            ->where("id", $id)
            ->first();
        if (!$is_active) {
            return $is_active;
        } elseif (!$is_active->deleted_at) {
            $account_title->delete();
            $message = Message::ARCHIVE_STATUS;
        } else {
            $account_title->restore();
            $message = Message::RESTORE_STATUS;
        }
        return ReturnFunction::response_function($message, $account_title);
    }

    public function import(ImportAccountTitleRequest $request)
    {
        $account_title_import = $request->all();

        $material = AccountTitle::upsert(
            $account_title_import,
            ["sync_id"],
            [
                "code",
                "name",
                "account_type_name",
                "account_group_name",
                "account_sub_group_name",
                "financial_statement_name",
                "normal_balance_name",
                "allocation_name",
                "account_unit_name",
                "charge",
                "deleted_at",
            ]
        );

        return ReturnFunction::save(Message::IMPORT, $account_title_import);
    }
}
