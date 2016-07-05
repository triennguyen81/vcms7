{% extends 'layout.tpl' %}
{% block header %}{% lang path_index_header = "Quản lý đường dẫn hệ thống" %} {% endblock %}
{% block body %}
<div class="col-md-7">
    <form method="post" action="{{ MODULE_URL }}real">
        <input type="hidden" name="real" value="{{ real }}" />
        <input type="hidden" name="alias" value="{{ alias }}" />
    <div class="box box-info">
        <div class="box-header with-border">
            <i class="fa fa-check-circle text-green"></i>
            <h3 class="box-title">{% lang path_confirm = "Xác nhận chuyển hướng" %}</h3>
        </div>
        <div class="box-body">
            <div class="callout callout-info">
                <h4>{% lang path_input_header = "Đường dẫn đã nhập" %}!</h4>
                <dl class="dl-horizontal">
                    <dt>{% lang path_input_real = "Đường dẫn nguồn" %}:</dt>
                    <dd>{{ inputreal }}</dd>
                    <dt>{% lang path_input_alias = "Đường dẫn đích" %}:</dt>
                    <dd>{{ inputalias }}</dd>
                </dl>
            </div>
            <p>{% lang path_confirm_1 = "Bạn đang muốn chuyển hướng từ <b class=\"text-red\">%s</b> đến <b class=\"text-green\">%s</b>. Tuy nhiên, các đường dẫn dưới đây:" inputreal inputalias %}</p>
            {% set destination = '' %}
            <ul>
                <li{% if real == inputreal %} class="text-red"{% endif %}>{{ real }}</li>
                {% for item in list %}
                {% if item.getRedirect == redirect %}
                    <li>{{ item.getAlias }}</li>
                {% else %}
                    {% set destination = ''~item.getAlias %}
                {% endif %}
                {% endfor %}
            </ul>
            <p>{% lang path_transfer_to = "Đang được chuyển hướng đến" %}: <b class="text-blue">{{ destination }}</b>.</p>
            <div class="form-group">
                <label for="destination">{% lang path_confirm_text = "Vui lòng xác nhận đường dẫn đích cho toàn bộ đường dẫn trên" %}:</label>
                <div class="radio">
                    <label class="text-green"><input value="{{ alias }}" checked="checked" type="radio" name="destination" /> <b>{{ alias }}</b></label>
                </div>
                <div class="radio">
                    <label class="text-blue"><input value="{{ destination }}" type="radio" name="destination" /> <b>{{ destination }}</b></label>
                </div>
                <div class="radio">
                    <label><input id="radio_new" value="new" type="radio" name="destination" /> {% lang path_input_new = "Hoặc nhập vào đường dẫn bên dưới" %}:</label>
                    <input id="input_new" name="input_new" type="text" class="form-control" placeholder="{% lang noedit path_input_new_holder = "Nhập vào đường dẫn đích mới" %}" />
                </div>
            </div>
        </div>
        <div class="box-footer">
            <button type="submit" name="submit" class="btn btn-primary">{% lang path_confirm_btn = "Xác nhận" %}</button>
            <a href="{{ MODULE_URL }}" class="btn btn-default">{% lang path_confirm_cancel = "Bỏ qua" %}</a>
        </div>
    </form>
</div>
{% endblock %}
{% block custom_js %}
<script type="text/javascript">
$('#radio_new').change(function() {
    if($(this).is(':checked')) {
        $('#input_new').focus();
    }
});
$('#input_new').focus(function() {
    $('#radio_new').attr('checked','checked');
});
</script>
{% endblock %}
