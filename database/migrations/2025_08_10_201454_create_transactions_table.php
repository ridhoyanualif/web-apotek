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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id('id', false, true)->primary();
            $table->string('invoice', 255)->nullable()->unique();
            $table->unsignedBigInteger('user_id', false, true);
            $table->unsignedBigInteger('fid_member', false, true)->nullable();
            $table->integer('point')->default(0);
            $table->integer('point_after')->default(0);
            $table->string('cut', 255)->nullable();
            $table->string('total_price_after', 255)->nullable();
            $table->string('total_price', 255);
            $table->string('cash', 255);
            $table->string('change', 255);
            $table->timestamp('transaction_date')->useCurrent();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('fid_member')->references('id')->on('members')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
