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
        Schema::create("user", function (Blueprint $table) {
            $table->increments("id");
            $table->string("account_code")->unique();
            $table->string("account_name");
            $table->string("mobile_no");

            $table->string("username")->unique();
            $table->string("password");

            $table->integer("charging_id");
            $table->string("charging_code");
            $table->string("charging_name");

            $table->integer("company_id");
            $table->string("company_code");
            $table->string("company_name");

            $table->integer("business_unit_id");
            $table->string("business_unit_code");
            $table->string("business_unit_name");

            $table->integer("department_id");
            $table->string("department_code");
            $table->string("department_name");

            $table->integer("department_unit_id");
            $table->string("department_unit_code");
            $table->string("department_unit_name");

            $table->integer("sub_unit_id");
            $table->string("sub_unit_code");
            $table->string("sub_unit_name");

            $table->integer("location_id");
            $table->string("location_code");
            $table->string("location_name");
            $table->string("order_type_id");
            $table->string("order_type_name");
            $table->string("location_name");

            $table->unsignedInteger("role_id")->index();
            $table
                ->foreign("role_id")
                ->references("id")
                ->on("role");

            $table->rememberToken();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists("user");
    }
};
