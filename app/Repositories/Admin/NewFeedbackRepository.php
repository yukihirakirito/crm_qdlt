<?php


namespace App\Repositories\Admin;

use App\Exports\Feedback\FeedbackExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

use App\Http\Lib;
use App\Models\FeedbackRole;
use App\Models\FeedbackRoleUser;
use App\Models\Fu\Activity;
use App\Models\Fu\Block;
use App\Models\Fu\Feedback;
use App\Models\Fu\FeedbackDetail;
use App\Models\Fu\Group;
use App\Models\Fu\GroupMember;
use App\Models\Fu\Subject;
use App\Models\Fu\Term;
use App\Models\T7\Configuration;
use App\Models\Dra\T1UserRole;
use App\Repositories\BaseRepository;
use App\helper\FeedbackHelper;
use App\Models\Feedback\EvaluationPeriod;
use App\Models\Feedback\EvaluationCriteria;
use App\Models\Feedback\EvaluationPeriodGroup;
use App\Models\Feedback\TeacherEvaluation;
use App\Models\Fu\User;
use App\Utils\ResponseBuilder;
use function foo\func;

class NewFeedbackRepository extends BaseRepository
{
    public function getModel()
    {
        return Feedback::class;
    }

    public function changeStatus($request)
    {
        if ($request->get('feedback_id', null) == null) {
            return ResponseBuilder::Fail('Có vẻ đã có lỗi xảy ra, vui lòng thử lại', null);
        }

        $feedBack = Feedback::find($request->feedback_id);
        if (!$feedBack) {
            return ResponseBuilder::Fail(null, 'Không tìm thấy feedback', 404);
        }

        try {
            $status = $request->get('status', 'false');
            if ($status == 'true') {
                $feedBack->open = 1;
            } else {
                $feedBack->open = 0;
            }

            $feedBack->save();
            return ResponseBuilder::Success($feedBack, 'Thay đổi trạng thái thành công');
        } catch (\Exception $ex) {
            Log::error($ex);
            return ResponseBuilder::Fail('Có lỗi xảy ra, vui lòng thử lại.');
        }
    }

    /**
     * 
     * Cập nhập Thay đổi ngày mời feedback 
     * 
     * @author dev
     * @since 03/09/2022
     * @version 1.0
     * @param Request $request  
     */

    public function updateConfigTimeFeedback($request)
    {
        $rule  =  array(
            'feedback_config_day_block_1' => 'numeric|min:-30|max:30',
            'feedback_config_day_block_2' => 'numeric|min:-30|max:30',
            // 'feedback_config_day_english' => 'numeric|min:-30|max:30'
        ) ;

        $messages = [
            'feedback_config_day_block_1.numeric' => 'Số ngày phải là kiểu số',
            'feedback_config_day_block_1.min' => 'Số ngày không được bé hơn -30',
            'feedback_config_day_block_1.max' => 'Số ngày không được lớn hơn 30',
            'feedback_config_day_block_2.numeric' => 'Số ngày phải là kiểu số',
            'feedback_config_day_block_2.min' => 'Số ngày không được bé hơn -30',
            'feedback_config_day_block_2.max' => 'Số ngày không được lớn hơn 30',
            // 'feedback_config_day_english.numeric' => 'Số ngày phải là kiểu số',
            // 'feedback_config_day_english.min' => 'Số ngày không được bé hơn -30',
            // 'feedback_config_day_english.max' => 'Số ngày không được lớn hơn 30',
        ];

        $validator = Validator::make($request->all(),$rule, $messages);
        if($validator->fails()) {
            $mess = $validator->errors()->first();
            return ResponseBuilder::Fail($mess);
        }

        $configBlock1 = Configuration::query()
            ->where('module_name', 'feedback_config_day_block_1')->first();
        $configBlock2 = Configuration::query()
            ->where('module_name', 'feedback_config_day_block_2')->first();
        // $configEnglish = Configuration::query()
        //     ->where('module_name', 'feedback_config_day_english')->first();
        DB::beginTransaction();
        try {
            $configBlock1->variable_value = $request->get('feedback_config_day_block_1', 0);
            $configBlock1->save();
            $configBlock2->variable_value = $request->get('feedback_config_day_block_2', 0);
            $configBlock2->save();
            // $configEnglish->variable_value = $request->get('feedback_config_day_english', 0);
            // $configEnglish->save();
            DB::commit();
            return ResponseBuilder::Success([], 'Cập nhập thành công!');
        } catch (\Exception $ex) {
            DB::rollback();
            dd($ex);
            return ResponseBuilder::Fail('Có lỗi xảy ra, vui lòng thử lại.');
        }
    }


