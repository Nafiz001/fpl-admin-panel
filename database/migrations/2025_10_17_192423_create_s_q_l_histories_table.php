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
        Schema::create('sql_histories', function (Blueprint $table) {
            $table->id();
            $table->text('sql_command');
            $table->string('operation_type', 50); // DDL, DML, SELECT, etc.
            $table->enum('status', ['success', 'error'])->default('success');
            $table->text('result_message')->nullable();
            $table->integer('affected_rows')->nullable();
            $table->decimal('execution_time', 8, 4)->nullable(); // seconds
            $table->json('query_result')->nullable(); // store result data for SELECT queries
            $table->string('user_ip', 45)->nullable();
            $table->timestamps();

            // Indexes for better performance
            $table->index('operation_type');
            $table->index('status');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sql_histories');
    }
};
