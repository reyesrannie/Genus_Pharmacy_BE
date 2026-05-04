<?php

namespace App\Http\Resources;

use App\Http\Resources\RoleResource;
use App\Http\Resources\CustomerResource;
use Illuminate\Http\Resources\Json\JsonResource;

class LoginResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            "id" => $this->id,
            "mobile_no" => $this->mobile_no,
            "account" => [
                "code" => $this->account_code,
                "name" => $this->account_name,
            ],
            "charging" => [
                "id" => $this->charging_id,
                "code" => $this->charging_code,
                "name" => $this->charging_name,
            ],
            "company" => [
                "id" => $this->company_id,
                "code" => $this->company_code,
                "name" => $this->company_name,
            ],
            "business_unit" => [
                "id" => $this->business_unit_id,
                "code" => $this->business_unit_code,
                "name" => $this->business_unit_name,
            ],
            "department" => [
                "id" => $this->department_id,
                "code" => $this->department_code,
                "name" => $this->department_name,
            ],
            "department_unit" => [
                "id" => $this->department_unit_id,
                "code" => $this->department_unit_code,
                "name" => $this->department_unit_name,
            ],
            "sub_unit" => [
                "id" => $this->sub_unit_id,
                "code" => $this->sub_unit_code,
                "name" => $this->sub_unit_name,
            ],
            "location" => [
                "id" => $this->location_id,
                "code" => $this->location_code,
                "name" => $this->location_name,
            ],
            "order_type" => [
                "id" => $this->order_type_id,
                "code" => $this->order_type_code,
                "name" => $this->order_type_name,
            ],
            "role" => new RoleResource($this->role),
            "cut_off" => $this->cut_off,
            "username" => $this->username,
            "token" => $this->token,
            // "customer" => CustomerResource::collection($this->customer),
            "customer" => $this->customer,
        ];
    }
}
