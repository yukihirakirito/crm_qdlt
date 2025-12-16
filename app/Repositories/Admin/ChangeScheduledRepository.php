<?php

namespace App\Repositories\Admin;

use App\Exports\ChangeScheduled\ChangeScheduledExport;
use App\Models\Fu\ChangeScheduled;
use App\Models\Fu\ChangeScheduledDetail;
use App\Models\Fu\ChangeScheduledLogs;
use App\Models\Fu\Slot;
use App\Models\Fu\User;
use App\Repositories\BaseRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Mail\ChangeScheduledMail;
use TechAPI\Exception;
use Illuminate\Support\Facades\Mail;


class ChangeScheduledRepository extends BaseRepository
{
    const NEW_ORDER = 1;
    const STAFF_HANDLE_ORDER = 2;
    const FINISH_ORDER = 3;
    const CANCEL_ORDER = 0;
    public function getModel()
    {
        return ChangeScheduled::class;
    }

    public function getListOrder($request)
    {
        $listOrder  = ChangeScheduled::select(['fu_change_scheduled_service.*','fu_department.department_name'])->with(['listScheduledWannaChange'])
        ->leftJoin('fu_department', 'fu_department.id', 'fu_change_scheduled_service.department_id');

        if(isset($request->teacher)) {
            $listOrder = $listOrder->where('teacher', $request->teacher);
        }

        if(isset($request->step)) {
            $listOrder = $listOrder->where('step', $request->step);
        }

        if(isset($request->start_time)) {
            $listOrder = $listOrder->where('created_at' ,'<', $request->start_time);
        }

        $listOrder= $listOrder->paginate(20);

        return response()->json(['result' => $listOrder], 200);
    }

    public function getListDetailOrderMaGV($request)
    {
        try {
            $orderListDetailMaGV = User::query()
            ->where('user.user_level', 2)
            ->select([
                'user.id',
                'user.user_level',
                'user.user_login',
            ])->get();
            return response()->json(['orderListDetailMaGV' => $orderListDetailMaGV], 200);
        }
        catch(\Exception $exception) {
            Log::error('Có lỗi ở getListDetailOrderMaGV '. $exception->getFile(). ' '. $exception->getLine(). ' '. $exception->getMessage()) ;
            return response()->json(['message' => 'Có vấn đề khi lấy ra danh sách']);
        }
    }
    
    public function getDetailOrder($request)
    {
        $idOrder = $request->order_id;

        $detailOrder = ChangeScheduledDetail::select(['fu_change_scheduled_detail.*', 'activity.groupid'])->where('change_scheduled_order_id', $idOrder)
            ->leftJoin('activity', 'fu_change_scheduled_detail.activity_id','activity.id')
            ->get();

        return $detailOrder;
    }

    public function getHistoryOrder($request)
    {
        $idOrder = $request->order_id;

        $historyOrder = ChangeScheduledLogs::where('change_scheduled_order_id', $idOrder)->get();

        return $historyOrder;
    }

    public function getAllInfoOrder($request)
    {
        $detailOrder = $this->getDetailOrder($request);
        // $historyOrder = $this->getHistoryOrder($request);
        $slots = Slot::where('slot_id', '<', '7')->get();

        return response()->json([
            'detail' => $detailOrder,
            'slots' => $slots,
            'history' => []
        ], 200);
    }

