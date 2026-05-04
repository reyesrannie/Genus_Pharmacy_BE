<?php

namespace App\Http\Resources;

use App\Http\Resources\OrderResource;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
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
            "order_no" => $this->order_no,
            "batch_no" => $this->batch_no,
            "date_posted" => $this->date_posted,
            "date_orderd" => $this->date_ordered,
            "date_needed" => $this->date_needed,
            "rush" => $this->rush,
            "reason" => $this->reason,

            "customer" => [
                "id" => $this->customer_charging_id,
                "code" => $this->customer_charging_code,
                "name" => $this->customer_charging_name,
            ],

            "charging" => [
                "id" => $this->charging_id,
                "code" => $this->charging_code,
                "name" => $this->charging_name,
            ],

            "company" => [
                "id" => $this->charge_company_id,
                "code" => $this->charge_company_code,
                "name" => $this->charge_company_name,
            ],

            "business_unit" => [
                "id" => $this->charge_business_unit_id,
                "code" => $this->charge_business_unit_code,
                "name" => $this->charge_business_unit_name,
            ],

            "department" => [
                "id" => $this->charge_department_id,
                "code" => $this->charge_department_code,
                "name" => $this->charge_department_name,
            ],

            "department_unit" => [
                "id" => $this->charge_department_unit_id,
                "code" => $this->charge_department_unit_code,
                "name" => $this->charge_department_unit_name,
            ],

            "sub_unit" => [
                "id" => $this->charge_sub_unit_id,
                "code" => $this->charge_sub_unit_code,
                "name" => $this->charge_sub_unit_name,
            ],

            "location" => [
                "id" => $this->charge_location_id,
                "code" => $this->charge_location_code,
                "name" => $this->charge_location_name,
            ],
            "type" => [
                "id" => $this->type_id,
                "name" => $this->type_name,
            ],
            "requestor" => [
                "id" => $this->requestor_id,
                "name" => $this->requestor_name,
            ],
            "updated_by" => $this->updated_by,
            "status" => $this->status,
            "updated_at" => $this->updated_at,
            "deleted_at" => $this->deleted_at,

            "order" => OrderResource::collection($this->orders),
        ];
    }
}
