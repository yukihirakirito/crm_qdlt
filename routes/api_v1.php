<?php

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\AdministrativeClassController;
use App\Http\Controllers\Admin\AssetController;
use App\Http\Controllers\Admin\AssetTypeController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\MajorController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\OtherManageController;
use App\Http\Controllers\Api\UserApiController;
use App\Http\Controllers\Admin\EducateController;
use App\Http\Controllers\Api\TermController;
use App\Http\Controllers\Api\BlockController;
use App\Http\Controllers\Admin\NewFeedbackController;
use App\Http\Controllers\Admin\FeeController;
use App\Http\Controllers\Admin\PopupController;
use App\Http\Controllers\Api\PluginController;
use App\Http\Controllers\Api\StudentHelperController;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\OtpController;
use App\Http\Controllers\Api\StudentSmsController;
use App\Http\Controllers\Teacher\AttendanceController;
use App\Http\Controllers\Admin\PromotedSemesterController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\ScanStudentController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Api\RoomController;
use App\Http\Controllers\Api\RemoveStudentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ScanningStudentController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\SmsByTemplateController;
use App\Http\Controllers\Admin\SmsRoleController;
use App\Http\Controllers\Admin\StudentWarningController;
use App\Http\Controllers\Admin\BhytController;
use App\Http\Controllers\Admin\CurriculumController;
use App\Http\Controllers\Admin\SyllabusController;
use App\Http\Controllers\Api\SubjectInfoController;
use App\Http\Controllers\Admin\EBookController;
use App\Http\Controllers\Admin\FeeSubjectController;
use App\Http\Controllers\Admin\LectureLessonController;
use App\Http\Controllers\Admin\LectureTeacherController;
use App\Http\Controllers\Admin\NewsletterStudentController;
use App\Http\Controllers\Admin\SessionTypeController;
use App\Http\Controllers\Admin\StudentStatusLogsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TermController as AdminTermController;
use App\Http\Controllers\Admin\FeeTuitionPeriodController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/


Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
Route::get('/otp-send', [OtpController::class, 'sendOtp']);
Route::get('/otp-valid', [OtpController::class, 'validOtp']);

Route::get('/student/detail/sms', [StudentSmsController::class, 'sms']);
Route::post('/student/detail/sms/active', [StudentSmsController::class, 'activePhone']);
Route::post('/student/detail/sms/deactive', [StudentSmsController::class, 'deactivePhone']);

Route::prefix('profile')->group(function () {
    Route::prefix('sms')->group(function () {
        Route::get('/getListPhoneNumber', [StudentSmsController::class, 'getListPhoneNumber']);
        Route::post('/changePhoneNumber', [StudentSmsController::class, 'changePhoneNumber']);
        Route::post('/changeStatusPhoneNumber', [StudentSmsController::class, 'changeStatusPhoneNumber']);
        Route::post('/saveNewPhoneNumber', [StudentSmsController::class, 'saveNewPhoneNumber']);
    });
});

