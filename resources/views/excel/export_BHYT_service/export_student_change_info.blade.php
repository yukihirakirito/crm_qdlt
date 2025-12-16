<style>
    th {
        font-weight: bold;
    }

</style>
<table>
    <thead>
        <tr>
            <th colspan="27" style="font-size:16px; font-style: italic;text-align:center; color:red">
                <b>TK1-TS - TỜ KHAI THAM GIA, ĐIỀU CHỈNH THÔNG TIN BẢO HIỂM XÃ HỘI, BẢO HIỂM Y TẾ</b>
            </th>
        </tr>
        <tr>
            <th rowspan="2" style="font-weight: bold">STT trên D03</th>
            <th rowspan="2" style="font-weight: bold">MSSV</th>
            <th rowspan="2" style="font-weight: bold">Lớp</th>
            <th rowspan="2" style="font-weight: bold">Họ và tên</th>
            <th rowspan="2" style="font-weight: bold">Ngày sinh	</th>
            <th rowspan="2" style="font-weight: bold">Quốc tịch	</th>
            <th rowspan="2" style="font-weight: bold">Mã quốc tịch</th>
            <th rowspan="2" style="font-weight: bold">Dân tộc</th>
            <th rowspan="2" style="font-weight: bold">Mã dân tộc</th>
            <th rowspan="2" style="font-weight: bold">Mã số hộ gia đình</th>
            <th rowspan="2" style="font-weight: bold">Số CMND/Hộ chiếu/Thẻ căn cước</th>
            <th rowspan="2" style="font-weight: bold">Số điện thoại liên hệ</th>
            <th rowspan="2" style="font-weight: bold">Email</th>
            <th rowspan="2" style="font-weight: bold">Email trường của sinh viên</th>
            <th rowspan="2" style="font-weight: bold">Nhận sổ BHXH,thẻ BHYT bản giấy</th>
            <th colspan="6" style="font-weight: bold; text-align:center">Nơi đăng ký giấy khai sinh(hoặc nguyên quán hoặc HKTT hoặc tạm trú)</th>
            <th colspan="7" style="font-weight: bold; text-align:center">Địa chỉ nhận kết quả(nơi sinh sống)</th>
            <th rowspan="2" style="font-weight: bold">Nội dung thay đổi, yêu cầu</th>
            <th rowspan="2" style="font-weight: bold">Hồ sơ kèm theo</th>
        </tr>
        <tr>
            <th style="font-weight: bold">Tỉnh/TP</th>
            <th style="font-weight: bold">Mã tỉnh</th>
            <th style="font-weight: bold">Quận/huyện</th>
            <th style="font-weight: bold">Mã huyện</th>
            <th style="font-weight: bold">Xã/phường</th>
            <th style="font-weight: bold">Mã xã</th>
            <th style="font-weight: bold">Tỉnh/TP</th>
            <th style="font-weight: bold">Mã tỉnh</th>
            <th style="font-weight: bold">Quận/huyện</th>
            <th style="font-weight: bold">Mã huyện</th>
            <th style="font-weight: bold">Xã/phường</th>
            <th style="font-weight: bold">Mã xã</th>
            <th style="font-weight: bold">Số nhà, đường phố, thôn, xóm</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $index=>$item)
            <tr>
                <td>{{$index}}</td>
                <td>{{$item['student_code']}}</td>
                <td></td>
                <td>{{$item['fullname']}}</td>
                <td>{{$item['dob']}}</td>
                <td>{{$item['country_name']}}</td>
                <td>{{$item['country_code']}}</td>
                <td>{{$item['ethnic_name']}}</td>
                <td>{{$item['ethnic_code']}}</td>
                <td></td>
                <td>{{$item['cccd']}}</td>
                <td>{{$item['telephone']}}</td>
                <td>{{$item['email']}}</td>
                <td>{{$item['user_email']}}</td>
                <td>{{$item['bhxh_code']}}</td>
                <td>{{$item['bc_province_name']}}</td>
                <td>{{$item['bc_province_id']}}</td>
                <td>{{$item['bc_district_name']}}</td>
                <td>{{$item['bc_district_id']}}</td>
                <td>{{$item['bc_subdistrict_name'] }}</td>
                <td>{{$item['bc_subdistrict_id']}}</td>
                <td>{{$item['location_living_province_name']}}</td>
                <td>{{$item['location_living_province_id']}}</td>
                <td>{{$item['location_living_district_name']}}</td>
                <td>{{$item['location_living_district_id']}}</td>
                <td>{{$item['location_living_subdistrict_name'] }}</td>
                <td>{{$item['location_living_subdistrict_id']}}</td>
                <td>{{$item['address']}}</td>
                <td></td>
                <td></td>
            </tr>
        @endforeach
    </tbody>
</table>
