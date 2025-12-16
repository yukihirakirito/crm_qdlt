<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWalletActivityLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wallet_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->string('user_code', 50)->index();
            $table->string('user_login', 50)->nullable();
            $table->enum('activity_type', ['deposit', 'withdraw', 'refund', 'payment', 'transfer', 'adjustment'])->index();
            $table->decimal('amount', 15, 2);
            $table->decimal('balance_before', 15, 2);
            $table->decimal('balance_after', 15, 2);
            $table->string('reference_type', 100)->nullable(); // debt_payment, debt_refund, manual_adjustment, etc.
            $table->unsignedBigInteger('reference_id')->nullable(); // ID của bản ghi liên quan
            $table->string('description', 500);
            $table->string('processed_by', 50)->nullable();
            $table->json('metadata')->nullable(); // Thông tin bổ sung
            $table->timestamps();

            // Indexes
            $table->index(['user_code', 'created_at']);
            $table->index(['activity_type', 'created_at']);
            $table->index(['reference_type', 'reference_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('wallet_activity_logs');
    }
}