    /**
     * Đồng bộ dữ liệu của lớp
     */
    public function syncData($request)
    {
        ini_set('max_execution_time', -1);
        if ($request->get('feedback_id', null) == null) {
            return ResponseBuilder::Fail('Có vẻ đã có lỗi xảy ra, vui lòng thử lại', null);
        }

        $feedBack = Feedback::find($request->feedback_id);
        if (!$feedBack) {
            return ResponseBuilder::Fail(null, 'Không tìm thấy feedback', 404);
        }
        
        try {
            $sql = "UPDATE feedback 
            LEFT JOIN
                (
                SELECT
                    feedback.id AS id ,
			        count(feedback_detail.feedbackID) AS hit,
                    AVG(( Q1 + Q2 + Q3 + Q4 + Q5 ) / 5 ) AS avg 
                FROM
                    feedback_detail
                    LEFT JOIN feedback ON feedback_detail.feedbackID = feedback.id 
                WHERE
                    feedback.id = $feedBack->id
                GROUP BY
                    feedbackID 
                ) cstbl 
            ON
                cstbl.id = feedback.id
            SET feedback.GPA = cstbl.avg, feedback.hit = cstbl.hit";
            
            DB::select($sql);
            return ResponseBuilder::Success([], 'Thay đổi trạng thái thành công');
        } catch (\Exception $ex) {
            Log::error($ex);
            return ResponseBuilder::Fail('Có lỗi xảy ra, vui lòng thử lại.');
        }
    }

    /**
     * Đồng bộ lại GPA trước khi xuất báo cáo
     * @author Dev
     * 
     */
    public function syncFeedback($request)
    {
        ini_set('max_execution_time', -1);
        $termUpdate = $request->get('term_id', null);
        if ($termUpdate == null) {
            $currentTerm = Term::where('startday', '<=', now())
                ->where('endday', '>=', now())
                ->first();
        } else {
            $currentTerm = Term::find($termUpdate);
            if ($currentTerm == null) {
                $currentTerm = Term::where('startday', '<=', now())
                    ->where('endday', '>=', now())
                    ->first();
            }
        }

        $feedbackHelper = new FeedbackHelper();
        DB::beginTransaction();
        try {
            $result = $feedbackHelper->updateFeedback($currentTerm->id);
            if ($result) {
                DB::commit();
                return ResponseBuilder::Success([], 'Thành công!');
            }
            DB::rollBack();
            return ResponseBuilder::Fail('Có lỗi xảy ra, vui lòng thử lại.');
        } catch (\Exception $ex) {
            Log::error($ex);
            DB::rollback();
            return ResponseBuilder::Fail('Có lỗi xảy ra, vui lòng thử lại.');
        }
    }

    /**
     * Cập nhập "planer_login" cho cán bộ quản lý
     * @author Dev
     */
    public function setPlanerUser($request)
    {
        ini_set('max_execution_time', -1);
        $user = auth()->user();
        $userPlan = $request->user_login;
        
        // kiểm tra quyền chỉnh sửa
        $listRole = T1UserRole::where('user_login', $user->user_login)->get();
        $listRole = array_column($listRole->toArray(), 'role_id');
        if ($user->user_level != 1 && !in_array(48, $listRole) && !in_array(88, $listRole)) {
            return ResponseBuilder::Fail('bạn không đủ quyền để phân');
        }

        $currentTerm = Term::whereRaw('startday <= CURRENT_DATE')
            ->whereRaw('endday >= CURRENT_DATE')
            ->first();
        $listSubjectCode = Subject::select('subject_code')->where('department_id', $request->department_id)->get();
        if(count($listSubjectCode) == 0) {
            return ResponseBuilder::Success([], 'Cập nhập thành công');
        }

        $arrSubjectCode = $listSubjectCode->pluck('subject_code')->toArray();
        $listGroupObject = Group::select('id')->where('list_group.is_virtual', 0)
        ->where('pterm_id', $currentTerm->id)
        ->whereIn('psubject_code', $arrSubjectCode)
        ->get();

        if(count($listGroupObject) == 0) {
            return ResponseBuilder::Success([], 'Cập nhập thành công');
        }

        $arrGroupId = $listGroupObject->pluck('id')->toArray();
        DB::beginTransaction();
        try {
            DB::commit();
            Feedback::whereIn('groupID', $arrGroupId)
            ->update([
                'planer_login' => $userPlan
            ]);

            return ResponseBuilder::Success([], 'Cập nhập thành công');
        } catch (\Exception $ex) {
            Log::error($ex);
            DB::rollback();
            return ResponseBuilder::Fail('Có lỗi xảy ra, vui lòng thử lại.');
        }
    }


