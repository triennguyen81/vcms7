{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock %}

{% block header %}{% lang stock_index_header = 'Quản lý sàn chứng khoán' %}{% endblock %}

{% block body %}
<div class="col-md-4">
    {% include 'Stock/exchange.form.tpl' %}
</div>
<div class="col-md-8">
    {% include 'Stock/exchange.list.tpl' %}
</div>
{% endblock %}

{% block custom_js %}
{% include 'partials/editable.tpl' %}
{% include 'partials/modal.confirm.tpl' %}
<script>
$vsAdmin.initCheckAll();
$(document).ready(function(){
$("#sticker").sticky({ topSpacing: 60, zIndex: 999});
});
$("#frm").validate({
    rules: {
        name: {
            required: true
        },
    },
    messages: {
        name: {
            required: '{% lang noedit stock_exchange_required_name = 'Bạn chưa nhập vào tên sàn' %}',
        },
    }
});
</script>
{% endblock %}
