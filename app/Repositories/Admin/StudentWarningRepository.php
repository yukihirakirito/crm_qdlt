<?php

namespace App\Repositories\Admin;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Fu\Term;
use App\Models\Fu\User;
use App\Models\Fu\Block;
use App\Models\Sna\Sms\SnaSmsWarning;
use App\Models\Sms\StudentSmsLog;
use App\Models\T7\CourseResult;
use App\Models\Sms\Account;
use App\Models\Sms\StudentSmsFormat;
use App\Repositories\BaseRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
class StudentWarningRepository extends BaseRepository
{
    public function getModel()
    {
        return User::class;
    }
    public function index()
    {
        return $this->view('student_warning.index');
    }

    public function getFormatSmsWarning()
    {
        $parent_format_banned_id = 10;
        $student_format_banned_id = 12;
        $student_format_warning_id = 14;
        $parent_format_warning_id = 16;
        $format_sms = StudentSmsFormat::whereIn('id', [$parent_format_banned_id, $student_format_banned_id, $student_format_warning_id, $parent_format_warning_id])->get();
        return response(['status'=> 'success' ,'format_sms' => $format_sms], 200);
    }

    public function getDataWarning(Request $request)
    {
        try{
            $number_paginate = 10;
            $smsWarning = SnaSmsWarning::query();
            $smsWarning->leftJoin('term', 'sna_sms_warning.term_id', '=', 'term.id')
            ->leftJoin('block', 'sna_sms_warning.block_id', '=', 'block.id');
            if (isset($request->has_warning)) {
                if ($request->has_warning !== null) {
                    $smsWarning->where('sna_sms_warning.notified', '=', $request->has_warning );
                }
            }
            if (isset($request->term_id)) {
                if ($request->term_id !== null && $request->term_id != "") {
                    $smsWarning->where('sna_sms_warning.term_id', $request->term_id);
                }
            }
            if (isset($request->block_id)) {
                if ($request->block_id !== null && $request->block_id != "") {
                    $smsWarning->where('sna_sms_warning.block_id', '=', $request->block_id);
                }
            }
            if (isset($request->date_from)) {
                if ($request->date_from != 0 && $request->date_from != null && $request->date_from != "") {
                    $smsWarning->whereDate('sna_sms_warning.date_created', '>=', $request->date_from);
                }
            }
            if (isset($request->date_to)) {
                if ($request->date_to != 0 && $request->date_to != null && $request->date_to != "") {
                    $smsWarning->whereDate('sna_sms_warning.date_created', '<=', $request->date_to);
                }
            }
            if (isset($request->student_code)) {
                if ($request->student_code != null && $request->student_code != "") {
                    $smsWarning->where('sna_sms_warning.student_code',  $request->student_code);
                }
            }
            if (isset($request->subject_code)) {
                if ($request->subject_code != null && $request->subject_code != "") {
                    $smsWarning->where('sna_sms_warning.subject_code', '=', $request->subject_code);
                }
            }
            if (isset($request->number_paginate)) {
                if ($request->number_paginate > 0) {
                    $number_paginate = $request->number_paginate;
                }
            }
            $smsWarning->select(
                'sna_sms_warning.id',
                'sna_sms_warning.student_code',
                'sna_sms_warning.student_name',
                'sna_sms_warning.subject_code',
                'sna_sms_warning.group_id',
                'sna_sms_warning.group_name',
                'sna_sms_warning.term_id',
                'term.term_name',
                'sna_sms_warning.block_id',
                'block.block_name as block_name',
                'sna_sms_warning.attendance_absent',
                'sna_sms_warning.absent_percent',
                'sna_sms_warning.max_absent_percent',
                DB::raw('FLOOR(sna_sms_warning.total_session*sna_sms_warning.max_absent_percent/100) AS max_absent'),
                'sna_sms_warning.done_activity',
                'sna_sms_warning.total_session',
                'sna_sms_warning.notified',
                DB::raw('(CASE WHEN sna_sms_warning.notified = 1 THEN "Đã cảnh báo" ELSE "Chưa cảnh báo" END) AS status_notified'),
                'sna_sms_warning.date_sent',
                'sna_sms_warning.date_created',

            )->orderBy('sna_sms_warning.date_created', 'DESC');

            $data = $smsWarning->paginate($number_paginate);
        } catch (\Throwable $th) {
            Log::error($th->getLine() . " : " . $th->getMessage());
            DB::rollBack();
            return response(['status' => 'error', 'error' => $th], 500);
        }
        return response(['table'=>$data]);
    }
    public function getTerm()
    {
        $list_term = Term::select('id', 'term_name', 'ordering',)->orderBy('ordering', 'DESC')->get();
        return response(['list_term'=>json_encode($list_term)]);
    }
    public function getBlock()
    {
        $list_block = Block::get()->toArray();
        return response(['list_block'=>json_encode($list_block)]);
    }

