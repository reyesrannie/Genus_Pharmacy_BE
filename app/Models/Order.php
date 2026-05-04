<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = "order";

    protected $fillable = [
        "transaction_id",
        "requestor_id",
        "order_no",
        "material_id",
        "material_code",
        "material_name",
        "category_id",
        "category_name",
        "uom_id",
        "uom_code",
        "uom_description",
        "quantity",
        "quantity_from",
        "remarks",
        "deleted_at",
    ];
}
