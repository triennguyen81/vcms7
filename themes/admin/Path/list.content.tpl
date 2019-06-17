{% set langPath = "" %}
{% if not LANG.getContentLanguage.isDefault %}
{% set langPath = LANG.getContentLanguage.getCode~"/" %}
{% endif %}
{% for item in paths %}
<tr>
    <td>{{ item.getId }}</td>
    {% if item.getRedirect == constant('VSPath::NON_REDIRECT') %}
    <td>{{ item.getReal }}</td>
    <td><a href="#" data-name="alias" class="editable-text" data-type="textarea" data-pk="{{ item.getId }}" data-value="{{ item.getAlias }}" data-url="{{ MODULE_URL }}updateField">{{ item.getAlias }}</a></td>
    {% else %}
    <td>{{ item.getAltReal }}</td>
    <td>{{ item.getAltAlias }}</td>
    {% endif %}
    <td>{% if item.getRedirect == constant('VSPath::NON_REDIRECT') %}
        <a title="{% lang noedit path_type_noredirect = 'Đích' %}" href="javascript:void();"><i class="fa text-green fa-crosshairs"></i></a>
        {% else %}
        <a title="{% lang noedit path_type_redirect = 'Chuyển hướng' %}" href="javascript:void();"><i class="fa text-aqua fa-arrow-circle-right"></i></a>
        {% endif %}
    </td>
    <td>
        <a target="_blank" href="{{ ROOT_URL }}{{ langPath }}{{ item.getAlias }}"><i class="fa fa-external-link"></i></a>
    </td>
    <td>
        <a data-url="{{ MODULE_URL }}delete/{{ item.getId }}" data-title="{{ item.getAlias }}" data-toggle="modal" data-target="#modal-confirm" href="#">
            <i class="text-red fa-2x fa fa-close">&nbsp;</i>
        </a>
    </td>
</tr>
{% endfor %}
