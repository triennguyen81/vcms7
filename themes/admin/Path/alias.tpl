{% extends 'layout.tpl' %}
{% block header %}{% lang path_index_header = "Quản lý đường dẫn hệ thống" %} {% endblock %}
{% block body %}
<div class="col-md-7">
    <form method="post" action="{{ MODULE_URL }}alias">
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
                <li{% if alias == inputalias %} class="text-green"{% endif %}>{{ alias }} <span class="text-muted">({% lang path_original_path = "Đường dẫn gốc" %})</li>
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
                <h4>{% lang path_confirm_option = "Vui lòng chọn phương án dưới đây" %}:</h4>
                <label>{% lang path_choose_content = "Chọn nội dung hiển thị" %}:</label>
                <div class="radio">
                    <label><input id="real_view" value="{{ inputreal }}" checked type="radio" name="view" /> <b class="text-red">{{ inputreal }}</b> <a target="_blank" title="{% lang noedit path_check_live = "Kiểm tra đường dẫn này" %}" href="{{ BASE_URL }}{{ inputreal }}"><i class="fa fa-external-link"></i></a></label>
                </div>
                <div class="radio">
                    <label><input id="alias_view" value="{{ alias }}" type="radio" name="view" /> <b{% if inputalias == alias %} class="text-green"{% endif %}>{{ alias }}</b> <a target="_blank" title="{% lang noedit path_check_live = "Kiểm tra đường dẫn này" %}" href="{{ BASE_URL }}{{ alias }}"><i class="fa fa-external-link"></i></a></label>
                </div>
                <p class="help-block">{% lang path_view_help = "Một trong hai đường dẫn trên có khả năng đang chứa nội dung. Bạn cần kiểm tra kỹ lưỡng và chọn nội dung hiển thị trước khi thực hiện tác vụ kế tiếp, nội dung còn lại sẽ bị loại bỏ" %}.</p>
                <label>{% lang path_choose_destination = "Chọn đường dẫn đích" %}:</label>
                <div class="radio">
                    <label><input id="alias_dest" value="{{ inputalias }}" checked type="radio" name="destination" /> <b class="text-green">{{ inputalias }}</b> <span id="alias_dest_hint" class="text-muted"></span></label>
                </div>
                {% if inputalias != destination %}
                <div class="radio">
                    <label><input id="dest_dest" value="{{ destination }}" type="radio" name="destination" /> <b class="text-blue">{{ destination }}</b></label>
                </div>
                {% endif %}
                <div class="radio">
                    <label><input id="radio_new" value="new" type="radio" name="destination" /> {% lang path_input_new = "Hoặc chỉ đường dẫn <b class=\"text-red\">%s</b> chuyển đến" inputreal %}:</label>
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
{% if inputalias == destination or inputalias == alias %}
<script text="type/javascript">
$('#alias_view').change(function() {
    if($(this).is(':checked')) {
        $('#alias_dest').attr('disabled','disabled');
        $('#alias_dest_hint').html('{% lang noedit path_alias_dest_hint = "(Nội dung hiển thị không thể chọn làm đường dẫn đích)" %}');
        if($('#alias_dest').is(':checked')) {
            $('#alias_dest').removeAttr('checked');
            $('#dest_dest').attr('checked', 'checked');
        }
    }
});
$('#real_view').change(function() {
    if($(this).is(':checked')) {
        $('#alias_dest').removeAttr('disabled');
        $('#alias_dest_hint').html('');
    }
});
/** Auto focus on text input if radio new checked */
$('#radio_new').change(function() {
    if($(this).is(':checked')) {
        $('#input_new').focus();
    }
});
/** Auto check radio new if text new input focus */
$('#input_new').focus(function() {
    $('#radio_new').attr('checked','checked');
});
</script>
{% endif %}
{% endblock %}
