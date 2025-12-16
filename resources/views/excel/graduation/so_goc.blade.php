<table>
    <thead>
    <tr>
        <th>STT</th>
        <th>Mã sinh viên</th>
        <th>Họ và tên</th>
        <th>Fullname</th>
        <th>Ngày tháng năm sinh</th>
        <th>Month</th>
        <th>Day</th>
        <th>th/rd/st/nd</th>
        <th>Year</th>
        <th>Quê quán</th>
        <th>Giới tính</th>
        <th>Mr./Ms.</th>
        <th>Dân tộc</th>
        <th>Quốc tịch</th>
        <th>Ngành/Nghề đào tạo</th>
        <th>Danh hiệu</th>
        <th>Major</th>
        <th>Năm tốt nghiệp</th>
        <th>Xếp loại tốt nghiệp</th>
        <th>Graduation grade</th>
        <th>Hình thức đào tạo</th>
        <th>Model of Study</th>
        <th>Quyết định công nhận tốt nghiệp</th>
        <th>Số hiệu bằng tốt nghiệp</th>
        <th>Số vào sổ gốc cấp bằng tốt nghiệp</th>
        <th>Reference number</th>
        <th>Người nhận bằng ký và ghi rõ họ tên</th>
        <th>Ghi chú</th>
    </tr>
    </thead>
    <tbody>
    @foreach($data as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->user_code }}</td>
            <td>{{ $item->full_name }}</td>
            <td style="text-transform: capitalize;">{{ $item->name_en }}</td>
            <td>{{ $item->dob_trans_vi }}</td>
            <td>{{ $item->dob->format('F') }}</td>
            <td>{{ $item->dob->format('d') }}</td>
            <td>{{ $item->dob->format('S') }}</td>
            <td>{{ $item->dob->format('Y') }}</td>
            <td></td>
            <td>{{ $item->gender}}</td>
            <td>{{ $item->gender == 'Nam' ? 'Mr.':'Ms.' }}</td>
            <td>{{ $item->dan_toc }}</td>
            <td>Việt Nam</td>
            <td>{{ $item->nganh_in_bang }}</td>
            @if ($campaign->Legal_entity == 1)
                <td>DANH HIỆU KỸ SƯ THỰC HÀNH</td>
            @else
                <td>DANH HIỆU CỬ NHÂN THỰC HÀNH</td>
            @endif
            <td>{{ $item->nganh_in_bang_en }}</td>
            <td>{{ $item->nam_tot_nghiep }}</td>
            <td>{{ $item->loai_tot_nghiep }}</td>
            <td>{{ $item->loai_tot_nghiep_en }}</td>
            <td>Chính quy</td>
            <td>Full-time</td>
            <td>{{ $item->so_quyet_dinh }}</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
    @endforeach
    </tbody>
</table>
