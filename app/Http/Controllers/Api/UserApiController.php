<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Admin\SystemController;
use App\Http\Lib;
use App\Models\Fu\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Utils\ResponseBuilder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class UserApiController extends Controller
{
    public function countStatus(Request $request)
    {
        $status = config('status')->trang_thai_hoc;
        $sql = "SELECT COUNT(*) AS tong,study_status FROM user WHERE user_level = 3 GROUP BY study_status";
        $users = User::select(DB::raw('count(*) as value, study_status'))->where('user_level', 3)->where('study_status', '!=', 0)->groupBy('study_status')->get();
        $total = 0;
        foreach ($users as $user) {
            $user->label = $status[$user->study_status]['uid'];
            $user->title = $status[$user->study_status]['value'];
            $total += $user->value;
        }

        return Lib::res('success', 'done', ['users' => $users, 'total' => $total]);
    }

    public function getDatasByOption(Request $request)
    {
        $limit = $request->get('limit', 10);
        $page = $request->get('page', 1);
        $keyWord = $request->get('key_word', null);
        $notStudent = $request->get('not_student', null);

        $list = User::select([
            "id",
            DB::Raw("concat(trim( user_surname ), ' ', trim( user_middlename ), ' ', trim( user_givenname )) as full_name"),
            "user_login",
            "user_code",
            "user_surname",
            "user_middlename",
            "user_givenname",
            "user_email",
            "user_address",
            "user_telephone"
        ]);

        if ($keyWord != null) {
            $list = $list->where(function ($q) use ($keyWord) {
                $q = $q->where('user_login', 'like', "%$keyWord%")
                    ->orWhere('user_telephone', 'like', "%$keyWord%")
                    ->orWhere(DB::raw("concat(trim( user_surname ), ' ', trim( user_middlename ), ' ', trim( user_givenname ))"), 'like', "%$keyWord%");
            });
        }

        if ($notStudent == 'true') {
            $list = $list->where('user_level', '!=', 3);
        }

        $list = $list->offset($limit * ($page - 1))
            ->limit($limit)
            ->orderBy('id', 'DESC')
            ->get();

        if ($request->get('select2', null) == null) {
            return ResponseBuilder::Success($list, 'Thành công');
        }

        $res[] = [
            'id' => -1,
            'text' => "Tất cả",
        ];

        foreach ($list as $key => $value) {
            $res[] = [
                'id' => $value->id,
                'text' => ($value->decision_num . " - " . $value->name),
            ];
        }

        return response()->json($res, 200);
    }

    public function getCuriculumList()
    {
        $curriculum_list = DB::select("SELECT * FROM curriculum ORDER BY CAST( khoa AS DECIMAL( 3, 1 ) ) ASC");
        $result = [
            'curriculum_list' => $curriculum_list,
        ];

        return response()->json($result, 200);
    }

    public function getListStudentByCreatedAt(Request $request) {
        try {
            $rules = [
                'datetime_from' => 'required|date_format:Y-m-d H:i:s',
                'datetime_to' => 'date_format:Y-m-d H:i:s',
            ];

            $messages = [
                'datetime_from.required' => 'datetime_from không được bỏ trống',
                'datetime_from.date_format' => 'datetime_from không đúng định dạng Y-m-d H:i:s',
                'datetime_to.date_format' => 'datetime_to không đúng định dạng Y-m-d H:i:s',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if($validator->fails()) {
                $mess = $validator->errors()->first();
                return ResponseBuilder::fail($mess);
            }

            $user = User::select(
                    'user_code as student_code',
                    'user_login as student_login',
                    DB::raw("CONCAT(user_surname, ' ', user_middlename, ' ', user_givenname) as student_fullname"),
                    'user_email as student_email'
                );

            $user->where('user_level', 3);
            $user->orderBy('created_at');

            if (isset($request->datetime_to)) {
                $user->whereBetween('created_at' ,[$request->datetime_from, $request->datetime_to]);
            } else {
                $user->where('created_at' , '>=', $request->datetime_from);
            }

            $data = $user->get();

            if (count($data) == 0) {
                return ResponseBuilder::Fail("Không có sinh viên mã số hoặc email này!", []);
            }

            return ResponseBuilder::Success($data, "Success");
        } catch (\Throwable $th) {
            Log::error('getListStudentByCreatedAt: ' . $th->getFile() . ' - ' . $th->getLine() . ' - ' . $th->getMessage());
            return ResponseBuilder::Fail($th->getMessage());
        }
    }
}
