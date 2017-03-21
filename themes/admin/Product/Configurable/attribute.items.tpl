{% if attributeItems is empty %}
<div class="callout callout-info">
    <h4>{% lang attribute_items_empty = "Không có thuộc tính nào" %}</h4>
    <p>{% lang attribute_items_empty_hint = "Bạn chưa tạo các giá trị cho thuộc tính này hoặc bạn đã thêm toàn bộ vào làm sản phẩm cấu hình" %}.</p>
</div>
{% else %}
<div class="row form-group" id="attribute-{{ attribute.getId }}">
    <div class="col-md-12">
        <label>{{ attribute.getTitle }}</label>
        <p class="help-block">{{ attribute.getIntro }}</p>
    </div>
    {% for attributeItem in attributeItems %}
    <div class="col-md-3">
        <input type="checkbox" name="attribute_{{ attribute.getId }}[]" class="attribute-item" value="{{ attributeItem.getId }}" /> {{ attributeItem.getTitle }}
    </div>
    {% endfor %}
    <script type="text/javascript">
    $('input[type="checkbox"].attribute-item').iCheck({
        checkboxClass: 'icheckbox_minimal-blue'
    });
    </script>
</div>
{% endif %}
