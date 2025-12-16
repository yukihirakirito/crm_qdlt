<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePolicyObjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('policy_objects', function (Blueprint $table) {
            $table->id();
            
            // Thông tin sinh viên
            $table->string('student_code', 50)->comment('Mã sinh viên');
            $table->string('student_name', 255)->comment('Họ và tên sinh viên');
            $table->string('student_class', 100)->nullable()->comment('Lớp');
            $table->string('student_major', 255)->nullable()->comment('Ngành học');
            
            // Thông tin đối tượng chính sách
            $table->string('policy_type', 100)->comment('Loại chính sách');
            $table->text('policy_description')->nullable()->comment('Mô tả chi tiết chính sách');
            $table->decimal('support_percentage', 5, 2)->nullable()->comment('Tỷ lệ hỗ trợ (%)');
            $table->decimal('support_amount', 15, 2)->nullable()->comment('Số tiền hỗ trợ');
            $table->string('support_frequency', 50)->nullable()->comment('Tần suất hỗ trợ (tháng/học kỳ/năm)');
            
            // Thông tin điều kiện
            $table->text('eligibility_criteria')->nullable()->comment('Điều kiện đủ tiêu chuẩn');
            $table->decimal('min_gpa', 3, 2)->nullable()->comment('Điểm GPA tối thiểu');
            $table->string('family_situation', 255)->nullable()->comment('Hoàn cảnh gia đình');
            $table->decimal('family_income', 15, 2)->nullable()->comment('Thu nhập gia đình');
            
            // Thông tin chứng từ
            $table->string('document_number', 100)->nullable()->comment('Số giấy tờ chứng minh');
            $table->date('document_date')->nullable()->comment('Ngày cấp giấy tờ');
            $table->string('document_place', 255)->nullable()->comment('Nơi cấp giấy tờ');
            $table->date('valid_from')->nullable()->comment('Có hiệu lực từ ngày');
            $table->date('valid_to')->nullable()->comment('Có hiệu lực đến ngày');
            
            // Thông tin học kỳ áp dụng
            $table->string('term_code', 50)->comment('Mã học kỳ');
            $table->string('academic_year', 20)->comment('Năm học');
            
            // Trạng thái
            $table->tinyInteger('status')->default(1)->comment('Trạng thái: 0=Không hoạt động, 1=Hoạt động, 2=Tạm dừng, 3=Hết hạn');
            $table->text('note')->nullable()->comment('Ghi chú');
            
            // Audit fields
            $table->string('created_by', 255)->nullable()->comment('Người tạo');
            $table->string('approved_by', 255)->nullable()->comment('Người duyệt');
            $table->timestamp('approved_at')->nullable()->comment('Thời gian duyệt');
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('student_code');
            $table->index('policy_type');
            $table->index('term_code');
            $table->index('academic_year');
            $table->index('status');
            $table->index(['student_code', 'term_code']);
            $table->index(['policy_type', 'status']);
            $table->index(['term_code', 'academic_year']);
            $table->index('family_income');
            $table->index('min_gpa');
            
            // Unique constraint để tránh trùng lặp (bao gồm academic_year)
            $table->unique(['student_code', 'policy_type', 'term_code', 'academic_year'], 'unique_student_policy_term_year');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('policy_objects');
    }
}
