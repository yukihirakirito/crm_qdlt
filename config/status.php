<?php


return (object) [
    'trang_thai_hoc' => [
        1 => ['id' => 1, 'style' => '#28a745', 'value' => 'Đang học (DH)', 'uid' => 'DH'],
        2 => ['id' => 2, 'style' => '#dc3545', 'value' => 'Học lại (HL)', 'uid' => 'HL'],
        3 => ['id' => 3, 'style' => '#6c757d', 'value' => 'Tạm nghỉ (TN)', 'uid' => 'TN'],
        4 => ['id' => 4, 'style' => '#6c757d', 'value' => 'Bỏ học (BH)', 'uid' => 'BH'],
        5 => ['id' => 5, 'style' => '#ffc107', 'value' => 'Chờ xếp lớp (CXL)', 'uid' => 'CXL'],
        6 => ['id' => 6, 'style' => '#17a2b8', 'value' => 'Chờ tốt nghiệp (CTN)', 'uid' => 'CTN'],
        7 => ['id' => 7, 'style' => '#007bff', 'value' => 'Đã tốt nghiệp (TNG)', 'uid' => 'TNG'],
    ],
    'khong_xac_dinh' => ['style' => 'red', 'value' => 'Không xác định'],
    'fee_type' => [
        1 => 'Phí học kỳ',
        2 => 'Phí tiếng Anh',
        3 => 'Phí sách',
        4 => 'Đóng tiền',
    ],
    // 'fee_status' => [
    //     ['style' => 'red', 'value' => 'Chưa hoàn thành'],
    //     ['style' => 'green', 'value' => 'Đã hoàn thành'],
    // ],
    'xep_lop' => [
        ['style' => 'red', 'value' => 'Chưa xếp lớp'],
        ['style' => 'green', 'value' => 'Đã xếp lớp'],
    ],
    'sms_status' => [
        ['style' => 'red', 'value' => 'Đã vô hiệu hóa'],
        ['style' => 'green', 'value' => 'Kích hoạt'],
    ],
    'english_level' => [
        'ENT11' => '1.1',
        'ENT12' => '1.2',
        'ENT21' => '2.1',
        'ENT22' => '2.2',
    ],
    'payment_status' => [
        ['style' => 'btn btn-bold btn-sm btn-font-sm btn-label-danger', 'value' => 'Chưa thanh toán'],
        ['style' => 'btn btn-bold btn-sm btn-font-sm btn-label-success', 'value' => 'Đã thanh toán'],
    ],
    'grade_status' => [
        ['style' => 'btn btn-bold btn-sm btn-font-sm btn-label-danger', 'value' => 'Chưa xếp lớp'],
        ['style' => 'btn btn-bold btn-sm btn-font-sm btn-label-success', 'value' => 'Đã xếp lớp'],
    ],
    'register_status' => [
        -1 => ['style' => 'btn btn-bold btn-sm btn-font-sm btn-label-danger', 'label' => 'kt-font-danger', 'value' => 'Từ chối', 'id' => -1],
        0 => ['style' => 'btn btn-bold btn-sm btn-font-sm btn-label-brand', 'label' => 'kt-font-primary', 'value' => 'Đang chờ', 'id' => 0],
        1 => ['style' => 'btn btn-bold btn-sm btn-font-sm btn-label-warning', 'label' => 'kt-font-warning', 'value' => 'Đang xử lý', 'id' => 1],
        2 => ['style' => 'btn btn-bold btn-sm btn-font-sm btn-label-success', 'label' => 'kt-font-success', 'value' => 'Đã hoàn tất', 'id' => 2],
    ],
    'register_service_status' => [
        -1 => 'Từ chối',
        0 => 'Đang chờ',
        1 => 'Đã hoàn tất'
    ],
    'transcript_status' => [
        -4 => 'Chưa đạt',
        -3 => 'Chưa đạt',
        -2 => 'Đang học',
        -1 => 'Trượt điểm danh',
        0 => 'Chưa bắt đầu',
        1 => 'Đạt',
        'mg' => 'Miễn giảm'
    ],
    'transcript_status_style' => [
        -4 => 'danger',
        -3 => 'danger',
        -2 => 'primary',
        -1 => 'danger',
        0 => 'warning',
        1 => 'success',
        'mg' => 'secondary'
    ],
    'history_status' => [
        -1 => 'Trượt điểm danh',
        0 => 'Chưa đạt',
        1 => 'Đạt',
        -2 => 'Thiếu đầu đểm'
    ],
    'retest_plan_status_id' => [
        'cancel' => 0,
        'ready' => 1,
        'tested' => 2,
        'sync_point' => 3
    ]
];
