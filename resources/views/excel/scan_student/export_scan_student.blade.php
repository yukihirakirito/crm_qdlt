<style>
    th {
        font-weight: bold;
    }

</style>
<table class="table table-striped table-hover" style="width:100%">
    <thead>
        <tr>
            <th style="vertical-align: middle; text-align: center; font-weight: bold;" rowspan="2">MSSV</th>
            <th style="vertical-align: middle; text-align: center; font-weight: bold; width: 2vh;" rowspan="2">Trạng thái hiện tại</th>
            <th style="vertical-align: middle; text-align: center; font-weight: bold; width: 7vh;" colspan="2">Đơn học lại trong kỳ / đơn thi lại trong kỳ - chưa xếp được lớp</th>
            <th style="vertical-align: middle; text-align: center; font-weight: bold; width: 7vh;" colspan="2">Lượt học lại trong kỳ / Lượt thi lại trong kỳ - có trong kỳ</th>
            <th style="vertical-align: middle; text-align: center; font-weight: bold; width: 3vh;" rowspan="2">Trạng thái cần chuyển về</th>
        </tr>
        <tr>
            <th style="vertical-align: middle; text-align: center; font-weight: bold; width: 3.5vh" colspan="1">Đơn học lại</th>
            <th style="vertical-align: middle; text-align: center; font-weight: bold; width: 3.5vh" colspan="1">Đơn thi lại</th>
            <th style="vertical-align: middle; text-align: center; font-weight: bold; width: 3.5vh" colspan="1">Lượt học lại</th>
            <th style="vertical-align: middle; text-align: center; font-weight: bold; width: 3.5vh" colspan="1">Lượt thi lại</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $student)
            <tr>
                <td style="vertical-align: middle; text-align: center;">{{ $student['user_code'] }}</td>
                <td style="vertical-align: middle; text-align: center;">
                    @php 
                        switch ($student['study_status']) {
                            case 3:
                                echo 'TN1';
                                break;
                            case 10:
                                echo 'TN2';
                                break;
                            case 11:
                                echo 'TN3';
                                break;
                        }
                    @endphp
                </td>
                <td style="vertical-align: middle; text-align: center;">{{ $student['register_service'] }}</td>
                <td style="vertical-align: middle; text-align: center;">{{ $student['register_turn_retest'] }}</td>
                <td style="vertical-align: middle; text-align: center;">{{ $student['turn_learn_again'] }}</td>
                <td style="vertical-align: middle; text-align: center;">{{ $student['turn_retest'] }}</td>
                <td style="vertical-align: middle; text-align: center;">
                    @php 
                        switch ($student['status_true']) {
                            case 3:
                                echo 'TN1';
                                break;
                            case 10:
                                echo 'TN2';
                                break;
                            case 11:
                                echo 'TN3';
                                break;
                        }
                    @endphp
                </td>
            </tr>
        @endforeach
    </tbody>
</table>