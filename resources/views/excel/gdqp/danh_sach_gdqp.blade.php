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
            <th>ID</th>
            <th>Mã sinh viên</th>
            <th>Trạng thái SV</th>
            <th>Trạng thái GDQP</th>
            <th>Kỳ thứ</th>
            <th>Học kỳ</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($datas as $key => $data)        
            <tr>
                <td>{{ $data->id }}</td>
                <td>{{ $data->student_code }}</td>
                <td>{{ $data->study_status }}</td>
                <td>{{ $data->status }}</td>
                <td>{{ $data->ky }}</td>
                <td>{{ $data->term_name }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
