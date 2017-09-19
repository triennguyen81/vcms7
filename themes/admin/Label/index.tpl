{% extends 'layout.tpl' %}
{% block custom_css %}
{% include 'Label/labelitem_css.tpl' %}
{% endblock custom_css %}
{% block header %}{% lang label_header = 'Quản lý' %} {{ module.getName }}{% endblock %}
{% block body %}
<div class="col-md-6">
    {% hasperm 'label/edit' 'label/add' %}
    <!-- Default box -->
    <div class="box">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not edit %}{% lang label_create_title = 'Tạo' %} {{ module.getName }}
                {% else %}{% lang label_edit_title = 'Chỉnh sửa: ' %} <b>{{ data.getTitle }}</b>{% endif %}
            </h3>
        </div>
        <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}{% if not edit %}index{%else%}edit{% endif %}" method="post">
            {% if data.getId %}<input type="hidden" id="labels_id" name="labels_id" value="{{ data.getId }}" />{% endif %}
            <div class="box-body">
                <div class="form-group">
                    <label for="labels_title">{% lang label_title = 'Tiêu đề' %} <small class="label bg-red">{% lang label_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="form-control" id="labels_title" name="labels_title" placeholder="" value="{{ data.getTitle }}">
                </div>
                {% if ADMIN.isRoot %}
                <div class="form-group">
                    <label for="labels_title">{% lang label_key = 'Khoá' %}</label>
                    <input type="text" class="form-control" id="labels_key" name="labels_key" placeholder="" value="{{ data.getKey }}">
                    <p class="help-block">{% lang label_key_help = "Lưu ý: Tính năng này chỉ dành cho Root Admin của VCMS để thiết kế thuộc tính." %}
                </div>
                {% endif %}
                {% if SETTING.s(REQUEST.vs(0) ~ '_show_parent', 1) %}
                <div class="form-group">
                    <label>{{ module.getName }} {% lang label_parent_id = 'cha' %} <small class="label bg-red">{% lang label_required = 'Bắt buộc' %}</small></label>
                    <select class="form-control select2" id="labels_parent_id" name="labels_parent_id">
                        {% for key, row in list %}
                        <option value="{{ row.getId }}"{% if row.getId == data.getParentId %} selected{% endif %}>{{ row.getLabelTitle() }}</option>
                        {% endfor %}
                    </select>
                </div>
                {% endif %}
                <div class="form-group">
                    <label for="labels_intro">{{ LANG.t(REQUEST.vs(0) ~ '_intro', 'Mô tả') }}</label>
                    <textarea rows="3" class="form-control" id="labels_intro" name="labels_intro" placeholder="">{{ data.getIntro }}</textarea>
                </div>
                {% if SETTING.s(REQUEST.vs(0) ~ '_label_file_image' , '0') %}
                    {% fileinput REQUEST.vs(0) = label.getId group = 'image'  %}
                {% endif %}
                <div class="row">
                    <div class="col-xs-4"><label>{% lang label_status = 'Trạng thái' %}</label>
                        <div class="checkbox">
                            <!-- <input type="hidden" name="labels_status" value="0"> -->
                            <input type="checkbox" id="labels_status" name="labels_status" class="minimal" value="1" {% if not data or data.getStatus %} checked {% endif %}> {% lang label_active = 'Kích hoạt' %}
                        </div>
                    </div>
                </div>
                </div>
            <div class="box-footer">
                <button type="submit" class="btn btn-primary">{% lang label_save = 'Lưu' %}</button>
                <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL }}'">{% lang label_cancel = 'Bỏ qua' %}</button>
            </div>
            <!-- /.box-footer-->
        </form>
    </div>
    <!-- /.box -->
    {% endperm %}
</div>
<div class="col-md-6">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang label_list = 'Danh sách' %} {{ module.getName }}</h3>
            {% if ADMIN.isRoot %}<div class="pull-right"><button data-toggle="modal" data-target="#modal-reset" data-objurl="{{ MODULE_URL }}reset" title="{% lang noedit label_btn_reset = "Thiết lập lại vị trí" %}" class="btn btn-default"><i class="fa fa-retweet"></i></button></div>{% endif %}
        </div>
        <!-- /.box-header -->
        <div class="box-body no-padding">
            {% include 'Label/label.tpl' %}
        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
</div>
{% endblock %}
{% block custom_js %}
{% include 'File/Input/container.js.tpl' %}
<script src="{{ VENDOR_THEME_URL }}jquery-sortable-lists/jquery-sortable-lists.min.js"></script>
{% include 'partials/setStatus.tpl' %}
{% include 'partials/confirm.tpl' %}
{% if ADMIN.isRoot %}
{% include 'partials/binarytree.reset.tpl' %}
{% endif %}
{% include 'Label/itemhtml_js.tpl' %}
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        $("#frm").validate({
            rules: {
                labels_title: {
                    required: true
                },
                labels_parent_id: {
                    required: true
                },
            }
        });
    });
});
// Drag & drop
var options = {
    placeholderClass: 'label-item-placeholder',
    hintClass: 'label-item-hint',
    hintWrapperClass: 'label-hint-wrapper',
    onChange: function( cEl )
    {
        var items = $('#label-items').sortableListsToArray();
        var item;
        var url = "{{ MODULE_URL }}move";
        items.forEach(function(entry) {
            if(entry.id==cEl.attr("id")) {
                item = entry;
                return;
            }
        });
        $.post( url, { item_id: item.id, parent_id: item.parentId, order: item.order }, function(msg) {
            if(msg=='true') {
                var successMsg = "{% lang noedit label_move_success = 'Vị trí mới đã được lưu' %}";
                notie.alert(1,successMsg,3);
            }
            else {
                notie.alert(3,msg,3);
            }
        }).fail(function(jqXHR, textStatus) {
            notie.alert(3, "Request failed: " + textStatus,3 );
        });
    },
    opener: {
        active: true,
        as: 'html',  // if as is not set plugin uses background image
        close: '<i class="fa fa-minus-circle text-red"></i>',  // or 'fa-minus c3',  // or './imgs/Remove2.png',
        open: '<i class="fa fa-plus-circle text-light-blue"></i>',  // or 'fa-plus',  // or'./imgs/Add2.png',
        openerClass: 'label-opener'
    },
    ignoreClass: 'clickable'
};
$('#label-items').sortableLists( options );
// Get edit item form
function editItem(obj) {
    var url = "{{ MODULE_URL }}edititem";
    var id = obj.attr('data-id');
    $.get(url,{ item_id: id },function(data) {
        $('#label-content-'+id).html(data);
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
}
$('.label-content').dblclick(function() {
    editItem($(this));
});
</script>
{% endblock custom_js %}
