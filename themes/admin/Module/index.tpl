{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('module_index_header',"Quản lý module") }} {% endblock %}
{% block body %}
{% include 'Module/quickcreate.tpl' %}
<div class="row">
{% for key, module in modules %}
<div class="col-md-4"><a name="{{ module.getClass }}"></a>
    <div class="box box-default">
        <div class="box-header with-border">
            <h3 class="box-title">{{ module.getTitle }} - v{{ module.getVersion }}</h3>
            <div class="box-tools pull-right">
                {% if not module.isCore %}<a href="#" data-modulename="{{ module.getTitle }}" data-moduleid="{{ module.getId }}" data-toggle="modal" data-target="#uninstall-confirm" title="{{ LANG.t('module_uninstall',"Gỡ bỏ module") }}"><i class="fa text-red fa-close"></i></a>{% endif %}
                {% if module.isUpToDate %}<a href="#" title="{{ LANG.t('module_is_uptodate',"Module này đã được cập nhật mới nhất") }}"><i class="fa text-green fa-check"></i></a>
                {% else %}<a title="{{ LANG.t('module_not_uptodate','Module này cần được cập nhật') }}" href="{{ MODULE_URL }}upgrade/{{ module.getId }}"><i class="text-red fa fa-refresh"></i></a>{% endif %}
                <a href="{{ MODULE_URL }}edit/{{ module.getId }}" title="{{ LANG.t('module_edit','Chỉnh sửa') }}"><i class="fa fa-edit"></i></a>
                <a title="{{ LANG.t('module_setting','Cấu hình') }}" href="{{ module.getSettingURL }}"><i class="fa fa-cog"></i></a>
            </div>
        </div>
        <div class="box-body">
            {{ module.getDescription }}
        </div>
        <div class="box-footer">
            <div class="row">
                <div class="col-xs-4">
                    {% if module.isAdmin() %}<a href="{{ MODULE_URL }}disableadmin/{{ module.getId }}" title="{{ LANG.t('module_disable_admin','Tắt Admin') }}"><i class="fa fa-toggle-on"></i></a>
                    {% else %}<a href="{{ MODULE_URL }}enableadmin/{{ module.getId }}" title="{{ LANG.t('module_enable_admin','Bật Admin') }}"><i class="fa fa-toggle-off"></i></a>{% endif %}
                    <label>{{ LANG.t('module_admin') }}</label>
                </div>
                <div class="col-xs-4">
                    {% if module.isPublic() %}<a href="{{ MODULE_URL }}disablepublic/{{ module.getId }}" title="{{ LANG.t('module_disable_public','Tắt Public') }}"><i class="fa fa-toggle-on"></i></a>
                    {% else %}<a href="{{ MODULE_URL }}enablepublic/{{ module.getId }}" title="{{ LANG.t('module_enable_public','Bật Public') }}"><i class="fa fa-toggle-off"></i></a>{% endif %}
                    <label>{{ LANG.t('module_public') }}</label>
                </div>
                <div class="col-xs-4">
                    {% if module.isActive() %}<a href="{{ MODULE_URL }}disable/{{ module.getId }}" title="{{ LANG.t('module_disable_status','Tắt') }}"><i class="fa fa-toggle-on"></i></a>
                    {% else %}<a href="{{ MODULE_URL }}enable/{{ module.getId }}" title="{{ LANG.t('module_enable_status','Bật') }}"><i class="fa fa-toggle-off"></i></a>{% endif %}
                    <label>{{ LANG.t('module_status') }}</label>
                </div>
        </div>
        </div>
    </div>
</div>
{% endfor %}</div>
<div id="uninstall-confirm" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">{{ LANG.t('module_uninstall_confirm',"Xác nhận gỡ bỏ module:")}} <b id="h4-module-name"></b></h4>
      </div>
      <div class="modal-body">
        <p>{{ LANG.t('module_uninstall_confirm_msg',"Bạn có chắc muốn gỡ bỏ module này") }}?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">{{ LANG.t('module_uninstall_confirm_no',"Không") }}</button>
        <a id="a-confirm" href="" role="button" class="btn btn-primary">{{ LANG.t('module_uninstall_confirm_yes',"Có") }}</a>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
{% endblock %}
{% block custom_js %}
<script>
$('#uninstall-confirm').on('show.bs.modal', function (event) {
  var button = $(event.relatedTarget) // Button that triggered the modal
  var moduleid = button.data('moduleid') // Extract info from data-* attributes
  var modulename = button.data('modulename')
  // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
  // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
  var modal = $(this)
  modal.find('#h4-module-name').text(modulename)
  modal.find('#a-confirm').attr('href','{{ MODULE_URL }}uninstall/'+moduleid)
})
</script>
{% endblock %}
