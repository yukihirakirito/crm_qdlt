<style>
    th {
        font-weight: bold;
    }
</style>
<table>
    <thead>
    <tr>
        <th style="font-weight: bold">#</th>
        <th style="font-weight: bold">Tên đăng nhập</th>
        <th style="font-weight: bold">Mã sinh viên</th>
        <th style="font-weight: bold">Họ và tên</th>
        <th style="font-weight: bold">Loại dịch vụ</th>
        <th style="font-weight: bold">Số tiền phải nộp</th>
        <th style="font-weight: bold">Chú thích</th>
        <th style="font-weight: bold">Chú thích phụ</th>
        <th style="font-weight: bold">Thông tin đăng ký (nếu có)</th>
        <th style="font-weight: bold">Học kỳ</th>
        <th style="font-weight: bold;color: #ff0000">Trạng thái <br>-1:Từ chối<br>0:Đang chờ<br>1:Đang xử lý<br>2:Đã hoàn tất</th>
        <th style="font-weight: bold;color: #ff0000">Thanh toán <br>0:Chưa thanh toán<br>1:Đã thanh toán</th>
        <th style="font-weight: bold;color: #ff0000">Cập nhật: Trạng thái thanh toán <br>1:Hoàn tất</th>
        <th style="font-weight: bold;">Cập nhật: Mã hoá đơn</th>
        <th style="font-weight: bold;">Cập nhật: Chú thích (nếu có)</th>
    </tr>
    </thead>
    <tbody>
    @foreach($result as $item)
        <tr>
            <td>{{ $item->id }}</td>
            <td>{{ $item->user_id }}</td>
            <td>{{ $item->user_code }}</td>
            <td>{{ $item->full_name }}</td>
            <td>{{ $item->service->title }}</td>
            <td>{{ $item->cost }}</td>
            <td>{{ $item->note }}</td>
            <td>{!! $item->log !!}</td>
            <td>{{ $item->subject }}</td>
            <td>{{ $item->term_name }}</td>
            <td>{{ $item->status }}</td>
            <td>{{ $item->payment_status }}</td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
    @endforeach
    </tbody>
</table>
