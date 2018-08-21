{% set orderStatuses = constant("VSOrderStatus::STATUS") %}
{% for orderId, order in orders %}
<tr>
    <td>{{ order.getId }}</td>
    <td>{{ order.getCode }}
        {% if order.getUserId %}
        <a href="#" title="{% lang order_registered_user = "Đơn hàng có đăng ký thành viên" %}" data-toggle="lightbox" data-remote="{{ BASE_URL }}user/detail/{{ order.getUserId }}" data-title="{% lang user_detail_title = "Thông tin thành viên" %}">
            <i class="fa fa-2x fa-user text-aqua"></i>
        </a>
        {% endif %}
    </td>
    {% if orderCouponCodes is not empty %}
        {% set cc = orderCouponCodes[orderId] %}
        <td>{{ cc.getCode }}</td>
        {#<td>{{ cc.getLimit ? cc.getLimit - cc.getUsedQuantity : LANG.t('promotion_multi_code_no_limit', 'Không giới hạn') }}</td>#}
        <td class="collaborators" data-id="{{ collaborators is not empty ? collaborators[cc.getObjects['Collaborator'][0]].getId }}">
            {% if collaborators is not empty %}
                {{ collaborators[cc.getObjects['Collaborator'][0]].getName }}
            {% endif %}
        </td>
    {% endif %}
    <td><dl class="user-info">
            <dt>{% lang order_user_name = "Tên" %}</dt><dd>: {{ order.getName }}</dd>
            <dt>Email</dt><dd>: {{ order.getEmail }}</dd>
            <dt>{% lang order_phone = "Điện thoại" %}</dt><dd>: {{ order.getPhone }}</dd>
        </dl>
    </td>
    <td>{{ order.getAddress }}</td>
    <td style="text-align: right;">{{ order.getTotal|number_format }} đ</td>
    <td>{{ order.getCreatedAt|date('d/m/Y H:i:s') }}</td>
    <td>
        <div class="form-group">
            <select data-id="{{ order.getId }}" class="order-status vs-select form-control">
                {% for value,status in orderStatuses %}
                <option value="{{ value }}"{% if order.getStatus == value %} selected{% endif %}{% if value < constant('VSOrderStatus::DELIVERY') or order.getStatus == constant('VSOrderStatus::CHECKING_OUT') %} disabled{% endif %}>{{ LANG.t('order_status_'~value,status) }}</option>
                {% endfor %}
            </select>
        </div>
        <div class="btn-group">
            <button type="button" class="btn btn-warning" title="{% lang order_view_detail = "Xem chi tiết đơn hàng" %}" data-toggle="lightbox" data-remote="{{ BASE_URL }}order/detail/{{ order.getId }}" data-title="{% lang order_title = "Đơn đặt hàng" %} #{{ order.getCode }}" data-width="1000">
                <i class="fa fa-shopping-cart"></i>
            </button>
            {% if order.getStatus==constant("VSOrderStatus::PENDING_UNPAID") %}
            <button type="button" class="btn btn-info" title="{% lang order_query = "Quá trình thanh toán chưa hoàn tất, bạn cần kiểm tra lại tình trạng từ cổng thanh toán" %}">
                <i class="fa fa-exclamation"></i>
            </button>
            {% endif %}
            {% if ADMIN.isRoot %}
            <button type="button" class="btn btn-danger" data-title="{% lang order_btn_delete_hint = "Xoá đơn hàng này" %}" data-url="{{ BASE_URL }}order/delete/{{ order.getId }}" data-objname="{% lang noedit order_of = "Đơn hàng của" %} [{{ order.getName }}]" data-toggle="modal" data-target="#modal-confirm"><i class="fa fa-close"></i></button>
            {% endif %}
        </div>
    </td>
</tr>
{% endfor %}
