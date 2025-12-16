<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateActivityLogsSystem extends Migration
{
    /**
     * Run the migrations.
     * 
     * Migration tổng hợp cho hệ thống log hoạt động
     * Gộp chung: debt_activity_logs, wallet_activity_logs
     *
     * @return void
     */
    public function up()
    {
        // 1. Tạo bảng debt_activity_logs (log hoạt động công nợ)
        Schema::create('debt_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('debt_id')->comment('ID công nợ');
            $table->string('user_code', 20)->comment('Mã sinh viên');
            $table->string('action', 50)->comment('Hành động: create, update, cancel, payment, restore');
            $table->string('actor', 50)->comment('Người thực hiện');
            $table->string('actor_type', 20)->default('admin')->comment('Loại người thực hiện: admin, system, student');
            $table->json('old_data')->nullable()->comment('Dữ liệu cũ (JSON)');
            $table->json('new_data')->nullable()->comment('Dữ liệu mới (JSON)');
            $table->json('changes')->nullable()->comment('Các thay đổi cụ thể (JSON)');
            $table->text('description')->nullable()->comment('Mô tả chi tiết');
            $table->string('ip_address', 45)->nullable()->comment('Địa chỉ IP');
            $table->string('user_agent')->nullable()->comment('User Agent');
            $table->timestamp('created_at')->useCurrent();

            // Indexes
            $table->index('debt_id');
            $table->index('user_code');
            $table->index('action');
            $table->index('actor');
            $table->index('actor_type');
            $table->index('created_at');
            $table->index(['debt_id', 'action']);
            $table->index(['user_code', 'created_at']);
            $table->index(['action', 'created_at']);

            // Foreign key constraints
            $table->foreign('debt_id')->references('id')->on('student_debts')->onDelete('cascade');
        });

        // 2. Tạo bảng wallet_activity_logs (log hoạt động ví)
        Schema::create('wallet_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('wallet_id')->nullable()->comment('ID ví (nếu có)');
            $table->string('user_code', 20)->comment('Mã sinh viên');
            $table->string('action', 50)->comment('Hành động: create, lock, unlock, update_balance, change_info');
            $table->string('actor', 50)->comment('Người thực hiện');
            $table->string('actor_type', 20)->default('admin')->comment('Loại người thực hiện: admin, system, student');
            $table->json('old_data')->nullable()->comment('Dữ liệu cũ (JSON)');
            $table->json('new_data')->nullable()->comment('Dữ liệu mới (JSON)');
            $table->json('changes')->nullable()->comment('Các thay đổi cụ thể (JSON)');
            $table->text('description')->nullable()->comment('Mô tả chi tiết');
            $table->string('transaction_reference')->nullable()->comment('Tham chiếu giao dịch');
            $table->string('ip_address', 45)->nullable()->comment('Địa chỉ IP');
            $table->string('user_agent')->nullable()->comment('User Agent');
            $table->timestamp('created_at')->useCurrent();

            // Indexes
            $table->index('wallet_id');
            $table->index('user_code');
            $table->index('action');
            $table->index('actor');
            $table->index('actor_type');
            $table->index('created_at');
            $table->index('transaction_reference');
            $table->index(['user_code', 'action']);
            $table->index(['user_code', 'created_at']);
            $table->index(['action', 'created_at']);

            // Foreign key constraints (optional - nếu có bảng student_wallets)
            // $table->foreign('wallet_id')->references('id')->on('student_wallets')->onDelete('set null');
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
        Schema::dropIfExists('debt_activity_logs');
    }
}
