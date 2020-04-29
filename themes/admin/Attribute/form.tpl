{% extends 'layout.tpl' %}
{% block header %}{% lang attribute_header = 'Quản lý Thuộc tính' %}{% endblock %}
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
    <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}save/{{ attribute.getId }}" method="post" enctype="multipart/form-data">
    <div class="box box-info">
        <div class="box-header with-border">
        	{% if not attribute.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not attribute.getId %}<b>{% lang attribute_create_title = 'Tạo thuộc tính mới' %}</b>
                {% else %}{% lang attribute_edit_title = 'Chỉnh sửa thuộc tính: ' %} <b>{{ attribute.getTitle }}</b>{% endif %}
            </h3>
            <div id="sticker" class="pull-right">
                <div class="pull-right btn-group">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                    <a class="btn btn-default" href="{{ MODULE_URL }}all{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}"><i class="fa fa-reply"></i> {% lang global_cancel = 'Bỏ qua' %}</a>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="attribute_title">{% lang attribute_title_admin = 'Tiêu đề hiển thị trong admin' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                        <input type="text" class="form-control inputSlug" name="title" placeholder="" value="{{ attribute.getTitle }}">
                    </div>
                    <div class="form-group">
                        <label for="attribute_title">{% lang attribute_title_public = 'Tiêu đề hiển thị trên website' %}</label>
                        <input type="text" class="form-control" name="public_title" placeholder="" value="{{ attribute.getPublicTitle }}" />
                        <p class="help-block">{% lang attribute_title_public_help = 'Trong trường hợp tiêu đề website khác trên admin, nhập vào tiêu đề tại đây.' %}</p>
                    </div>
                    {% hasperm 'full' %}
                        <div class="form-group">
                            <label for="key">{% lang attribute_key = 'Khoá' %}</label>
                            <input type="text" class="form-control" id="key" name="key" value="{{ attribute.getKey }}">
                            <p class="help-block">{% lang attribute_key_help = 'Lưu ý: Tính năng này chỉ dành cho Root Admin của VCMS để thiết kế thuộc tính.' %}
                        </div>
                    {% endperm %}
                    <input id="attribute-type" type="hidden" value="{{ attribute.getType }}">
                    <div class="form-group">
                        {% if not attribute.getId %}
                        <label for="attribute_title">{% lang attribute_title_type = 'Kiểu thuộc tính' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                        <select class="form-control changetype" name="type"{{ attribute.getId ? ' disabled="true"' }}>
                        {% for key, value in constant('VSAttributeType::TYPE') %}
                            <option value="{{ key }}"{{ attribute.getType == key ? ' selected="selected"' }}>
                                {{ LANG.t('attribute_type_' ~ key, value) }}
                            </option>
                        {% endfor %}
                        </select>
                        <p class="help-block">{% lang attribute_type_help = 'Vui lòng chọn kỹ kiểu thuộc tính. Bạn không thể thay đổi sau khi đã lưu.' %}</p>
                        {% else %}
                        <label>{% lang attribute_type_chosen = 'Kiểu thuộc tính đã chọn' %}</label>
                        <p><b><i>{{ LANG.t('attribute_type_'~attribute.getType) }}</i></b></p>
                        {% endif %}
                    </div>
                    <div id="item-type" class="form-group"{{ attribute.getType not in constant('VSAttributeType::HAS_ITEM') ? ' style="display:none"' }}>
                        <label for="item_type">
                            {% lang attribute_item_type = 'Kiểu hiển thị của các giá trị' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small>
                        </label>
                        <select name="item_type" id="item_type" class="form-control">
                            <option value="0">
                                {% lang attribute_type_radio = 'Danh sách chọn một' %}
                            </option>
                            <option value="1"{{ attribute.getItemType ? ' selected="selected"' }}>
                                {% lang attribute_type_checkbox = 'Danh sách chọn nhiều' %}
                            </option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="attribute_suffix">{% lang attribute_suffix = 'Hậu tố' %}</label>
                        <input type="text" class="form-control" name="suffix" placeholder="Nhập vào hậu tố" value="{{ attribute.getSuffix }}" />
                        <p class="help-block">{% lang attribute_suffix_help = 'Hiển thị sau giá trị thuộc tính. Ví dụ: hours, kg...' %}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="attribute-help">{% lang attribute_help = 'Nội dung hướng dẫn' %}</label>
                        <textarea id="attribute-help" rows="3" class="form-control" name="help">{{ attribute.getHelp }}</textarea>
                        <p class="help-block">{% lang attribute_help_help = 'Nhập vào nội dung hướng dẫn khi người dùng nhập liệu.' %}</p>
                    </div>
                    <div class="form-group">
                        <label for="attribute_intro">{% lang attribute_intro = 'Giới thiệu tóm tắt' %}</label>
                        <textarea rows="3" class="form-control" name="intro">{{ attribute.getIntro }}</textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{% lang adminmenu_status = 'Trạng thái' %}</label>
                                <div class="radio">
                                    <label class="no-padding">
                                        <input type="radio" name="status" value="1"{{ attribute.getStatus or attribute.getStatus is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = 'Kích hoạt' %}
                                    </label>
                                </div>
                                <div class="radio">
                                    <label class="no-padding">
                                        <input type="radio" name="status" value="0"{{ attribute.getStatus is defined and attribute.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = 'Vô hiệu hóa' %}
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{% lang attribute_apply_filter = 'Đưa vào bộ lọc' %}?</label>
                                <div class="radio">
                                    <label class="no-padding">
                                        <input id="in-filter" type="radio" name="apply_filter" value="1"{{ attribute.getApplyFilter or attribute.getApplyFilter is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_yes = 'Có' %}
                                    </label>
                                </div>
                                <div class="radio">
                                    <label class="no-padding">
                                        <input id="no-filter" type="radio" name="apply_filter" value="0"{{ attribute.getApplyFilter is defined and attribute.getApplyFilter == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_no = 'Không' %}
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{% lang attribute_hidden = 'Thuộc tính ẩn' %}?</label>
                                <div class="radio">
                                    <label class="no-padding">
                                        <input id="display" type="radio" name="hidden" value="1"{{ attribute.getHidden is defined and attribute.getHidden == 1? 'checked="checked"' }} class="minimal" /> {% lang global_yes = 'Có' %}
                                    </label>
                                </div>
                                <div class="radio">
                                    <label class="no-padding">
                                        <input id="hidden" type="radio" name="hidden" value="0"{{ attribute.getHidden is not defined or attribute.getHidden == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_no = 'Không' %}
                                    </label>
                                </div>
                                <p class="help-block">Loại thuộc tính chỉ dùng để xử lý ngầm.</p>
                            </div>
                        </div>
                    </div>
                </div>
                {% if SETTING.s('attribute_show_image', 0) %}
                <div class="col-md-12">
                    {% include 'File/data.tpl' %}
                </div>
                {% endif %}
            </div><!-- .row -->
        </div><!-- .box-body -->
	 	<div class="box-footer"></div><!-- .box-footer-->
	</div><!-- .box-info -->
    {% if groups is not empty %}
    <div class="box box-success">
        <div class="box-header with-border">
            <h3 class="box-title">
                <strong>{% lang attribute_group = 'Nhóm thuộc tính' %}</strong>
            </h3>
            <div class="box-tools pull-right">
                <button data-widget="collapse" class="btn btn-box-tool" type="button">
                    <i class="fa fa-minus"></i>
                </button>
            </div>
        </div>
        <div class="box-body">
            <p>{% lang attribute_group_add_help = 'Chọn nhóm thuộc tính để thêm thuộc tính này cho nhóm.' %}</p>
            <div class="row">
            {% for group in groups %}
                <div class="col-md-3">
                    <div class="checkbox">
                        <label>
                            <input{{ attribute.childOf(group.getId) ? ' checked="checked"' }} name="groups[]" value="{{ group.getId }}" type="checkbox" class="minimal" /> {{ group.getTitle }}
                        </label>
                    </div>
                </div>
            {% endfor %}
            </div>
        </div>
        <div class="box-footer"></div>
    </div>
    {% endif %}
    <div id="box-items" class="box"{{ attribute.getType not in constant('VSAttributeType::HAS_ITEM') or attribute is not defined ? ' style="display:none"' }}>
        <div class="box-header with-border">
            <h3 class="box-title">
                <strong>{% lang attribute_item_header = 'Danh sách các giá trị của thuộc tính' %}</strong>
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
                    <th id="item-th-image" style="width: 100px{{ listType[attribute.getType] != 'image' ? ';display:none' }}">{% lang attribute_item_image = 'Hình ảnh' %}</th>
                    <th>{% lang attribute_item_title = 'Tiêu đề' %}</th>
                    <th id="item-th-value"{{ listType[attribute.getType] not in ['color', 'image'] ? ' style="display:none"' }}>{% lang attribute_item_value = 'Giá trị' %}</th>
                    <th>{% lang attribute_item_order = 'Thứ tự' %}</th>
                    <th></th>
                </tr>
                {% for row in items %}
                    <tr>
                        <td{{ listType[attribute.getType] != 'image' ? ' style="display:none"' }}>
                        {% if listType[attribute.getType] == 'image' %}
                            <div id="frm_attr_item_{{ row.getId }}" class="item-image">
                                {% if row.getValue %}
                                    <div class="thumbnail">
                                        <img id="attr_img_item_{{ row.getId }}" src="{{ row.getValue }}" class="img-responsive">
                                    </div>
                                {% endif %}
                            </div>
                        {% endif %}
                        </td>
                        <td>
                            <input type="text" class="form-control item-autosave" data-field="title" data-id="{{ row.getId }}" value="{{ row.getTitle }}" />
                        </td>
                        <td>
                        {% if listType[attribute.getType] == 'color' %}
                            <p class="input-group attribute-colorpicker">
                                <input type="text" class="form-control attribute_color item-autosave" data-field="value" data-id="{{ row.getId }}" value="{{ row.getValue }}">
                                <span class="input-group-addon"><i></i></span>
                            </p><!-- .input-group -->
                        {% endif %}
                        {% if listType[attribute.getType] == 'image' %}
                            <div class="input-group">
                                <input id="attr_item_{{ row.getId }}" type="text" value="{{ row.getValue }}" class="form-control " data-field="value" data-id="{{ row.getId }}">
                                <span class="input-group-btn">
                                    <a data-url="{{ BASE_URL }}file/browser&return=url&target=attr_item_{{ row.getId }}&target_image=attr_img_item_{{ row.getId }}" class="vs-box file-btn-select btn btn-info" data-vbtype="iframe">
                                        <i class="fa fa-image"></i>
                                    </a>
                                </span>
                            </div>
                        {% endif %}
                        </td>
                        <td>
                            <input type="text" class="form-control item-autosave" data-field="order" data-id="{{ row.getId }}" value="{{ row.getOrder }}" />
                        </td>
                        <td>
                            <button class="btn btn-danger ajax_remove_item" data-item-id="{{ row.getId }}" data-attribute-id={{ attribute.getId }} type="button">
                                {% lang attribute_item_delete = 'Xóa' %}
                            </button>
                        </td>
                    </div>
                {% endfor %}
                <tr>
                    <td colspan="3">
                        <button id="add-item" class="btn btn-default" type="button">
                            {% lang attribute_item_add = 'Thêm giá trị' %}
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

{% include 'File/Input/container.js.tpl' %}
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/colorpicker/bootstrap-colorpicker.min.js"></script>
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script>
{# Script for editing #}
{% if attribute.getId %}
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

    $.get(url,{ id: {{ attribute.getId }}, groupId: $(this).val() })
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
var attributeId = 0;

function initAttributeColorPicker() {
    $(".attribute-colorpicker").colorpicker({
        format: 'rgba'
    }).on('changeColor', function(e) {
        var rgba = e.color.toRGB();
        var value = 'rgba(' + rgba.r + ',' + rgba.g + ',' + rgba.b + ',' + rgba.a + ')';
        changeAttributeItemValue($(e.target).find('.attribute_color'), value);
    });
}

$itemCount = 0;

$(document).ready(function() {
    $("#sticker").sticky({topSpacing: 60, zIndex: 999});

    initAttributeColorPicker();

    /*$('.attribute-img-item').on('change', function(){
        changeAttributeItemValue($(this), $(this).val());
    });*/

    $(".changetype").change(function(){
        var id= $(this).val();

        $("#attribute-type").val(id);
        $('.attribute_item_new').remove();

        if ($.inArray(parseInt(id), [{{ constant('VSAttributeType::HAS_ITEM')|join(',') }}]) > -1 ) {
            $('#box-items').show();
        } else {
            $('#box-items').hide();
            $('#item-th-value').hide();
            $('#item-th-image').hide();
        }

        if ($.inArray(id, ['{{ constant('VSAttributeType::DROPDOWN') }}', '{{ constant('VSAttributeType::COLOR') }}', '{{ constant('VSAttributeType::IMAGE') }}']) == -1) {
            $('#item-type').hide();
        } else {
            $('#item-type').show();
        }

        if (id == {{ constant('VSAttributeType::DROPDOWN') }}) {
            $('#item-th-value').hide();
            $('#item-th-image').hide();
        }

        if (id == {{ constant('VSAttributeType::COLOR') }}) {
            $('#item-th-image').hide();
            $('#item-th-value').show();
        }

        if (id == {{ constant('VSAttributeType::IMAGE') }}) {
            $('#item-th-image').show();
            $('#item-th-value').show();
        }
        /*var html='<h4><a href="#" id="addItems" onclick="addItems()">{% lang attribute_add_value = 'Thêm giá trị' %}</a></h4><div id="list_items"><div class="form-group"><div class="input-group"><span class="input-group-btn"><a href="#" class="btn btn-danger remove_item"><i class="fa fa-close"></i></a></span><input type="text" class="form-control attribute_item" name="fieldlist_item[]" value="" /></div></div></div>';

        if ($.inArray(id, ["4", "5", "6", "7", "8", "9", "10"]) == -1) {
            $('#item-attribute').hide();
        } else {
            $('#item-attribute').show();
            $('#item-attribute').html(html);
        }*/
    });

    $('#add-item').click(function(e) {
        e.preventDefault();
        
        $itemCount++;

        var type = $("#attribute-type").val();
        var pos = $(this).parent().parent();
        var color = image = showImage = '';

        // type color
        if (type == {{ constant('VSAttributeType::COLOR') }}) {
            color = '<td>'
                  + '   <p class="input-group attribute-colorpicker">'
                  + '       <input name="items['+$itemCount+'][value]" type="text" class="form-control attribute_color">'
                  + '       <span class="input-group-addon"><i></i></span>'
                  + '   </p>'
                  + '</td>';
        }

        // type image
        if (type == {{ constant('VSAttributeType::IMAGE') }}) {
            attributeId += 1;

            showImage = '<td><div class="thumbnail"><img id="frm_new_attr_item_' + $itemCount + '" class="img-responsive"></div></td>';

            image = '<td><div class="input-group">'
                  + '   <input name="items['+$itemCount+'][value]" id="new_attr_item_' + $itemCount + '" type="text" class="form-control">'
                  + '   <span class="input-group-btn">'
                  + '       <a data-url="{{ BASE_URL }}file/browser&return=url&target=new_attr_item_' + $itemCount + '&target_image=frm_new_attr_item_' + $itemCount + '" class="vs-box file-btn-select btn btn-info" data-vbtype="iframe">'
                  + '           <i class="fa fa-image"></i>'
                  + '       </a>'
                  + '   </span>'
                  + '</div></td>';
        }

        var html_text = '<tr class="attribute_item_new">' + showImage
                      + '   <td>'
                      + '       <div class="form-group">'
                      + '           <input name="items['+$itemCount+'][title]" type="text" class="form-control"/>'
                      + '       </div>'
                      + '   </td>' + color + image
                      + '   <td>'
                      + '       <div class="form-group">'
                      + '           <input name="items['+$itemCount+'][order]" type="text" class="form-control"/>'
                      + '       </div>'
                      + '   </td>'
                      + '   <td>'
                      + '       <div class="form-group">'
                      + '           <button class="btn btn-danger remove_item" type="button">{% lang attribute_item_delete = 'Xóa' %}</button>'
                      + '       </div>'
                      + '   </td>';

        if (type >= {{ constant('VSAttributeType::DROPDOWN') }}) {
            pos.before(html_text);

            if (type == {{ constant('VSAttributeType::COLOR') }}) {
                initAttributeColorPicker();
            }

            if (type == {{ constant('VSAttributeType::IMAGE') }}) {
                initVSBox();
            }
        }
    })

    $('.ajax_remove_item').click(function(e){
        e.preventDefault();
        $vsAdmin.blockPage();

        var obj = $(this);

        $vsAdmin.post('{{ MODULE_URL }}deleteItem', {
            data: {
                attrId : obj.data('attributeId'),
                itemId : obj.data('itemId'),
            },
            success: function($response) {
                obj.parents('tr').remove();
            },
            fail: function($response) {
                notie.alert(3, $response.message, 3);
            }
        });

        $vsAdmin.unblockPage();
    });

    /*$('#item-attribute').on('change','.attribute_item', function() {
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

    $('<div class="form-group"><div class="input-group"><span class="input-group-btn"><a href="#" class="btn btn-danger remove_item"><i class="fa fa-close"></i></a></span><input type="text" class="form-control attribute_item" name="fieldlist_item[]" value="" /></div></div>').appendTo(listItems);

    return false;
}*/

$(document).on('click', '.remove_item', function() {
    $(this).parents('tr').remove();
    return false;
});
</script>
{% endblock custom_js %}
