<?php

namespace App\Models;

use App\Filters\MaterialFilters;
use Essa\APIToolKit\Filters\Filterable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Material extends Model
{
    use Filterable, HasFactory, SoftDeletes;

    protected string $default_filters = MaterialFilters::class;

    protected $table = "material";

    protected $fillable = [
        "code",
        "name",
        "uom_id",
        "category_id",
        "warehouse_id",
    ];
    public function category()
    {
        return $this->belongsTo(Category::class)
            ->select("id", "name", "deleted_at")
            ->withTrashed();
    }

    public function uom()
    {
        return $this->belongsTo(Uom::class)
            ->select("id", "code", "description", "deleted_at")
            ->withTrashed();
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class)
            ->select("id", "code", "name", "deleted_at")
            ->withTrashed();
    }
    public function account_title_sync()
    {
        return $this->belongsToMany(
            MaterialAccountTitle::class,
            "material_account_title",
            "material_id",
            "account_title_id",
            "id",
            "id"
        );
    }

    public function account_title()
    {
        return $this->hasMany(MaterialAccountTitle::class, "material_id", "id");
    }
}
