<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateComprehensiveWalletSystem extends Migration
{
    /**
     * Run the migrations.
     * 
     * Migration tổng hợp cho hệ thống ví sinh viên
     * Gộp chung các migration: student_wallets, wallet_transactions, indexes
     * Đơn giản hóa cấu trúc ví với balance duy nhất
     *
     * @return void
     */
    public function up()
    {
        // 1. Tạo bảng student_wallets (ví sinh viên) - Phiên bản đơn giản
        Schema::create('student_wallets', function (Blueprint $table) {
            $table->id();
            $table->string('user_code', 20)->unique()->comment('Mã sinh viên');
            $table->string('user_login', 50)->unique()->comment('Tài khoản đăng nhập');
            $table->decimal('balance', 15, 2)->default(0)->comment('Số dư hiện tại');
            $table->boolean('is_locked')->default(false)->comment('Trạng thái khóa ví');
            $table->text('lock_reason')->nullable()->comment('Lý do khóa ví');
            $table->string('locked_by', 50)->nullable()->comment('Người khóa ví');
            $table->timestamp('locked_at')->nullable()->comment('Thời gian khóa');
            $table->timestamps();

            // Indexes for performance
            $table->index('user_code');
            $table->index('user_login');
            $table->index('is_locked');
            $table->index('created_at');
            $table->index(['is_locked', 'created_at']);
        });

        // 2. Tạo bảng wallet_transactions (giao dịch ví)
        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('user_code', 20)->comment('Mã sinh viên');
            $table->string('user_login', 50)->comment('Tài khoản đăng nhập');
            $table->string('wallet_type', 20)->default('main')->comment('Loại ví: main, promotion, etc');
            $table->string('transaction_type', 20)->comment('Loại giao dịch: deposit, withdraw, payment, refund, transfer');
            $table->decimal('amount', 15, 2)->comment('Số tiền giao dịch');
            $table->decimal('balance_before', 15, 2)->comment('Số dư trước giao dịch');
            $table->decimal('balance_after', 15, 2)->comment('Số dư sau giao dịch');
            $table->string('reference_type', 50)->nullable()->comment('Loại tham chiếu: debt_payment, manual_deposit, etc');
            $table->unsignedBigInteger('reference_id')->nullable()->comment('ID tham chiếu');
            $table->text('description')->nullable()->comment('Mô tả giao dịch');
            $table->string('processed_by', 50)->comment('Người xử lý');
            $table->timestamp('processed_at')->useCurrent()->comment('Thời gian xử lý');
            $table->timestamps();

            // Indexes for performance
            $table->index('user_code');
            $table->index('user_login');
            $table->index('wallet_type');
            $table->index('transaction_type');
            $table->index('reference_type');
            $table->index('reference_id');
            $table->index('processed_at');
            $table->index('created_at');
            $table->index(['user_code', 'created_at']);
            $table->index(['wallet_type', 'transaction_type']);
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
        Schema::dropIfExists('wallet_transactions');
        Schema::dropIfExists('student_wallets');
    }
}
