<div id="item-attribute">
{% if item is defined %}
    <h4><a href="#" id="addScnt" onclick="add()">{% lang attribute_add_value = 'Thêm giá trị' %}</a></h4>
    <div id="p_scents">
        {% for row in item %}
            <p><input type="text" id="p_scnt" class="form-control" name="fieldlist_item[]" value="{{ row.getTitle }}" />{% if item | length > 1 %}<a href="#" id="remScnt">{% lang global_delete = 'Xóa' %}</a>{% endif %}</p>
        {% endfor %}
    </div>
{% endif %}
</div>