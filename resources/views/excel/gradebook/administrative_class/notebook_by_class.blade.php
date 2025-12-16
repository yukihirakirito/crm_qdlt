<?php
    $colspan = 5 + count($grade_filter); 

?>
<table border="1" cellspacing="0" cellpadding="5" style="border-collapse: collapse; width: 100%; text-align: center; font-size: 9px;">
    <thead>
        <tr>
            <th colspan="{{$colspan}}" style="text-align: center; font-weight: bold; font-size: 14px;">
                <h3>BẢNG TỔNG HỢP KẾT QUẢ ĐIỂM QUÁ TRÌNH</h3>
            </th>
        </tr>
        <tr>
            <th colspan="{{$colspan}}" style="text-align: center; font-style: italic;">
                Lớp : <b>{{ $group->group_name }}</b> - Sĩ số: <b>{{ $students->count() }}</b> <br>
            </th>
        </tr>
        <tr>
            <th colspan="{{$colspan}}" style="text-align: center; font-style: italic;">
                Môn học: <b>{{ $group->psubject_name }}</b>
            </th>
        </tr>
        <tr>
            <th rowspan="1">STT</th>
            <th rowspan="1">Họ và tên</th>
            <th rowspan="1">Mã sinh viên</th>
            @foreach($grade_filter as $grade)
                <th colspan="{{ $grade['num_of_child_score'] }}">{{ $grade['grade_name'] }}</th>
            @endforeach
        </tr>
        {{-- <tr>
            @foreach($grade_filter as $grade)
                <th colspan="{{ $grade['num_of_child_score'] }}">{{ $grade['weight'] }} %</th>
            @endforeach
        </tr> --}}
    </thead>
    <tbody>
        @foreach($students->sortBy('user_code') as $index => $student)
            <tr>
                <td>{{$index + 1}}</td>
                <td class="">{{ optional($student->user)->fullname() }}</td>
                <td class="">{{ optional($student->user)->user_code }}</td>
                @foreach($grade_filter as $grade)
                    {{-- <td class="text-center">
                        {{$student->grade_point[$grade->id]['point'] ?? ''}}
                    </td> --}}
                    <?php 
                        $grade_point = $student->grade_point;
                        $scoreData = $grade_point[$grade->id] ? ($grade_point[$grade->id]['grade_detail'] ? $grade_point[$grade->id]['grade_detail'] : []) : [];
                        if ($grade->num_of_child_score != count($scoreData)) {
                            if (count($scoreData) > $grade->num_of_child_score) {
                                $scoreData = array_slice($scoreData, 0, $grade->num_of_child_score);
                            } else {
                                for ($i = count($scoreData); $i < $grade->num_of_child_score; $i++) {
                                    $scoreData[] = 0;
                                }
                            }
                        }
                    ?>
                    @foreach ($scoreData as $index => $childScore)
                        <td class="text-center">
                            {{ number_format($childScore ? $childScore : 0, 1) }}
                        </td>
                    @endforeach
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>