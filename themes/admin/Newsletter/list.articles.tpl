{# Render items when select related articles on pop up #}
<input type="hidden" name="object" value="article">
<table class="table dataTable table-responsive table-hover table-striped" style="margin-top: 5px">
<tbody>
{% for key,item in articleItems %}
<tr class="article-item">
    <td style="width: 160px">
        <input type="hidden" name="object_ids[]" value="{{ item.getId }}" />
        <input type="hidden" name="ignore_article_ids[]" value="{{ item.getId }}" />
        <img src="{{ FILE.getFeatured(item).getThumbURL(150,100,2) }}" class="img-responsive" />
    </td>
    <td>
        <a href="{{ ROOT_URL }}article/detail/{{ item.getId }}" target="_blank" title="{% lang noedit article_view_detail="Xem sản phẩm này ngoài public" %}">{{ item.getTitle }}</a>
    </td>
    <td>{{ item.getPublishedAt|date('d/m/Y H:i:s') }}</td>
    <td>
        <input tabindex="{{ loop.index}}" type="type" name="object_orders[]" class="form-control">
    </td>
    <td>
        <button data-id="{{ item.getId }}" type="button" class="remove-article btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
    </td>
</tr>
{% endfor %}
</tbody>
</table>