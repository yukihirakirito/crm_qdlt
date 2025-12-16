<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMissingStudentFieldsToUserTable extends Migration
{
    /**
     * Run the migrations.
     * 
     * Thêm các trường thông tin sinh viên còn thiếu vào bảng user
     *
     * @return void
     */
    public function up()
    {
        Schema::table('user', function (Blueprint $table) {
            // Thông tin cá nhân bổ sung
            $table->string('birth_place', 255)->nullable()->comment('Nơi sinh');
            $table->string('religion', 100)->nullable()->comment('Tôn giáo');

            // Thông tin tuyển sinh và đào tạo
            $table->string('admission_time', 255)->nullable()->comment('Thời gian tuyển sinh');
            $table->string('education_level', 255)->nullable()->comment('Trình độ văn hóa');
            $table->string('admission_method', 255)->nullable()->comment('Hình thức tuyển sinh');
            $table->string('training_type', 255)->nullable()->comment('Loại hình đào tạo');
            $table->string('training_method', 255)->nullable()->comment('Hình thức đào tạo');
            $table->string('admission_target', 255)->nullable()->comment('Đối tượng tuyển sinh');
            $table->string('major', 255)->nullable()->comment('Ngành nghề đào tạo');
            $table->string('course', 255)->nullable()->comment('Khóa học');

            // Thêm index cho một số trường quan trọng
            $table->index('birth_place');
            $table->index('major');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('user', function (Blueprint $table) {
            // Xóa index trước
            $table->dropIndex(['birth_place']);
            $table->dropIndex(['major']);

            // Xóa các cột
            $table->dropColumn([
                'birth_place',
                'religion',
                'admission_time',
                'education_level',
                'admission_method',
                'training_type',
                'training_method',
                'admission_target',
                'major',
                'course'
            ]);
        });
    }
}
