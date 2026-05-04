<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UomController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\AssetsController;
use App\Http\Controllers\Api\CutoffController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\SubUnitController;
use App\Http\Controllers\Api\ApproverController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ChargingController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\MaterialController;
use App\Http\Controllers\Api\OrderTypeController;
use App\Http\Controllers\Api\WarehouseController;
use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\AccountTitleController;
use App\Http\Controllers\Api\BusinessUnitController;
use App\Http\Controllers\Api\ApproverSetupController;
use App\Http\Controllers\Api\DepartmentUnitController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware("api.key")->group(function () {
    Route::get("elixir_order", [TransactionController::class, "elixir_order"]);
    Route::patch("elixir_update", [
        TransactionController::class,
        "elixir_update",
    ]);
    
    Route::get("um_pharmacy", [TransactionController::class, "um_pharmacy"]);

    Route::post("charging", [ChargingController::class, "store"]);
    
    Route::post("sync_to_one_rdf/one_rdf_user", [
        ChargingController::class,
        "register_api",
    ]);

    Route::patch("sync_to_one_rdf/change_password/{id}", [
        ChargingController::class,
        "change_password_api",
    ]);

    Route::patch("sync_to_one_rdf/reset_password/{id}", [
        ChargingController::class,
        "reset_password",
    ]);
});

Route::group(["middleware" => ["auth:sanctum"]], function () {
    Route::post("logout", [UserController::class, "logout"]);

    Route::patch("user/reset/{id}", [UserController::class, "reset_password"]);
    Route::patch("user/change_password/{id}", [
        UserController::class,
        "change_password",
    ]);

    Route::apiResource("user", UserController::class);
    Route::post("import/users", [UserController::class, "import"]);

    Route::apiResource("role", RoleController::class);
    Route::apiResource("charging", ChargingController::class);
    Route::post("sync_charging", [ChargingController::class, "sync_charging"]);

    Route::apiResource("account_title", AccountTitleController::class);

    Route::post("import/account_title", [
        AccountTitleController::class,
        "import",
    ]);

    Route::apiResource("assets", AssetsController::class);

    Route::post("import/assets", [AssetsController::class, "import"]);

    Route::apiResource("cut_off", CutoffController::class);

    Route::apiResource("uom", UomController::class);
    Route::post("import/uom", [UomController::class, "import"]);
    Route::apiResource("order_type", OrderTypeController::class);
    Route::post("import/order_type", [OrderTypeController::class, "import"]);
    Route::apiResource("customer", CustomerController::class);
    Route::post("import/customer", [CustomerController::class, "import"]);

    Route::apiResource("category", CategoryController::class);
    Route::post("import/category", [CategoryController::class, "import"]);

    Route::apiResource("warehouse", WarehouseController::class);
    Route::post("import/warehouse", [WarehouseController::class, "import"]);

    Route::apiResource("material", MaterialController::class);

    Route::post("import/material", [
        MaterialController::class,
        "import_material",
    ]);

    Route::apiResource("transaction", TransactionController::class);
    Route::patch("posted/{id}", [TransactionController::class, "to_post"]);

    Route::apiResource("approver_setup", ApproverSetupController::class);

    Route::post("import/approver_setup", [
        ApproverSetupController::class,
        "import",
    ]);

    Route::apiResource("approval", ApproverController::class);

    Route::patch("approved/transaction/{id}", [
        ApproverController::class,
        "approved_transaction",
    ]);

    Route::patch("return/transaction/{id}", [
        ApproverController::class,
        "return_transaction",
    ]);

    Route::patch("reject/transaction/{id}", [
        ApproverController::class,
        "reject_transaction",
    ]);

    Route::patch("cancel/transaction/{id}", [
        ApproverController::class,
        "cancel_transaction",
    ]);

    Route::apiResource("report", ReportController::class);
    Route::patch("serve/{id}", [ReportController::class, "serve"]);
});

Route::post("login", [UserController::class, "login"]);
