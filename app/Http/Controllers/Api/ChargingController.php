<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Charging;
use App\Response\Message;
use App\Models\OneRdfUser;
use Illuminate\Http\Request;
use App\Function\ReturnFunction;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use App\Http\Requests\DisplayRequest;
use App\Http\Requests\Charging\StoreRequest;
use App\Http\Requests\DisplayOneUserRequest;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\Charging\ChangePasswordRequest;

class ChargingController extends Controller
{
    public function index(DisplayRequest $request)
    {
        $status = $request->status;

        $charging = Charging::when($status === "inactive", function ($query) {
            $query->onlyTrashed();
        })
            ->useFilters()
            ->dynamicPaginate();

        if ($charging->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        return ReturnFunction::response_function(Message::DISPLAY, $charging);
    }
    public function store(Request $request)
    {
        $sync = $request->all();
        $charging = Charging::upsert(
            $sync,
            ["sync_id"],
            [
                "code",
                "name",
                "company_id",
                "company_code",
                "company_name",
                "business_unit_id",
                "business_unit_code",
                "business_unit_name",
                "department_id",
                "department_code",
                "department_name",
                "department_unit_id",
                "department_unit_code",
                "department_unit_name",
                "sub_unit_id",
                "sub_unit_code",
                "sub_unit_name",
                "location_id",
                "location_code",
                "location_name",
                "deleted_at",
            ]
        );
        return ReturnFunction::save(Message::SAVE, $charging);
    }
    public function sync_charging()
    {
        $url = "https://api-one.rdfmis.com/api/charging_api?pagination=none";
        $apiKey = "hello world!";

        $response = Http::withHeaders([
            "API_KEY" => $apiKey,
        ])->get($url);

        if ($response->failed()) {
            return response()->json(
                ["message" => "Failed to fetch charging data"],
                500
            );
        }

        $data = $response->json("data");

        $sync = collect($data)
            ->map(function ($charging) {
                return [
                    "sync_id" => $charging["id"],
                    "code" => $charging["code"],
                    "name" => $charging["name"],
                    "company_id" => $charging["company_id"],
                    "company_code" => $charging["company_code"],
                    "company_name" => $charging["company_name"],
                    "business_unit_id" => $charging["business_unit_id"],
                    "business_unit_code" => $charging["business_unit_code"],
                    "business_unit_name" => $charging["business_unit_name"],
                    "department_id" => $charging["department_id"],
                    "department_code" => $charging["department_code"],
                    "department_name" => $charging["department_name"],
                    "department_unit_id" => $charging["unit_id"],
                    "department_unit_code" => $charging["unit_code"],
                    "department_unit_name" => $charging["unit_name"],
                    "sub_unit_id" => $charging["sub_unit_id"],
                    "sub_unit_code" => $charging["sub_unit_code"],
                    "sub_unit_name" => $charging["sub_unit_name"],
                    "location_id" => $charging["location_id"],
                    "location_code" => $charging["location_code"],
                    "location_name" => $charging["location_name"],
                    "deleted_at" => $charging["deleted_at"]
                        ? Carbon::parse($charging["deleted_at"])->format(
                            "Y-m-d H:i:s"
                        )
                        : null,
                ];
            })
            ->toArray();

        Charging::upsert(
            $sync,
            ["sync_id"],
            [
                "code",
                "name",
                "company_id",
                "company_code",
                "company_name",
                "business_unit_id",
                "business_unit_code",
                "business_unit_name",
                "department_id",
                "department_code",
                "department_name",
                "department_unit_id",
                "department_unit_code",
                "department_unit_name",
                "sub_unit_id",
                "sub_unit_code",
                "sub_unit_name",
                "location_id",
                "location_code",
                "location_name",
                "deleted_at",
            ]
        );

        return ReturnFunction::save(Message::IMPORT);
    }

    public function one_rdf_user(DisplayOneUserRequest $request)
    {
        $status = $request->status;

        $oneRdfUsers = OneRdfUser::when($status == "pending", function (
            $query
        ) {
            $query->whereNull("synced_at");
        })
            ->when($status == "approved", function ($query) {
                $query->whereNotNull("synced_at");
            })
            ->dynamicPaginate();

        if ($oneRdfUsers->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        return ReturnFunction::response_function(
            Message::DISPLAY,
            $oneRdfUsers
        );
    }

    public function register_api(StoreRequest $request)
    {
        $data = $request->only([
            "id_prefix",
            "id_no",
            "username",
            "first_name",
            "middle_name",
            "last_name",
            "suffix",
        ]);

            $plainPassword = $request->input("password");
            $employeeId = $data["id_prefix"] . "-" . $data["id_no"];

            $user = User::where("account_code", $employeeId)->first();

            $oneRdfUser = OneRdfUser::where("id_prefix", $data["id_prefix"])
                ->where("id_no", $data["id_no"])
                ->first();

            if ($user) {
                if (!Hash::check($plainPassword, $user->password)) {
                    $data["password"] = Hash::make($plainPassword);
                } else {
                    $data["password"] = $user->password;
                }

                $user->fill($data);

                if ($user->isDirty()) {
                    $user->save();
                    return ReturnFunction::response_function(Message::UPDATE, [
                        "updated" => true,
                        "data" => $user,
                        "changes" => $user->getDirty(),
                    ]);
                }

                return ReturnFunction::response_function(Message::NO_CHANGES, [
                    "updated" => false,
                    "data" => $user,
                ]);
            }

            if ($oneRdfUser) {
                if (!Hash::check($plainPassword, $oneRdfUser->password)) {
                    $data["password"] = Hash::make($plainPassword);
                } else {
                    $data["password"] = $oneRdfUser->password;
                }

                $oneRdfUser->fill($data);

                if ($oneRdfUser->isDirty()) {
                    $oneRdfUser->save();

                    return ReturnFunction::response_function(Message::UPDATE, [
                        "updated" => true,
                        "data" => $oneRdfUser,
                        "changes" => $oneRdfUser->getDirty(),
                    ]);
                }

                return ReturnFunction::response_function(Message::NO_CHANGES, [
                    "updated" => false,
                    "data" => $oneRdfUser,
                ]);
            }

            $data["password"] = Hash::make($plainPassword);

            $newUser = OneRdfUser::create($data);

            return ReturnFunction::save(Message::SAVE, [
                "created" => true,
                "data" => $newUser,
            ]);
    }

    public function change_password_api(ChangePasswordRequest $request, $id)
    {
        $account_code = $request->id;

        $user = User::where("account_code", $account_code)->first();

        if (!$user) {
            return ReturnFunction::invalid(Message::INVALID_ACTION);
        }

        if (!Hash::check($request->old_password, $user->password)) {
            throw ValidationException::withMessages([
                "old_password" => ["The old password is incorrect."],
            ]);
        }

        if ($user->username == $request->password) {
            throw ValidationException::withMessages([
                "password" => ["Please change your password."],
            ]);
        }

        $user->update([
            "password" => Hash::make($request->password),
        ]);

        return ReturnFunction::response_function(Message::CHANGE_PASSWORD);
    }

    public function reset_password(Request $request, $id)
    {
        $account_code = $request->id;

        $user = User::where("account_code", $account_code)->first();

        if (!$user) {
            return ReturnFunction::invalid(Message::INVALID_ACTION);
        }

        $user->update([
            "password" => Hash::make($user->username),
        ]);
        return ReturnFunction::response_function(Message::CHANGE_PASSWORD);
    }
}
