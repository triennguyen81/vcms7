<style type="text/css">
.dragable-handler {
    cursor: move;
}
</style>
<div id="product-grouped" class="tab-pane">
    <div class="row">
        <div class="col-md-12 form-group">
            <div class="pull-right">
                <button type="button" id="btn-add-grouped" class="btn btn-info">{% lang product_add_grouped_product = 'Thêm sản phẩm vào nhóm' %}</button>
            </div>
        </div>
    </div>
    <div class="option-draggable connected-option">
        <!-- <input id="configurable-attribute-group" type="hidden" name="configurable_attribute_group" value="{{ attributeGroupId }}" /> -->
        <table class="table table-hover table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>{% lang product_image = 'Hình ảnh' %}</th>
                    <th>{% lang product_name = 'Tên sản phẩm' %}</th>
                    <th>{% lang product_sku = 'Mã sản phẩm' %}</th>
                    <th>{% lang product_price = 'Giá' %}</th>
                    <th>{% lang product_quantity = 'Số lượng' %}</th>
                    <th>{% lang product_action = 'Tác vụ' %}</th>
                </tr>
            </thead>
            <tbody id="table-grouped-product-body">
                <!-- {% if not product.getId %}
                    {% for attribute in configurableAttributes %}
                    <input class="configurable-attribute" type="hidden" name="configurable_attributes[]" value="{{ attribute.getId }}" />
                    {% endfor %}
                {% endif %} -->

            </tbody>
        </table>
        <style type="text/css">
        .modal-dialog {
            width: 80% !important;
        }
        </style>
    </div>
</div>
