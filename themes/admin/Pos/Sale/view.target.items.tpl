{% for detail in saleDetails %}
<tr class="pos-sale-item-row-{{ target.getId }} pos-sale-item-row">
    {% if loop.first %}<td rowspan="{{ saleDetails|length }}">&nbsp;</td>{% endif %}
    <td align="right">{{ detail.date.format('d/m/Y') }}</td>
    <td align="right">{{ detail.quantity }}</td>
    <td align="right">{{ target.dayQuantity(detail.date) }}</td>
    {% hasperm 'pos/owner' %}
    <td align="right">$ {{ detail.total|number_format(2) }}</td>
    <td align="right">$ {{ target.daySale(detail.date)|number_format(2) }}</td>
    {% endperm %}
    <td>{#<i class="fa fa-wechat text-green"></i>#}</td>
</tr>
{% endfor %}
{# Hiển thị thêm chi tiết cho khi bấm vào từng ngày #}
