<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTaxiCallResponsesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('taxi_call_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('taxi_call_id')->constrained('taxi_calls')->onDelete('cascade');
            $table->foreignId('delivery_man_id')->constrained('delivery_men')->onDelete('cascade');
            $table->enum('status', ['accepted', 'rejected'])->default('rejected');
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
        Schema::dropIfExists('taxi_call_responses');
    }
}
