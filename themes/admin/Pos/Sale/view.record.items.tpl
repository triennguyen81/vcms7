{% set items = sale.order.items %}
{% for item in items %}
<tr class="pos-sale-item-row-{{ sale.id }} pos-sale-item-row">
    {% if loop.first %}<td rowspan="{{ items|length }}">&nbsp;</td>{% endif %}
    <td>{{ item.getTitle }}
        <span class="text-muted">({{ item.getSku }})</span>
    </td>
    <td align="right">$ {{ item.getPrice|number_format(2) }}</td>
    <td align="right">{{ item.getQuantity|number_format }}</td>
    <td align="right">$ {{ item.getTotal|number_format(2) }}</td>
    <td>{#<i class="fa fa-wechat text-green"></i>#}</td>
</tr>
{% endfor %}
{# Hiển thị thêm chi tiết cho khi bấm vào từng ngày #}
