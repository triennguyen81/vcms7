{% for trackingTime in trackingTimes %}
<tr class="pos-sale-item-row-{{ tracking.getId }} pos-sale-item-row">
    {% if loop.first %}<td rowspan="{{ trackingTimes|length }}">&nbsp;</td>{% endif %}
    <td align="right">{{ trackingTime.getDate|date('d/m/Y') }}</td>
    <td align="right">{{ (trackingTime.trackingItems)|first.getDeposit }}</td>
    <td align="right">{{ (trackingTime.trackingItems)|first.getQuantity }}</td>
    <td colspan=2>&nbsp;</td>
</tr>
{% endfor %}
{# Hiển thị thêm chi tiết cho khi bấm vào từng ngày #}