Route::group(['middleware' => ['apiSecure', 'api', 'permission']], function () {

    Route::post('/upload-file', [PopupController::class, 'upload_file']);
    Route::get('/getListCheckPaymentDNG', [FeeController::class, 'getListCheckPaymentDNG']);
    Route::get('/exportExcelCheckPaymentDng', [FeeController::class, 'exportExcelCheckPaymentDng']);
    Route::post('/postUpdateDngVAT', [FeeController::class, 'postUpdateDngVAT']);
    Route::post('/postUpdateDngNote', [FeeController::class, 'postUpdateDngNote']);
    Route::post('/updateVATByExcel', [FeeController::class, 'updateVATByExcel']);
    Route::get('/getFullInfoDng', [FeeController::class, 'getFullInfoDng']);
    Route::get('/checkDngByDate', [FeeController::class, 'checkDngByDate']);
    Route::get('/checkPaymentDngByItemID', [FeeController::class, 'checkPaymentDngByItemID']);
    Route::get('/getListStudentStatusLogs', [StudentStatusLogsController::class, 'getListStudentStatusLogs']);
    Route::get('/getListLectureLesson', [LectureLessonController::class, 'getListLectureLesson']);
    Route::get('/getListLectureTeacher', [LectureTeacherController::class, 'getListLectureTeacher']);
    Route::get('/getListNewsletterStudent', [NewsletterStudentController::class, 'getListNewsletterStudent']);
    Route::get('/getListStatusStudent3Ben', [UserController::class, 'getListStatusStudent3Ben']);


    Route::prefix('QnA')->name('QnA.')->group(function () {
        Route::get('/getQnA', [StudentHelperController::class, 'getQnA'])->name('getQnA');
        Route::get('/getCategory', [StudentHelperController::class, 'getCategory'])->name('getCategory');
        Route::post('/createCategory', [StudentHelperController::class, 'createCategory'])->name('createCategory');
        Route::delete('/deleteCategory/{id}', [StudentHelperController::class, 'deleteCategory'])->name('deleteCategory');
        Route::put('/editCategory/{id}', [StudentHelperController::class, 'editCategory'])->name('editCategory');
        Route::post('/createQnA', [StudentHelperController::class, 'createQnA'])->name('createQnA');
        Route::delete('/deleteQnA/{id}', [StudentHelperController::class, 'deleteQnA'])->name('deleteQnA');
        Route::put('/editQnA/{id}', [StudentHelperController::class, 'editQnA'])->name('editQnA');
    });

    Route::prefix('other_manage')->name('other_manage.')->group(function () {
        Route::get('/getListArea', [OtherManageController::class, 'getListArea'])->name('getListArea');
        Route::post('/createdArea', [OtherManageController::class, 'createdArea'])->name('createdArea');
        Route::get('/getListRoom', [OtherManageController::class, 'getListRoom'])->name('getListRoom');
        Route::get('/list-room-by-type', [OtherManageController::class, 'getListRoomByType']);
        Route::post('/createdRoom', [OtherManageController::class, 'createdRoom'])->name('createdRoom');
        Route::put('/editRoom/{id}', [OtherManageController::class, 'editRoom'])->name('editRoom');
        Route::delete('/deleteRoom/{id}', [OtherManageController::class, 'deleteRoom'])->name('deleteRoom');
        Route::get('/getListTerm', [OtherManageController::class, 'getListTerm'])->name('getListTerm');
        Route::get('/checkUserPermission', [OtherManageController::class, 'checkUserPermission'])->name('checkUserPermission');
        Route::post('/createdBlock', [OtherManageController::class, 'createdBLock'])->name('createdBlock');
        Route::put('/editBlock/{id}', [OtherManageController::class, 'editBlock'])->name('editBlock');
        Route::delete('/deleteBlock/{id}', [OtherManageController::class, 'deleteBlock'])->name('deleteBlock');
        Route::prefix('slot')->name('slot.')->group(function () {
            Route::get('/list', [OtherManageController::class, 'getListSlot'])->name('list');
            Route::put('/edit/{id}', [OtherManageController::class, 'editSlot'])->name('edit');
            Route::post('/create', [OtherManageController::class, 'createSlot'])->name('create');
            Route::delete('/delete/{id}', [OtherManageController::class, 'deleteSlot'])->name('delete');
        });
        Route::prefix('khoa_nhap_hoc')->name('khoa_nhap_hoc.')->group(function () {
            Route::get('/list', [OtherManageController::class, 'getListKhoaNhapHoc'])->name('list');
            Route::post('/create', [OtherManageController::class, 'createKhoaNhapHoc'])->name('create');
            Route::post('/delete', [OtherManageController::class, 'deleteKhoaNhapHoc'])->name('delete');
        });
        Route::get('/teacher/list', [OtherManageController::class, 'getListTeacher'])->name('teacher.list');
    });

    Route::prefix('thieuNoMon')->group(function () {
        Route::get('/getInfoExportThieuNoMon', [EducateController::class, 'getInfoExportThieuNoMon'])->name('getInfo');
        // Route::get('/getExportThieuNoMon', [GradeController::class, 'getExportThieuNoMon'])->name('getExport');
        Route::get('/getListExistedFileThieuNoMon', [EducateController::class, 'getListExistedFileThieuNoMon'])->name('getList');
        Route::get('/getDownloadExistedFileThieuNoMon', [EducateController::class, 'getDownloadExistedFileThieuNoMon'])->name('getDownload');
    });


    Route::prefix('plugin')->group(function () {
        Route::post('/uploadFileToSource', [PluginController::class, 'uploadFileToSource']);
        Route::delete('/deleteFileFromSource', [PluginController::class, 'deleteFileFromSource']);
    });
    // Route::get('/test-schedule', [ActivityController::class, 'testSchedule']); // Removed for production

    Route::prefix('check-schedule')->name('check_schedule.')->group(function () {
        Route::get('/getCheckRoomByDate', [RoomController::class, 'getCheckRoomByDate'])->name('getCheckRoomByDate');
        Route::post('/postRegisterRoom', [RoomController::class, 'postRegisterRoom'])->name('postRegisterRoom');
        Route::delete('/deleteBookingRoom', [RoomController::class, 'deleteBookingRoom'])->name('deleteBookingRoom');
        Route::put('/putUpdateBookingRoom', [RoomController::class, 'putUpdateBookingRoom'])->name('putUpdateBookingRoom');
    });

    Route::prefix('scan_student')->group(function () {
        Route::get('/getListScanStudent', [ScanStudentController::class, 'getListScanStudent']);
    });

    Route::prefix('fee')->name('fee.')->group(function () {
        Route::post('/scan-fee', [FeeController::class, 'scanFee'])->name('scan_fee');
    });

    Route::prefix('remove_student')->group(function () {
        Route::get('/getListStudentRemove_30', [RemoveStudentController::class, 'getListStudentRemove_30']);
        Route::post('/createListStudentRemove_30', [RemoveStudentController::class, 'createListStudentRemove_30']);
        Route::delete('/deleteStudentRemove_30', [RemoveStudentController::class, 'deleteStudentRemove_30']);
        Route::delete('/deleteListStudentRemove_30', [RemoveStudentController::class, 'deleteListStudentRemove_30']);
        Route::get('/getListStudentRemoveAp', [RemoveStudentController::class, 'getListStudentRemoveAp']);
        Route::post('/createListStudentRemoveAp', [RemoveStudentController::class, 'createListStudentRemoveAp']);
        Route::delete('/deleteStudentRemoveAp', [RemoveStudentController::class, 'deleteStudentRemoveAp']);
        Route::delete('/deleteListStudentRemoveAp', [RemoveStudentController::class, 'deleteListStudentRemoveAp']);
    });

    Route::prefix('term')->name('term.')->group(function () {
        Route::get('/get-data-by-option', [TermController::class, 'getDatasByOption'])->name('get_data_by_option');
    });


    Route::prefix('block')->name('block.')->group(function () {
        Route::get('/get-data-by-option', [BlockController::class, 'getDatasByOption'])->name('get_data_by_option');
    });

    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/get-data-by-option', [UserApiController::class, 'getDatasByOption'])->name('get_data_by_option');
    });

    Route::prefix('subject')->name('subject.')->group(function () {
        Route::get('/get-list', [SubjectController::class, 'getListSubject'])->name('get_data_by_option');
        Route::get('/download', [SubjectController::class, 'downloadSubject']);
        // Route::get('/get-data-by-option',[UserApiController::class, 'getDatasByOption'])->name('get_data_by_option');
        // Route::get('/get-data-by-option',[UserApiController::class, 'getDatasByOption'])->name('get_data_by_option');
    });

    Route::prefix('feedback')->name('feedback.')->group(function () {
        Route::post('/update-config-day', [NewFeedbackController::class, 'updateConfigTimeFeedback'])->name('updateConfigDay');
        Route::post('/change-status', [NewFeedbackController::class, 'changeStatus'])->name('changeStatus');
        Route::post('/sync-data', [NewFeedbackController::class, 'syncData'])->name('syncData');
        Route::post('/sync-feedback', [NewFeedbackController::class, 'syncFeedback'])->name('syncFeedback');
        Route::post('/set-planer-user', [NewFeedbackController::class, 'setPlanerUser'])->name('setPlanerUser');
        Route::get('/get-list-group-by-term', [NewFeedbackController::class, 'getListGroupByTerm'])->name('group_by_term');
    });

    Route::prefix('fee_mail')->name('fee_mail.')->group(function () {
        Route::get('/get-data-by-option', [UserApiController::class, 'getDatasByOption'])->name('get_data_by_option');
    });

    Route::post('/advance_search', 'Api\SearchController@advanceSearch')->name('search');
    Route::get('/terms', 'Api\TermController@getAll')->name('terms');
    // Route::post('/mac_address/store', 'Admin\HomeController@storeMac')->name('test'); // Removed for production
    Route::get('/schedules', [ProfileController::class, 'lichHoc'])->name('schedules');
    Route::get('/attendances', [ProfileController::class, 'diemDanh'])->name('attendances');
    Route::get('/studying', [ProfileController::class, 'cacMonDangHoc'])->name('studying');
    Route::get('/transfer_result', [ProfileController::class, 'lichSuHocChuyenCoSo'])->name('transfer_result');
    Route::get('/grade_point', [ProfileController::class, 'bangDiem'])->name('grade_point');
    Route::get('/discipline', [ProfileController::class, 'kyLuatKhenThuong'])->name('discipline');
    Route::get('/sms', [ProfileController::class, 'sms'])->name('sms');
    Route::get('/history', [ProfileController::class, 'histories'])->name('history');
    Route::get('/grade_point_detail', [ProfileController::class, 'bangDiemChiTiet'])->name('grade_point_detail');
    Route::post('/change_attendance', [AttendanceController::class, 'updateAttendanceFromCadres'])->name('change_attendance');

    Route::middleware('check_ip')->post('/email/wallet/update', 'Api\UserApiController@sendEmailWhenUpdateWallet')->name('email.wallet.update');
    Route::get('/attendance-management/select-data', [AttendanceController::class, 'selectDataListAttendance']);
    Route::get('/attendance-management', [AttendanceController::class, 'listAttendance']);
    Route::get('/attendance-management/export', [AttendanceController::class, 'export']);
    Route::prefix('lich-trinh')->name('curriculum.')->group(function () {
        Route::get('/khung-chuong-trinh', [ScheduleController::class, 'CurriculumList'])->name('list');
        Route::get('/giai-doan', [ScheduleController::class, 'curriculumPeriod'])->name('periods');
        Route::get('/sinh-vien', [ScheduleController::class, 'curriculumStudent'])->name('students');
        Route::get('/khung-chuong-trinh/chi-tiet/{id}', [ScheduleController::class, 'curriculumDetail'])->name('detail');
        Route::get('/khung-chuong-trinh/chuyen-nganh/{brand_code}', [ScheduleController::class, 'listChuyenNganh']);
        Route::post('/khung-chuong-trinh/create', [ScheduleController::class, 'curriculumAdd'])->name('create');
        Route::put('/khung-chuong-trinh/edit/{id}', [ScheduleController::class, 'curriculumEdit'])->name('edit');
        Route::get('/mon-tu-chon/list', [ScheduleController::class, 'getlistSubject']);
        Route::get('/mon-tu-chon-theo-curriculum', [ScheduleController::class, 'getListSubjectInCurriculum']);
        Route::post('/mon-tu-chon/create', [ScheduleController::class, 'electiveGroupAdd']);
        Route::put('/mon-tu-chon/update/{id}', [ScheduleController::class, 'electiveGroupEdit']);
        Route::get('/danh-sach-hoc-phan-tu-chon/{curriculum}', [ScheduleController::class, 'getElectiveGroupsInCurriculum']);
        Route::post('/luu-hoc-phan-tu-chon', [ScheduleController::class, 'updateElectiveSubjects']);
        Route::get('/list-mon-tu-chon', [ScheduleController::class, 'getElectiveSubject']);
        Route::post('period', [ScheduleController::class, 'PeriodAdd']);
        Route::post('subject-period', [ScheduleController::class, 'SubjectPeriodAdd']);
        Route::delete('subject-period/delete', [ScheduleController::class, 'SubjectPeriodDelete']);
        Route::post('/hoc-phan-tu-chon/update', [ScheduleController::class, 'updateElectiveGroup']);
        Route::get('/hoc-phan-tu-chon/delete', [ScheduleController::class, 'deleteElectiveGroup']);
        Route::delete('/khung-chuong-trinh/delete/{id}', [ScheduleController::class, 'deleteCurriculum'])->name('delete');
    });

    Route::get('/department-list', [AttendanceController::class, 'departmentList']);
    Route::get('/brand/get-list', [CurriculumController::class, 'getlistBrand']);
    Route::get('/curriculums/download', [CurriculumController::class, 'downloadCurriculum']);
    Route::get('/brand-list', [AttendanceController::class, 'brandList'])->name('brand-list');
    Route::get('/list-curiculumList', [UserApiController::class, 'getCuriculumList']);
    Route::post('/submit-student-transfer', [UserApiController::class, 'submitTransferStudent']);
    Route::prefix('syllabus')->name('syllabus.')->group(function () {
        Route::get('list-subject', [SubjectController::class, 'SyllabusListSubject'])->name('list_subject');
        Route::get('get-subject-types', [SubjectController::class, 'getSubjectTypes']);
        Route::post('add-subject', [SubjectController::class, 'syllabusSubjectAdd'])->name('add_subject');
        Route::post('edit-subject', [SubjectController::class, 'syllabusSubjectEdit'])->name('edit_subject');
        Route::get('list-department', [SubjectController::class, 'SyllabusListDepartment']);
        Route::get('subjects-for-graduation', [SubjectController::class, 'getSubjectsForGraduation']);
        Route::post('import-subjects-for-graduation', [SubjectController::class, 'importSubjectsForGraduation']);
        Route::delete('subjects-for-graduation/{id}', [SubjectController::class, 'deleteSubjectsForGraduation']);
        Route::get('subject-detail/{id}', [SubjectController::class, 'syllabusSubjectDetail']);
        Route::get('plan-detail/{subject_id}/{syllabus_id}', [SubjectController::class, 'syllabusPlanDetai']);
        Route::get('class-list/{subject_id}/{term_id}', [SubjectController::class, 'syllabusClass']);
        Route::post('subject-en-edit-by-file', [SubjectController::class, 'handleSubmitImportSubjectEng']);
        Route::post('subject-credit-edit-by-file', [SubjectController::class, 'handleSubmitImportSubjectCredits']);
        Route::post('import-subjects', [SubjectController::class, 'importSubjects'])->name('import_subjects');
        Route::post('save-syllabus', [SubjectController::class, 'handleSaveSyllabus']);
        Route::post('delete-syllabus', [SubjectController::class, 'handleDeleteSyllabus']);
        Route::post('import-syllabus-plan-by-file', [SubjectController::class, 'ImportPlanByFileExcel']);
        Route::post('update-grade-group', [SubjectController::class, 'handleEditGradeGroup']);
        Route::post('update-grades', [SubjectController::class, 'handleEditGrades']);
        Route::post('update-syllabus-plan', [SubjectController::class, 'handleEditSyllabusPlan']);
        Route::get('list-syllabus', [SyllabusController::class, 'getListSyllabus'])->name('list_syllabus');
        Route::get('get-list-session-type', [SessionTypeController::class, 'getAllSessionTypes']);
        Route::post('update-session-type', [SessionTypeController::class, 'editSessionType']);
        Route::delete('delete-session-type/{id}', [SessionTypeController::class, 'deleteSessionType']);
        Route::post('create-session-type', [SessionTypeController::class, 'createSessionType']);
    });

    Route::prefix('subject-replace')->group(function () {
        route::get('list', [SubjectController::class, 'SubjectReplaceList']);
        route::post('add', [SubjectController::class, 'SubjectReplaceAdd']);
        route::delete('delete', [SubjectController::class, 'SubjectReplaceDelete']);
    });

    Route::prefix('subject-exempted')->name('subject_exempted.')->group(function () {
        route::get('list', [subjectController::class, 'getSubjectExempted']);
        route::delete('delete', [subjectController::class, 'deleteSubjectExempted']);
        route::post('import', [SubjectController::class, 'importSubjectExempted'])->name('import');
    });

    Route::prefix('training-frame')->name('training_frame.')->group(function () {
        route::get('list-student', [ScheduleController::class, 'listStudentInCurriculum']);
        route::post('update-curriculum-student-by-file', [ScheduleController::class, 'updateCurriculumStudent']);
    });

    Route::prefix('change-subject-student')->name('change_subject_student.')->group(function () {
        route::get('list-student', [SubjectController::class, 'getChangeSubjectStudent']);
        route::post('add', [SubjectController::class, 'ChangeSubjectStudentAdd'])->name('add');
        route::post('import', [SubjectController::class, 'ChangeSubjectStudentImport'])->name('import');
        route::delete('delete', [SubjectController::class, 'deleteAlternativeSubject'])->name('delete');
    });

    Route::prefix('term')->name('term.')->group(function () {
        Route::get('/get-data-by-option', [TermController::class, 'getDatasByOption'])->name('get_data_by_option');
        Route::get('/admin/term-list', [AdminTermController::class, 'termlist']);
        Route::get('/admin/term-create', [AdminTermController::class, 'create']);
        Route::put('/admin/term-update/{term}', [AdminTermController::class, 'update']);
        Route::delete('/admin/term-delete/{id}', [AdminTermController::class, 'delete']);
        Route::put('/admin/term-block/{id}', [AdminTermController::class, 'blockUpdate']);
        Route::get('/admin/term-detail/{term}', [AdminTermController::class, 'termDetail']);
    });

    Route::prefix('sms')->group(function () {
        Route::get('/getSmsCategory', [SmsByTemplateController::class, 'getSmsCategory']);
        Route::get('/getSmsFormat', [SmsByTemplateController::class, 'getSmsFormat']);
        Route::post('/getFormatList', [SmsByTemplateController::class, 'getFormatList']);
        Route::get('/getListTelco', [SmsByTemplateController::class, 'getListTelco']);
        Route::post('/getDataSmsList', [SmsByTemplateController::class, 'getDataSmsList']);
        Route::post('/getSmsListDetail', [SmsByTemplateController::class, 'getSmsListDetail']);
        Route::post('/createFormat', [SmsByTemplateController::class, 'createFormat']);
        Route::post('/importDataSms', [SmsByTemplateController::class, 'importDataSms']);
        Route::post('/setSendTime', [SmsByTemplateController::class, 'setSendTime']);
        Route::post('/sendNow', [SmsByTemplateController::class, 'sendNow']);
        Route::post('/reviewListSms', [SmsByTemplateController::class, 'reviewListSms']);
        Route::post('/acceptListSms', [SmsByTemplateController::class, 'acceptListSms']);
        Route::post('/cancelListSms', [SmsByTemplateController::class, 'cancelListSms']);
        Route::post('/fillDataStudent', [SmsByTemplateController::class, 'fillDataStudent']);
        Route::get('/getPermissionSms', [SmsByTemplateController::class, 'getPermissionSms']);
        Route::get('/getListRole', [SmsByTemplateController::class, 'getListRole']);
        Route::post('/saveFormatWarning', [SmsByTemplateController::class, 'saveFormatWarning']);
        Route::get('/sendSms', [SmsByTemplateController::class, 'sendSms']);
        Route::get('/reSendSms', [SmsByTemplateController::class, 'reSendSms']);
        Route::get('/editSmsList', [SmsByTemplateController::class, 'editSmsList']);
        Route::get('/exportExcelSms', [SmsByTemplateController::class, 'exportExcelSms']);
    });
    Route::prefix('warning')->group(function () {
        Route::get('/getDataWarning', [StudentWarningController::class, 'getDataWarning']);
        Route::get('/getTerm', [StudentWarningController::class, 'getTerm']);
        Route::get('/getBlock', [StudentWarningController::class, 'getBlock']);
        Route::get('/studentWarningUpdate', [StudentWarningController::class, 'studentWarningUpdate']);
        Route::post('/filterStudentWarning', [StudentWarningController::class, 'filterStudentWarning']);
        Route::post('/filterParentWarning', [StudentWarningController::class, 'filterParentWarning']);
        Route::post('/updateStatusSmsWarning', [StudentWarningController::class, 'updateStatusSmsWarning']);
        Route::get('/getFormatSmsWarning', [StudentWarningController::class, 'getFormatSmsWarning']);
        Route::post('/getAllStudentsWarning', [StudentWarningController::class, 'getAllStudentsWarning']);
        Route::get('/deleteStudentWaning', [StudentWarningController::class, 'deleteStudentWaning']);
    });
    Route::prefix('role')->group(function () {
        Route::get('/getRoles', [SmsRoleController::class, 'getRoles']);
        Route::post('/getUserPermissions', [SmsRoleController::class, 'getUserPermissions']);
        Route::post('/saveChangePermissions', [SmsRoleController::class, 'saveChangePermissions']);
    });


    Route::prefix('mon-kien-quyet')->group(function () {
        Route::get('/list', [SubjectController::class, 'getSubjectRequired']);
        Route::post('/duyet', [SubjectController::class, 'ConfirmSubjectRequired']);
        Route::delete('/delete', [SubjectController::class, 'deleteSubjectRequired']);
        Route::post('check-subject', [SubjectController::class, 'checkSubjectExist']);
        Route::post('create', [SubjectController::class, 'createSubjectRequired']);
    });
    Route::prefix('promoted-semester')->name('promoted_semester.')->group(function () {
        Route::get('/list-promoted-semester_student', [PromotedSemesterController::class, 'getListPromotedSemesterStudent']);
        Route::get('/get-options', [PromotedSemesterController::class, 'getOptions']);
        Route::post('/post-upload-file', [PromotedSemesterController::class, 'uploadImportData'])->name('upload_file');
        Route::get('/get-export-file', [PromotedSemesterController::class, 'exportPromotedSemesterStudentList']);
    });

    Route::prefix('bhyt-api')->group(function () {
        Route::get('/get-list-available', [BhytController::class, 'getListBhytAvailableRegistrationPeriods']);
        Route::post('/create-update', [BhytController::class, 'postCreateOrEditBhytAvailableRegistrationPeriod']);
        Route::delete('/delete', [BhytController::class, 'deleteBhytAvailableRegistrationPeriod']);
        Route::get('/get-list-order', [BhytController::class, 'getListStudentRegister']);
        Route::get('/get-detail-registration', [BhytController::class, 'getDetailStudentRegister']);
        Route::get('/export-excel-registration', [BhytController::class, 'exportExcel']);
        Route::post('/postCancelBhyt', [BhytController::class, 'postCancelBhyt']);
    });

    Route::prefix('ebook-api')->name('ebook_api.')->group(function () {
        Route::get('/get-list-ebook', [EBookController::class, 'getlistTheEBook'])->name('get_list_ebook');
        Route::post('/create-sv-ebook', [EBookController::class, 'createSVEBook'])->name('create_svebook');
        Route::post('/update-sv-ebook', [EBookController::class, 'updateSVEBook'])->name('update_svebook');
        Route::delete('/delete-sv-ebook', [EBookController::class, 'deleteSVEBook'])->name('delete_svebook');
    });
    Route::prefix('training-frame')->name('training_frame.')->group(function () {
        route::get('list-student', [ScheduleController::class, 'listStudentInCurriculum']);
        route::post('update-curriculum-student-by-file', [ScheduleController::class, 'updateCurriculumStudent']);
    });
    // Quản lý Brand
    Route::prefix('/brand')->name('brand.')->group(function () {
        Route::get('/list', [MajorController::class, 'list'])->name('list');
        Route::post('/create', [MajorController::class, 'store'])->name('store');
        Route::delete('/delete/{id}', [MajorController::class, 'delete'])->name('delete');
    });
    // Quản lý Bộ môn
    Route::prefix('/department')->name('department.')->group(function () {
        Route::get('/list', [DepartmentController::class, 'list'])->name('list');
        Route::post('/create', [DepartmentController::class, 'create'])->name('create');
        Route::put('/update/{id}', [DepartmentController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [DepartmentController::class, 'delete'])->name('delete');
        Route::put('/update-dean/{id}', [DepartmentController::class, 'updateDean'])->name('update-dean');
        Route::put('/update-associate-dean/{id}', [DepartmentController::class, 'updateAssociateDean'])->name('update-associate-dean');
    });
    Route::prefix('/administrative_class')->name('administrative_class.')->group(function () {
        Route::get('/list', [AdministrativeClassController::class, 'getListAdministrativeClass'])->name('list');
        Route::post('/create', [AdministrativeClassController::class, 'createAdministrativeClass'])->name('create');
        Route::post('/import_student', [AdministrativeClassController::class, 'importStudent'])->name('import_student');
        Route::post('/delete_student', [AdministrativeClassController::class, 'deleteStudent'])->name('delete_student');
        Route::post('/delete_class', [AdministrativeClassController::class, 'deleteAdministrativeClass'])->name('delete_class');
        Route::get('/export_grades', [AdministrativeClassController::class, 'exportGrades'])->name('export_grades');
        Route::get('/get_class_periods', [AdministrativeClassController::class, 'getClassPeriods'])->name('get_class_periods');
        Route::get('/get_all_groups', [AdministrativeClassController::class, 'getGroupByAdministrativeClass'])->name('get_all_groups');
    });

    Route::prefix('/fee_tuition_period')->name('fee_tuition_period.')->group(function () {
        Route::get('/list', [FeeTuitionPeriodController::class, 'getListFeeTuitionPeriod'])->name('list');
        Route::post('/create', [FeeTuitionPeriodController::class, 'createFeeTuitionPeriod'])->name('create');
        Route::post('/update', [FeeTuitionPeriodController::class, 'updateFeeTuitionPeriod'])->name('update');
        Route::post('/delete', [FeeTuitionPeriodController::class, 'deleteFeeTuitionPeriod'])->name('delete');
        Route::get('/detail', [FeeTuitionPeriodController::class, 'getDetailFeeTuitionPeriod'])->name('detail');
        Route::get('/scan_all_students/{id}', [FeeTuitionPeriodController::class, 'scanAllStudents'])->name('scan_all_students');
        Route::post('/delete_student', [FeeTuitionPeriodController::class, 'deleteStudentTuitionPeriod'])->name('delete_student');
        Route::post('/delete_student_subject', [FeeTuitionPeriodController::class, 'deleteStudentSubjectTuitionPeriod'])->name('delete_student_subject');
        Route::post('/cancel_student_subject', [FeeTuitionPeriodController::class, 'cancelStudentSubjectTuition'])->name('cancel_student_subject');
        Route::post('/approve', [FeeTuitionPeriodController::class, 'approveFeeTuitionPeriod'])->name('approve');
        Route::post('/cancel', [FeeTuitionPeriodController::class, 'cancelFeeTuitionPeriod'])->name('cancel');
        Route::get('/export', [FeeTuitionPeriodController::class, 'exportFeeTuitionPeriod'])->name('export');
        Route::get('/export_subject', [FeeTuitionPeriodController::class, 'exportFeeTuitionPeriodSubject'])->name('export_subject');
    });
    Route::prefix('/assets')->name('assets.')->group(function () {
        Route::get('/list', [AssetController::class, 'getListAsset'])->name('list');
        Route::get('/asset-types', [AssetController::class, 'getListAssetType'])->name('asset-types');
        Route::post('/create', [AssetController::class, 'create'])->name('create');
        Route::post('/update', [AssetController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [AssetController::class, 'destroy'])->name('delete');
        Route::get('/logs', [AssetController::class, 'getLogs'])->name('log');
        Route::post('/room-transfer', [AssetController::class, 'transferAsset'])->name('room-transfer');
        Route::get('/by-room', [AssetController::class, 'getAssetByRoom'])->name('by-room');
        Route::get('/status-list', [AssetController::class, 'getStatusList'])->name('status-list');
        Route::prefix('/asset-type')->name('asset-type.')->group(function () {
            Route::get('paginate', [AssetTypeController::class, 'paginate'])->name('paginate');
            Route::post('create', [AssetTypeController::class, 'create'])->name('create');
            Route::post('update', [AssetTypeController::class, 'update'])->name('update');
            Route::delete('delete/{id}', [AssetTypeController::class, 'delete'])->name('delete');
        });
    });
});
Route::group(['middleware' => []], function () {
    Route::prefix('subject-info')->group(function () {
        Route::get('/get-list-curriculum-period', [SubjectInfoController::class, 'getListCurriculumPeriod']);
        Route::get('/get-list-subject', [SubjectInfoController::class, 'getListSubject']);
    });

    Route::prefix('user')->group(function () {
        Route::get('/get-list-student-by-created-at', [UserApiController::class, 'getListStudentByCreatedAt']);
    });
});