    public function pullStudentWarning($currentTerm, $currentBlock, $dateTime)
    {
        try {
            ini_set("pcre.backtrack_limit", "20000000");
            ini_set('max_execution_time', '7200');
            ini_set('memory_limit', '-1');
            $list_warning = CourseResult::join('user', 'user.user_login', '=', 't7_course_result.student_login')
            ->select([
                'user.user_login as student_login', 
                'user.user_code as student_code', 
                DB::raw("CONCAT(TRIM(user.user_surname),' ', TRIM(user.user_middlename),' ',TRIM(user.user_givenname)) AS student_name"), 
                't7_course_result.groupid as group_id', 
                't7_course_result.pgroup_name as group_name', 
                't7_course_result.psubject_code as subject_code', 
                't7_course_result.term_id as term_id' ,
                't7_course_result.attendance as status',
                't7_course_result.attendance as last_status',
                't7_course_result.attendance_absent',
                't7_course_result.done_activity',
                't7_course_result.total_session as total_session', 
                DB::raw('(100-t7_course_result.attendance_cutoff) as max_absent_percent'), 
                DB::raw('(t7_course_result.attendance_absent/t7_course_result.total_session*100) AS absent_percent'), 
                't7_course_result.end_date',
                // DB::raw('MAX(activity.id) as last_activity_id')
                DB::raw('(SELECT activity.id FROM activity WHERE t7_course_result.groupid = activity.groupid AND activity.done = 1
                ORDER BY activity.day DESC LIMIT 1) as last_activity_id'),
                DB::raw('CURRENT_TIMESTAMP as date_modified')
            ])
            ->whereNotIn('user.study_status', [4, 5, 6, 9])
            ->where('user.user_level', '=', '3')->where('t7_course_result.total_session', '!=', '0')
            ->where('t7_course_result.total_session', '!=', '0')->where('t7_course_result.done_activity', '!=', '0')
            ->where('t7_course_result.term_id', '=', $currentTerm['id'])
            ->where('t7_course_result.attendance_absent', '>', '0')
            ->whereRaw('t7_course_result.end_date > CURRENT_DATE')
            ->whereRaw('(((t7_course_result.attendance_absent + 3)/t7_course_result.total_session*100) - (100 - t7_course_result.attendance_cutoff)) > 0')
            ->get()->toArray();
            for($i = 0; $i < count($list_warning); $i++){
                $list_warning[$i]['date_created'] = $dateTime;
                $list_warning[$i]['block_id'] = $currentBlock['id'];
            }
            return $list_warning;
        } catch (\Throwable $th) {
            Log::error($th->getLine() . " : " . $th->getMessage());
            return response(['status' => 'error', 'error' => $th], 500);
        }
    }

    public function studentWarningUpdate()
    {
        ini_set("pcre.backtrack_limit", "20000000");
        ini_set('max_execution_time', '7200');
        ini_set('memory_limit', '-1');
        try {
            $now = Carbon::now();
            $dateTime = $now->toDateTimeString();
            $currentTerm = Term::whereRaw('startday <= CURRENT_DATE')->whereRaw('endday >= CURRENT_DATE')->first();
            $currentBlock = Block::whereRaw('start_day <= CURRENT_DATE')->whereRaw('end_day >= CURRENT_DATE')->first();
            $data_update = $this->pullStudentWarning($currentTerm, $currentBlock, $dateTime);
            $this->createLogSms('update', 'update_student_warning');
            DB::beginTransaction();
            foreach (array_chunk($data_update,1000) as $data)  
            {
                SnaSmsWarning::upsert($data,
                ['student_login', 'group_id', 'attendance_absent'], 
                ['attendance_absent', 'student_code', 'student_name', 'block_id', 'end_date', 'group_name', 'subject_code', 'term_id', 'last_status', 'status',
                'done_activity','total_session', 'max_absent_percent', 'absent_percent', 'last_activity_id', 'date_modified']);
            }
            DB::commit();
            Log::channel('sms')->info('Update Student Warning');
        } catch (\Throwable $th) {
            Log::error($th->getLine() . " : " . $th->getMessage());
            DB::rollBack();
            return response(['status' => 'error', 'error' => $th], 500);
        }
        return response(['status' => 'success', 'list_warning' => $data_update], 200);
    }
    
