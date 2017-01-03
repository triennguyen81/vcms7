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