    /**
     * Export dữ liệu feedback
     * @author Dev
     * @
     */
    public function exportFeedback($request)
    {
        ini_set('max_execution_time', -1);
        $list_term_id = $request->get('list_term_id', []);
        $list_deparment_id = $request->get('list_deparment_id', []);
        $list_teacher_id = $request->get('list_teacher_id', []);
        

        // lấy dữ liệu khảo sát của sinh viên
        $query = TeacherEvaluation::select([
            'teacher_evaluations.*',
            'list_group.id as group_id',
            'list_group.group_name',
            'list_group.pterm_id',
            'list_group.pterm_name',
            'list_group.department_id',
            'list_group.teacher as teacher_login',
            'list_group.psubject_name',
            'list_group.psubject_code',
            DB::raw("CONCAT(TRIM(teacher.user_surname),' ', TRIM(teacher.user_middlename),' ',TRIM(teacher.user_givenname)) AS teacher_name"), 
            'department.department_name',
        ]);

        $query->leftJoin('list_group', 'list_group.id', '=', 'teacher_evaluations.class_id');
        $query->leftJoin('user as teacher', 'teacher.id', '=', 'teacher_evaluations.teacher_id');
        $query->leftJoin('department', 'department.id', '=', 'list_group.department_id');
        

        $query->when(count($list_term_id) > 0, function ($query) use ($list_term_id) {
            $query->whereIn('list_group.pterm_id', $list_term_id);
        });
        $query->when(count($list_deparment_id) > 0, function ($query) use ($list_deparment_id) {
            $query->whereIn('list_group.department_id', $list_deparment_id);
        });
        $query->when(count($list_teacher_id) > 0, function ($query) use ($list_teacher_id) {
            $query->whereIn('list_group.teacher', $list_teacher_id);
        });

        $data = $query->get();
        $stat = [
            'total' => $data->count(),
            'good' => $data->where('total_score', '>=', 4)->count(),
            'average' => $data->where('total_score', '>=', 2)->where('total_score', '<', 4)->count(),
            'poor' => $data->where('total_score', '<', 2)->count(),
        ];
        // Lấy tiêu chí đánh giá
        $criteria = EvaluationCriteria::where('is_active', true)->get()->keyBy('id');
        $data = $data->toArray();
        foreach ($data as $key => &$item) {
            // $score = $item->getScoreByCategory($item->scores, $criteria);
            $scores = is_array($item['scores']) ? $item['scores'] : json_decode($item['scores'], true);
            $formatScore = [];
            foreach ($scores as $criteria_id => &$score) {
                $formatScore[$criteria_id]['criteria_name'] = $criteria[$criteria_id]['name'];
                $formatScore[$criteria_id]['score'] = $score;
                $formatScore[$criteria_id]['max_score'] = $criteria[$criteria_id]['max_score'];
                $formatScore[$criteria_id]['weight'] = $criteria[$criteria_id]['weight'];
                $formatScore[$criteria_id]['scale_labels'] = $criteria[$criteria_id]['scale_labels'][$score];
            }
            $item['scores'] = $formatScore;
        }

        return Excel::download(new FeedbackExport($data, $stat), "Dữ liệu khảo sát.xlsx");
    }

