@extends('layouts.admin_v1.main')
@section('title', 'Chi tiết hoạt động')
@section('content')

    <div class="kt-portlet kt-portlet--last kt-portlet--head-lg kt-portlet--responsive-mobile" id="kt_page_portlet">
        <div class="kt-portlet__head kt-portlet__head--lg" style="">
            <div class="kt-portlet__head-label">
                <h3 class="kt-portlet__head-title">{{__('Chi tiết hoạt động')}}</h3>
            </div>
        </div>
        <div class="kt-portlet__body">     
            {{-- {{dd($res->activities->day)}}   --}}
            <table>
                <tr align="left"> 
                    <th>Ngày tháng: </th>
                    <td>{{$day ?? ""}}</td>
                </tr>                   
                <tr align="left"> 
                    <th>Ca: </th>
                    <td>{{$res->slot ?? ""}}</td>
                </tr>
                <tr align="left"> 
                    <th>Phòng: </th>
                    <td>{{$res->room_name ?? ""}}</td>
                </tr>
                <tr align="left"> 
                    <th>Lớp: </th>
                    <td>
                        <a target="_blank" href="{{route('admin.group.index.edit', ['id' => $res->groupid])}}">{{$res->group_name}}</a>
                    </td>
                </tr>
                <tr align="left"> 
                    <th>Giảng viên: </th>
                    <td>{{$res->leader_login ?? ""}}</td>
                </tr>
                <tr align="left"> 
                    <th>Môn học: </th>
                    <td>{{$res->psubject_name ?? ""}}</td>
                </tr>
                <tr align="left"> 
                    <th>Buổi học thứ: </th>
                    <td>{{$res->course_slot ?? ""}}</td>
                </tr>
                <tr align="left"> 
                    <th>Loại buổi học: </th>
                    <td>{{$res->sesstionType->session_type ?? ""}}</td>
                </tr>
                <tr align="left"> 
                    <th>Mô tả: </th>
                    <td>{{$res->description ?? ""}}</td>
                </tr>
                <tr align="left"> 
                    <th>Điểm danh: </th>
                    <td>    
                        @if(!empty($res->done) && $res->done == 1)
                            <span><a href="{{route('admin.attendance.get_group', ['id' => $res->id, 'action' => "view"])}}">Đã điểm danh</a> @if($quyen_diem_danh_muon && ($term->id == $res->term_id)) | <a class="text-danger" href="{{route('admin.attendance.get_group', ['id' => $res->id])}}">Sửa</a> @endif</span>                
                        @else
                            <span>Chưa điểm danh @if ($term->id == $res->term_id) | <a class="text-danger" href="{{route('admin.attendance.get_group', ['id' => $res->id])}}">Điểm danh</a> @endif</span>                       
                        @endif
                    </td>
                </tr>
                <tr align="left"> 
                    <th>Người đặt: </th>
                    <td>{{$res->lastmodifier_login ?? ""}}</td>
                </tr>
                <tr align="left"> 
                    <th>Vào lúc: </th>
                    <td>{{$res->lastmodified_time ?? ""}}</td>
                </tr>            
            </table>    
        </div>
    </div>


@endsection

