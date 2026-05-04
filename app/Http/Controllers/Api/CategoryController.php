<?php

namespace App\Http\Controllers\Api;

use App\Models\Category;
use App\Response\Message;
use Illuminate\Http\Request;
use App\Function\ReturnFunction;
use App\Http\Controllers\Controller;
use App\Http\Requests\DisplayRequest;
use App\Http\Requests\Category\ImportRequest;
use App\Http\Requests\Category\CategoryRequest;

class CategoryController extends Controller
{
    public function index(DisplayRequest $request)
    {
        $status = $request->status;

        $category = Category::when($status === "inactive", function ($query) {
            $query->onlyTrashed();
        })
            ->useFilters()
            ->dynamicPaginate();

        if ($category->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        return ReturnFunction::response_function(Message::DISPLAY, $category);
    }

    public function store(CategoryRequest $request)
    {
        $category = Category::create([
            "name" => $request->name,
        ]);
        return ReturnFunction::save(Message::SAVE, $category);
    }

    public function update(CategoryRequest $request, $id)
    {
        $category = Category::find($id);

        $not_found = Category::where("id", $id)->get();

        if ($not_found->isEmpty()) {
            return GlobalFunction::not_found(Status::NOT_FOUND);
        }
        $category->update([
            "name" => $request["name"],
        ]);

        return ReturnFunction::response_function(Message::UPDATE, $category);
    }

    public function destroy($id)
    {
        $category = Category::where("id", $id)
            ->withTrashed()
            ->get();

        if ($category->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        $category = Category::withTrashed()->find($id);
        $is_active = Category::withTrashed()
            ->where("id", $id)
            ->first();
        if (!$is_active) {
            return $is_active;
        } elseif (!$is_active->deleted_at) {
            $category->delete();
            $message = Message::ARCHIVE_STATUS;
        } else {
            $category->restore();
            $message = Message::RESTORE_STATUS;
        }
        return ReturnFunction::response_function($message, $category);
    }

    public function import(ImportRequest $request)
    {
        $import = $request->all();

        foreach ($import as $file_import) {
            $category = Category::create([
                "name" => $file_import["name"],
            ]);
        }

        return ReturnFunction::save(Message::IMPORT, $import);
    }
}