    /**
     * Export dữ liệu feedback Cả kỳ
     * @author Dev
     * @
     */
    public function exportFeedbackTerm($request)
    {
        ini_set('max_execution_time', -1);
        $termId = $request->get('term_id', null);

        $currentTerm = null;
        if ($termId == null) {
            $currentTerm = Term::whereRaw('startday <= CURRENT_DATE')
            ->whereRaw('endday >= CURRENT_DATE')
            ->first();

            $termId = $currentTerm->id;
        } else {
            $currentTerm = Term::find($termId);
        }

        $res = [];
        $dataComment = [];
        $infoReport = [];

        // lấy tên giảng viên
        $listNameteacherObj = User::select([
            'user.user_login',
            DB::raw("CONCAT(user.user_surname,' ',user.user_middlename,' ', user.user_givenname) as user_name")
        ])
        ->rightJoin('feedback', 'feedback.teacher_login', '=', 'user.user_login')
        ->leftJoin('list_group', 'list_group.id', '=', 'feedback.groupID')
        ->where('list_group.pterm_id', $termId)
        ->groupBy('user.user_login')
        ->get();
        
        // lấy danh sách bộ môn
        $listDeparmentObj = Subject::select([
            DB::raw('subject.subject_code'),
            DB::raw('department.department_name')
        ])
        ->leftJoin('list_group', 'list_group.psubject_code', '=', 'subject.subject_code')
        ->leftJoin('department', 'department.id', '=', 'subject.department_id')
        ->where('list_group.pterm_id', $termId)
        ->groupBy('subject.subject_code')
        ->get();
        
        
        $listNameteacher = [];
        $listDeparment = [];
        if (sizeof($listNameteacherObj) > 0){
            $listNameteacher = $listNameteacherObj->pluck('user_name', 'user_login')->toArray();
        }

        if (sizeof($listDeparmentObj) > 0){
            $listDeparment = $listDeparmentObj->pluck('department_name', 'subject_code')->toArray();
            $listDeparment = array_map(function ($a) {
                return preg_replace('/(\v|\s)+/', ' ', $a);
            }, $listDeparment);
        }
        
        // Lấy thông tin các feedback theo ngày mở
        $baseData = DB::select("SELECT
            feedback.id,
            feedback.teacher_login,
            list_group.group_name,
            list_group.psubject_code,
            list_group.psubject_name,
            ROUND(AVG(feedback_detail.Q1), 2) as Q1,
            ROUND(AVG(feedback_detail.Q2), 2) as Q2,
            ROUND(AVG(feedback_detail.Q3), 2) as Q3,
            ROUND(AVG(feedback_detail.Q4), 2) as Q4,
            ROUND(AVG(feedback_detail.Q5), 2) as Q5,
            ROUND(feedback.GPA, 2) as GPA,
            feedback.hit,
            (SELECT count(group_member.id) FROM group_member WHERE feedback.groupID = group_member.groupid GROUP BY group_member.groupid) AS total_member
        FROM
            feedback
            LEFT JOIN list_group ON list_group.id = feedback.groupID
            RIGHT JOIN feedback_detail ON feedback_detail.feedbackID = feedback.id
            WHERE list_group.pterm_id = $termId
            AND list_group.is_virtual = 0
        GROUP BY feedback.groupID");

        // lấy dữ liệu comment của sinh viên
        $listComment = DB::select("SELECT
            feedback_detail.feedbackID,
            feedback_detail.`comment`,
            feedback_detail.edited_comment 
        FROM
            feedback
            LEFT JOIN list_group ON list_group.id = feedback.groupID
            RIGHT JOIN feedback_detail ON feedback_detail.feedbackID = feedback.id 
        WHERE
            list_group.pterm_id = $termId
            AND feedback_detail.`comment` != '' 
            AND feedback_detail.`comment` IS NOT NULL
            AND list_group.is_virtual = 0
            ORDER BY feedbackID");

        foreach ($listComment as $k => $v) {
            $dataComment[$v->feedbackID][] = [
                'comment' => $v->comment,
                'edited_comment' => $v->edited_comment
            ];
        }
        
        // lấy thông tin số số lượng làm feedback 
        $infoReport = DB::select("SELECT
            count(*) as total,
            SUM( CASE WHEN custom_table.avg > 3.8 THEN 1 END ) AS a1,
            SUM( CASE WHEN ( custom_table.avg <= 3.8 AND custom_table.avg > 3.6 ) THEN 1 END ) AS a2,
            SUM( CASE WHEN ( custom_table.avg <= 3.6 AND custom_table.avg > 3.4 ) THEN 1 END ) AS a3,
            SUM( CASE WHEN custom_table.avg <= 3.4 THEN 1 END ) AS a4
        FROM
        (
            SELECT
                (( Q1 + Q2 + Q3 + Q4 + Q5 ) / 5 ) AS avg 
            FROM
                feedback_detail
                LEFT JOIN feedback ON feedback.id = feedback_detail.feedbackID 
            WHERE
            feedback.groupID IN ( SELECT id FROM list_group WHERE pterm_id = $termId ) 
        ) custom_table");

        // format dữ liệu đầu ra cuối
        $infoReport = (array)$infoReport[0];
        foreach ($baseData as $value) {
            $res[] = [
                'id' => $value->id,
                'teacher_login' => $value->teacher_login,
                'teacher_name' => $listNameteacher[$value->teacher_login] ?? "",
                'group_name' => $value->group_name,
                'deparment' => $listDeparment[$value->psubject_code] ?? "-",
                'psubject_code' => $value->psubject_code,
                'psubject_name' => $value->psubject_name,
                'Q1' => $value->Q1,
                'Q2' => $value->Q2,
                'Q3' => $value->Q3,
                'Q4' => $value->Q4,
                'Q5' => $value->Q5,
                'GPA' => $value->GPA,
                'hit' => $value->hit,
                'total_member' => $value->total_member,
                'list_comment' => $dataComment[$value->id] ?? []
            ];
        }

        return Excel::download(
            new FeedbackExport($res, $infoReport), 
            "feedback - $currentTerm->term_name.xlsx"
        );
    }

    public function createFeedbackGroup() {
        $terms = Term::orderBy('id', 'DESC')->get() ?? [];
        $criterias = EvaluationCriteria::get();
        return $this->view('feedback.create', [
            'terms' => $terms,
            'criterias' => $criterias,
        ]);
    }

    public function getListGroupByTerm (Request $request) {
        $user = Auth()->user();
        $term_id = $request->get('term_id', null);

        $currentTerm = Term::find($term_id);
        if ($currentTerm == null) {
            return response()->json([
                'message' => 'Không tìm thấy kỳ học',
                'data' => []
            ], 200);
        }
        $groups = Group::select([
            'list_group.id as group_id',
            'list_group.group_name',
            'list_group.pterm_id',
            'list_group.pterm_name',
            'list_group.start_date',
            'list_group.end_date',
            'list_group.psubject_code',    
            'list_group.psubject_name',
            'list_group.teacher as teacher_login',
            DB::raw("COUNT(group_member.id) as total_member")
        ])->leftJoin('group_member', 'group_member.groupid', '=', 'list_group.id')
        ->where('list_group.pterm_id', $currentTerm->id)
        ->where('list_group.is_virtual', 0)
        ->groupBy('list_group.id')
        ->orderBy('start_date', 'asc')
        ->get();
        $groupIds = $groups->pluck('group_id')->toArray();
        $checkGroups = EvaluationPeriodGroup::whereIn('group_id', $groupIds)->get()->pluck('group_id')->toArray();

        foreach ($groups as $group) {
            if (in_array($group->group_id, $checkGroups)) {
                $group->hasFeedback = true;
            } else {
                $group->hasFeedback = false;
            }
        }
        return response()->json([
            'message' => 'Lấy danh sách nhóm thành công',
            'data' => $groups
        ], 200);
    }

    public function storeFeedbackTemplate(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'term' => 'required|integer|exists:term,id',
            'start_date' => 'required|date|before:end_date',
            'end_date' => 'required|date|after:start_date',
            'description' => 'nullable|string|max:1000',
    
            'selectedClasses' => 'required|array|min:1',
            'selectedClasses.*' => 'required|numeric|exists:list_group,id',
    
            'selectedQuestions' => 'required|array|min:1',
            'selectedQuestions.*' => 'required|numeric|exists:evaluation_criterias,id',
        ], [
            'name.required' => 'Vui lòng nhập tên phiếu khảo sát.',
            'term.required' => 'Vui lòng chọn học kỳ.',
            'start_date.required' => 'Ngày bắt đầu là bắt buộc.',
            'end_date.required' => 'Ngày kết thúc là bắt buộc.',
            'selectedClasses.required' => 'Vui lòng chọn ít nhất một lớp học.',
            'selectedQuestions.required' => 'Vui lòng chọn ít nhất một câu hỏi.',
            'start_date.before' => 'Ngày bắt đầu phải trước ngày kết thúc.',
            'end_date.after' => 'Ngày kết thúc phải sau ngày bắt đầu.',
            'selectedClasses.*.exists' => 'Lớp học không tồn tại.',
            'selectedQuestions.*.exists' => 'Câu hỏi không tồn tại.',
            'description.max' => 'Mô tả không được vượt quá 1000 ký tự.',
        ]);
    
        try {
            DB::beginTransaction();
            // Tạo phiếu khảo sát
            $periodId = EvaluationPeriod::insertGetId([
                'name' => $validated['name'],
                'term_id' => $validated['term'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'description' => $validated['description'] ?? "",
                'criteria' => json_encode($validated['selectedQuestions']),
                'created_by' => auth()->user()->user_login,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if (!$periodId) {
                return back()->withInput($request->all())->with('error', 'Có lỗi xảy ra khi lưu phiếu khảo sát.');
            }

            // Lưu thông tin lớp học liên kết với phiếu khảo sát    
            foreach ($validated['selectedClasses'] as $groupId) {
                EvaluationPeriodGroup::create([
                    'period_id' => $periodId,
                    'group_id' => $groupId,
                ]);
            }
    
            DB::commit();
            return redirect()->route('admin.feedback.create')->with('success', 'Tạo phiếu khảo sát thành công.');
        } catch (\Exception $e) {
            DB::rollBack();    
            Log::error($e);
            return back()->withInput($request->all())->with('error', 'Có lỗi xảy ra khi lưu phiếu khảo sát.');
        }
    }
}
