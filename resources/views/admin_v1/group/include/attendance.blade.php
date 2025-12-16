<div class="table-responsive" id="tableAttendance">
    <?php         
        if(count($group->tempAttendance) > 15) {
            $style = 'min-width: 2000px;';
        } else if(count($group->tempAttendance) > 10) {
            $style = 'min-width: 1500px;';
        } else if(count($group->tempAttendance) > 5) {
            $style = 'min-width: 1200px;';
        } else {
            $style = 'min-width: 1000px;';
        }
    ?>
    <table class="table table-sm table-striped table-bordered mb-5" style="{{$style}}">
        <thead class="table-primary">
        <tr>
            <th rowspan="2" class="align-middle text-center">STT</th>
            <th rowspan="2" class="align-middle text-center">MSSV</th>
            <th rowspan="2" class="align-middle text-center">Họ và tên</th>
            @foreach($group->tempAttendance as $courseSlot => $data)
                <th colspan="{{count($data['slots'])}}" class="align-middle text-center">
                    Buổi {{ $courseSlot }} <br>
                    {{ $data['date'] ? $data['date'] : '--/--' }}
                </th>
            @endforeach
        </tr>
        <tr>
            @foreach($group->tempAttendance as $key => $data)
                @foreach($data['slots'] as $slot => $slotData)
                    <th class="align-middle text-center">
                        {{ $slotData['slot'] ? 'Tiết ' . $slotData['slot'] : '-' }}
                    </th>
                @endforeach
            @endforeach
        </tr>
        </thead>
        <tbody>
        @foreach($group->groupMembers as $member)
            <tr>
                <th scope="row" class="align-middle text-center">
                    {{$loop->iteration}}
                </th>   
                <td class="my-2">
                    <a href="{{route('admin.profile', ['user_code' => $member->user->user_code])}}">
                        {{$member->member_login}}
                    </a>
                </td>
                <td class="my-2">
                    {{$member->user->full_name ?? ''}}
                </td>
                @foreach($member->attendance as $key => $attendance)
                    @foreach($attendance['slots'] as $att)
                        <td class="text-center my-2">
                            @if($att['val'] == -1)
                                <span>-</span>
                            @elseif($att['val'] == 1)
                                <span class="kt-font-success">P</span>
                            @elseif($att['val'] == 0)
                                <span class="kt-font-danger">A</span>
                            @else
                                <span>-</span>
                            @endif
                        </td>
                    @endforeach
                @endforeach
            </tr>
        @endforeach
        </tbody>
    </table>
</div>