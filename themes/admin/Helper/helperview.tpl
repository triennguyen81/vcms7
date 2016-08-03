{% if HELPER.hasContent %}
<style type="text/css">
#modal-helper .modal-dialog {
    width: 80% !important;
}
</style>
<div id="modal-helper" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">{% lang global_helper_header = "Hướng dẫn sử dụng:" %} <b>{{ HELPER.getHelper.getTitle }}</b></h4>
      </div>
      <div class="modal-body">
        {{ HELPER.getHelper.getContent | raw }}
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">{% lang global_helper_close = "Đóng" %}</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
{% elseif ADMIN.hasPermission('helper/add') %}
    {% include 'Helper/quickform.tpl' %}
    {% include 'partials/rte.tpl' %}
{% endif %}