// Fee Subject Management Routes
Route::group(['prefix' => 'fees', 'name' => 'fees.', 'middleware' => 'auth'], function () {
    Route::get('/fee-subjects', [FeeSubjectController::class, 'getFeeSubjects'])->name('fee_subjects');
    Route::get('/curriculums', [FeeSubjectController::class, 'getCurriculums'])->name('curriculums');
    Route::post('/fee-subjects/import', [FeeSubjectController::class, 'importFeeSubject'])->name('fee_subjects_import');
    Route::get('/fee-subjects/get-logs', [FeeSubjectController::class, 'getLogs'])->name('fee_subjects_get_logs');
    Route::get('/fee-subjects/download', [FeeSubjectController::class, 'downloadFeeSubject'])->name('fee_subjects_download');
});
Route::prefix('fee-types')->group(function () {
    Route::get('/', [App\Http\Controllers\Api\FeeTypeController::class, 'index']);
    Route::get('/active', [App\Http\Controllers\Api\FeeTypeController::class, 'getActive']);
    Route::get('/key-value', [App\Http\Controllers\Api\FeeTypeController::class, 'getAsKeyValue']);
    Route::get('/{id}', [App\Http\Controllers\Api\FeeTypeController::class, 'show']);
    Route::post('/', [App\Http\Controllers\Api\FeeTypeController::class, 'store']);
    Route::put('/{id}', [App\Http\Controllers\Api\FeeTypeController::class, 'update']);
    Route::delete('/{id}', [App\Http\Controllers\Api\FeeTypeController::class, 'destroy']);
});


