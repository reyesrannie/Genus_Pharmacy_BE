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
        Schema::create("tag_customer", function (Blueprint $table) {
            $table->increments("id");
            $table->string("user_id");
            $table->string("charging_id");
            $table->string("charging_code");
            $table->string("charging_name");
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
        Schema::dropIfExists("tag_customer");
    }
};
