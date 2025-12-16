<div style="margin: auto;">
    <h1 style="text-align: center">THÔNG BÁO NỘP HỌC PHÍ CHUYỂN NGÀNH KỲ FALL 2020</h1>
    <table width="100%">
    <tr>
        <td>Kính gửi sinh viên: <b>{{$fee->full_name}}</b></td>
        <td>MSSV: {{$fee->user_code}}</td>
    </tr>
    </table>
    <p>Theo kế hoạch của phòng Quản lý Đào tạo, dự kiến, học kỳ Fall 2020 sẽ bắt đầu từ ngày 14/09/2020</p>
    <p>Phòng Hành chính gửi tới em số tiền học cần nộp kỳ Fall2020 như sau:</p>
    <ul style="list-style-type: none">
        <li>1. Kỳ học dự kiến: {{$data->ki_thu}}</li>
        <li>2. Thông tin tài chính kỳ FALL 2020</li>
    </ul>
    <table width="100%" border="1" style="border-collapse: collapse;">
        <tr>
            <th>STT</th>
            <th>Nội dung</th>
            <th>Số tiền (VNĐ)</th>
        </tr>
        <tr>
            <td>1</td>
            <td>Học phí định mức kỳ FALL 2020</td>
            <td style="text-align: center">{{number_format($data->amount - $fee->study_wallet)}}</td>
        </tr>
        <tr>
            <td>2</td>
            <td>Số tiền nhà trường hỗ trợ</td>
            <td style="text-align: center">0</td>
        </tr>
        <tr>
            <td>3</td>
            <td>Giải ngân (nếu có)</td>
            <td style="text-align: center">0</td>
        </tr>
        <tr>
            <td>4</td>
            <td>Học phí SV cần nộp kỳ này (4=1-2-3)</td>
            <td style="text-align: center">{{number_format($data->amount - $fee->study_wallet)}}</td>
        </tr>
    </table>
    <ul style="list-style-type: none">
        <li>3. Thời hạn nộp tiền: Từ 25/8/2020 đến 10/09/2020</li>
        <li>4. Hình thức nộp: Sinh viên lựa chọn các hình thức nộp tiền dưới đây:</li>
    </ul>
    <table width="100%" border="1" style="border-collapse: collapse;">
        <tr>
            <th>STT</th>
            <th>Hình thức nộp tiền</th>
            <th>Hướng dẫn chi tiết</th>
            <th>Lưu ý</th>
        </tr>
        <tr>
            <td>1</td>
            <td>QUA APP VIETTEL PAY</td>
            <td>Vào App ViettelPay => search => Chọn Thanh toán học phí => Nhập mã số SV => Thanh toán</td>
            <td rowspan="3">Cách này nhanh, chính xác, tiết kiệm thời gian và không mất phí chuyển tiền
                Tiền sẽ được cập nhật lên hệ thống vào 12h ngày làm việc hôm sau
            </td>
        </tr>
        <tr>
            <td>2</td>
            <td>NỘP TIỀN MẶT TẠI QUẦY GIAO DỊCH VIETTEL PAY</td>
            <td>Ra quầy đọc Mã số sinh viên => Nhân viên sẽ kiểm tra số tiền trên hóa đơn => Nộp tiền thanh toán hóa đơn đó</td>
        </tr>
        <tr>
            <td>3</td>
            <td>Qua cổng thanh toán DNG:https://dngcorp.vn/Invoice</td>
            <td>Truy cập link: https://dngcorp.vn/Invoice
                =>Nhập MSSV => Chọn phương thức thanh toán =>Nhập thông tin tài khoản thanh toán => Thanh toán
            </td>
        </tr>
        <tr>
            <td>4</td>
            <td>Qua App BIDV (SmartBanking BIDV) hoặc internet banking BIDV</td>
            <td>+ Chọn mục: Thanh toán hóa đơn<br>
                + Chọn Học phí<br>
                + Chọn Đại học<br>
                + Nhập mã sinh viên (Lưu ý mã sinh viên ghi liền và phần chữ phải viết in hoa (ví dụ: PH12345)
            </td>
            <td rowspan="2">
                Sinh viên thực hiện nộp học phí qua App BIDV và thanh toán hóa đơn tại hệ thống ngân hàng BIDV sau ngày 26/8/2020
            </td>
        </tr>
        <tr>
            <td>5</td>
            <td>Thanh toán hóa đơn tại hệ thống ngân hàng BIDV</td>
            <td>Đến các phòng giao dịch ngân hàng BIDV => Đọc MSSV, số ĐT => Nộp tiền thanh toán hóa đơn.</td>
        </tr>
    </table>
    <ul>
        <li>Thời gian nhận sách từ 14/9/2020 đến 30/9/2020</li>
        <li>Các trường hợp không nộp học phí đúng thời gian quy định được coi như tự nguyện thôi học</li>
        <li>Sinh viên đã thôi học có nguyện vọng tiếp tục học phải làm thủ tục nhập học lại (Đơn xin nhập học lại + Phí nhập học lại : 500.000đ)</li>
        <li>SV có thắc mắc hoặc cần hỗ trợ thêm thông tin, vui lòng gọi ĐT số 024 7300 1955 ấn chọn nhánh 3 trong giờ hành chính để được hướng dẫn hoặc gửi tới email thaodp@fe.edu.vn</li>
        <li>Theo quy định để được tiếp tục hưởng ưu đãi học phí cho kỳ FA2020 em cần bổ sung <b>Bản xác nhận đang làm việc của người thân/giấy xác nhận sinh viên của anh/chị em đang học tại FE</b>. Nếu không nộp thì chế độ ưu đãi học phí sẽ tạm dừng từ kỳ FA2020. Thời hạn nộp hồ sơ: Trước 17h ngày 31/8/2020</li>
    </ul>
    <b>Phòng Hành chính trân trọng thông báo.</b>
</div>
