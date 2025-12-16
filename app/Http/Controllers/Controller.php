<?php

namespace App\Http\Controllers;

use App\Imports\DisciplineImport;
use App\Models\Ho\IpWan;
use App\Models\SystemLog;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /**
     * @param null $status
     * @param null $messages
     * @param null $data
     * @return array
     */
    public function res($status = null, $messages = null, $data = null)
    {
        return [
            'status' => $status,
            'messages' => $messages,
            'data' => $data,
        ];
    }

    public function checkIp()
    {
        $your_ip = request()->ip();
        $check = IpWan::where('ip_wan', $your_ip)->first();
        if ($check) {
            return true;
        }

        return false;
    }

    public function redirectWithStatus($type, $messages, $route = null)
    {
        return redirect($route ?? url()->previous())->with(['status' => ['type' => $type, 'messages' => $messages]]);
    }

    public function systemLog($object_name, $action, $description, $relation_login, $object_id = 0, $relation_id = 0, $nganh_cu = '', $nganh_moi = '', $brief = '', $ky_chuyen_den = 0, $ky_thu_cu = 0)
    {
        return systemLog::create([
            'actor' => Auth::user()->user_login,
            'object_name' => $object_name,
            'log_time' => now(),
            'action' => $action,
            'description' => $description,
            'relation_login' => $relation_login,
            'object_id' => $object_id,
            'relation_id' => $relation_id,
            'brief' => $brief,
            'from_ip' => request()->ip(),
            'nganh_cu' => $nganh_cu,
            'nganh_moi' => $nganh_moi,
            'ky_chuyen_den' => $ky_chuyen_den,
            'ky_thu_cu' => $ky_thu_cu,
        ]);
    }

    /**
    * Chuyển điểm số thang 10 sang thang 4
    * 
    * @param float $score Điểm số (0-10)
    * @return float Điểm thang 4
    */
    static function convertToScale4($score) {
        if (!$score) {
            return 0;
        }
        
        $score = floatval($score);
        // Thang điểm 4 theo chuẩn Việt Nam
        if ($score >= 8.5) return 4.0;  // A
        if ($score >= 8.0) return 3.7;  // B+
        if ($score >= 7.0) return 3.0;  // B
        if ($score >= 6.5) return 2.7;  // C+
        if ($score >= 5.5) return 2.0;  // C
        if ($score >= 5.0) return 1.7;  // D+
        if ($score >= 4.0) return 1.0;  // D
        return 0.0;                      // F
    }
 
     /**
      * Chuyển đổi điểm hệ 10 sang hệ chữ
      *
      */
    public function convertNumToTextGPAPoint($score) {
        if (!$score) {
            return "";
        }
        
        $score = floatval($score);
        // Thang điểm 4 theo chuẩn Việt Nam
        if ($score >= 8.5) return 'A';     //4.0
        if ($score >= 8.0) return 'B+';    //3.7
        if ($score >= 7.0) return 'B';     //3.0
        if ($score >= 6.5) return 'C+';    //2.7
        if ($score >= 5.5) return 'C';     //2.0
        if ($score >= 5.0) return 'D+';    //1.7
        if ($score >= 4.0) return 'D';     //1.0
        return 'F';                        //0.0
    }
}
