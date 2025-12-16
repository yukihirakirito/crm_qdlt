@extends('layouts.admin_v1.main')
@section('title', 'Bảng điểm đối soát')
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="kt-portlet kt-portlet--mobile">
                <div class="kt-portlet__body">
                    <form action="{{ route('admin.graduation.export.bang_diem_doi_soat') }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-lg-10 col-md-12">
                                <div class="row">
                                    <div class="col-lg-4 col-md-4 form-group">
                                        <select class="form-control" name="nganh" id="nganh">
                                            <option value="">Tất cả các ngành</option>
                                            @foreach($nganh as $item)
                                                <option value="{{ $item->nganh_in_bang }}" {{ request('nganh') == $item->nganh_in_bang ? 'selected':null  }}>{{ $item->nganh_in_bang }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-lg-4 col-md-4 form-group">
                                        <select class="form-control" name="type" id="type">
                                            <option value="1">Bảng điểm đối soát</option>
                                            <option value="2">Bảng điểm(PDF)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-12">
                                <button class="btn btn-success btn-block" type="submit">Export dữ liệu</button>
                                <a href="{{ route('admin.graduation.exportSoGoc') }}" class="btn btn-primary btn-block" type="submit">Export sổ gốc</a>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
@endsection
