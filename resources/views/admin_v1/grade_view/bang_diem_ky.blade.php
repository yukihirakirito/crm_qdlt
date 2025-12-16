@extends('layouts.admin_v1.main')
@section('title', 'Xuất phiếu báo điểm')
@section('breadcrumb')
<span class="kt-subheader__breadcrumbs-separator"></span>
<span class="text-secondary">Xuất phiếu báo điểm</a>
@endsection
@section('content')
<div class="bg-white p-4">
    <div>
        <div class="kt-porltet__body">
            @if($errors->any())
                <div class="alert alert-solid-danger alert-bold" role="alert">
                    <div class="alert-text">
                        @foreach($errors->all() as $error)
                            {{ $error }}<br>
                        @endforeach
                    </div>
                </div>
            @endif
            @if(session('status'))
                <div class="alert alert-{{ session('status')['type'] }} alert-bold" role="alert">
                    <div class="alert-text">{!!  session('status')['messages']  !!}</div>
                </div>
            @endif
        </div>
        <h3 class="mb-3"><b>Xuất phiếu báo điểm</b></h3>
        <p>Có tổng <span class="text-wrap text-danger">{{$tong}}</span> phiếu báo điểm cho kỳ <span class="text-danger">{{$term->term_name}}</span>, được chia thành <span class="text-wrap text-danger">{{$tong_trang}}</span>. Mỗi trang có tối đa <span class="text-wrap text-danger">{{$ipp}}</span>.</p>

        <form action="{{route('admin.grade_view.bangdiemky',['term_id'=>36, 'page' => 1])}}" class="form-inline" method="get">
            <label for="page" class="my-1 mr-2">Chọn trang:</label>
            <select name="page" id="" class="custom-select my-1 mr-sm-2 col-2">
                @for ($i = 1; $i <= $tong_trang; $i++)
                    <option value="{{$i}}">{{$i}}</option>
                @endfor
            </select>

            <input type="hidden" value="{{$term->id}}" name="term_id" >
            <button type="submit" class="btn btn-primary my-1">Xuất ra</button>
        </form>
    </div>
</div>

@endsection

