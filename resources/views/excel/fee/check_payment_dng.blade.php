<table class="table table-striped" style="width:100%">
    <thead>
        <tr>
            <th scope="col">Item_ID</th>
            <th scope="col">Account_Name</th>
            <th scope="col">Student_Code</th>
            <th scope="col">Item_Code</th>
            <th scope="col">Amount</th>
            <th scope="col">Paid_Date</th>
            <th scope="col">Service_Type</th>
            <th scope="col">Detail</th>
            <th scope="col">Transaction_ID</th>
            <th scope="col">DNG_ID</th>
            <th scope="col">LocalTransactionID</th>
            <th scope="col">VAT</th>
            <th scope="col">InvoiceSerialNumber</th>
            <th scope="col">InvoiceDate</th>
            <th scope="col">HasWallet</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $row)
            <tr>
                <td> {{ $row->item_id }} </td>
                <td> {{ $row->user_login }} </td>
                <td> {{ $row->user_code }} </td>
                <td> {{ $row->item_code }} </td>
                <td> {{ $row->amount }} </td>
                <td> {{ $row->paid_date }} </td>
                <td>
                    @if ($row->service_type_hoc_lai_thi_lai == null)
                        <span> {{ $row->service_type_khac }} </span>
                    @else
                        @switch($row->service_type_hoc_lai_thi_lai)
                            @case(2)
                                <span> Học lại </span>
                            @break
                            @case(23)
                                <span> Thi lại môn online </span>
                            @break

                            @default
                                <span> [known service] </span>
                        @endswitch
                    @endif
                </td>
                <td> {{ $row->subject_code == null ? '' : $row->subject_code }}
                    {{ $row->retest_subject_code == null ? '' : $row->retest_subject_code }}
                </td>
                <td> {{ $row->transaction_id }} </td>
                <td> {{ $row->dng_id }} </td>
                <td> {{ $row->client_transaction_id }} </td>
                <td>
                    {{ $row->vat }}
                </td>
                <td> {{ $row->dng_invoice == null ? "" : $row->dng_invoice->InvoiceSerialNumber }} </td>
                <td> {{ $row->dng_invoice == null ? "" : $row->dng_invoice->InvoiceDate }} </td>
                <td> {{ $row->has_account == 1 ? "Yes" : "No" }} </td>
            </tr>
        @endforeach

    </tbody>
</table>
