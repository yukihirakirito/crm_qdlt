@extends('layouts.admin_v1.main')
@section('title', 'Bảng điểm theo kỳ')
@section('breadcrumb')
<span class="kt-subheader__breadcrumbs-separator"></span>
<span class="text-secondary">Bảng điểm theo kỳ</a>
@endsection
@section('content')
<div class="bg-white p-3">
    <div class="row">
        <div class="col-12">
            @if (session('message', null))
                <div class="alert alert-success">
                    {{session('message')}}
                </div>
            @endif
        </div>

        <div class="col-12">
            <h5>Lọc dữ liệu</h5>

            <div class="row mt-4">
                <div class="col-3">
                    <form action="{{route('admin.grade_view.index')}}" method="get" id="term_form">
                        <div class="form-group d-flex align-items-end">
                            <select name="term_id" class="form-control" id="select_term">
                                <option value="">--- Chọn kỳ ---</option>
                                @foreach ($terms as $item)
                                    <option value="{{ $item->id }}" {{ request('term_id') == $item->id ? 'selected' : '' }}>{{ $item->term_name }}</option>                                
                                @endforeach
                            </select>
                        </div>
                    </form>
                </div>
                <div class="col-3">
                    <div class="form-group d-flex align-items-end">
                        <button type="button" class="btn btn-primary form-control" id="scoreboard">
                            <i class="fa-solid fa-download"></i> Xuất bảng điểm theo kỳ
                        </button>
                    </div>
                </div>
                <div class="col-3">
                    <div class="form-group d-flex align-items-end">
                        @if (isset($countFinishGroup) && request('term_id', null))
                            @if($countFinishGroup == 0)
                                <button type="button" class="btn btn-primary form-control" id="grade-report">
                                    <i class="fa-solid fa-download"></i> Xuất phiếu báo điểm
                                </button>
                            @else
                                <button type="button" class="btn btn-primary form-control" id="grade-report" disabled>
                                    <i class="fa-solid fa-download"></i> Xuất phiếu báo điểm
                                </button>
                            @endif
                        @else
                            <button type="button" class="btn btn-primary form-control" id="grade-report">
                                <i class="fa-solid fa-download"></i> Xuất phiếu báo điểm
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="row">
                <div class="col-8">
                    @if (isset($countFinishGroup) && request('term_id', null))
                        @if($countFinishGroup == 0)
                            <span class="text-success text-wrap">Kỳ học đã hoàn thành và đóng băng điểm. Bạn đã có thể in phiếu báo điểm. </span>
                        @else
                            <span class="">📌 Kỳ học {{$term->term_name}} có <span class="text-danger">{{$countFinishGroup}} lớp chưa hoàn thành.</span>
                            <br>
                            <span class="">⚠️ Kỳ học chưa hoàn thành. <span class="text-danger">Chưa thể in phiếu báo điểm.</span></span>
                        </span>
                        @endif
                    @endif
                </div>
                <div class="col-4">
                    @if (isset($countFinishGroup) && request('term_id', null))
                        @if ($countFinishGroup != 0 && date("Y-m-d") > $term->endday)
                            <form action="{{route('admin.grade_view.chotKy')}}" method="post">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="term_id" value="{{request('term_id', null)}}" />
                                <button class="btn btn-primary" type="submit">Chốt kỳ</button>
                            </form>
                        @endif
                    @endif
                </div>
            </div>
        </div>
        <div class="col-12 table-responsive mt-4">
            <h5 class="mb-2">Danh sách</h5>

            <table class="table table-bordered table-striped mt-4">
                <thead class="table-primary">
                    <tr>
                        <th>STT</th>
                        <th>MSSV</th>
                        <th>Họ tên</th>
                        <th>Điểm TB</th>
                        <th>Xếp loại</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($datas as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->user_code }}</td>
                            <td>{{ $item->full_name }}</td>
                            <td>{{ $item->point_avg }}</td>
                            <td>{{ $item->status }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-center">
            {!! $datas->withQueryString()->links() !!}
        </div>
    </div>
</div>


@endsection
@section('js')
<script type="application/javascript">
    document.getElementById('grade-report').addEventListener('click', function () {
        const selectedTerm = document.getElementById('select_term').value;
        
        if (!selectedTerm) {
            alert('Vui lòng chọn kỳ học trước khi xuất phiếu báo điểm.');
            return;
        }
        // <a class="text-danger" href="{{route('admin.grade_view.bangdiemky_view', ['id' => request('term_id')])}}"
        const url = `{{ route('admin.grade_view.bangdiemky_view') }}?id=${selectedTerm}`;
        window.location.href = url;
    });

    document.getElementById('scoreboard').addEventListener('click', function () {
        const selectedTerm = document.getElementById('select_term').value;
        
        if (!selectedTerm) {
            alert('Vui lòng chọn kỳ học trước khi xuất phiếu báo điểm.');
            return;
        }

        const url = `{{route('admin.grade_view.grade-by-term-export')}}?term_id=${selectedTerm}`;
        window.location.href = url;
    });

    $('#select_term').change(function () {
        $("#term_form").submit();
    });
</script>
@endsection
