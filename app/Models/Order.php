<?php

namespace App\Models;

use App\Models\AccountTitle;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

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

        "account_title_id",
        "account_title_code",
        "account_title_name",
        "quantity",
        "quantity_from",
        "remarks",
        "deleted_at",
    ];
    public function account_title()
    {
        return $this->belongsToMany(
            AccountTitle::class,
            "material_account_title",
            "material_id",
            "account_title_id",
            "material_id",
            "id"
        );
    }
}
