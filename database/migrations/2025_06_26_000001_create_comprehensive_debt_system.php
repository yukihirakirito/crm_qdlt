<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateComprehensiveDebtSystem extends Migration
{
    /**
     * Run the migrations.
     * 
     * Migration tổng hợp cho hệ thống công nợ sinh viên
     * Gộp chung các migration: student_debts, fee_types, debt_payments, activity_logs
     * Loại bỏ hoàn toàn fee_details table
     *
     * @return void
     */
    public function up()
    {
        // 1. Tạo bảng fee_types (loại phí)
        Schema::create('fee_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique()->comment('Mã loại phí');
            $table->string('name', 100)->comment('Tên loại phí');
            $table->text('description')->nullable()->comment('Mô tả');
            $table->boolean('is_active')->default(true)->comment('Trạng thái hoạt động');
            $table->integer('display_order')->default(0)->comment('Thứ tự hiển thị');
            $table->timestamps();

            // Indexes
            $table->index('code');
            $table->index('is_active');
            $table->index('display_order');
        });

        // Thêm dữ liệu mẫu cho fee_types
        DB::table('fee_types')->insert([
            ['code' => 'HP', 'name' => 'Học phí', 'description' => 'Phí học tập chính', 'is_active' => true, 'display_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'KTXA', 'name' => 'Phí ký túc xá', 'description' => 'Phí lưu trú tại ký túc xá', 'is_active' => true, 'display_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'BHYT', 'name' => 'Phí bảo hiểm', 'description' => 'Phí bảo hiểm y tế', 'is_active' => true, 'display_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'HL', 'name' => 'Phí học lại', 'description' => 'Phí học lại môn học', 'is_active' => true, 'display_order' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'TL', 'name' => 'Phí thi lại', 'description' => 'Phí thi lại môn học', 'is_active' => true, 'display_order' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'KHAC', 'name' => 'Phí khác', 'description' => 'Các loại phí khác', 'is_active' => true, 'display_order' => 99, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 2. Tạo bảng student_debts (công nợ sinh viên) - Phiên bản hoàn chỉnh
        Schema::create('student_debts', function (Blueprint $table) {
            $table->id();
            
            // Thông tin sinh viên
            $table->string('user_code', 20)->comment('Mã sinh viên');
            $table->string('user_login', 50)->comment('Tài khoản đăng nhập');
            
            // Thông tin kỳ học
            $table->unsignedBigInteger('term_id')->comment('ID kỳ học');
            $table->string('term_name', 100)->comment('Tên kỳ học');
            
            // Thông tin phí
            $table->unsignedBigInteger('fee_type_id')->comment('ID loại phí');
            $table->unsignedBigInteger('fee_id')->nullable()->comment('ID phí chính (nếu có)');
            $table->integer('ki_thu')->default(1)->comment('Kỳ thứ');
            $table->tinyInteger('type_fee')->nullable()->comment('Loại phí chi tiết: 1=Học kỳ, 2=Sách, 3-4=Tiếng anh, 5=Bổ sung');
            
            // Thông tin tiền
            $table->decimal('original_amount', 15, 2)->comment('Số tiền gốc (trước discount)');
            $table->decimal('discount_amount', 15, 2)->default(0)->comment('Số tiền được giảm');
            $table->decimal('discount_percentage', 5, 2)->default(0)->comment('Phần trăm giảm giá (0-100)');
            $table->string('discount_reason')->nullable()->comment('Lý do giảm giá');
            $table->decimal('amount', 15, 2)->comment('Số tiền thực tế phải trả (sau discount)');
            $table->decimal('paid_amount', 15, 2)->default(0)->comment('Số tiền đã thanh toán');
            
            // Metadata
            $table->integer('version')->default(1)->comment('Phiên bản');
            $table->tinyInteger('status')->default(0)->comment('Trạng thái: 0=Chưa thanh toán, 1=Đã thanh toán, 2=Đã hủy');
            $table->text('description')->nullable()->comment('Mô tả');
            
            // Audit fields
            $table->string('created_by', 50)->comment('Người tạo');
            $table->string('canceled_by', 50)->nullable()->comment('Người hủy');
            $table->timestamp('canceled_at')->nullable()->comment('Thời gian hủy');
            $table->timestamps();

            // Indexes for performance
            $table->index('user_code');
            $table->index('user_login');
            $table->index('term_id');
            $table->index('fee_type_id');
            $table->index('fee_id');
            $table->index('type_fee');
            $table->index('ki_thu');
            $table->index('status');
            $table->index('created_at');
            $table->index(['user_code', 'term_id']);
            $table->index(['user_code', 'status']);
            $table->index(['term_id', 'fee_type_id']);
            $table->index(['status', 'created_at']);

            // Foreign key constraints
            $table->foreign('fee_type_id')->references('id')->on('fee_types')->onDelete('restrict');
        });

        // 3. Tạo bảng debt_payments (thanh toán công nợ)
        Schema::create('debt_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('debt_id')->comment('ID công nợ');
            $table->string('user_code', 20)->comment('Mã sinh viên');
            $table->decimal('amount', 15, 2)->comment('Số tiền thanh toán');
            $table->string('payment_method', 50)->default('cash')->comment('Phương thức thanh toán');
            $table->string('transaction_id')->nullable()->comment('Mã giao dịch');
            $table->string('reference_number')->nullable()->comment('Số tham chiếu');
            $table->text('notes')->nullable()->comment('Ghi chú');
            $table->string('processed_by', 50)->comment('Người xử lý');
            $table->timestamp('processed_at')->useCurrent()->comment('Thời gian xử lý');
            $table->timestamps();

            // Indexes
            $table->index('debt_id');
            $table->index('user_code');
            $table->index('transaction_id');
            $table->index('processed_at');
            $table->index(['debt_id', 'processed_at']);

            // Foreign key constraints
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
        Schema::dropIfExists('debt_payments');
        Schema::dropIfExists('student_debts');
        Schema::dropIfExists('fee_types');
    }
}
