{% for trackingTime in trackingTimes %}
<tr class="warehouse-tracking-item-row-{{ tracking.getId }} warehouse-tracking-item-row">
    {% if loop.first %}<td rowspan="{{ trackingTimes|length }}">&nbsp;</td>{% endif %}
    <td align="right">{{ trackingTime.getDate|date('d/m/Y') }}</td>
    <td align="right">{{ (trackingTime.trackingItems)|first.getDeposit }}</td>
    <td align="right">{{ (trackingTime.trackingItems)|first.getWithdraw }}</td>
    <td align="right">{{ (trackingTime.trackingItems)|first.getInventory }}</td>
    <td align="right">{{ (trackingTime.trackingItems)|first.getQuantity }}</td>
    <td align="center">{{ (trackingTime.trackingItems)|first.tracking.unit.getTitle }}</td>
    <td>&nbsp;</td>
</tr>
{% endfor %}
{# Hiển thị thêm chi tiết cho khi bấm vào từng ngày #}
