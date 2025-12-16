<table>
    <thead>
    <tr>
        <th style="font-weight: bold">#</th>
        <th style="font-weight: bold">Tên đăng nhập</th>
        <th style="font-weight: bold">Mã sinh viên</th>
        <th style="font-weight: bold">Mã ngành</th>
        <th style="font-weight: bold">Kì thứ</th>
        <th style="font-weight: bold">Trạng thái học</th>
        <th style="font-weight: bold">Phí học kỳ</th>
        <th style="font-weight: bold">Phí sách</th>
        <th style="font-weight: bold">Phí tiếng anh</th>
        <th style="font-weight: bold">Level tiếng anh</th>
        <th style="font-weight: bold">Chú thích tiếng anh</th>
        <th style="font-weight: bold">Miễn giảm</th>
        <th style="font-weight: bold">Bổ sung</th>
        <th style="font-weight: bold">Số tiền phải đóng</th>
        <th style="font-weight: bold">Ví học phí</th>
{{--        <th style="font-weight: bold">Tiền còn thiếu</th>--}}
        <th style="font-weight: bold">Học phí</th>
        <th style="font-weight: bold">Số lượng phí chưa hoàn thành</th>
        <th style="font-weight: bold">Số lượng phí hoàn thành</th>
        <th style="font-weight: bold">Phí tiếng anh học đi</th>
        <th style="font-weight: bold">Đã hoàn thành: {{ $result[1] }}</th>
        <th style="font-weight: bold">Chưa hoàn thành: {{ $result[2] }}</th>
    </tr>
    </thead>
    <tbody>
    @foreach($result[0] as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->user_login }}</td>
            <td>{{ $item->user_code }}</td>
            <td>{{ $item->brand_code }}</td>
            <td>{{ $item->ki_thu }}</td>
            <td>{{ $item->study_status->value }}</td>
            <td>{{ $item->hoc_ky }}</td>
            <td>{{ $item->tien_sach }}</td>
            <td>{{ $item->tieng_anh }}</td>
            <td>{{ $item->english_level }}</td>
            <td>{{ $item->note }}</td>
            <td>{{ $item->mien_giam }}</td>
            <td>{{ $item->bo_sung }}</td>
            <td>{{ $item->con_thieu }}</td>
            <td>{{ $item->study_wallet }}</td>
{{--            <td>{{ $item->con_thieu }}</td>--}}
            {{-- <td style="background-color: {{ $item->fee_status ? '#4aa356':'#e83023' }};color: #ffffff;text-align: center">{{ $item->fee_status ? 'Đã hoàn thành':'Chưa hoàn thành' }}</td> --}}
            <td>{{ $item->chua_hoan_thanh }}</td>
            <td>{{ $item->hoan_thanh }}</td>
            <td>{{ $item->english_description }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
