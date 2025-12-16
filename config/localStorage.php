<?php
$data = [
    'feedback' => [
        1 => [
            'title' => '<b>Faculty\'s punctuality</b> (Sự đúng giờ của giảng viên trong giờ học)',
            'name' => 'Q1',
            'options' => [
                ['title' => 'Luôn đúng giờ', 'value' => 4],
                ['title' => 'Phần lớn đúng giờ', 'value' => 3],
                ['title' => 'Ít khi đúng giờ', 'value' => 2],
                ['title' => 'Không bao giờ đúng giờ', 'value' => 1],
            ],

        ],
        2 => [
            'title' => '<b>Communication skills</b> (Kỹ năng sư phạm của giảng viên)',
            'name' => 'Q2',
            'options' => [
                ['title' => 'Tốt', 'value' => 4],
                ['title' => 'Khá', 'value' => 3],
                ['title' => 'Trung bình', 'value' => 2],
                ['title' => 'Kém', 'value' => 1],
            ],
        ],
        3 => [
            'title' => '<b>Subject coverage</b> (Đảm bảo khối lượng môn học theo chương trình)',
            'name' => 'Q3',
            'options' => [
                ['title' => 'Đảm bảo hoàn toàn', 'value' => 4],
                ['title' => 'Đảm bảo phần lớn', 'value' => 3],
                ['title' => 'Chỉ đảm bảo một phần', 'value' => 2],
                ['title' => 'Không đảm bảo', 'value' => 1],
            ],
        ],
        4 => [
            'title' => '<b>Support</b> (Hỗ trợ của giảng viên trong và ngoài giờ - trả lời Email, hướng dẫn thực hành, giải đáp thắc mắc…)',
            'name' => 'Q4',
            'options' => [
                ['title' => 'Tốt', 'value' => 4],
                ['title' => 'Khá', 'value' => 3],
                ['title' => 'Trung bình', 'value' => 2],
                ['title' => 'Kém', 'value' => 1],
            ],
        ],
        5 => [
            'title' => '<b>Factulty\'s response</b> (Đáp ứng của giảng viên về những thắc mắc của sinh viên trong giờ học)',
            'name' => 'Q5',
            'options' => [
                ['title' => 'Trả lời ngay hoặc trả lời vào cuối buổi học', 'value' => 4],
                ['title' => 'Trả lời vào buổi học sau', 'value' => 3],
                ['title' => 'Một số câu hỏi không được trả lời', 'value' => 2],
                ['title' => 'Phần lớn câu hỏi không được trả lời', 'value' => 1],
            ],
        ],
    ],
    'feedback_new_1' => [
        1 => [
            'title' => '<b>Regarding the teacher\'s interaction</b> (Sự tương tác của giảng viên)',
            'name' => 'Q1',
            'options' => [
                ['title' => 'Always (Luôn luôn)', 'value' => 4],
                ['title' => 'Mostly (Phần lớn đúng giờ)', 'value' => 3],
                ['title' => 'Rarely (Ít khi)', 'value' => 2],
                ['title' => 'Not at all punctual (Không bao giờ', 'value' => 1],
            ],

        ],
        2 => [
            'title' => '<b>Interaction skills of teacher</b> (Kỹ năng tương tác của giảng viên)',
            'name' => 'Q5',
            'options' => [
                ['title' => 'Very Good (Tốt)', 'value' => 4],
                ['title' => 'Good (Khá)', 'value' => 3],
                ['title' => 'Average (Trung bình)', 'value' => 2],
                ['title' => 'Poor (Kém)', 'value' => 1],
            ],
        ],
        3 => [
            'title' => '<b>The teacher adequately following the schedule required by the syllabus</b> (Sự hỗ trợ của giảng viên đảm bảo tiến độ môn học theo chương trình)',
            'name' => 'Q2',
            'options' => [
                ['title' => 'Fully covered (Đảm bảo hoàn toàn)', 'value' => 4],
                ['title' => 'Mostly covered (Đảm bảo phần lớn)', 'value' => 3],
                ['title' => 'Partially covered (Chỉ đảm bảo một phần)', 'value' => 2],
                ['title' => 'Not at all covered (Không đảm bảo)', 'value' => 1],
             
            ],
        ],
        4 => [
            'title' => '<b>Support from the teacher - guidance for practical exercises, answering questions</b> (Hỗ trợ của giảng viên - trả lời Email, hướng dẫn thực hành, giải đáp thắc mắc…)',
            'name' => 'Q4',
            'options' => [
                ['title' => 'Very Good (Tốt)', 'value' => 4],
                ['title' => 'Good (Khá)', 'value' => 3],
                ['title' => 'Average (Trung bình)', 'value' => 2],
                ['title' => 'Poor (Kém)', 'value' => 1],
            ],
        ],
        5 => [
            'title' => '<b>Teacher\'s response to student\'s questions</b> (Đáp ứng của giảng viên về những thắc mắc của học viên)',
            'name' => 'Q3',
            'options' => [
                ['title' => 'Answered immediately in 1 day (Trả lời ngay trong ngày)', 'value' => 4],
                ['title' => 'Answered after 1 day (Trả lời sau 1 ngày) ', 'value' => 3],
                ['title' => 'Some queries left unanswered (Một số câu hỏi không được trả lời)', 'value' => 2],
                ['title' => 'Most queries left unanswered (Phần lớn câu hỏi không được trả lời)', 'value' => 1],
            ],
        ],
    ],
    'services' => [
        [
            'title' => 'Học phí',
            'options' => [
                6 => ['title' => 'Rút số dư', 'value' => 'd', 'cost' => 0],
                7 => ['title' => 'Trừ số dư', 'value' => 'ab', 'cost' => 0],
            ]
        ],
        [
            'title' => 'Học đi',
            'options' => [
                8 => ['title' => 'Nộp bài bổ sung', 'value' => '', 'cost' => 0],
                9 => ['title' => 'Vượt kỳ', 'value' => '', 'cost' => 0],
                10 => ['title' => 'Khôi phục điểm danh', 'value' => '', 'cost' => 0],
                11 => ['title' => 'Sức khoẻ (đau, ốm)', 'value' => '', 'cost' => 0],
                12 => ['title' => 'Lớp võ đặc biệt', 'value' => '', 'cost' => 0],
            ]
        ],
        [
            'title' => 'Thi',
            'options' => [
                13 => ['title' => 'Đổi lịch thi', 'value' => '', 'cost' => 11],
                14 => ['title' => 'Phúc tra', 'value' => '', 'cost' => 22],
                15 => ['title' => 'Kiểm tra điểm thi', 'value' => '', 'cost' => 0],
                16 => ['title' => 'Cải thiện điểm', 'value' => '', 'cost' => 0],
            ]
        ],
        [
            'title' => 'Tốt nghiệp',
            'options' => [
                17 => ['title' => 'Giấy chứng nhận tốt nghiệp tạm thời', 'value' => '', 'cost' => 0],
                18 => ['title' => 'Bản sao bằng', 'value' => '', 'cost' => 0],
                19 => ['title' => 'Bản sao Bảng điểm', 'value' => '', 'cost' => 0],
                20 => ['title' => 'Phúc tra điểm thi', 'value' => '', 'cost' => 0],
                21 => ['title' => 'Ủy quyền lấy bằng TN', 'value' => '', 'cost' => 0],
            ]
        ],
    ],
];
$data = json_encode($data);
$data = json_decode($data, false);

return $data;
