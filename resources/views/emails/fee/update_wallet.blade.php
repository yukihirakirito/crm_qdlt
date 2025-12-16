<body style="background-color: #eeeeee;padding: 15px">
<div style="margin:auto;background-color: #ffffff;width: 500px;padding: 10px;border-top: 2px solid #e37c41">
    <img stlye="text-align:center" src="{{ $message->embed(public_path(config('app.logo_path'))) }}" width="120" alt="logo">
    <p>
        Xin chào <b>{{$data->full_name}}</b>,<br>
        Số dư tại ví <b>{{$data->wallet_name}}</b> của bạn đã thay đổi, số dư hiện tại là: <b>{{number_format($data->amount)}} VND</b><br>
        Nội dung(nếu có): {{$data->description}}
    </p>
    <hr style="border-top: 1px solid">
    <div style="font-style: italic">
        <span>Lưu ý: đây là email tự động vui lòng không phản hồi lại email này, mọi thắc mắc xin liên hệ phòng dịch vụ sinh viên qua số điện thoại bên dưới</span><br>
    </div>
    <strong>
        <span style="color: #000000; font-family: arial, helvetica, sans-serif;">
            Phòng dịch vụ: <a href="mailto:{{ config('app.logo_path')}}"></a>    (Hotline: {{ config('app.support_hotline') }})
        </span>
    </strong>
    </div>
</div>
</body>

