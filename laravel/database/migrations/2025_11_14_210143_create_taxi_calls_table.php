<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTaxiCallsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('taxi_calls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('delivery_man_id')->nullable()->constrained('delivery_men')->onDelete('set null');
            $table->string('pickup_latitude');
            $table->string('pickup_longitude');
            $table->text('pickup_address');
            $table->string('destination_latitude')->nullable();
            $table->string('destination_longitude')->nullable();
            $table->text('destination_address')->nullable();
            $table->enum('status', ['requested', 'assigned', 'arriving', 'in_trip', 'completed', 'cancelled'])->default('requested');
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
        Schema::dropIfExists('taxi_calls');
    }
}
