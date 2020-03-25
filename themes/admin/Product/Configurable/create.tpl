{% if not isAttributeInstalled %}
<div class="callout callout-info">
    <h4>{% lang attribute_not_installed = 'Module thuộc tính chưa được cài đặt' %}</h4>
    <p>{% lang attribute_not_installed_hint = "Bạn cần phải <b><a href='%s%s?vs=module/doinstall/attribute' target='_blank'>cài đặt module Thuộc tính</a></b> để thực hiện tính năng này" BASE_URL BASE_ADMIN %}.</p>
</div>
{% elseif SETTING.s(REQUEST.vs(0)~'_allow_select_attribute', 1) == 0 %}
<div class="callout callout-info">
    <h4>{% lang attribute_not_setting = 'Module này chưa được bật cấu hình sử dụng thuộc tính' %}</h4>
    <p>{% lang attribute_not_setting_hint = "Bạn cần phải <b><a href='%s%s?vs=setting/group/product' target='_blank'>bật Cấu hình</a></b> để thực hiện tính năng này" BASE_URL BASE_ADMIN %}.</p>
</div>
{% elseif attributeGroups is empty and attributes is empty %}
<div class="callout callout-info">
    <h4>{% lang attribute_no_group = 'Chưa có nhóm thuộc tính nào' %}</h4>
    <p>{% lang attribute_no_group_hint = "Bạn cần phải <b><a href='%s%s?vs=attribute/group' target='_blank'>tạo Nhóm Thuộc tính</a></b> để thực hiện tính năng này" BASE_URL BASE_ADMIN %}.</p>
</div>
{% else %}
<form id="frm-configurable-attribute" action="{{ MODULE_URL }}configuration/preview" method="post">
    <input type="hidden" name="product_title" value="{{ productTitle }}"/>
    <input type="hidden" name="product_sku" value="{{ productSku }}"/>
    {% for attributeItemId in attributeItemIds %}
    <input class="attribute-item-ids" type="hidden" name="attribute_item_ids[]" value="{{ attributeItemId }}"/>
    {% endfor %}
    <div class="row">
        {% if attributes is empty %}
        <div class="col-md-12 form-group">
            <label>{% lang attribute_group = 'Nhóm thuộc tính' %}</label>
            <select data-placeholder="--{% lang noedit attribute_group_choose = 'Chọn nhóm thuộc tính' %}--" data-select=0 id="attribute-group" class="form-control select2" name="attribute_group">
            <option></option>
            {% for attributeGroup in attributeGroups %}
            <option value="{{ attributeGroup.getId }}">{{ attributeGroup.getTitle }}</option>
            {% endfor %}
            </select>
            <p class="help-block">{% lang attribute_group_choose_help = 'Chọn nhóm thuộc tính để bắt đầu thiết lập sản phẩm cấu hình' %}</p>
        </div>
        {% else %}
        <input type="hidden" name="attribute_group" value="{{ attributeGroupId }}" />
        {% endif %}
        <div id="configurable-attributes" class="col-md-12 form-group">
            {% include 'Product/Configurable/attributes.tpl' %}
        </div>
    </div>
</form>
<script>
$vsAdmin.initSelect();
var $checkedAttributeItemCount = 0;
$('#configurable-attributes').on("ifChecked ifUnchecked",'.attribute-item', function(e) {
    if(e.type=='ifChecked') $checkedAttributeItemCount++;
    else $checkedAttributeItemCount--;
    if($checkedAttributeItemCount > 0) $('#btn-review-container').show();
    else $('#btn-review-container').hide();
});
// Handle select attribute group
$('#attribute-group').change(function() {
    // Trigger first time selected
    if($(this).data('select') == 0) {
        $(this).find('.not-selected').remove();
        $(this).data('select',1);
    }

    $vsAdmin.blockPage();

    $vsAdmin.post('{{ MODULE_URL }}configuration/attributegroup', {
        data: { groupId: $(this).val() },
        success: function($response) {
             $("#configurable-attributes").html($response.html);
             $vsAdmin.unblockPage();
        },
        fail: function($response) {
            $("#configurable-attributes").html($response.message);
            $vsAdmin.unblockPage();
        }
    });
});

$('#frm-configurable-attribute').submit(function($e){
    $e.preventDefault();

    $vsAdmin.post($(this).attr('action'), {
        data: $(this).serialize(),
        success: function($response) {
             $('#modal-ajax .modal-body').html($response.html);
        },
        fail: function($response) {
            notie.alert(3, $response.message, 3);
        }
    });
});
</script>
{% endif %}
