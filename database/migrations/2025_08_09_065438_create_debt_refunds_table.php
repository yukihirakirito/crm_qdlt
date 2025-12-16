<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDebtRefundsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('debt_refunds', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('debt_id');
            $table->string('user_code', 20);
            $table->string('user_login', 50)->nullable();
            $table->decimal('refund_amount', 15, 2);
            $table->decimal('original_paid_amount', 15, 2);
            $table->string('refund_reason', 500);
            $table->enum('refund_status', ['pending', 'completed', 'failed'])->default('pending');
            $table->string('refund_method', 50)->default('wallet');
            $table->string('transaction_reference', 100)->nullable();
            $table->unsignedBigInteger('wallet_transaction_id')->nullable();
            $table->string('processed_by', 50);
            $table->timestamp('processed_at');
            $table->text('notes')->nullable();
            $table->string('error_message', 1000)->nullable();
            $table->integer('retry_count')->default(0);
            $table->timestamp('last_retry_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->string('admin_note', 500)->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['debt_id']);
            $table->index(['user_code']);
            $table->index(['refund_status']);
            $table->index(['processed_at']);
            $table->index(['refund_status', 'created_at']);
            $table->index(['retry_count']);

            $table->foreign('debt_id')->references('id')->on('student_debts')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('debt_refunds');
    }
}
