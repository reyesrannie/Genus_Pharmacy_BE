<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Cutoff;
use App\Response\Message;
use App\Models\TagCustomer;
use Illuminate\Http\Request;
use App\Function\ReturnFunction;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\DisplayRequest;
use App\Http\Resources\LoginResource;
use App\Http\Requests\User\UserRequest;
use App\Http\Requests\User\LoginRequest;
use App\Http\Requests\User\UpdateRequest;
use App\Http\Requests\ChangePasswordRequest;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index(DisplayRequest $request)
    {
        $status = $request->status;

        $user = User::with("customer")
            ->when($status === "inactive", function ($query) {
                $query->onlyTrashed();
            })
            ->useFilters()
            ->dynamicPaginate();

        if ($user->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        return ReturnFunction::response_function(Message::DISPLAY, $user);
    }

    public function store(UserRequest $request)
    {
        $syncing = $request->for_syncing;

        $date_today = Carbon::now("Asia/Manila");

        if ($syncing) {
            list($id_prefix, $id_no) = explode("-", $request->account_code);

            $one_user = OneRdfUser::where("id_prefix", $id_prefix)
                ->where("id_no", $id_no)
                ->first();

            if ($one_user->synced_at) {
                $one_user->update([
                    "synced_at" => $date_today,
                ]);
            }

            $password = $one_user->password;
        } else {
            $password = Hash::make($request["username"]);
        }
        
        $user = new User([
            "account_code" => $request->account_code,
            "account_name" => $request->account_name,
            "mobile_no" => $request->mobile_no,
            "username" => $request["username"],
            "password" => $password,
            "charging_id" => $request["charging"]["id"],
            "charging_code" => $request["charging"]["code"],
            "charging_name" => $request["charging"]["name"],
            "company_id" => $request["company"]["id"],
            "company_code" => $request["company"]["code"],
            "company_name" => $request["company"]["name"],
            "business_unit_id" => $request["business_unit"]["id"],
            "business_unit_code" => $request["business_unit"]["code"],
            "business_unit_name" => $request["business_unit"]["name"],
            "department_id" => $request["department"]["id"],
            "department_code" => $request["department"]["code"],
            "department_name" => $request["department"]["name"],
            "department_unit_id" => $request["department_unit"]["id"],
            "department_unit_code" => $request["department_unit"]["code"],
            "department_unit_name" => $request["department_unit"]["name"],
            "sub_unit_id" => $request["sub_unit"]["id"],
            "sub_unit_code" => $request["sub_unit"]["code"],
            "sub_unit_name" => $request["sub_unit"]["name"],
            "location_id" => $request["location"]["id"],
            "location_code" => $request["location"]["code"],
            "location_name" => $request["location"]["name"],
            "order_type_id" => $request["order_type_id"],
            "order_type_code" => $request["order_type_code"],
            "order_type_name" => $request["order_type_name"],
            "role_id" => $request->role_id,
        ]);

        $user->save();

        $scope_order = $request["scope_order"];

        foreach ($scope_order as $key => $value) {
            TagCustomer::create([
                "user_id" => $user->id,
                "charging_id" => $scope_order[$key]["charging_id"],
                "charging_code" => $scope_order[$key]["charging_code"],
                "charging_name" => $scope_order[$key]["charging_name"],
            ]);
        }

        return ReturnFunction::save(Message::SAVE, $user);
    }

    public function update(UpdateRequest $request, $id)
    {
        $user = User::find($id);

        $not_found = User::where("id", $id)->get();

        if ($not_found->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        $scope_order = $request["scope_order"];
        $newTaggedOrder = collect($scope_order)
            ->pluck("charging_id")
            ->toArray();

        $currentTaggedOrder = TagCustomer::where("user_id", $id)
            ->get()
            ->pluck("charging_id")
            ->toArray();

        foreach ($currentTaggedOrder as $charging_id) {
            if (!in_array($charging_id, $newTaggedOrder)) {
                TagCustomer::where("user_id", $id)
                    ->where("charging_id", $charging_id)
                    ->delete();
            }
        }

        foreach ($scope_order as $key => $value) {
            if (!in_array($value["charging_id"], $currentTaggedOrder)) {
                TagCustomer::create([
                    "user_id" => $user->id,
                    "charging_id" => $scope_order[$key]["charging_id"],
                    "charging_code" => $scope_order[$key]["charging_code"],
                    "charging_name" => $scope_order[$key]["charging_name"],
                ]);
            }
        }

        $user->update([
            "account_code" => $request->account_code,
            "account_name" => $request->account_name,
            "mobile_no" => $request->mobile_no,
            "charging_id" => $request["charging"]["id"],
            "charging_code" => $request["charging"]["code"],
            "charging_name" => $request["charging"]["name"],
            "company_id" => $request["company"]["id"],
            "company_code" => $request["company"]["code"],
            "company_name" => $request["company"]["name"],
            "business_unit_id" => $request["business_unit"]["id"],
            "business_unit_code" => $request["business_unit"]["code"],
            "business_unit_name" => $request["business_unit"]["name"],
            "department_id" => $request["department"]["id"],
            "department_code" => $request["department"]["code"],
            "department_name" => $request["department"]["name"],
            "department_unit_id" => $request["department_unit"]["id"],
            "department_unit_code" => $request["department_unit"]["code"],
            "department_unit_name" => $request["department_unit"]["name"],
            "sub_unit_id" => $request["sub_unit"]["id"],
            "sub_unit_code" => $request["sub_unit"]["code"],
            "sub_unit_name" => $request["sub_unit"]["name"],
            "location_id" => $request["location"]["id"],
            "location_code" => $request["location"]["code"],
            "location_name" => $request["location"]["name"],
            "order_type_id" => $request["order_type_id"],
            "order_type_code" => $request["order_type_code"],
            "order_type_name" => $request["order_type_name"],

            "role_id" => $request->role_id,
        ]);

        return ReturnFunction::response_function(Message::UPDATE, $user);
    }

    public function destroy($id)
    {
        $user = User::where("id", $id)
            ->withTrashed()
            ->get();

        if ($user->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        $user = User::withTrashed()->find($id);
        $is_active = User::withTrashed()
            ->where("id", $id)
            ->first();
        if (!$is_active) {
            return $is_active;
        } elseif (!$is_active->deleted_at) {
            $user->delete();
            $message = Message::ARCHIVE_STATUS;
        } else {
            $user->restore();
            $message = Message::RESTORE_STATUS;
        }
        return ReturnFunction::response_function($message, $user);
    }

    public function login(LoginRequest $request)
    {
        $cut_off = Cutoff::get();

        $user = User::with("customer")
            ->where("username", $request->username)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                "username" => ["The provided credentials are incorrect."],
                "password" => ["The provided credentials are incorrect."],
            ]);

            if ($user || Hash::check($request->password, $user->username)) {
                return ReturnFunction::invalid(Message::INVALID_ACTION);
            }
        }
        $token = $user->createToken("PersonalAccessToken")->plainTextToken;
        $user["token"] = $token;
        $user["cut_off"] = $cut_off;
        $user = new LoginResource($user);

        $cookie = cookie("genus_pharmacy_toolkit", $token);

        return ReturnFunction::response_function(
            Message::LOGIN_USER,
            $user
        )->withCookie($cookie);
    }

    public function logout(Request $request)
    {
        // auth()->user()->tokens()->delete();//all token of one user
        auth()
            ->user()
            ->currentAccessToken()
            ->delete(); //current user
        return ReturnFunction::response_function(Message::LOGOUT_USER);
    }

    public function reset_password(Request $request, $id)
    {
        $user = User::find($id);

        $new_password = Hash::make($user->username);

        $user->update([
            "password" => $new_password,
        ]);

        return ReturnFunction::response_function(Message::CHANGE_PASSWORD);
    }

    public function change_password(ChangePasswordRequest $request)
    {
        $id = Auth::id();
        $user = User::find($id);

        if ($user->username == $request->password) {
            throw ValidationException::withMessages([
                "password" => ["Please change your password."],
            ]);
        }
        $user->update([
            "password" => Hash::make($request["password"]),
        ]);
        return ReturnFunction::response_function(Message::CHANGE_PASSWORD);
    }
    public function import(Request $request)
    {
        foreach ($request->all() as $userData) {
            $import = new User([
                "account_code" => $userData["account_code"],
                "account_name" => $userData["account_name"],
                "mobile_no" => $userData["mobile_no"],
                "username" => $userData["username"],
                "password" => Hash::make($userData["username"]),
                "charging_id" => $userData["charging"]["id"],
                "charging_code" => $userData["charging"]["code"],
                "charging_name" => $userData["charging"]["name"],
                "company_id" => $userData["company"]["id"],
                "company_code" => $userData["company"]["code"],
                "company_name" => $userData["company"]["name"],
                "business_unit_id" => $userData["business_unit"]["id"],
                "business_unit_code" => $userData["business_unit"]["code"],
                "business_unit_name" => $userData["business_unit"]["name"],
                "department_id" => $userData["department"]["id"],
                "department_code" => $userData["department"]["code"],
                "department_name" => $userData["department"]["name"],
                "department_unit_id" => $userData["department_unit"]["id"],
                "department_unit_code" => $userData["department_unit"]["code"],
                "department_unit_name" => $userData["department_unit"]["name"],
                "sub_unit_id" => $userData["sub_unit"]["id"],
                "sub_unit_code" => $userData["sub_unit"]["code"],
                "sub_unit_name" => $userData["sub_unit"]["name"],
                "location_id" => $userData["location"]["id"],
                "location_code" => $userData["location"]["code"],
                "location_name" => $userData["location"]["name"],
                "role_id" => $userData["role_id"],
            ]);

            $import->save();

            $scope_order = $userData["scope_order"];

            foreach ($scope_order as $key => $value) {
                TagCustomer::create([
                    "user_id" => $import->id,
                    "charging_id" => $scope_order[$key]["charging_id"],
                    "charging_code" => $scope_order[$key]["charging_code"],
                    "charging_name" => $scope_order[$key]["charging_name"],
                ]);
            }
        }

        return ReturnFunction::save(Message::SAVE, $request->all());
    }
}
