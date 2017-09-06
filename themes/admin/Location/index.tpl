{% extends 'layout.tpl' %}
{% block custom_css %}
{% include 'Location/list.area.css.tpl' %}
{% endblock custom_css %}
{% block header %}{% lang location_header = "Địa danh & Địa điểm" %}{% endblock %}
{% block body %}
<div class="col-md-6">
    {% include 'Location/form.tpl' %}
</div>
<div class="col-md-6">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang area_list = "Danh sách khu vực" %}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body no-padding">
            {% include 'Location/list.areas.tpl' %}
        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
</div>
{% endblock %}
{% block custom_js %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script src="{{ VENDOR_THEME_URL }}jquery-sortable-lists/jquery-sortable-lists.min.js"></script>
{% if not area.getId %}{% include 'partials/slug.tpl' %}{% endif %}
{% if SETTING.s('location_area_enable_intro',0) %}{% include 'partials/rte.tpl' %}{% endif %}
{% if SETTING.s('location_area_file_image' , '0') %}{% include 'File/Input/container.js.tpl' %}{% endif %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/confirm.tpl' %}
{% include 'Location/list.areas.js.tpl' %}
<script type="text/javascript">
$("#sticker").sticky({topSpacing: 60, zIndex: 999});
$(document).ready(function() {
    $vsAdmin.selectSearch({
        container: $('#parent-id'),
        url: '{{ MODULE_URL }}suggest'
    });
});

$("#frm-add-area").validate({
    rules: {
        title: {
            required: true
        }
    },
    messages: {
        title: {
            required: "{% lang noedit area_required_title = "Bạn chưa nhập vào tiêu đề khu vực." %}"
        }
    }
});
</script>
{% endblock custom_js %}
