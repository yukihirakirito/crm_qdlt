<?php

namespace App\Http\Controllers\Admin;

use App\Models\Fee\Fee;
use App\Models\Fee\FeeDetail;
use App\Models\Fee\FeeLog;
use App\Models\Fee\Plan;
use App\Models\Fee\PlanDetail;
use App\Models\Dra\CurriCulum;
use App\Models\T7\CourseResult;
use App\Models\Fu\User;
use App\Http\Controllers\Controller;
use App\Http\DataTables\HistoryDataTable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class SystemController extends Controller
{

    public function checkDoubleCourseResult()
    {
        $sql = "select COUNT(*) as total, student_login, skill_code, pterm_name, GROUP_CONCAT(val) as val, GROUP_CONCAT(is_finish) as finish from t7_course_result where skill_code != 'VIE103' and pterm_name = 'Fall 2019' GROUP BY pterm_name, skill_code, student_login HAVING COUNT(*) > 1 ORDER BY create_time DESC";
        $result = CourseResult::select(DB::raw('COUNT(*) as total'), 'student_login', 'skill_code', 'pterm_name', DB::raw('GROUP_CONCAT(val) as val'), DB::raw('GROUP_CONCAT(is_finish) as finish'))
            ->where('skill_code', '!=', 'VIE103')
            ->where('pterm_name', 'Fall 2019')
            ->groupBy('pterm_name','skill_code','student_login')
            ->havingRaw('total > 1')
            ->groupBy('create_time')
            ->get();
        $sinh_vien_pass_1 = [];
        $sinh_vien_not_pass_1 = [];
        $sinh_vien_truot_diem_danh_1 = [];
        foreach($result as $item) {
            $arr = [];
            $item->val_arr = explode(',', $item->val);
            $item->finish_arr = explode(',', $item->finish);
            for($i=0;$i<count($item->val_arr);$i++) {
                $val = $item->val_arr[$i];
                $isFinish = $item->finish_arr[$i];
                $status = 0;
                if ($val == 0) {
                    $status = 0;
                } else if ($val == -1) {
                    $status = -1;
                } else if (($val == 0 && $isFinish == 0) or ( $val == 0 && $isFinish == 2)) {
                    $status = 0;
                } else if ($val == 1) {
                    $status = 1;
                } else if ($val == -13) {
                    $status = -13;
                } else if ($val == 4) {
                    $status = 4;
                }
                $arr[] = $status;
            }
            $item->status = $arr;
            for($z=0;$z<count($arr);$z++) {
                if ($arr[0] == 1) {
                    $sinh_vien_pass_1[] = $item;
                    break;
                } else if ($arr[0] == -1) {
                    $sinh_vien_truot_diem_danh_1[] = $item;
                    break;
                } else if ($arr[0] === 0) {
                    $sinh_vien_not_pass_1[] = $item;
                    break;
                }
            }

        }
    }

    /**
     * Datatable ajax request
     *
     * @return \Illuminate\Http\Response
     */
    public function historyDataTable(HistoryDataTable $datatable)
    {
        return $datatable->build()->toJson();
    }
}