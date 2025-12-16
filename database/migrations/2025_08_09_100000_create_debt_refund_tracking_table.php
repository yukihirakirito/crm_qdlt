<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDebtRefundTrackingTable extends Migration
{
    /**
     * Run the migrations.
     * 
     * Tạo bảng theo dõi chi tiết quá trình hoàn tiền công nợ
     * Bảng này sẽ ghi lại từng bước trong quá trình hoàn tiền để có thể theo dõi và audit
     *
     * @return void
     */
    public function up()
    {
        Schema::create('debt_refund_tracking', function (Blueprint $table) {
            $table->id();
            
            // Liên kết với bảng debt_refunds
            $table->unsignedBigInteger('refund_id')->comment('ID của bản ghi hoàn tiền');
            $table->unsignedBigInteger('debt_id')->comment('ID công nợ');
            $table->string('user_code', 20)->comment('Mã sinh viên');
            $table->string('user_login', 50)->nullable()->comment('Tài khoản đăng nhập');
            
            // Thông tin tracking
            $table->string('tracking_step', 50)->comment('Bước trong quá trình hoàn tiền');
            $table->enum('step_status', ['pending', 'processing', 'completed', 'failed'])->default('pending')->comment('Trạng thái của bước');
            $table->text('step_description')->comment('Mô tả chi tiết bước này');
            $table->json('step_data')->nullable()->comment('Dữ liệu chi tiết của bước (JSON)');
            
            // Thông tin xử lý
            $table->string('processed_by', 50)->comment('Người xử lý bước này');
            $table->timestamp('started_at')->nullable()->comment('Thời gian bắt đầu bước');
            $table->timestamp('completed_at')->nullable()->comment('Thời gian hoàn thành bước');
            $table->integer('duration_seconds')->nullable()->comment('Thời gian xử lý (giây)');
            
            // Thông tin lỗi (nếu có)
            $table->text('error_message')->nullable()->comment('Thông báo lỗi');
            $table->text('error_details')->nullable()->comment('Chi tiết lỗi');
            $table->integer('retry_count')->default(0)->comment('Số lần thử lại');
            $table->timestamp('last_retry_at')->nullable()->comment('Lần thử lại cuối');
            
            // Metadata
            $table->text('notes')->nullable()->comment('Ghi chú thêm');
            $table->json('metadata')->nullable()->comment('Metadata bổ sung');
            
            $table->timestamps();
            
            // Indexes for performance
            $table->index(['refund_id']);
            $table->index(['debt_id']);
            $table->index(['user_code']);
            $table->index(['tracking_step']);
            $table->index(['step_status']);
            $table->index(['processed_by']);
            $table->index(['started_at']);
            $table->index(['completed_at']);
            $table->index(['refund_id', 'tracking_step']);
            $table->index(['step_status', 'created_at']);
            $table->index(['retry_count']);
            
            // Foreign key constraints
            $table->foreign('refund_id')->references('id')->on('debt_refunds')->onDelete('cascade');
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
        Schema::dropIfExists('debt_refund_tracking');
    }
}
