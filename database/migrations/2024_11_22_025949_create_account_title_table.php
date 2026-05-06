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
        Schema::create("account_title", function (Blueprint $table) {
            $table->increments("id");
            $table->string("sync_id")->unique();
            $table->string("code")->unique();
            $table->string("name");
            $table->string("account_type_name");
            $table->string("account_group_name");
            $table->string("account_sub_group_name");
            $table->string("financial_statement_name");
            $table->string("normal_balance_name");
            $table->string("allocation_name")->nullable();
            $table->string("account_unit_name");
            $table->string("charge")->nullable();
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
        Schema::dropIfExists("account_title");
    }
};
