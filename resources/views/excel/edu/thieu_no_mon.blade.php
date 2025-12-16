<table class="table table-striped">
    <thead>
    <tr>
        <th>#</th>
        {{-- <th>Tên đăng nhập</th> --}}
        <th>Mã sinh viên</th>
        <th>Tổng môn học</th>
        <th>Đã học</th>
        <th>Tổng đã học</th>
        <th>Chưa đạt</th>
        <th>Tổng chưa đạt</th>
        <th>Chưa học</th>
        <th>Môn chậm kỳ</th>
        <th>Tổng chưa học</th>
        <th>Đang học</th>
        <th>Tổng đang học</th>
        <th>Thi lại</th>
        <th>Tổng thi lại</th>
    </tr>
    </thead>
    <tbody>
    @foreach($transcripts as $transcript)
        <tr>
            <td>{{ $loop->iteration }}</td>
            {{-- <td>{{ $transcript->user_login }}</td> --}}
            <td>{{ $transcript->user_code }}</td>
            <td>{{ $transcript->tong_mon_hoc }}</td>
            <td>{{ $transcript->da_hoc }}</td>
            <td>{{ $transcript->da_hoc_total }}</td>
            <td>{{ $transcript->chua_dat }}</td>
            <td>{{ $transcript->chua_dat_total }}</td>
            <td>{{ $transcript->chua_hoc }}</td>
            <td>{{ $transcript->mon_cham_ky }}</td>
            <td>{{ $transcript->chua_hoc_total }}</td>
            <td>{{ $transcript->dang_hoc }}</td>
            <td>{{ $transcript->dang_hoc_total }}</td>
            <td>{{ $transcript->thi_lai }}</td>
            <td>{{ $transcript->thi_lai_total }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
