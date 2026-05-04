<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OneRdfUser extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = "one_rdf_users";

    protected $fillable = [
        "id_prefix",
        "id_no",
        "username",
        "password",
        "first_name",
        "middle_name",
        "last_name",
        "suffix",
        "synced_at",
    ];
}
