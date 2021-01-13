{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock %}
{% block header %}{% lang business_index_header = 'Doanh nghiệp/Chi nhánh/Văn phòng' %} {% endblock %}
{% block body %}
<div class="col-md-12">
    <form action="{{ MODULE_URL }}save/{{ business.getId }}" method="post">
    <div class="box box-info">
        <div class="box-header with-border">
            {% if not business.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">{% if not business.getId %}{% lang business_create = 'Tạo doanh nghiệp mới' %}
                {% else %}{% lang business_edit = 'Chỉnh Sửa: ' %}<b>{{ business.getShortName }}</b>{% endif %}
            </h3>
        </div>
        <div class="box-body">
            <div class="nav-tabs-custom">
                <ul class="nav nav-tabs">
                    <li class="active">
                        <a id="tab-business-info" href="#business-info" data-toggle="tab">{% lang business_tab_detail = 'Nội dung chính' %}</a>
                    </li>
                    <li>
                        <a id="tab-business-service" href="#business-service" data-toggle="tab">{% lang business_tab_service = 'DV & SP CNTT' %}</a>
                    </li>
                </ul>
                <div class="tab-content">
                    {% include "Business/form.tab.info.tpl" %}
                    {% include "Business/form.tab.service.tpl" %}
                </div>
            </div>
            
        </div><!-- .box-body -->
        <div class="box-footer">
            <button type="submit" name="submit" class="btn btn-primary">
                {% if not business.getId %}{% lang global_btn_add = 'Thêm mới' %}
                {% else %}{% lang global_btn_edit = 'Sửa' %}{% endif %}
            </button>
            {% if not business.getId %}<button type="reset" class="btn btn-default pull-right" title="{% lang noedit global_btn_cancel_title = 'Bỏ qua cập nhật thông tin trên' %}">{% lang global_btn_cancel = 'Bỏ qua' %}</button>
            {% else %}<a href="{{ MODULE_URL }}" class="btn btn-default pull-right" title="{% lang noedit global_btn_cancel_title = 'Bỏ qua cập nhật thông tin trên' %}">{% lang global_btn_cancel = 'Bỏ qua' %}</a>{% endif %}
        </div><!-- .box-footer -->
    </div>
    </form>
</div>
{% endblock %}
{% block custom_js %}
<script>
// $('.service-autosave').on('ifChecked ifUnchecked', function (e) {
//     alert('a');
// });
$('body').on('click','.service-autosave',function(e){
    
    var $businessId = $(this).data('business-id');
    var $object = $(this).data('object');
    var $objectId = $(this).data('object-id');
    // Identify action (url)
    var $url = '{{ MODULE_URL }}';
    if($(this).is(":checked")) $url += 'addobject';
    else $url += 'removeobject';

    $vsAdmin.post($url, {
        data: { object: $object, objectId: $objectId, businessId: $businessId },
        fail: function($response) {
            notie.alert(3, $response.message, 3);
        }
    });
});
</script>
{% if SETTING.s(REQUEST.vs(0) ~ '_allow_select_attribute', 1) %}
    
    {% include 'Attribute/form.input.js.tpl' %}
{% endif %}
{% if SETTING.s(REQUEST.vs(0)~'_use_location', 0) %}
    {% include 'Location/parent.input.js.tpl' %}
{% endif %}
{% include 'File/Input/container.js.tpl' %}
{% if not business.getId %}
    {% include 'partials/slug.tpl' %}
{% endif %}
{% set categoryPrefix = 'businesses_' %}
{% set data = business %}
{% include 'Category/checklist.js.tpl' %}

{% endblock %}
