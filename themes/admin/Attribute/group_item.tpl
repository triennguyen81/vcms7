<tr class="treegrid-{{ item.getId }}{{ item.getParentId ? ' treegrid-parent-' ~ item.getParentId }}">
    {% hasperm 'nolock' 'attribute/edit' %}
    <td>
        <input name="chkId[]" class="minimal chkAttribute" type="checkbox" value="{{ item.getId }}">
    </td>
    {% endperm %}
    <td><a href="#" id="attribute_groups_title" class="editableText" data-type="text" data-pk="{{ item.getId }}" data-value="{{ item.getTitle }}" data-url="{{ MODULE_URL }}UpdateGroupField" href="javascript:;">{{ item.getTitle }}</a></td>
    {% hasperm 'nolock' 'attribute/edit' %}
    <td>
        <input name="chkOrder[]" type="text" class="form-control" value="{{ item.getOrder }}" />
        <input name="hdId[]" type="hidden" class="form-control" value="{{ item.getId }}" />
    </td>
    <td id="td-{{ item.getId }}">
        {% if item.getStatus %}
        <a href="javascript:setStatus({{ item.getId }},'disable')" title="{% lang noedit global_btn_active = 'Trạng thái đang bật, bấm vào đây để TẮT' %}"><i class="fa fa-2x fa-toggle-on"></i></a>
        {% else %}
        <a href="javascript:setStatus({{ item.getId }},'enable')" title="{% lang noedit global_btn_disable = 'Trạng thái đang tắt, bấm vào đây để BẬT' %}"><i class="fa fa-2x fa-toggle-off"></i></a>
        {% endif %}
    </td>
    <td><a href="{{ MODULE_URL }}editgroup/{{ item.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
    {% endperm %}
    {% hasperm 'nolock' 'attribute/delete' %}
    <td><a data-objact="deleteGroup" data-objname="{{ item.getTitle }}" data-objid="{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
    {% endperm %}
</tr>