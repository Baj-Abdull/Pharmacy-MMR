<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table){
            $table->id();
            $table->string('first_name', length: 50);
            $table->string('last_name', length: 50);
            $table->string('email')->unique();
            $table->integer('phone')->unique();
            $table->float('salary');
            $table->foreignid('manager_id')->constrained();
            $table->foreignid('site_id')->constrained();
            $table->timestamp('created at:');
            $table->softDeletes('deleted at:');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');

    }
};