// Fee Subject Management Routes
Route::group(['prefix' => 'fees', 'middleware' => 'auth'], function () {
    Route::get('/fee-subjects', [FeeSubjectController::class, 'getFeeSubjects']);
    Route::get('/curriculums', [FeeSubjectController::class, 'getCurriculums']);
    Route::post('/fee-subjects/import', [FeeSubjectController::class, 'importFeeSubject']);
    Route::get('/fee-subjects/get-logs', [FeeSubjectController::class, 'getLogs']);
    Route::get('/fee-subjects/download', [FeeSubjectController::class, 'downloadFeeSubject']);
    Route::get('/fee-subject-by-student', [FeeSubjectController::class, 'getFeeSubjectByStudent']);
});


// Wallet API routes
Route::prefix('wallet')->name('wallet.')->group(function () {
    Route::get('/balance', [App\Http\Controllers\Api\WalletController::class, 'getBalance']);
    Route::get('/balance/{user_code}', [App\Http\Controllers\Api\WalletController::class, 'getBalanceByUserCode']);
    Route::get('/info', [App\Http\Controllers\Api\WalletController::class, 'getWalletInfo']);
    Route::post('/check-balance', [App\Http\Controllers\Api\WalletController::class, 'checkSufficientBalance']);
});

// Debt Management API routes (Admin)
Route::prefix('debts')->name('debts.')->group(function () {
    // Basic CRUD operations
    Route::get('/', [App\Http\Controllers\Admin\DebtController::class, 'list']);
    Route::post('/create', [App\Http\Controllers\Admin\DebtController::class, 'create']);
    Route::get('/{id}/detail', [App\Http\Controllers\Admin\DebtController::class, 'getDetailData']);
    Route::post('/{id}/cancel', [App\Http\Controllers\Admin\DebtController::class, 'cancel']);

    // Payment operations (Admin)
    Route::get('/{id}/payment', [App\Http\Controllers\Admin\DebtController::class, 'paymentForm']);
    Route::post('/{id}/payment', [App\Http\Controllers\Admin\DebtController::class, 'payment']);

    // Export operations
    Route::get('/export', [App\Http\Controllers\Admin\DebtController::class, 'export']);

    // Import operations (simplified)
    Route::post('/import', [App\Http\Controllers\Admin\DebtController::class, 'import']);
    Route::get('/import/reference-data', [App\Http\Controllers\Admin\DebtController::class, 'getReferenceData']);

    // Debug/utility
    Route::get('/check-data', [App\Http\Controllers\Admin\DebtController::class, 'checkDebtData']);

    // Refund operations
    Route::prefix('refunds')->name('refunds.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\DebtController::class, 'refundList']);
        Route::get('/statistics', [App\Http\Controllers\Admin\DebtController::class, 'refundStatistics']);
        Route::get('/{id}', [App\Http\Controllers\Admin\DebtController::class, 'refundDetail']);
    });
});

