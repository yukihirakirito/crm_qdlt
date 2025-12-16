@extends('layouts.admin_v1.main')
@section('title', 'Biểu phí môn học')
@section('breadcrumb')
    <span class="kt-subheader__breadcrumbs-separator"></span>
    <span class="text-secondary">Danh sách biểu phí môn học</span>
@endsection
@section('content')
<div class="w-100">
    <fee-subject-managerment></fee-subject-managerment>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Additional initialization if needed
    });
</script>
@endpush
