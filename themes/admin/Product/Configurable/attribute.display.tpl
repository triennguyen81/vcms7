{% set attribute = configurableProduct.attribute(configurableAttribute.getKey) %}
{% if attribute.entity.getType == constant('VSAttributeType::COLOR') %}
    <i class="color-value" style="background: {{ attribute.value }}"></i>
{% else %}
    {{ attribute.value }}
{% endif %}