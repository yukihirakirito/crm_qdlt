<style>
    .kt-font-transform-u {
        text-transform: uppercase;
    }
    .text-center {
        text-align: center;
    }
    .kt-font-boldest {

    }
    thead tr th {
        font-weight: bold
    }
</style>
<table class="table table-striped table-sm">
    <thead>
        <tr>
            <th>Mã sinh viên</th>
            <th>Họ và tên</th>
            <th>Số bằng</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($datas as $key => $data)    
            <tr>
                <td>{{ $data->user_code }}</td>
                <td>{{ $data->full_name }}</td>
                <td>{{ $data->so_bang }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