// Debt Refund Management API routes (Admin)
Route::prefix('debt-refunds')->name('debt-refunds.')->group(function () {
    // Basic CRUD operations
    Route::get('/', [App\Http\Controllers\Admin\RefundController::class, 'index']);
    Route::get('/statistics', [App\Http\Controllers\Admin\RefundController::class, 'statistics']);
    Route::get('/{id}', [App\Http\Controllers\Admin\RefundController::class, 'show']);

    // Tracking operations
    Route::get('/{id}/tracking', [App\Http\Controllers\Admin\RefundController::class, 'tracking']);

    // Management operations
    Route::post('/{id}/retry', [App\Http\Controllers\Admin\RefundController::class, 'retry']);
    Route::put('/{id}/status', [App\Http\Controllers\Admin\RefundController::class, 'updateStatus']);

    // Export
    Route::get('/export', [App\Http\Controllers\Admin\RefundController::class, 'export']);
});

// Wallet Management API
Route::prefix('wallets')->name('wallets.')->group(function () {
    // Activity logs
    Route::get('/{userCode}/activities', [App\Http\Controllers\Admin\WalletController::class, 'getWalletActivities']);
});

// Logging API routes
Route::prefix('logs')->name('logs.')->group(function () {
    // Debt activity logs
    Route::get('/debts', [App\Http\Controllers\Admin\DebtLogController::class, 'getDebtLogs']);
    Route::get('/debts/{id}', [App\Http\Controllers\Admin\DebtLogController::class, 'getDebtDetailLogs']);

    // Wallet activity logs
    Route::get('/wallets', [App\Http\Controllers\Admin\DebtLogController::class, 'getWalletLogs']);
    Route::get('/wallets/{id}', [App\Http\Controllers\Admin\DebtLogController::class, 'getWalletDetailLogs']);

    // Statistics
    Route::get('/statistics', [App\Http\Controllers\Admin\DebtLogController::class, 'getLogStatistics']);
});

Route::prefix('schedule')->group(function () {
    Route::get('get-group-filter', [ScheduleController::class, 'getGroupFilter']);
    Route::post('upload-file', [ScheduleController::class, 'uploadFileExcel'])->name('upload');
    Route::post('post-group-schedule', [ScheduleController::class, 'postGroupSchedule'])->name('save');
});