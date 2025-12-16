<style>
    th {
        font-weight: bold;
    }

</style>
<table>
    <thead>
        <tr>
            <th colspan="27" style="font-size:16px; font-style: italic;text-align:center; color:red">
                <b>D03-TS - Danh sách sinh viên tham gia BHYT</b>
            </th>
        </tr>
        <tr>
            <th rowspan="2" style="font-weight: bold;">STT</th>
            <th rowspan="2" style="font-weight: bold;">Hình thức</th>
            <th rowspan="2" style="font-weight: bold;">MSSV</th>
            <th rowspan="2" style="font-weight: bold">Lớp</th>
            <th rowspan="2" style="font-weight: bold">Họ và tên</th>
            <th rowspan="2" style="font-weight: bold">Mã số BHXH</th>
            <th colspan="2"  style="font-weight: bold;text-align:center">Ngày tháng năm sinh</th>
            <th rowspan="2" style="font-weight: bold">Mã thẻ BHYT</th>
            <th rowspan="2" style="font-weight: bold">Nữ</th>
            <th rowspan="2" style="font-weight: bold">Số CCCD/ĐDCN/HC</th>
            <th rowspan="2" style="font-weight: bold">Vùng sinh sống</th>
            <th colspan="7" style="font-weight: bold; text-align:center">Địa chỉ nơi sống</th>
            <th colspan="2" style="font-weight: bold">Nơi đăng ký khám chữa bệnh lần đầu</th>
            <th rowspan="2" style="font-weight: bold">Phương án tham gia BHYT</th>
            <th rowspan="2" style="font-weight: bold">Số biên lai</th>
            <th rowspan="2" style="font-weight: bold">Ngày biên lai/ Ngày văn bản phê duyệt (dd/mm/yyyy)</th>
            <th colspan="2" style="font-weight: bold">Hỗ trợ thêm</th>
            <th colspan="2" style="font-weight: bold">Thời hạn sử dụng thẻ</th>
            <th rowspan="2" style="font-weight: bold">Tiền lương, trợ cấp, hoặc số tiền đóng</th>
            <th rowspan="2" style="font-weight: bold">Ngày chết (Nếu giảm chết dd/mm/yyyy)</th>
            <th rowspan="2" style="font-weight: bold">Mã nhân viên thu</th>
            <th rowspan="2" style="font-weight: bold">Ghi chú</th>
        </tr>
        <tr>
            <th style="font-weight: bold;">Ngày sinh</th>
            <th style="font-weight: bold;">Chỉ có Năm sinh hoặc Tháng/Năm</th>
            <th style="font-weight: bold">Tỉnh/TP</th>
            <th style="font-weight: bold">Mã tỉnh</th>
            <th style="font-weight: bold">Quận/huyện</th>
            <th style="font-weight: bold">Mã huyện</th>
            <th style="font-weight: bold">Xã/phường</th>
            <th style="font-weight: bold">Mã xã</th>
            <th style="font-weight: bold">Số nhà, đường phố, thôn, xóm</th>
            <th style="font-weight: bold">Mã nơi KCB</th>
            <th style="font-weight: bold">Tên đơn vị KCB</th>
            <th style="font-weight: bold">Tỷ lệ NSĐP hỗ trợ (%)</th>
            <th style="font-weight: bold">Hỗ trợ khác(đồng)</th>
            <th style="font-weight: bold">Số tháng</th>
            <th style="font-weight: bold">Từ ngày</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $index=>$item)
            <tr>
                <td>{{$index}}</td>
                <td>Tăng người tham gia</td>
                <td>{{$item['student_code']}}</td>
                <td></td>
                <td>{{$item['fullname']}}</td>
                <td>{{$item['bhxh_code']}}</td>
                <td>{{$item['dob']}}</td>
                <td></td>
                <td></td>
                <td>{{$item['gender']}}</td>
                <td>{{$item['cccd']}}</td>
                <td></td>
                <td>{{$item['location_living_province_name']}}</td>
                <td>{{$item['location_living_province_id']}}</td>
                <td>{{$item['location_living_district_name']}}</td>
                <td>{{$item['location_living_district_id']}}</td>
                <td>{{$item['location_living_subdistrict_name'] }}</td>
                <td>{{$item['location_living_subdistrict_id']}}</td>
                <td>{{$item['address']}}</td>
                <td>{{$item['kcb_code']}}</td>
                <td>{{$item['kcb_name']}}</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
        @endforeach
    </tbody>
</table>
