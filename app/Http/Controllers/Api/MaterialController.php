<?php

namespace App\Http\Controllers\Api;

use App\Models\Uom;
use App\Models\Category;
use App\Models\Material;
use App\Models\Warehouse;
use App\Response\Message;
use App\Models\AccountTitle;
use Illuminate\Http\Request;
use App\Function\ReturnFunction;
use App\Http\Controllers\Controller;
use App\Models\MaterialAccountTitle;
use App\Http\Requests\DisplayRequest;
use App\Http\Requests\Material\ImportRequest;
use App\Http\Requests\Material\MaterialRequest;

class MaterialController extends Controller
{
    public function index(DisplayRequest $request)
    {
        $status = $request->status;

        $material = Material::when($status === "inactive", function ($query) {
            $query->onlyTrashed();
        })
            ->with(
                "category",
                "uom",
                "warehouse",
                "account_title.account_title"
            )
            ->orderByDesc("updated_at")
            ->useFilters()
            ->dynamicPaginate();

        if ($material->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        return ReturnFunction::response_function(Message::DISPLAY, $material);
    }

    public function store(MaterialRequest $request)
    {
        $material = new Material([
            "code" => $request->code,
            "name" => $request->name,
            "category_id" => $request->category_id,
            "uom_id" => $request->uom_id,
            "warehouse_id" => $request->warehouse_id,
        ]);
        $material->save();
        $account_title = $request["account_title"];

        foreach ($account_title as $key => $value) {
            MaterialAccountTitle::create([
                "material_id" => $material->id,
                "account_title_id" => $account_title[$key]["account_title_id"],
            ]);
        }
        $material = $material
            ->with("category", "uom", "warehouse", "account_title")
            ->firstWhere("id", $material->id);

        return ReturnFunction::save(Message::SAVE, $material);
    }

    public function update(MaterialRequest $request, $id)
    {
        $account_title = $request->account_title;

        $newTaggedAccount = collect($account_title)
            ->pluck("account_title_id")
            ->toArray();

        $currentTaggedAccount = MaterialAccountTitle::where("material_id", $id)
            ->get()
            ->pluck("account_title_id")
            ->toArray();

        foreach ($currentTaggedAccount as $account_title_id) {
            if (!in_array($account_title_id, $newTaggedAccount)) {
                MaterialAccountTitle::where("material_id", $id)
                    ->where("account_title_id", $account_title_id)
                    ->delete();
            }
        }
        foreach ($account_title as $index => $value) {
            if (!in_array($value["account_title_id"], $currentTaggedAccount)) {
                MaterialAccountTitle::create([
                    "material_id" => $id,
                    "account_title_id" => $value["account_title_id"],
                ]);
            }
        }
        $material = Material::find($id);

        $not_found = Material::where("id", $id)->get();

        if ($not_found->isEmpty()) {
            return GlobalFunction::not_found(Status::NOT_FOUND);
        }
        $material->update([
            "code" => $request->code,
            "name" => $request->name,
            "category_id" => $request->category_id,
            "uom_id" => $request->uom_id,
            "warehouse_id" => $request->warehouse_id,
        ]);

        $material = $material
            ->with("category", "uom", "account_title")
            ->firstWhere("id", $material->id);

        return ReturnFunction::response_function(Message::UPDATE, $material);
    }

    public function destroy($id)
    {
        $material = Material::where("id", $id)
            ->withTrashed()
            ->get();

        if ($material->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        $material = Material::withTrashed()->find($id);
        $is_active = Material::withTrashed()
            ->where("id", $id)
            ->first();
        if (!$is_active) {
            return $is_active;
        } elseif (!$is_active->deleted_at) {
            $material->delete();
            $message = Message::ARCHIVE_STATUS;
        } else {
            $material->restore();
            $message = Message::RESTORE_STATUS;
        }
        return ReturnFunction::response_function($message, $material);
    }
    public function import_material(ImportRequest $request)
    {
        $import = $request->all();

        foreach ($import as $file_import) {
            $code = $file_import["code"];
            $name = $file_import["name"];
            $uom = $file_import["uom"];
            $category = $file_import["category"];
            $warehouse = $file_import["warehouse"];

            $category_id = Category::where("name", $category)->first();

            $uom_id = Uom::where("code", $uom)->first();

            $warehouse_id = Warehouse::where("name", $warehouse)->first();

            $material = Material::create([
                "code" => $code,
                "name" => $name,
                "category_id" => $category_id->id,
                "uom_id" => $uom_id->id,
                "warehouse_id" => $warehouse_id->id,
            ]);

            $material
                ->account_title_sync()
                ->sync($file_import["account_title"]);
        }
        return ReturnFunction::save(
            Message::IMPORT,
            $material->orderByDesc("created_at")->get()
        );
    }
    public function elixir_material(Request $request)
    {
        $material = Material::with(
            "category",
            "uom",
            "warehouse",
            "account_title.account_title"
        )
            ->withTrashed()
            ->useFilters()
            ->dynamicPaginate();

        if ($material->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        return ReturnFunction::response_function(Message::DISPLAY, $material);
    }
}
