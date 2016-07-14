{% extends 'layout.tpl' %}
{% block header %}{% lang attribute_header = 'Quản lý Thuộc tính' %}{% endblock %}
{% block custom_css %}
<style type="text/css">
    #sticker{
        right: 21px;
    }
    .sticky-wrapper{
        width: 120px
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
                <button type="submit" class="btn btn-primary">{% lang attribute_save = 'Lưu' %}</button>
                <button type="button" name="cancel" class="btn btn-default" onclick="location.href='{{ MODULE_URL }}'">{% lang attribute_cancel = 'Bỏ qua' %}</button>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="attribute_title">{% lang attribute_title = 'Tiêu đề' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                        <input type="text" class="form-control inputSlug" id="attribute_title" name="attribute_title" placeholder="" value="{{ attribute.getTitle }}">
                    </div>
                    <div class="form-group">
                        <label for="attribute_title">{% lang attribute_title_type = 'Kiểu thuộc tính' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                        <select class="form-control changetype" name="attribute_id_type"{% if attribute.getId %} disabled="true" {% endif %}>
                        {% for title,value in listType %}
                            <option value="{{ value }}"{{ attribute.getType == value ? ' selected="selected"' }}>
                                {{ LANG.t('attribute_type_' ~ title, title) }}
                            </option>
                        {% endfor %}
                        </select>
                    </div>
                    {% include 'Attribute/display.tpl' %}
                    <div class="form-group">
                        <label>{% lang adminmenu_status = "Trạng thái" %}</label>
                        <div class="radio">
                            <label class="no-padding">
                                <input type="radio" name="attribute_status" value="1"{{ attribute.getStatus or attribute.getStatus is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = "Kích hoạt" %}
                            </label>
                        </div>
                        <div class="radio">
                            <label class="no-padding">
                                <input type="radio" name="attribute_status" value="0"{{ attribute.getStatus is defined and attribute.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = "Vô hiệu hóa" %}
                            </label>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="attribute_intro">{% lang attribute_intro = 'Giới thiệu tóm tắt' %}</label>
                        <textarea rows="3" class="form-control" id="attribute_intro" name="attribute_intro" placeholder="">{{ attribute.getIntro }}</textarea>
                    </div>
                    {% include 'File/data.tpl' %}
                </div>
            </div><!-- .row -->
        </div><!-- .box-body -->
	 	<div class="box-footer"></div><!-- .box-footer-->
	</div><!-- .box-info -->
    </form>
</div><!-- .col-md-12 -->
{% endblock body %}
{% block custom_js %}
{% include 'partials/rte.tpl' %}
{% include 'partials/filer.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    $("#sticker").sticky({topSpacing: 60, zIndex: 999});

    $(".changetype").change(function(){
        var id= $(this).val();
        var html='<h4><a href="#" id="addScnt" onclick="add()">{% lang attribute_add_value = 'Thêm giá trị' %}</a></h4><div id="p_scents"><p><input type="text" id="p_scnt" class="form-control" name="fieldlist_item[]" value="" /></p></div>';

        if ($.inArray(id, ["4", "5", "6"]) == -1) {
            $('#attribute_list_items').hide();
        } else {
            $('#attribute_list_items').show();
            document.getElementById("item-attribute").innerHTML = html;
        }
    });
});

function add(){
    var scntDiv = $('#p_scents');
    var i = $('#p_scents p').size() + 1;

    $('<p><input type="text" id="p_scnt" class="form-control" size="20" name="fieldlist_item[]" value="" /><a href="#" id="remScnt">{% lang global_delete = 'Xóa' %}</a></p>').appendTo(scntDiv);
    i++;

    return false;
}

$(document).on('click', '#remScnt', function() {
    var scntDiv = $('#p_scents');
    var i = $('#p_scents p').size() + 1;
    if( i > 2 ) {
        $(this).parents('p').remove();
        i--;
    }
    return false;
});
</script>
{% endblock custom_js %}