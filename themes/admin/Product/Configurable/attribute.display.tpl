{% set attribute = configurableProduct.attribute(configurableAttribute.getKey) %}
{% if attribute.entity.getType == constant('VSAttributeType::COLOR') %}
    <i class="attribute-color" style="background: {{ attribute.value }}"></i>
{% elseif attribute.entity.getType == constant('VSAttributeType::IMAGE') %}
    <img src="{{ attribute.value }}" class="attribute-image">
{% else %}
    {{ attribute.value }}
{% endif %}