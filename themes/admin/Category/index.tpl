{% extends 'layout.tpl' %}
{% block custom_css %}
{% include 'Category/category.item.css.tpl' %}
{% endblock custom_css %}
{% block header %}{% lang category_header = 'Quản lý Danh mục' %}{% endblock %}
{% block body %}
<div class="col-md-6">
    {% include 'Category/form.tpl' %}
</div>
<div class="col-md-6">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang category_list = 'Danh sách Danh mục' %}</h3>
            {% if ADMIN.isRoot %}<div class="pull-right">
                <button data-toggle="modal" data-target="#modal-reset" data-objurl="{{ MODULE_URL }}reset&refresh=3&max=50" title="{% lang noedit category_btn_reset = 'Thiết lập lại vị trí' %}" class="btn btn-default"><i class="fa fa-retweet"></i></button>
                <button data-toggle="modal" data-target="#modal-migrate" title="{% lang noedit category_move_btn_title = 'Chuyển danh mục đến module khác' %}" class="btn btn-info"><i class="fa fa-code-fork"></i></button>
            </div>{% endif %}
        </div>
        <!-- /.box-header -->
        <div class="box-body no-padding">
            {% include 'Category/categories.tpl' %}
        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
</div>
{% endblock %}
{% block custom_js %}
<script src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script>
$("#frm").validate({
    rules: {
        title: {
            required: true
        },
        slug: {
            required: true
        },
        parent_id: {
            required: true
        },
        modules_class: {
            required: true
        }
    }
});

$("#sticker").sticky({topSpacing: 60, zIndex: 999});
</script>
{% if SETTING.s(REQUEST.vs(2) ~ '_category_allow_select_attribute', 0) %}
<div id="product_attributes" class="tab-pane">
    {% include 'Category/attribute.js.tpl' %}
</div><!-- #product_attributes -->
{% endif %}
{% if not category.getId %}
    {% include 'partials/slug.tpl' %}
{% endif %}

{% include 'File/Input/container.js.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'partials/confirm.tpl' %}
{% include 'Category/list.categories.js.tpl' %}
{% include 'Category/category.dragdrop.js.tpl' %}

{% if ADMIN.isRoot %}
{% include 'partials/binarytree.reset.tpl' %}
{% include 'Category/migrate.modal.tpl' %}
{% endif %}
{% endblock custom_js %}
