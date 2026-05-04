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
        Schema::create("transaction", function (Blueprint $table) {
            $table->increments("id");
            $table->bigInteger("order_no");
            $table->date("date_ordered");
            $table->date("date_needed");
            $table->date("date_served")->nullable();
            $table->date("date_posted")->nullable();
            $table->string("batch_no");
            $table->string("customer_charging_id");
            $table->string("customer_charging_code");
            $table->string("customer_charging_name");
            $table->string("charging_id");
            $table->string("charging_code");
            $table->string("charging_name");
            $table->string("charge_company_id");
            $table->string("charge_company_code");
            $table->string("charge_company_name");
            $table->string("charge_business_unit_id");
            $table->string("charge_business_unit_code");
            $table->string("charge_business_unit_name");
            $table->string("charge_department_id");
            $table->string("charge_department_code");
            $table->string("charge_department_name");
            $table->string("charge_department_unit_id");
            $table->string("charge_department_unit_code");
            $table->string("charge_department_unit_name");
            $table->string("charge_sub_unit_id");
            $table->string("charge_sub_unit_code");
            $table->string("charge_sub_unit_name");
            $table->string("charge_location_id");
            $table->string("charge_location_code");
            $table->string("charge_location_name");
            $table->string("type_id");
            $table->string("type_name");
            $table->unsignedInteger("requestor_id")->index();
            $table
                ->foreign("requestor_id")
                ->references("id")
                ->on("user");
            $table->string("requestor_name");

            $table->string("status")->nullable();
            $table->string("rush")->nullable();
            $table->string("updated_by")->nullable();
            $table->string("reason")->nullable();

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
        Schema::dropIfExists("transaction");
    }
};
