{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">
.child-item {
    margin-bottom: 10px;
}
</style>
{% endblock %}
{% block header %}{{ LANG.t('attribute_group_index_header',"Quản Lý Nhóm Thuộc Tính") }} {% endblock %}
{% block body %}
<div class="col-md-12">
    <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}savegroup/{{ group.getId }}" method="post" enctype="multipart/form-data">
    <div class="box box-info">
        <div class="box-header with-border">
            {% if not group.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not group.getId %}<b>{% lang attribute_create_title_group = 'Tạo nhóm thuộc tính mới' %}</b>
                {% else %}{% lang attribute_edit_title_group = 'Chỉnh sửa nhóm thuộc tính: ' %} <b>{{ group.getTitle }}</b>{% endif %}
            </h3>
            <div class="clearfix"></div>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="attribute_title">{% lang attribute_title = 'Tiêu đề' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                                <input type="text" class="form-control inputSlug" name="title" value="{{ group.getTitle }}">
                                <p class="help-block">Tiêu đề nhóm thuộc tính. Ví dụ: Laptop, HDD, RAM...</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="attribute_key">{% lang attribute_key = 'Khoá' %}</label>
                                <input type="text" class="form-control returnSlug" name="key" value="{{ group.getKey }}">
                                <p class="help-block">Dành để dễ nhớ cho việc truy xuất dữ liệu nhóm.</p>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>{% lang attribute_group_create_child = 'Tạo nhóm con' %}</label>
                        <div id="children-container" class="row">
                            {% for childGroup in groups %}
                            <div class="col-md-5 child-item">
                                <div class="row">
                                    <div class="col-md-6">
                                        <input value="{{ childGroup.getTitle }}" {% if childGroup.getId %}data-id="{{ childGroup.getId }}" data-field="title" class="form-control group-autosave"{% else %}name="child_title[]" class="form-control"{% endif %} type="text" placeholder="Tiêu đề" />
                                    </div>
                                    <div class="col-md-6">
                                        <input value="{{ childGroup.getKey }}" {% if childGroup.getId %}data-id="{{ childGroup.getId }}" data-field="key" class="form-control group-autosave"{% else %}name="child_key[]" class="form-control"{% endif %} type="text" placeholder="Khoá" />
                                    </div>
                                </div>
                            </div>
                            {% endfor %}
                            <div class="col-md-5 child-item">
                                <div class="row">
                                    <div class="col-md-6">
                                        <input name="child_title[]" class="form-control" type="text" placeholder="Tiêu đề" />
                                    </div>
                                    <div class="col-md-6">
                                        <input name="child_key[]" class="form-control" type="text" placeholder="Khoá" />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-1"><button id="add-child" type="button" class="btn btn-default"><i class="fa fa-plus"></i></button></div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>{% lang attribute_group_select_module = 'Chọn module' %}</label>
                        <p class="help-block">{% lang attribute_module_help = 'Chọn module sử dụng nhóm thuộc tính này. Lưu ý: chỉ những module được kích hoạt cho public mới xuất hiện ở đây.' %}</p>
                        <div class="row">
                            {% if modules is empty and virtuals is empty %}
                            <div class="col-md-12">
                                <div class="callout callout-danger">
                                    <h4>{% lang attribute_no_module = 'Không có module nào để áp dụng nhóm thuộc tính' %}</h4>
                                    <p>{% lang attribute_no_module_hint = "Các module áp dụng phải được <strong>kích hoạt public</strong> đối với <a href='%s%s?vs=module' target='_blank'>module gốc</a> và <strong>trạng thái kích hoạt</strong> đối với <a href='%s%s?vs=virtual' target='_blank'>module ảo</a>" BASE_URL BASE_ADMIN BASE_URL BASE_ADMIN %}.</p>
                                </div>
                            </div>
                            {% else %}
                                {% for module in modules %}
                                <div class="col-md-3">
                                    <div class="checkbox">
                                        <label>
                                            <input{{ group.hasModuleClass(module.getClass)?' checked':'' }} name="modules[]" value="{{ module.getClass }}" type="checkbox" {% if group.getId %}data-id="{{ group.getId }}" class="minimal module-autosave"{% else %}class="minimal"{% endif %} /> {{ module.getTitle }}
                                        </label>
                                    </div>
                                </div>
                                {% endfor %}
                                {% for module in virtuals %}
                                <div class="col-md-3">
                                    <div class="checkbox">
                                        <label>
                                            <input{{ group.hasModuleClass(module.getClass)?' checked':'' }}  name="modules[]" value="{{ module.getClass }}" type="checkbox" {% if group.getId %}data-id="{{ group.getId }}" class="minimal module-autosave"{% else %}class="minimal"{% endif %} /> {{ module.getName }}
                                        </label>
                                    </div>
                                </div>
                                {% endfor %}
                            {% endif %}
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="no-margin">{% lang global_status = 'Trạng thái' %}</label>
                        <div class="radio">
                            <label class="no-padding">
                                <input type="radio" name="status" value="1"{{ group.getStatus or group.getStatus is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = 'Kích hoạt' %}
                            </label>
                        </div>
                        <div class="radio">
                            <label class="no-padding">
                                <input type="radio" name="status" value="0"{{ group.getStatus is defined and group.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = 'Vô hiệu hóa' %}
                            </label>
                        </div>
                    </div>
                    {% if SETTING.s('attribute_group_show_categories', 0) %}
                    <div class="form-group">
                        <label>{% lang article_categories_id = 'Danh mục' %}</label>
                        {% set categoryPrefix = 'attribute_groups_' %}
                        {% set data = group %}
                        {% include 'Category/checklist.tpl' %}
                    </div>
                    {% endif %}
                </div>
            </div>
            <div class="form-group">
                <label>{% lang attribute_group_select_attribute = 'Chọn thuộc tính' %}</label>
                <div class="row">
                {% for attribute in attributes %}
                <div class="col-md-3">
                    <div class="checkbox">
                        <label>
                            <input{{ group.hasAttribute(attribute.getId)?' checked':'' }} name="attributes[]" value="{{ attribute.getId }}" type="checkbox" class="minimal{{ group.getId?' attribute-autosave':'' }}" /> {{ attribute.getTitle }}
                        </label>
                    </div>
                </div>
                {% endfor %}
                </div>
            </div>
        </div><!-- .box-body -->
        <div class="box-footer">
            <div class="btn-group pull-right">
                <a href="{{ MODULE_URL }}group" class="btn btn-default"><i class="fa fa-reply"></i> {% lang attribute_cancel = 'Bỏ qua' %}</a>
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang attribute_save = 'Lưu' %}</button>
            </div>
        </div><!-- .box-footer-->
    </div><!-- .box-info -->
    </form>
</div>
{% endblock %}
{% block custom_js %}
{% if not edit %}
{% include 'partials/slug.tpl' %}
{% endif %}
{% set categoryPrefix = 'attribute_groups_' %}
{% set data = group %}
{% include 'Category/checklist.js.tpl' %}
<script>
$('#add-child').click(function(){
    var item = $('#children-container .child-item:first').clone();
    item.find('input').each(function(){ $(this).val('') });
    $('#children-container .child-item:last').after(item);
});

$('.attribute-autosave').on('ifChecked ifUnchecked',function(e){
    var url = '{{ MODULE_URL }}';
    // Identify action
    if(e.type == 'ifChecked') url += 'addgroup';
    else url += 'removegroup';

    $.get(url,{ groupId: {{ group.getId }}, id: $(this).val() })
    .done(function(data){
        if(data.status == false) {
            notie.alert(3,data.message,3);
        }
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});

$('.module-autosave').on('ifChecked ifUnchecked',function(e){
    var url = '{{ MODULE_URL }}';

    if(e.type == 'ifChecked') url += 'addmodule';
    else url += 'removemodule';

    $.post(url,{ groupId: {{ group.getId }}, moduleClass: $(this).val() })
    .done(function(data){
        if(data.status == false) {
            notie.alert(3,data.message,3);
        }
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});

$('.group-autosave').change(function(){
    var url = '{{ MODULE_URL }}updateGroupField';
    $.post(url,{ pk: $(this).data('id'), name: $(this).data('field'), value: $(this).val()})
    .done(function(data){
        if(data.status == false) {
            notie.alert(3,data.message,3);
        }
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});
</script>
{% endblock %}