    public function handleRegisterOrder($request)
    {

        try {
            $staff_login = auth()->user()->user_login;
            $teacher = $request->teacher;
            $infoTeacher = User::where('user_code', $teacher['teacher'])->first();
            $contentForMailing = [];

            foreach($request->detail as $key => $value) {
                ChangeScheduledDetail::where('id', $value['id'])->update([
                    'staff_user_login' => $staff_login,
                    'staff_arrange_date' => $value['staff_arrange_date'],
                    'staff_arrange_class' => $value['staff_arrange_class'],
                    'staff_arrange_teacher' => $value['staff_arrange_teacher'],
                    'staff_arrange_slot' => $value['staff_arrange_slot'],
                    'note' => $request->note
                ]);

                $contentForMailing[] = [
                    'origin_class' => $value['origin_class'],
                    'origin_scheduled' => 'Giảng viên ' . $value['origin_teacher']. ', ngày ' . $value['origin_date'] . ', ca ' . $value['origin_slot'] . ', phòng học ' . $value['origin_room'],
                    'arrange_scheduled' => 'Giảng viên ' . $value['staff_arrange_teacher']. ', ngày ' . $value['staff_arrange_date'] . ', ca ' . $value['staff_arrange_slot'] . ', phòng học ' . $value['staff_arrange_class'],
                ];
            }


            ChangeScheduled::where('id', $request->order_id)->update([
                'step' => self::FINISH_ORDER,
                'staff' => $staff_login,
                'note' => $teacher['note'],
                'closed_at' => now()
            ]);

            $this->logHistoryOrder($request->order_id, $staff_login, 3, 'Cán bộ '.$staff_login. ' đã cập nhật đơn cho giảng viên', 'Cán bộ '. $staff_login. ' đã cập nhật đơn cho giảng viên');

            $infoMailing = [
                'receiver_mail' => $infoTeacher->user_email,
                'receiver_fullname' => $infoTeacher->fullname(),
                'content' => $contentForMailing
            ];
            $this->sendMailForTeacher($infoMailing);

            return response()->json(['message' => 'Cập nhật đơn đăng ký thành công'], 200);
        }
        catch(\Exception $exception) {
            Log::error('Có lỗi ở handleRegisterOrder '. $exception->getFile(). ' '. $exception->getLine(). ' '. $exception->getMessage()) ;
            return response()->json(['message' => 'Có vấn dề khi xử lý đơn']);
        }
    }

