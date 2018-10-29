<div id="ajax-error" class="ajax-message alert alert-danger alert-dismissible" style="display: none">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
    <h4><i class="icon fa fa-warning"></i> {% lang alert_error_header = 'Có lỗi xảy ra' %}</h4>
    <p id="ajax-error-msg"></p>
</div>
<div id="ajax-success" class="ajax-message alert alert-success alert-dismissible" style="display: none">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
    <h4><i class="icon fa fa-check"></i> Hoàn tất</h4>
    <p id="ajax-success-msg"></p>
</div>
<div id="ajax-info" class="ajax-message alert alert-info alert-dismissible" style="display: none">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
    <h4><i class="icon fa fa-info"></i> <span id="ajax-info-title">{% lang alert_info_header = 'Thông tin thêm' %}</span></h4>
    <p id="ajax-info-msg"></p>
</div>
