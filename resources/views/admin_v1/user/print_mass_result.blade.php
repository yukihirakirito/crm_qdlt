<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Mass Print</title>
    <style>
        .card {
            background: #ccc;
            font-size: 20px;
            width: 9cm;
            height: 5.5cm;
            border: 1.5px solid #222;
            float: left;
            margin: 20px 10px 0 20px;
            position: relative;

        }

        .card > img {
            width: 100%;
            height: 100%;
            top: 0px;
            position: absolute;
        }

        .card h1 {
            position: absolute;
            top: 2.6cm;
            z-index: 1;
            font-size: 14px;
            margin-left: 2cm;
            font-style: bold;
        }

        .card h2 {
            position: absolute;
            top: 3.5cm;
            width: 4cm;
            height: 3cm;
            z-index: 2;
            font-size: 11px;
            font-weight: normal;
            font-family: Arial, helvetica, sans-serif;
            margin-left: 2cm;
        }

        .card h3, .card h4 {
            position: absolute;
            top: 4.5cm;
            z-index: 3;
            font-size: 12px;
            margin-left: 2cm;
            text-transform: uppercase;
            font-family: Arial, helvetica, sans-serif;
            font-size: 12px;
        }

        .card h4 {
            margin-left: 6.7cm;
            top: 4.4cm;
        }

        .card h5 img {
            position: absolute;
            margin-left: 6.29cm;
            top: 1.6cm;
            z-index: 5;
            width: 2.2cm;
            max-height: 110px;
        }

        hr {
            page-break-after: always
        }
    </style>
</head>
<body>
    @foreach($cards as $card)
    <div class="card">
        <div>

            <h1>{{$card->user_surname}} {{$card->user_middlename}} {{$card->user_givenname}}</h1>
        </div>
        <div><h2>{{$card->brand_name}}</h2></div>
        <div><h3>HẠN ĐẾN: {{$expire}}</h3></div>
        <div><h4>{{$card->user_code}}</h4></div>
        <div><h5><img src="http://localhost:8000/user/{{strtolower(mb_substr($card->user_code,0,2))}}/{{$card->user_code}}.jpg" alt="Photo"></h5></div>
        <img src="http://localhost:8000/ctsinhvien/idcard-fixed_full.png" alt="Background">
    </div>
        @endforeach
</body>
</html>
