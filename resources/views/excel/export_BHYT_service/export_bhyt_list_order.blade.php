<style>
    th {
        font-weight: bold;
    }

</style>
<table>
    <thead>
        <tr>
            <th colspan="11" style="font-size:16px; font-style: italic;text-align:center; color:red">
                <b>Danh sách sinh viên tham gia BHYT</b>
            </th>
        </tr>
        <tr>
            <th  style="font-weight: bold;">#ID</th>
            <th  style="font-weight: bold;">Mã sinh viên</th>
            <th  style="font-weight: bold">Họ và tên</th>
            <th  style="font-weight: bold">Đợt đăng ký</th>
            <th  style="font-weight: bold;">Kỳ</th>
            <th style="font-weight: bold">Phí đăng ký</th>
            <th  style="font-weight: bold">Ngày đăng ký</th>
            <th style="font-weight: bold">Ghi chú của cán bộ</th>
            <th style="font-weight: bold">Ghi chú của sinh viên</th>
            <th style="font-weight: bold">Trạng thái thanh toán</th>
            <th style="font-weight: bold;">Trạng thái dịch vụ</th>
            <th style="font-weight: bold;">Ngày close đơn</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $index=>$item)
            <tr>
                <!-- Thông tin chung sinh viên -->
                <td >{{$item['id']}}</td>
                <td >{{$item['student_code']}}</td>
                <td >{{$item['fullname']}}</td>
                <td >{{$item['available_registration_period_name']}}</td>
                <td >{{$item['term_name']}}</td>
                <td >{{$item['fee'] }}</td>
                <td >{{ date('d/m/Y',strtotime($item['created_at'])) }}</td>
                <td >{{$item['staff_note']}}</td>
                <td >{{$item['student_note']}}</td>
                <td >{{$item['payment_status_name']}}</td>
                <td >{{$item['status_name']}}</td>
                <td >{{$item['paid_time']}}</td>
            </tr>
        @endforeach
    </tbody>
</table>