    /**
     * @param $order_id
     * @param $step
     * @param $note
     * @param $action_note
     * @return mixed
     */
    public function logHistoryOrder($order_id, $staff_login, $step, $note, $action_note) {

        $log = ChangeScheduledLogs::insert([
            'change_scheduled_order_id' => $order_id,
            'staff_user_login' => $staff_login,
            'note' => $note,
            'action_note' => $action_note,
            'step_at_time' => $step,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return $log;
    }

    /**
     * @param $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handelCancelOrder($request): \Illuminate\Http\JsonResponse
    {
        try {
            $orderId = $request->order_id;
            $auth = Auth::user()->user_login;

            ChangeScheduled::where('id',$orderId)->update([
                'step' => self::CANCEL_ORDER
            ]);

            $note = $request->note;

            $this->logHistoryOrder($orderId, $auth, self::CANCEL_ORDER,  $note, 'Cán bộ huỷ đơn chuyển lịch');
            return response()->json(['message' => 'Huỷ đơn thành công']);

        }
        catch (\Exception $exception) {
            Log::error($exception->getMessage(). ' | ' . $exception->getFile(). ' | '. $exception->getLine());
            return response()->json(['message' => 'Đã có lỗi xảy ra trong quá trình huỷ đơn']);
        }
    }

    public function sendMailForTeacher($content) {

        self::sendMail($content, 'StaffReplyOrderChangeScheduled', session('campus_db'),$content['receiver_mail'], true);
        return true;
    }

    public function emailNoticeStaff($request)
    {
        try {
            $mail = new ChangeScheduledMail($request->data);
            $targets = $this->getUserEmailByServiceType(['service_code'=>'dang-ky-chuyen-nganh-v2'], 'adminstrativeDepartmentConfirmation', $request->campus_db);
            $dean = User::on($request->campus_db)->where('user_login', $request->data['infoTeacher']['dean'])->first();

            if(!in_array($dean->user_email, array($targets))) {
                if(isset($dean)) {
                    $targets[] = $dean->user_email;
                }
            }

            Mail::to($targets)->send($mail);
            return true;
        } catch (\Throwable $th) {
            Log::error("------------- start err emailNoticeStaff ChangeScheduled ------------");
            Log::error($th->getFile() . " : " .$th->getLine() . " : " . $th->getMessage());
            Log::error($th);
            Log::error("------------- end err emailNoticeStaff ChangeScheduled ---------------------");
        }

    }

    public function exportExcel($request)
    {
        try {
            $step_text = ['Đơn đã huỷ', 'Đơn mới đăng ký', 'Cán bộ đang xử lý', 'Đơn hoàn thành'];
            $listOrder  = ChangeScheduled::select(['fu_change_scheduled_service.*','fu_department.department_name'])->with(['listScheduledWannaChange'=> function ($query) {
                $query->leftJoin('activity', 'fu_change_scheduled_detail.activity_id', 'activity.id');
            }])

                ->leftJoin('fu_department', 'fu_department.id', 'fu_change_scheduled_service.department_id');

            if(isset($request->teacher)) {
                $listOrder = $listOrder->where('teacher', $request->teacher);
            }

            if(isset($request->step)) {
                $listOrder = $listOrder->where('step', $request->step);
            }

            if(isset($request->start_time)) {
                $listOrder = $listOrder->where('created_at' ,'<', $request->start_time);
            }

            $listOrder= $listOrder->get();

            $data = [];
            for ($i = 0; $i < count($listOrder); $i++)
            {
                $order = $listOrder[$i];
                if(isset($order->listScheduledWannaChange) && count($order->listScheduledWannaChange)>0) {
                    for ($j = 0; $j < count($order->listScheduledWannaChange); $j++) {
                        $scheduledChange = $order->listScheduledWannaChange[$j];
                        $data[] = [
                            "id" => $order->id,
                            "class" => $scheduledChange->origin_class,
                            "subject" => $scheduledChange->psubject_code,
                            "session" => $scheduledChange->course_slot,
                            "origin_date" => $scheduledChange->origin_date,
                            "origin_slot" => $scheduledChange->origin_slot,
                            "origin_room" => $scheduledChange->origin_room,
                            "origin_teacher" => $scheduledChange->origin_teacher,
                            "proposed_date" => $scheduledChange->proposed_date,
                            "proposed_slot" => $scheduledChange->proposed_slot,
                            "proposed_teacher" => $scheduledChange->proposed_teacher,
                            "staff_arrange_date" => $scheduledChange->staff_arrange_date,
                            "staff_arrange_slot" => $scheduledChange->staff_arrange_slot,
                            "staff_arrange_room" => $scheduledChange->staff_arrange_room,
                            "staff_arrange_teacher" => $scheduledChange->staff_arrange_teacher,
                            "step" => $step_text[$order->step],
                            "staff_handle" => $order->staff,
                            "note" => $order->note,
                            "teach_hour" => 2,
                            "dean" => $order->dean,
                            "department" => $order->department_name,
                            "created_at" => $order->created_at,
                            "teacher" => $order->teacher,
                            "reason" => ($order->reason_change_scheduled == "teacherDemand") ? "Nhu cầu từ phía Giảng viên" : "Thay đổi từ phía nhà trường",
                            "form" => ($order->form_change_scheduled == "rescheduled") ? "Đăng kí Chuyển lịch" : "Đăng kí dạy thay",
                        ];
                    }
                } else {
                    $data[] = [
                        "id" => $order->id,
                        "class" => '',
                        "subject" => '',
                        "session" => '',
                        "origin_date" => '',
                        "origin_slot" => '',
                        "origin_room" => '',
                        "origin_teacher" => '',
                        "proposed_date" => '',
                        "proposed_slot" => '',
                        "proposed_teacher" => '',
                        "staff_arrange_date" => '',
                        "staff_arrange_slot" => '',
                        "staff_arrange_room" => '',
                        "staff_arrange_teacher" => '',
                        "step" => $step_text[$order->step],
                        "staff_handle" => $order->staff,
                        "note" => $order->note,
                        "teach_hour" => 2,
                        "dean" => $order->dean,
                        "department" => $order->department_name,
                        "created_at" => $order->created_at,
                        "teacher" => $order->teacher,
                        "reason" => ($order->reason_change_scheduled == "teacherDemand") ? "Nhu cầu từ phía Giảng viên" : "Thay đổi từ phía nhà trường",
                        "form" => ($order->form_change_scheduled == "rescheduled") ? "Đăng kí Chuyển lịch" : "Đăng kí dạy thay",
                    ];
                }
            }
            $export = new ChangeScheduledExport($data);

            return Excel::download($export, 'export-dang-ky-chuyen-lich.xlsx');
        } catch (\Throwable $th) {
            Log::error("------------- start err exportExcel ChangeSchedule------------");
            Log::error($th->getFile() . " : " .$th->getLine() . " : " . $th->getMessage());
            Log::error($th);
            Log::error("------------- end err exportExcel ChangeSchedule---------------------");
        }

    }
}
