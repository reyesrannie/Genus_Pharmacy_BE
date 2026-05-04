<?php

namespace App\Models;

use App\Filters\OrderTypeFilters;
use Essa\APIToolKit\Filters\Filterable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderType extends Model
{
    use Filterable, HasFactory, SoftDeletes;

    protected string $default_filters = OrderTypeFilters::class;

    protected $table = "order_type";

    protected $fillable = ["name"];
}
