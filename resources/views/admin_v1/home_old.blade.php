@extends('layouts.admin_v1.main')
@section('title', 'Bảng điều khiển')
@php
    $menu=[
        (object)[
            'title'=>'Người dùng',
            'icon'=>'flaticon-users-1',
            'data'=>[
                (object)[
                    'title'=>'Quản lý người dùng',
                    'slug'=>'admin.user'
                ],
                (object)[
                    'title'=>'Quản lý phản hồi',
                    'slug'=>'admin.feedback'
                ],
                  (object)[
                    'title'=>'Mật khẩu ban đầu (X)',
                    'slug'=>'admin.user'
                ],
                  (object)[
                    'title'=>'In thẻ hàng loạt',
                    'slug'=>'admin.user.print_form'
                ],
                  (object)[
                    'title'=>'Cập nhật trạng thái sinh viên',
                    'slug'=>'admin.dropout'
                ],
                  (object)[
                    'title'=>'Khen thưởng,kỷ luật',
                    'slug'=>'admin.discipline'
                ],
            ]
        ],
        (object)[
            'title'=>'Lịch',
            'icon'=>'flaticon-calendar-2',
            'data'=>[
                (object)[
                    'title'=>'Lịch',
                    'slug'=>'admin.activity.index'
                ],
                  (object)[
                    'title'=>'Lịch thi thực hành (X)',
                    'slug'=>'admin.activity.index'
                ],
                  (object)[
                    'title'=>'Lịch thi giữa kỳ/cuối kỳ *',
                    'slug'=>'admin.activity.index'
                ],
                  (object)[
                    'title'=>'Check phòng trống xếp lớp *',
                    'slug'=>'admin.activity.index'
                ],
                  (object)[
                    'title'=>'Check trùng lịch sinh viên *',
                    'slug'=>'admin.activity.index'
                ],

                  (object)[
                    'title'=>'Import giảng viên 2 vào lớp *',
                    'slug'=>'admin.activity.index'
                ],

                  (object)[
                    'title'=>'Xóa lịch thi *',
                    'slug'=>'admin.activity.index'
                ],
            ]
        ],
        (object)[
            'title'=>'Đào tạo',
            'icon'=>'flaticon-event-calendar-symbol',
            'data'=>[
                (object)[
                    'title'=>'Quản lý môn học/lịch trình học *',
                    'slug'=>'admin.user'
                ],
                (object)[
                    'title'=>'Quản lý khóa học *',
                    'slug'=>'admin.user'
                ],
                  (object)[
                    'title'=>'Lớp',
                    'slug'=>'admin.group.index'
                ],
                  (object)[
                    'title'=>'Sổ điểm *',
                    'slug'=>'admin.user'
                ],
                  (object)[
                    'title'=>'Sổ điểm (V2)',
                    'slug'=>'admin.activity.index'
                ],
                  (object)[
                    'title'=>'Môn tiên quyết *',
                    'slug'=>'admin.user'
                ],

                  (object)[
                    'title'=>'Quản lý lên kỳ *',
                    'slug'=>'admin.user'
                ],
                  (object)[
                    'title'=>'Thông báo Pop-up *',
                    'slug'=>'admin.user'
                ],
                  (object)[
                    'title'=>'Quản lý GDQP *',
                    'slug'=>'admin.user'
                ],
            ]
        ],
        (object)[
            'title'=>'Học vụ',
            'icon'=>'flaticon-book',
            'data'=>[
                (object)[
                    'title'=>'Check nợ, thiếu môn(V2)',
                    'slug'=>'admin.edu.thieu_no_mon'
                ],
                (object)[
                    'title'=>'Cập nhật môn thay thế *',
                    'slug'=>'admin.user'
                ],
                  (object)[
                    'title'=>'Danh sách sinh viên môn thay thế *',
                    'slug'=>'admin.user'
                ],
                  (object)[
                    'title'=>'Cập nhật miễn giảm môn học *',
                    'slug'=>'admin.user'
                ],
                  (object)[
                    'title'=>'Check miễn giảm môn học *',
                    'slug'=>'admin.user'
                ],
                  (object)[
                    'title'=>'Tách điểm - Trả nợ môn cha *',
                    'slug'=>'admin.user'
                ],

                  (object)[
                    'title'=>'Cập nhật danh sách sinh viên học vượt kỳ *',
                    'slug'=>'admin.user'
                ],

                  (object)[
                    'title'=>'Check xếp lớp môn đã qua *',
                    'slug'=>'admin.user'
                ],
                  (object)[
                    'title'=>'Danh sách miễn giảm môn *',
                    'slug'=>'admin.user'
                ],

            ]
        ],
        (object)[
            'title'=>'Khác',
            'icon'=>'flaticon-settings-1',
            'data'=>[
                (object)[
                    'title'=>'Khu *',
                    'slug'=>'admin.user'
                ],
                    (object)[
                    'title'=>'Phòng *',
                    'slug'=>'admin.user'
                ],
                (object)[
                    'title'=>'Kỳ *',
                    'slug'=>'admin.user'
                ],
                  (object)[
                    'title'=>'Ca học *',
                    'slug'=>'admin.user'
                ],
                  (object)[
                    'title'=>'Cấu hình',
                    'slug'=>'admin.user'
                ],
            ]
        ],
        (object)[
            'title'=>'Báo cáo',
            'icon'=>'flaticon-diagram',
            'data'=>[
                (object)[
                    'title'=>'Báo cáo đào tạo *',
                    'slug'=>'admin.user'
                ],
                (object)[
                    'title'=>'Báo cáo sinh viên kỳ *',
                    'slug'=>'admin.user'
                ],
                  (object)[
                    'title'=>'Thống kê lượt học chi tiết *',
                    'slug'=>'admin.user'
                ],
                  (object)[
                    'title'=>'Thống kê số tiết giảng dạy *',
                    'slug'=>'admin.user'
                ],
                 (object)[
                    'title'=>'Thống kê giờ giảng *',
                    'slug'=>'admin.user'
                ],
                 (object)[
                    'title'=>'Danh sách học lại *',
                    'slug'=>'admin.user'
                ],
                 (object)[
                    'title'=>'Chuyển cơ sở *',
                    'slug'=>'admin.user'
                ],
                 (object)[
                    'title'=>'Lịch sử học theo khóa *',
                    'slug'=>'admin.user'
                ],
                 (object)[
                    'title'=>'Báo cáo đánh giá feedback của giảng viên *',
                    'slug'=>'admin.check_feedback_block.get_group'
                ],
                 (object)[
                    'title'=>'Báo cáo học phí *',
                    'slug'=>'admin.user'
                ],
            ]
        ],
        (object)[
            'title'=>'Nhập',
            'icon'=>'flaticon-multimedia-4',
            'data'=>[
                (object)[
                    'title'=>'Nhập lịch *',
                    'slug'=>'admin.user'
                ],
                (object)[
                    'title'=>'Nhập sinh viên cho lớp môn *',
                    'slug'=>'admin.user'
                ],
                  (object)[
                    'title'=>'Nhập sinh viên cho lớp (SG - HN) *',
                    'slug'=>'admin.user'
                ],
                  (object)[
                    'title'=>'Nhập điểm *',
                    'slug'=>'admin.user'
                ],
                 (object)[
                    'title'=>'Xóa sinh viên của lớp-môn *',
                    'slug'=>'admin.user'
                ],
                 (object)[
                    'title'=>'Xếp tay nhiều môn cho 1 SV *',
                    'slug'=>'admin.user'
                ],
                 (object)[
                    'title'=>'Import miễn giảm tập trung *',
                    'slug'=>'admin.user'
                ],

            ]
        ],
        (object)[
            'title'=>'Xuất ra',
            'icon'=>'flaticon-file-2',
            'data'=>[
                (object)[
                    'title'=>'Phiếu báo điểm *',
                    'slug'=>'admin.user'
                ],
                (object)[
                    'title'=>'Phiếu báo điểm theo mã *',
                    'slug'=>'admin.user'
                ],
                  (object)[
                    'title'=>'Thông tin điểm danh *',
                    'slug'=>'admin.user'
                ],
                  (object)[
                    'title'=>'Tình hình đi học *',
                    'slug'=>'admin.user'
                ],
                (object)[
                    'title'=>'DSSV phải học lại *',
                    'slug'=>'admin.user'
                ],
                (object)[
                    'title'=>'Bảng điểm theo kì, khóa *',
                    'slug'=>'admin.user'
                ],
                (object)[
                    'title'=>'Export data CTSV *',
                    'slug'=>'admin.user'
                ],
                (object)[
                    'title'=>'Export data group CTSV *',
                    'slug'=>'admin.user'
                ],
                (object)[
                    'title'=>'Export XNSV *',
                    'slug'=>'admin.user'
                ],
                (object)[
                    'title'=>'Quản lý đăng ký online *',
                    'slug'=>'admin.user'
                ],
            ]
        ],
        (object)[
            'title'=>'Khác',
            'icon'=>'flaticon-calendar-2',
            'data'=>[
                (object)[
                    'title'=>'Lịch trình *',
                    'slug'=>'admin.user'
                ],
                (object)[
                    'title'=>'Danh sách sinh viên *',
                    'slug'=>'admin.user'
                ],
                  (object)[
                    'title'=>'Cập nhật lại lịch trình sinh viên *',
                    'slug'=>'admin.user'
                ],
                  (object)[
                    'title'=>'Import Chuyển ngành',
                    'slug'=>'admin.user'
                ],
                 (object)[
                    'title'=>'Import cập nhật lịch trình *',
                    'slug'=>'admin.user'
                ],
            ]
        ],
        (object)[
            'title'=>'SMS',
            'icon'=>'flaticon2-phone',
            'data'=>[
                (object)[
                    'title'=>'Lịch sử tin nhắn theo yêu cầu *',
                    'slug'=>'admin.user'
                ],
                (object)[
                    'title'=>'Quản lý tài khoản *',
                    'slug'=>'admin.user'
                ],
                  (object)[
                    'title'=>'Đăng ký tài khoản mới *',
                    'slug'=>'admin.user'
                ],
                  (object)[
                    'title'=>'Import tài khoản hàng loạt *',
                    'slug'=>'admin.user'
                ],
                  (object)[
                    'title'=>'Gửi tin nhắn lớp *',
                    'slug'=>'admin.user'
                ],
                 (object)[
                    'title'=>'Gửi tin nhắn (CSV) *',
                    'slug'=>'admin.user'
                ],
                 (object)[
                    'title'=>'Gửi tin nhắn học phí (CSV) - NEW *',
                    'slug'=>'admin.user'
                ],
                 (object)[
                    'title'=>'Duyệt tin nhắn gửi đi *',
                    'slug'=>'admin.user'
                ],
                 (object)[
                    'title'=>'Chăm sóc sinh viên *',
                    'slug'=>'admin.user'
                ],
                 (object)[
                    'title'=>'Lịch sử tin nhắn chủ động *',
                    'slug'=>'admin.user'
                ],
            ]
        ],

          (object)[
            'title'=>'SMS học phí',
            'icon'=>'flaticon2-phone',
            'data'=>[
                (object)[
                    'title'=>'Nhập thông tin kế hoạch nộp học phí *',
                    'slug'=>'admin.user'
                ],
                (object)[
                    'title'=>'Nhập thông tin học phí đã nộp *',
                    'slug'=>'admin.user'
                ],
                  (object)[
                    'title'=>'Dữ liệu SMS học phí *',
                    'slug'=>'admin.user'
                ],
                (object)[
                    'title'=>'Cache data SMS CTSV *',
                    'slug'=>'admin.user'
                ],
                (object)[
                    'title'=>'Dữ liệu tin nhắn *',
                    'slug'=>'admin.user'
                ],
                (object)[
                    'title'=>'Gửi duyệt TN CTSV *',
                    'slug'=>'admin.user'
                ],
                (object)[
                    'title'=>'Xuất file csv SMS *',
                    'slug'=>'admin.user'
                ],
                (object)[
                    'title'=>'Xuất file csv SMS detail *',
                    'slug'=>'admin.user'
                ],
                (object)[
                    'title'=>'Gửi duyệt TN CSV *',
                    'slug'=>'admin.user'
                ],
            ]
        ],
          (object)[
            'title'=>'Tốt nghiệp',
            'icon'=>'flaticon-medal',
            'data'=>[
                (object)[
                    'title'=>'Đợt tốt nghiệp',
                    'slug'=>'admin.graduation.campaign'
                ],
                (object)[
                    'title'=>'Import thực tập *',
                    'slug'=>'admin.user'
                ],
                  (object)[
                    'title'=>'Import điểm lý thuyết & thực hành *',
                    'slug'=>'admin.user'
                ],

            ]
        ],
          (object)[
            'title'=>'Thống kê - Tổ chức trả nợ môn',
            'icon'=>'flaticon-file-2',
            'data'=>[
                  (object)[
                    'title'=>'Check phòng trống',
                    'slug'=>'admin.user'
                ],
                  (object)[
                    'title'=>'Check sinh viên nợ theo môn',
                    'slug'=>'admin.user'
                ],
                 (object)[
                    'title'=>'DSSV trả nợ môn theo kỳ',
                    'slug'=>'admin.user'
                ],
            ]
        ],

          (object)[
            'title'=>'Quản lý các loại đăng ký của sinh viên',
            'icon'=>'flaticon-file-2',
            'data'=>[
                (object)[
                    'title'=>'Quản lý đăng ký mua sách tiếng Anh *',
                    'slug'=>'admin.user'
                ],
                (object)[
                    'title'=>'Quản lý đăng ký môn học lại',
                    'slug'=>'admin.user'
                ],
                  (object)[
                    'title'=>'Chuyển ngành dự kiến',
                    'slug'=>'admin.user'
                ],

            ]
        ],
    ];
    if(auth()->user()->user_level === 2){
        $menu = [];
    }
@endphp
@section('content')
    <!-- Create by Văn Trí -->
    <div class="row">
        @foreach($menu as $card)
            <div class="col-4">
                <div class="kt-portlet">
                    <div class="kt-portlet__body" style="height: 280px;">
                        <div class="row">
                            <div class="col-3">
                                <i class="{{$card->icon}}" style="font-size: 3rem;color:#5d78ff"></i>
                                <p style="text-decoration: underline;font-weight: bold">{{$card->title}}</p>
                            </div>
                            <div class="col-9">
                                <ul>
                                    @foreach($card->data as $c)
                                        @if(isset($c->id))
                                            <li><a href="{{route($c->slug,$c->id)}}">{{$c->title}}</a></li>
                                        @else
                                            <li><a href="{{route($c->slug)}}">{{$c->title}}</a></li>
                                        @endif
                                    @endforeach
                                </ul>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

    </div>
@endsection