    public function filterStudentWarning(Request $request)
    {
        $number_paginate = 8;
        try {
            $currentTerm = Term::whereRaw('startday <= CURRENT_DATE')->whereRaw('endday >= CURRENT_DATE')->first();
            $dataWarning = SnaSmsWarning::leftJoin('subject', 'sna_sms_warning.subject_code', '=', 'subject.subject_code')
            ->select([   
                'sna_sms_warning.id',
                'sna_sms_warning.student_login',
                'sna_sms_warning.student_code',
                DB::raw('COUNT(DISTINCT student_code,group_id) as count'),
                DB::raw('
                    (
                        SELECT MAX(last_activity_id) 
                        FROM sna_sms_warning as check_sms_warning 
                        WHERE sna_sms_warning.student_code = check_sms_warning.student_code and check_sms_warning.group_id = sna_sms_warning.group_id
                    ) 
                        as max_last_activity_id'
                ),
                DB::raw('
                    (
                        SELECT MAX(date_modified) 
                        FROM sna_sms_warning as check_sms_warning 
                        WHERE sna_sms_warning.student_code = check_sms_warning.student_code and check_sms_warning.group_id = sna_sms_warning.group_id
                    ) 
                        as max_date_modified'
                ),
                'sna_sms_warning.student_name',
                'sna_sms_warning.group_id',
                'sna_sms_warning.group_name',
                'sna_sms_warning.term_id',
                'sna_sms_warning.block_id',
                'sna_sms_warning.subject_code',
                'sna_sms_warning.end_date',
                'sna_sms_warning.attendance_absent',
                'sna_sms_warning.done_activity',
                'sna_sms_warning.total_session',
                'sna_sms_warning.absent_percent',
                'sna_sms_warning.max_absent_percent',
                'sna_sms_warning.date_modified',
                'sna_sms_warning.date_created',
                'sna_sms_warning.last_activity_id',
                'sna_sms_warning.student_name as student_fullname',
                'subject.subject_name'
            ])->where('sna_sms_warning.notified', 0)
            ->whereRaw('sna_sms_warning.end_date > CURRENT_DATE')
            ->where('sna_sms_warning.term_id', '=', $currentTerm['id'])
            ->whereRaw('sna_sms_warning.last_activity_id = (SELECT MAX(last_activity_id) 
                    FROM sna_sms_warning as check_sms_warning 
                    WHERE sna_sms_warning.student_code = check_sms_warning.student_code and check_sms_warning.group_id = sna_sms_warning.group_id
                )'
            )
            ->whereRaw('sna_sms_warning.date_modified = (SELECT MAX(date_modified) 
                    FROM sna_sms_warning as check_sms_warning 
                    WHERE sna_sms_warning.student_code = check_sms_warning.student_code and check_sms_warning.group_id = sna_sms_warning.group_id
                )'
            )
            ->groupBy('sna_sms_warning.student_code', 'sna_sms_warning.group_id');
            if( $request->owner_type == 0){
                $dataWarning->with(['account' => function($query){
                    $query->select('student_code','phone', 'telco','owner_type')
                    ->where('is_active', '1')->where('owner_type', 0);
                }]);
            }else{
                $dataWarning->with(['account' => function($query){
                    $query->select('student_code','phone','telco','owner_type')
                    ->where('is_active', '1')->where('owner_type', 1);
                }]);
            }
            // sinh viên còn 2 buổi nghỉ
            if($request->absent_remaining == 2){
                $dataWarning->whereRaw('sna_sms_warning.max_absent_percent - sna_sms_warning.absent_percent > 0')
                ->whereRaw('(sna_sms_warning.max_absent_percent * 0.01 * sna_sms_warning.total_session) - sna_sms_warning.attendance_absent < 3')
                ->whereRaw('(sna_sms_warning.max_absent_percent * 0.01 * sna_sms_warning.total_session) - sna_sms_warning.attendance_absent >= 2');
            }
            // sinh viên còn 1 buổi nghỉ
            else if($request->absent_remaining == 1){          
                $dataWarning->whereRaw('sna_sms_warning.max_absent_percent - sna_sms_warning.absent_percent > 0')
                ->whereRaw('(sna_sms_warning.max_absent_percent * 0.01 * sna_sms_warning.total_session) - sna_sms_warning.attendance_absent < 2')
                ->whereRaw('(sna_sms_warning.max_absent_percent * 0.01 * sna_sms_warning.total_session) - sna_sms_warning.attendance_absent >= 1');
            }
            // sinh viên có nguy cơ cấm thi
            else if($request->absent_remaining == 0){
                $dataWarning->whereRaw('sna_sms_warning.max_absent_percent - sna_sms_warning.absent_percent > 0')
                ->whereRaw('(sna_sms_warning.max_absent_percent * 0.01 * sna_sms_warning.total_session) - sna_sms_warning.attendance_absent < 1')
                ->whereRaw('(sna_sms_warning.max_absent_percent * 0.01 * sna_sms_warning.total_session) - sna_sms_warning.attendance_absent >= 0');
            }
            // sinh viên cấm thi
            else{
                $dataWarning->whereRaw('sna_sms_warning.max_absent_percent - sna_sms_warning.absent_percent < 0')
                ->whereRaw('sna_sms_warning.attendance_absent - (sna_sms_warning.max_absent_percent * 0.01 * sna_sms_warning.total_session) > 0')
                ->whereRaw('sna_sms_warning.attendance_absent - (sna_sms_warning.max_absent_percent * 0.01 * sna_sms_warning.total_session) < 2');
            }
            if (isset($request->student_code)) {
                if ($request->student_code != null && $request->student_code != "") {
                    $dataWarning->where('sna_sms_warning.student_code',  $request->student_code);
                }
            }
            $data = $dataWarning->paginate($number_paginate);
            return response(['data_warning' => $data], 200);
        } catch (\Throwable $th) {
            Log::error($th->getLine() . " : " . $th->getMessage());
            return response(['status' => 'error', 'error' => $th], 500);
        }
    }
    
    public function getStudentsWarning($request)
    {
        try {
            $currentTerm = Term::whereRaw('startday <= CURRENT_DATE')->whereRaw('endday >= CURRENT_DATE')->first();
            $currentBlock = Block::whereRaw('start_day <= CURRENT_DATE')->whereRaw('end_day >= CURRENT_DATE')->first();
            $dataWarning = SnaSmsWarning::leftJoin('subject', 'sna_sms_warning.subject_code', '=', 'subject.subject_code')
            ->select([   
                'sna_sms_warning.id',
                'sna_sms_warning.student_login',
                'sna_sms_warning.student_code',
                DB::raw('COUNT(DISTINCT student_code,group_id) as count'),
                DB::raw('
                    (
                        SELECT MAX(last_activity_id) 
                        FROM sna_sms_warning as check_sms_warning 
                        WHERE sna_sms_warning.student_code = check_sms_warning.student_code and check_sms_warning.group_id = sna_sms_warning.group_id
                    ) 
                        as max_last_activity_id'
                ),
                DB::raw('
                    (
                        SELECT MAX(date_modified) 
                        FROM sna_sms_warning as check_sms_warning 
                        WHERE sna_sms_warning.student_code = check_sms_warning.student_code and check_sms_warning.group_id = sna_sms_warning.group_id
                    ) 
                        as max_date_modified'
                ),
                'sna_sms_warning.student_name',
                'sna_sms_warning.group_id',
                'sna_sms_warning.group_name',
                'sna_sms_warning.term_id',
                'sna_sms_warning.block_id',
                'sna_sms_warning.subject_code',
                'sna_sms_warning.end_date',
                'sna_sms_warning.attendance_absent',
                'sna_sms_warning.done_activity',
                'sna_sms_warning.total_session',
                'sna_sms_warning.absent_percent',
                'sna_sms_warning.max_absent_percent',
                'sna_sms_warning.date_modified',
                'sna_sms_warning.date_created',
                'sna_sms_warning.last_activity_id',
                'sna_sms_warning.student_name as student_fullname',
                'subject.subject_name'
            ])->where('sna_sms_warning.notified', 0)
            ->whereRaw('sna_sms_warning.end_date > CURRENT_DATE')
            ->where('sna_sms_warning.term_id', '=', $currentTerm['id'])
            ->where('sna_sms_warning.block_id', '=', $currentBlock['id'])
            ->whereRaw('sna_sms_warning.last_activity_id = (SELECT MAX(last_activity_id) 
                    FROM sna_sms_warning as check_sms_warning 
                    WHERE sna_sms_warning.student_code = check_sms_warning.student_code and check_sms_warning.group_id = sna_sms_warning.group_id
                )'
            )
            ->whereRaw('sna_sms_warning.date_modified = (SELECT MAX(date_modified) 
                    FROM sna_sms_warning as check_sms_warning 
                    WHERE sna_sms_warning.student_code = check_sms_warning.student_code and check_sms_warning.group_id = sna_sms_warning.group_id
                )'
            )
            ->groupBy('sna_sms_warning.student_code', 'sna_sms_warning.group_id');
            // sinh viên còn 2 buổi nghỉ
            if($request['fillter']['absent_remaining'] == 2){
                $dataWarning->whereRaw('sna_sms_warning.max_absent_percent - sna_sms_warning.absent_percent > 0')
                ->whereRaw('(sna_sms_warning.max_absent_percent * 0.01 * sna_sms_warning.total_session) - sna_sms_warning.attendance_absent < 3')
                ->whereRaw('(sna_sms_warning.max_absent_percent * 0.01 * sna_sms_warning.total_session) - sna_sms_warning.attendance_absent >= 2');
            }
            // sinh viên còn 1 buổi nghỉ
            else if($request['fillter']['absent_remaining'] == 1){          
                $dataWarning->whereRaw('sna_sms_warning.max_absent_percent - sna_sms_warning.absent_percent > 0')
                ->whereRaw('(sna_sms_warning.max_absent_percent * 0.01 * sna_sms_warning.total_session) - sna_sms_warning.attendance_absent < 2')
                ->whereRaw('(sna_sms_warning.max_absent_percent * 0.01 * sna_sms_warning.total_session) - sna_sms_warning.attendance_absent >= 1');
            }
            // sinh viên có nguy cơ cấm thi
            else if($request['fillter']['absent_remaining'] == 0){
                $dataWarning->whereRaw('sna_sms_warning.max_absent_percent - sna_sms_warning.absent_percent > 0')
                ->whereRaw('(sna_sms_warning.max_absent_percent * 0.01 * sna_sms_warning.total_session) - sna_sms_warning.attendance_absent < 1')
                ->whereRaw('(sna_sms_warning.max_absent_percent * 0.01 * sna_sms_warning.total_session) - sna_sms_warning.attendance_absent >= 0');
            }
            // sinh viên cấm thi
            else{
                $dataWarning->whereRaw('sna_sms_warning.max_absent_percent - sna_sms_warning.absent_percent < 0')
                ->whereRaw('sna_sms_warning.attendance_absent - (sna_sms_warning.max_absent_percent * 0.01 * sna_sms_warning.total_session) > 0')
                ->whereRaw('sna_sms_warning.attendance_absent - (sna_sms_warning.max_absent_percent * 0.01 * sna_sms_warning.total_session) < 2');
            }
            
            if($request['fillter']['owner_type']  == 0){
                $dataWarning->with(['account' => function($query){
                    $query->select('student_code','phone', 'telco', 'owner_type')
                    ->where('is_active', '1')->where('owner_type', 0);
                }]);
            }else{
                $dataWarning->with(['account' => function($query){
                    $query->select('student_code','phone', 'telco', 'owner_type')
                    ->where('is_active', '1')->where('owner_type', 1);
                }]);
            }
            // $getAll = $dataWarning->get();
            $data = $dataWarning->skip($request['offset'])->take(1000)->get()->toArray();
            return $data;
        } catch (\Throwable $th) {
            Log::error($th->getLine() . " : " . $th->getMessage());
            return response(['status' => 'error', 'error' => $th], 500);
        }
    }
    public function getAllStudentsWarning(Request $request)
    {
        try{
            $arrFillter = [];
            $dataWarning = [];
            for($i = 0; $i<= $request['total']; $i+=1000){
                $arrFillter = [
                    "fillter" => $request['fillter'], 
                    "offset" => $i
                ];
                $result = $this->getStudentsWarning($arrFillter);
                $dataWarning = array_merge($dataWarning, $result);
            }
            return response(['data_warning' =>  $dataWarning], 200);
        } catch (\Throwable $th) {
            Log::error($th->getLine() . " : " . $th->getMessage());
            return response(['status' => 'error', 'error' => $th], 500);
        }
    }

    public function createLogSms($action, $action_detail)
    {
        try{
            $now = Carbon::now();
            $dateTime = $now->toDateTimeString();
            $currentTerm = Term::whereRaw('startday <= CURRENT_DATE')->whereRaw('endday >= CURRENT_DATE')->first();
            StudentSmsLog::create([
                'relation_login' => Auth::user()->user_login,
                'action' => $action,
                'action_detail' => $action_detail,
                'term_id' => $currentTerm['id'],
                'created_at' => $dateTime
            ]);
        } catch (\Throwable $th) {
            Log::error($th->getLine() . " : " . $th->getMessage());
            return response(['status' => 'error', 'error' => $th], 500);
        }
    }
    public function deleteStudentWaning($id)
    {
        try{
            SnaSmsWarning::where('id', $id)->delete();
            return response(['status'  => "success", 'notification'=> 'Thành công!'], 200);
        } catch (\Throwable $th) {
            Log::error($th->getLine() . " : " . $th->getMessage());
            return response(['status' => 'error', 'error' => $th], 500);
        }
        return response(['status'  => "success", 'notification'=> 'Thành công!'], 200);
    }
}
