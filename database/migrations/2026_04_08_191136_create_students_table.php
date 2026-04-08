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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->string("lastName");
            $table->string("email");
            $table->date("Date-Of-Birth");
            $table->enum("gender",["male","Female"])->default("male");
            $table->string("image");
            $table->foreignId("user_id")->constrained("users");
            $table->foreignId("class_id")->constrained('classes');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
