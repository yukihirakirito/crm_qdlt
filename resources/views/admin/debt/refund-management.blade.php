@extends('admin.layouts.app')

@section('title', 'Quản lý hoàn tiền công nợ')

@section('content')
<div id="refund-management-app">
    <refund-management></refund-management>
</div>
@endsection

@section('scripts')
<script>
new Vue({
    el: '#refund-management-app',
    components: {
        'refund-management': () => import('@/components/debt/RefundManagement.vue')
    }
});
</script>
@endsection
