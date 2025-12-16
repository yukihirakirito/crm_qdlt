<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexesToStudentEvaluationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('student_evaluations', function (Blueprint $table) {
            // Add indexes for better performance
            $table->index(['evaluation_date'], 'idx_student_evaluations_evaluation_date');
            $table->index(['overall_rating'], 'idx_student_evaluations_overall_rating');
            $table->index(['evaluation_period'], 'idx_student_evaluations_evaluation_period');
            $table->index(['is_published'], 'idx_student_evaluations_is_published');
            $table->index(['is_final'], 'idx_student_evaluations_is_final');
            $table->index(['overall_score'], 'idx_student_evaluations_overall_score');
            $table->index(['created_at'], 'idx_student_evaluations_created_at');
            $table->index(['updated_at'], 'idx_student_evaluations_updated_at');

            // Composite indexes for common filter combinations
            $table->index(['teacher_login', 'evaluation_date'], 'idx_student_evaluations_teacher_date');
            $table->index(['subject_code', 'evaluation_date'], 'idx_student_evaluations_subject_date');
            $table->index(['is_published', 'is_final'], 'idx_student_evaluations_status');
            $table->index(['overall_rating', 'overall_score'], 'idx_student_evaluations_rating_score');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('student_evaluations', function (Blueprint $table) {
            // Drop indexes
            $table->dropIndex('idx_student_evaluations_evaluation_date');
            $table->dropIndex('idx_student_evaluations_overall_rating');
            $table->dropIndex('idx_student_evaluations_evaluation_period');
            $table->dropIndex('idx_student_evaluations_is_published');
            $table->dropIndex('idx_student_evaluations_is_final');
            $table->dropIndex('idx_student_evaluations_overall_score');
            $table->dropIndex('idx_student_evaluations_created_at');
            $table->dropIndex('idx_student_evaluations_updated_at');
            $table->dropIndex('idx_student_evaluations_teacher_date');
            $table->dropIndex('idx_student_evaluations_subject_date');
            $table->dropIndex('idx_student_evaluations_status');
            $table->dropIndex('idx_student_evaluations_rating_score');
        });
    }
}
