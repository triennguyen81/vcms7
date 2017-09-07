{% extends 'layout.tpl' %}
{% block header %}{% lang filter_header = 'Quản lý bộ lọc' %}{% endblock %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/colorpicker/bootstrap-colorpicker.min.css">
<style type="text/css">
    #sticker{
        right: 21px;
    }
</style>
{% endblock custom_css %}
{% block body %}
<div class="col-md-12">
    <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}save/{{ filter.getId }}" method="post" enctype="multipart/form-data">
    <div class="box box-info">
        <div class="box-header with-border">
        	{% if not filter.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not filter.getId %}<b>{% lang filter_create_title = 'Tạo hạng mục mới' %}</b>
                {% else %}{% lang filter_edit_title = 'Chỉnh sửa hạng mục: ' %} <b>{{ filter.getTitle }}</b>{% endif %}
            </h3>
            <div id="sticker" class="pull-right">
                <div class="pull-right btn-group">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                    <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'"><i class="fa fa-reply"></i> {% lang global_cancel = 'Bỏ qua' %}</button>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="filter_title">{% lang filter_title = 'Tiêu đề' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                        <input type="text" class="form-control" name="title" placeholder="" value="{{ filter.getTitle }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="filter_title">{% lang filter_unit = 'Đơn vị' %}</label>
                        <input type="text" class="form-control" name="unit" placeholder="" value="{{ filter.getTitle }}">
                        <p class="help-block">{% lang filter_unit_help = "Ví dụ: m2, VNĐ, kg,..." %}</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        {% if not filter.getId %}
                        <label for="filter_title">{% lang filter_type = 'Loại lọc' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                        <select class="form-control changetype" name="type"{{ filter.getId ? ' disabled="true"' }}>
                        {% for key, value in constant('VSFilterType::TYPE') %}
                            <option value="{{ key }}"{{ filter.getType == key ? ' selected="selected"' }}>
                                {{ LANG.t('filter_type_' ~ key, value) }}
                            </option>
                        {% endfor %}
                        </select>
                        <p class="help-block">{% lang filter_type_help = "Vui lòng chọn kỹ loại lọc. Bạn không thể thay đổi sau khi đã lưu."%}</p>
                        {% else %}
                        <label>{% lang filter_type_chosen = "Kiểu lọc đã chọn" %}</label>
                        <p><b><i>{{ LANG.t('filter_type_'~filter.getType) }}</i></b></p>
                        {% endif %}
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>{% lang global_status = "Trạng thái" %}</label>
                        <div class="radio">
                            <label class="no-padding">
                                <input type="radio" name="status" value="1"{{ filter.getStatus or filter.getStatus is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = "Kích hoạt" %}
                            </label>
                        </div>
                        <div class="radio">
                            <label class="no-padding">
                                <input type="radio" name="status" value="0"{{ filter.getStatus is defined and filter.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = "Vô hiệu hóa" %}
                            </label>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="filter_title">{% lang filter_field = 'Thuộc tính trả về' %}</label>
                        <input type="text" class="form-control" name="placeholder" placeholder="" value="{{ filter.getPlaceholder }}" />
                        <p class="help-block">{% lang filter_field_help = "Thuộc tính trả về khi bộ lọc được gửi, hay giá trị <b>name</b> của form input." %}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="filter_title">{% lang filter_placeholder = 'Nội dung hiển thị trong ô nhập' %}</label>
                        <input type="text" class="form-control" name="placeholder" placeholder="{% lang filter_placeholder_help = "Nội dung bạn nhập sẽ hiển thị tại đây" %}" value="{{ filter.getPlaceholder }}" />
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="filter_title">{% lang filter_help = 'Nội dung hướng dẫn dưới ô nhập' %}</label>
                        <input type="text" class="form-control" name="title" placeholder="" value="{{ filter.getHelp }}" />
                        <p class="help-block">{% lang filter_placeholder_help = "Nội dung bạn nhập sẽ hiển thị tại đây" %}</p>
                    </div>
                </div>
            </div><!-- .row -->
            <div class="row">
                <div id="filter-type-{{ constant('VSFilterType::RANGE') }}" class="col-md-5">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th style="width: 50px;">No.</th>
                                <th style="width: 150px;">Giá trị thấp nhất</th>
                                <th style="width: 150px;">Giá trị cao nhất</th>
                                <th>Chức năng</th>
                            </tr>
                        </thead>
                        <tbody id="attribute-filter-items">
                            <tr>
                                <td>1</td>
                                <td><input type="number" name="filters[items][][from]" class="form-control" /></td>
                                <td><input type="number" name="filters[items][][to]" class="form-control" /></td>
                                <td><button type="button" class="btn-add btn btn-info"><i class="fa fa-plus"></i> Thêm</button></td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan=4 align="right"><p  class="help-block">{% lang filter_range_help = "Để trống khoảng cao nhất nếu muốn lọc giá trị lớn hơn không giới hạn." %}</p></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div><!-- .box-body -->
	 	<div class="box-footer"></div><!-- .box-footer-->
	</div><!-- .box-info -->
    {% if groups is not empty %}
    <div class="box box-success">
        <div class="box-header with-border">
            <h3 class="box-title">
                <strong>{% lang filter_group = 'Nhóm lọc' %}</strong>
            </h3>
            <div class="box-tools pull-right">
                <button data-widget="collapse" class="btn btn-box-tool" type="button">
                    <i class="fa fa-minus"></i>
                </button>
            </div>
        </div>
        <div class="box-body">
            <p>{% lang filter_group_add_help = "Chọn nhóm lọc để thêm lọc này cho nhóm." %}</p>
            <div class="row">
            {% for group in groups %}
                <div class="col-md-3">
                    <div class="checkbox">
                        <label>
                            <input{{ filter.childOf(group.getId) ? ' checked="checked"' }} name="groups[]" value="{{ group.getId }}" type="checkbox" class="minimal" /> {{ group.getTitle }}
                        </label>
                    </div>
                </div>
            {% endfor %}
            </div>
        </div>
        <div class="box-footer"></div>
    </div>
    {% endif %}
    <div id="box-items" class="box"{{ listType[filter.getType] in ['text', 'textarea', 'rte', 'boolean'] or filter is not defined ? ' style="display:none"' }}>
        <div class="box-header with-border">
            <h3 class="box-title">
                <strong>{% lang filter_item_header = 'Danh sách các giá trị của lọc' %}</strong>
            </h3>
            <div class="box-tools pull-right">
                <button data-widget="collapse" class="btn btn-box-tool" type="button">
                    <i class="fa fa-minus"></i>
                </button>
            </div>
        </div>
        <div class="box-body table-responsive">
            <table class="table table-hover">
                <tr>
                    {% if listType[filter.getType] == 'image' %}
                        <th style="width: 100px">{% lang filter_item_image = 'Hình ảnh' %}</th>
                    {% endif %}
                    <th>{% lang filter_item_title = 'Tiêu đề' %}</th>
                    {% if listType[filter.getType] in ['color', 'image'] %}
                        <th>{% lang filter_item_value = 'Giá trị' %}</th>
                    {% endif %}
                    <th>{% lang filter_item_order = 'Thứ tự' %}</th>
                    <th></th>
                </tr>
                {% for row in items %}
                    <tr>
                        {% if listType[filter.getType] == 'image' %}
                            <td>
                                <div id="frm_attr_item_{{ row.getId }}" class="item-image">
                                    {% if row.getValue %}
                                        <div class="thumbnail">
                                            <img src="{{ row.getValue }}" class="img-responsive">
                                        </div>
                                    {% endif %}
                                </div>
                            </td>
                        {% endif %}
                        <td>
                            <input type="text" class="form-control item-autosave" data-field="title" data-id="{{ row.getId }}" value="{{ row.getTitle }}" />
                        </td>
                        {% if listType[filter.getType] in ['color', 'image'] %}
                            <td>
                                {% if listType[filter.getType] == 'color' %}
                                    <p class="input-group filter-colorpicker">
                                        <input type="text" class="form-control filter_color item-autosave" data-field="value" data-id="{{ row.getId }}" value="{{ row.getValue }}">
                                        <span class="input-group-addon"><i></i></span>
                                    </p><!-- .input-group -->
                                {% endif %}
                                {% if listType[filter.getType] == 'image' %}
                                    <div class="input-group">
                                        <input id="attr_item_{{ row.getId }}" type="text" value="{{ row.getValue }}" class="form-control item-autosave" data-field="value" data-id="{{ row.getId }}">
                                        <span class="input-group-btn">
                                            <a href="{{ REQUEST.r }}file/index/&call-from=filter&type=image&setting=attr_item_{{ row.getId }}&limit=1" class="btn btn-default" data-popup="vsbox" data-type="iframe" data-title="{% lang noedit file_list = 'Danh sách file' %}" title="{% lang noedit file_list = 'Danh sách file' %}">
                                                <i class="fa fa-file"></i>
                                            </a>
                                        </span>
                                    </div>
                                {% endif %}
                            </td>
                        {% endif %}
                        <td>
                            <input type="text" class="form-control item-autosave" data-field="order" data-id="{{ row.getId }}" value="{{ row.getOrder }}" />
                        </td>
                        <td>
                            <button class="btn btn-danger ajax_remove_item" data-item-id="{{ row.getId }}" type="button">
                                {% lang filter_item_delete = "Xóa" %}
                            </button>
                        </td>
                    </div>
                {% endfor %}
                <tr>
                    <td colspan="3">
                        <button id="add-item" class="btn btn-default" type="button">
                            {% lang filter_item_add = 'Thêm giá trị' %}
                        </button>
                    </td>
                </tr>
            </table>
        </div><!-- .box-body -->
    </div><!-- .box -->
    </form>
</div><!-- .col-md-12 -->
{% endblock body %}
{% block custom_js %}
{% include 'partials/rte.tpl' %}
{% include 'File/Input/container.js.tpl' %}
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/colorpicker/bootstrap-colorpicker.min.js"></script>
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
{% include 'Filter/form.js.tpl' %}
<script type="text/javascript">
{# Script for editing #}
{% if filter.getId %}
$('.item-autosave').change(function(){
    var url = "{{ MODULE_URL }}updateItemField";
    $.post(url,{ id: $(this).data('id'),name:$(this).data('field'),value:$(this).val()})
    .done(function(data){
        if(data.status != true) {
            notie.alert(3, data.message, 3);
        }
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
        removable = false;
    });
});
$('input[name="groups[]"').on('ifChecked ifUnchecked',function(e) {
    var url = '';
    if(e.type == 'ifChecked') {
        url = '{{ MODULE_URL }}addGroup';
    }
    else {
        url = "{{ MODULE_URL }}removeGroup";
    }

    $.get(url,{ id: {{ filter.getId }}, groupId: $(this).val() })
    .done(function(data){
        if(data.result != true) {
            notie.alert(3, data.message, 3);
        }
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
        removable = false;
    });
});
{% endif %}
var filterId = 0;

function initAttributeColorPicker() {
    $(".filter-colorpicker").colorpicker({
        format: 'rgba'
    }).on('changeColor', function(e) {
        var rgba = e.color.toRGB();
        var value = 'rgba(' + rgba.r + ',' + rgba.g + ',' + rgba.b + ',' + rgba.a + ')';
        changeAttributeItemValue($(e.target).find('.filter_color'), value);
    });
}

$(document).ready(function() {
    $("#sticker").sticky({topSpacing: 60, zIndex: 999});

    initAttributeColorPicker();

    /*$('.filter-img-item').on('change', function(){
        changeAttributeItemValue($(this), $(this).val());
    });*/

    $(".changetype").change(function(){
        var id= $(this).val();

        $("#filter-type").val(id);
        $('.filter_item_new').remove();

        if (id < 20) {
            $('#box-items').hide();
        } else {
            $('#box-items').show();
        }

        if ($.inArray(id, ['20', '25', '35']) == -1) {
            $('#item-type').hide();
        } else {
            $('#item-type').show();
        }
        /*var html='<h4><a href="#" id="addItems" onclick="addItems()">{% lang filter_add_value = 'Thêm giá trị' %}</a></h4><div id="list_items"><div class="form-group"><div class="input-group"><span class="input-group-btn"><a href="#" class="btn btn-danger remove_item"><i class="fa fa-close"></i></a></span><input type="text" class="form-control filter_item" name="fieldlist_item[]" value="" /></div></div></div>';

        if ($.inArray(id, ["4", "5", "6", "7", "8", "9", "10"]) == -1) {
            $('#item-filter').hide();
        } else {
            $('#item-filter').show();
            $('#item-filter').html(html);
        }*/
    });

    $('#add-item').click(function(e) {
        e.preventDefault();

        var type = $("#filter-type").val();
        var pos = $(this).parent().parent();
        var color = image = showImage = '';

        // type color
        if (type == 25) {
            color = '<td>'
                  + '   <p class="input-group filter-colorpicker">'
                  + '       <input name="item_value[]" type="text" class="form-control filter_color" value="">'
                  + '       <span class="input-group-addon"><i></i></span>'
                  + '   </p>'
                  + '</td>';
        }

        // type image
        if (type == 35) {
            filterId += 1;

            showImage = '<td><div id="frm_new_attr_item_' + filterId + '" class="item-image"></div>';

            image = '<td><div class="input-group">'
                  + '   <input name="item_value[]" id="new_attr_item_' + filterId + '" type="text" value="{{ row.getValue }}" class="form-control">'
                  + '   <span class="input-group-btn">'
                  + '       <a href="{{ REQUEST.r }}file/index/&call-from=filter&type=image&setting=new_attr_item_' + filterId + '&limit=1" class="btn btn-default" data-popup="vsbox" data-type="iframe" data-title="{% lang noedit file_list = 'Danh sách file' %}" title="{% lang noedit file_list = 'Danh sách file' %}">'
                  + '           <i class="fa fa-file"></i>'
                  + '       </a>'
                  + '   </span>'
                  + '</div></td>';
        }

        var html_text = '<tr class="filter_item_new">' + showImage
                      + '   <td>'
                      + '       <div class="form-group">'
                      + '           <input name="item_title[]" type="text" class="form-control"/>'
                      + '       </div>'
                      + '   </td>' + color + image
                      + '   <td>'
                      + '       <div class="form-group">'
                      + '           <input name="item_order[]" type="text" class="form-control"/>'
                      + '       </div>'
                      + '   </td>'
                      + '   <td>'
                      + '       <div class="form-group">'
                      + '           <button class="btn btn-danger remove_item" type="button">{% lang filter_item_delete = "Xóa" %}</button>'
                      + '       </div>'
                      + '   </td>';

        if (type >= 20) {
            pos.before(html_text);

            if (type == 25) {
                initAttributeColorPicker();
            }

            if (type == 35) {
                initVSBox();
            }
        }
    })

    $('.ajax_remove_item').click(function(e){
        e.preventDefault();
        blockPage();

        var obj = $(this);
        var request = $.ajax({
            url: "{{ MODULE_URL }}deleteItem",
            method: "POST",
            data: {
                itemId : obj.data('itemId'),
            }
        });

        request.done(function(data) {
            if (data['error_msg'] == '') {
                obj.parents('tr').remove();
            } else {
                notie.alert(3, data['error_msg'], 3);
            }
        });

        request.fail(function( jqXHR, textStatus ) {
            notie.alert(3, "Request failed: " + textStatus, 3);
        });

        unBlockPage();
    });

    /*$('#item-filter').on('change','.filter_item', function() {
        var obj = $(this);
        var itemId = obj.data('itemId');
        var title = obj.val();

        if (itemId != undefined) {
            obj.next().remove();
            obj.parent().removeClass('has-success has-feedback').addClass('has-feedback')
            obj.after('<i class="fa fa-spinner fa-pulse form-control-feedback"></i>');

            var request = $.ajax({
                url: "{{ MODULE_URL }}UpdateItemTitle",
                method: "POST",
                data: {
                    itemId : itemId,
                    title : title
                }
            });

            request.done(function(data) {
                if (data.error_msg == '') {
                    obj.parent().addClass('has-success');
                    obj.next().removeClass('fa-spinner fa-pulse').addClass('fa-check');
                    setTimeout(function(){
                        obj.parent().removeClass('has-success');
                        obj.next().removeClass('fa-check');
                    }, 5000);
                } else {
                    notie.alert(3, data.msg, 3);
                    obj.next().removeClass('fa-spinner fa-pulse');
                }
            });

            request.fail(function( jqXHR, textStatus ) {
                obj.parent().addClass('has-error');
                obj.next().removeClass('fa-spinner fa-pulse').addClass('fa-close');
                setTimeout(function(){
                    obj.parent().removeClass('has-error');
                    obj.next().removeClass('fa-close');
                }, 5000);
            });
        }
    });*/
});

/*function changeAttributeItemValue(obj, value){
    var itemId = obj.data('itemId');

    if (itemId != undefined) {
        obj.next().remove();
        obj.parent().removeClass('has-success has-feedback').addClass('has-feedback')
        obj.after('<i class="fa fa-spinner fa-pulse form-control-feedback"></i>');

        var request = $.ajax({
            url: "{{ MODULE_URL }}UpdateItemValue",
            method: "POST",
            data: {
                itemId : itemId,
                value : value
            }
        });

        request.done(function(data) {
            if (data.error_msg == '') {
                obj.parent().addClass('has-success');
                obj.next().removeClass('fa-spinner fa-pulse').addClass('fa-check');
                setTimeout(function(){
                    obj.parent().removeClass('has-success');
                    obj.next().removeClass('fa-check');
                }, 5000);
            } else {
                notie.alert(3, data.msg, 3);
                obj.next().removeClass('fa-spinner fa-pulse');
            }
        });

        request.fail(function( jqXHR, textStatus ) {
            obj.parent().addClass('has-error');
            obj.next().removeClass('fa-spinner fa-pulse').addClass('fa-close');
            setTimeout(function(){
                obj.parent().removeClass('has-error');
                obj.next().removeClass('fa-close');
            }, 5000);
        });
    }
}

function addItems(){
    var listItems = $('#list_items');

    $('<div class="form-group"><div class="input-group"><span class="input-group-btn"><a href="#" class="btn btn-danger remove_item"><i class="fa fa-close"></i></a></span><input type="text" class="form-control filter_item" name="fieldlist_item[]" value="" /></div></div>').appendTo(listItems);

    return false;
}*/

$(document).on('click', '.remove_item', function() {
    $(this).parents('tr').remove();
    return false;
});
</script>
{% endblock custom_js %}
