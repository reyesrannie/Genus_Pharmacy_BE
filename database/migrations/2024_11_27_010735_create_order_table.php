<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create("order", function (Blueprint $table) {
            $table->increments("id");
            $table->unsignedInteger("transaction_id")->index();
            $table
                ->foreign("transaction_id")
                ->references("id")
                ->on("transaction");
            $table->bigInteger("requestor_id");
            $table->bigInteger("order_no");
            $table->string("material_id");
            $table->string("material_code");
            $table->string("material_name");
            $table->string("category_id");
            $table->string("category_name");
            $table->string("uom_id");
            $table->string("uom_code");
            $table->string("uom_description");
            $table->string("account_title_id");
            $table->string("account_title_code");
            $table->string("account_title_name");
            $table->string("asset_tag")->nullable();
            $table->string("asset_name")->nullable();
            $table->bigInteger("quantity");
            $table->bigInteger("quantity_serve")->nullable();
            $table->string("remarks")->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists("order");
    }
};
