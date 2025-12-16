@extends('layouts.admin_v1.main')
@section('title', 'Quản Lý Thông Báo')
@section('breadcrumb')
<span class="kt-subheader__breadcrumbs-separator"></span>
<span class="text-secondary">Thông Báo - Notification</a>
@endsection
@section('content')
    <popup></popup>
@endsection
@section('js')
<script>
$(document).ready(function() {
    $('select_date_popup-start_time input[type=datetime-local]').onfocus = function (event) {
        this.type = 'datetime-local';
        this.focus();
    }
    
    $.fn.modal.Constructor.prototype._enforceFocus = function() {
        modal_this = this;
        $(document).on('focusin.modal', function(e) {
            if (modal_this.length >= 1) {
                if (modal_this.$element[0] !== e.target && !modal_this.$element.has(e.target).length
                    &&
                    !$(e.target.parentNode).hasClass('cke_dialog_ui_input_select') && !$(e.target
                        .parentNode).hasClass('cke_dialog_ui_input_text')) {
                    modal_this.$element.focus()
                }
            }
        })
    };
});
</script>
@endsection