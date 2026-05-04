<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TagCustomer extends Model
{
    use HasFactory;

    protected $table = "tag_customer";

    protected $fillable = [
        "user_id",
        "charging_id",
        "charging_code",
        "charging_name",
    ];
}
