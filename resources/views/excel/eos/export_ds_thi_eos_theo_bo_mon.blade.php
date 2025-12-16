@if($ds_error != null && count($ds_error) > 0)
    <table class="table table-striped">
        <tbody class="border: 1px solid #000000">
            <tr>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                    TT
                </th>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                    Tên lớp
                </th>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                    Chi tiết lỗi
                </th>
            </tr>
            @foreach($ds_error as $error)
            <tr>
                <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center">
                    {{ $loop->iteration }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    {{ $error['group_name'] ?? "" }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    {{ $error['reason'] ?? "" }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@else
    <table class="table table-striped">
        <tbody class="border: 1px solid #000000">
            <tr>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                    STT
                </th>
                <th
                    style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; color: red;">
                    Tên đăng nhập
                </th>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                    MSSV
                </th>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                    Họ tên
                </th>
                <th
                    style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; color: red;">
                    Mã môn
                </th>
                <th
                    style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; color: red;">
                    Lớp
                </th>
                <th
                    style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; color: red;">
                    Buổi thi
                </th>
                <th
                    style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; color: red;">
                    Phòng thi
                </th>
                <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                    Giờ thi
                </th>
                <th
                    style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; color: red;">
                    Ca thi
                </th>
                <th
                    style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center; color: red;">
                    Ngày thi
                </th>
                {{-- <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                Giám thị 1
            </th>
            <th style="font-family: 'Times New Roman'; font-weight: bold; font-size: 12px; text-align: center">
                Giám thị 2
            </th> --}}
            </tr>
            @foreach($data as $member)
            <tr>
                <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center">
                    {{ $loop->iteration }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    {{ $member->member_login ?? "" }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    {{ $member->user_code ?? "" }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    {{ $member->user->fullname() ?? "" }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    {{-- Mã môn --}}
                    {{ $excel_info['bo_mon_info']->psubject_code ?? "" }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    {{-- Lớp --}}
                    {{ $member->group_name ?? "" }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px;">
                    {{ $member->course_session ?? "" }}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center">
                    {{-- Phòng thi --}}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center">
                    {{-- Giờ thi --}}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center">
                    {{-- Ca thi --}}
                </td>
                <td style="font-family: 'Times New Roman'; font-size: 11px; text-align: center">
                    {{-- Ngày thi --}}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endif

