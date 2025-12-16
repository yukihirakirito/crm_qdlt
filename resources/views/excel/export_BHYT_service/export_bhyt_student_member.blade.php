<style>
    th {
        font-weight: bold;
    }

</style>
<table>
    <thead>
        <tr>
            <th colspan="34" style="font-size:16px; font-style: italic;text-align:center; color:red">
                <b>PHỤ LỤC THÀNH VIÊN HỘ GIA ĐÌNH</b>
            </th>
        </tr>
        <tr>
            <th rowspan="3" style="font-weight: bold;">STT trên DO3</th>
            <th rowspan="3" style="font-weight: bold;">MSSV</th>
            <th rowspan="3" style="font-weight: bold;">Lớp</th>
            <th rowspan="3" style="font-weight: bold">Họ và tên</th>
            <th rowspan="3" style="font-weight: bold">Ngày sinh</th>
            <th colspan="12" style="font-weight: bold; text-align:center">Thông tin hộ gia đình</th>
            <th colspan="18"  style="font-weight: bold; text-align:center">Thông tin thành viên trong hộ gia đình</th>
            <th rowspan="3" style="font-weight: bold">Ghi chú</th>
        </tr>
        <tr>
            <th rowspan="2" style="font-weight: bold">Mối quan hệ NTG với chủ hộ</th>
            <th rowspan="2" style="font-weight: bold">Số CCCD/ĐDCN</th>
            <th rowspan="2" style="font-weight: bold">Số điện thoại</th>
            <th rowspan="2" style="font-weight: bold">Loại giấy tờ</th>
            <th rowspan="2" style="font-weight: bold">Số sổ hộ khẩu(hoặc số tạm trú)</th>
            <th colspan="7" style="font-weight: bold; text-align:center">Địa chỉ thường chú(hoặc tạm trú)</th>
            <th rowspan="2" style="font-weight: bold">STT TV HGĐ</th>
            <th rowspan="2" style="font-weight: bold">Họ và tên thành viên</th>
            <th rowspan="2" style="font-weight: bold">Mã số BHXH</th>
            <th colspan="2" style="font-weight: bold">Ngày tháng năm sinh</th>
            <th rowspan="2" style="font-weight: bold">Nữ (x)</th>
            <th rowspan="2" style="font-weight: bold">Quốc tịch</th>
            <th rowspan="2" style="font-weight: bold">Mã quốc tịch</th>
            <th rowspan="2" style="font-weight: bold">Dân tộc</th>
            <th rowspan="2" style="font-weight: bold">Mã dân tộc</th>
            <th rowspan="2" style="font-weight: bold">Số CMND/Hộ chiếu/Thẻ căn cước</th>
            <th colspan="6" style="font-weight: bold; text-align:center">Nơi đăng ký giấy khai sinh</th>
            <th rowspan="2" style="font-weight: bold">Mối quan hệ thành viên với chủ Hộ</th>
        </tr>
        <tr>
            <th style="font-weight: bold">Tỉnh/TP</th>
            <th style="font-weight: bold">Mã tỉnh</th>
            <th style="font-weight: bold">Quận/huyện</th>
            <th style="font-weight: bold">Mã huyện</th>
            <th style="font-weight: bold">Xã/phường</th>
            <th style="font-weight: bold">Mã Xã</th>
            <th style="font-weight: bold">Địa chỉ hộ khẩu</th>
            <th style="font-weight: bold">Ngày sinh</th>
            <th style="font-weight: bold">Chỉ có Năm sinh hoặc Tháng/Năm</th>
            <th style="font-weight: bold">Tỉnh/TP</th>
            <th style="font-weight: bold">Mã tỉnh</th>
            <th style="font-weight: bold">Quận/huyện</th>
            <th style="font-weight: bold">Mã huyện</th>
            <th style="font-weight: bold">Xã/phường</th>
            <th style="font-weight: bold">Mã xã</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $index=>$item)
            @foreach ($item['members'] as $member)
            <tr>
                <td>{{$index}}</td>
                <td>{{$item['student_code']}}</td>
                <td></td>
                <td>{{$item['fullname']}}</td>
                <td>{{$item['dob']}}</td>
                <td>{{$item['household_relationship']}}</td>
                <td>{{$item['cccd']}}</td>
                <td>{{$item['telephone']}}</td>
                <td>Sổ hộ khẩu</td>
                <td></td>
                <td>{{$member['bc_province_name']}}</td>
                <td>{{$member['bc_province_id']}}</td>
                <td>{{$member['bc_district_name']}}</td>
                <td>{{$member['bc_district_id']}}</td>
                <td>{{$member['bc_subdistrict_name'] }}</td>
                <td>{{$member['bc_subdistrict_id']}}</td>
                <td></td>
                <td>{{$member['order_registation_book']}}</td>
                <td>{{$member['fullname']}}</td>
                <td>{{$member['bhxh_code']}}</td>
                <td>{{$member['dob']}}</td>
                <td></td>
                <td></td>
                <td>{{$member['country_name']}}</td>
                <td>{{$member['country_code']}}</td>
                <td>{{$member['ethnic_name']}}</td>
                <td>{{$member['ethnic_code']}}</td>
                <td>{{$member['cccd']}}</td>
                <td>{{$member['bc_province_name']}}</td>
                <td>{{$member['bc_province_id']}}</td>
                <td>{{$member['bc_district_name']}}</td>
                <td>{{$member['bc_district_id']}}</td>
                <td>{{$member['bc_subdistrict_name'] }}</td>
                <td>{{$member['bc_subdistrict_id']}}</td>
                <td>{{$member['household_relationship']}}</td>
                <td></td>
            </tr>
            @endforeach
        @endforeach
    </tbody>
</table>
