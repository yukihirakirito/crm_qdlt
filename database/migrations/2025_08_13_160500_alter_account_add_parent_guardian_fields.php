<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('account', function (Blueprint $table) {
            // Thông tin liên hệ bổ sung cho chủ sở hữu số (bố/mẹ/giám hộ/sinh viên)
            $table->string('owner_id_number', 50)->nullable()->after('owner_name');
            $table->date('owner_id_issue_date')->nullable()->after('owner_id_number');
            $table->string('owner_id_issue_place', 255)->nullable()->after('owner_id_issue_date');
            $table->string('relationship', 100)->nullable()->comment('Mối quan hệ: Bố/Mẹ/Người giám hộ/...')->after('owner_id_issue_place');

            // Index gợi ý
            $table->index('owner_type');
            $table->index('student_login');
        });
    }

    public function down(): void
    {
        Schema::table('account', function (Blueprint $table) {
            $table->dropIndex(['owner_type']);
            $table->dropIndex(['student_login']);
            $table->dropColumn([
                'owner_id_number',
                'owner_id_issue_date',
                'owner_id_issue_place',
                'relationship',
            ]);
        });
    }
};

