{# Render items when select related products on pop up #}
{% for key,item in items %}
<div class="col-md-4 product-item">
    <input type="hidden" name="related_product_ids[]" value="{{ item.getId }}" />
    <div class="product-item-border">
        <div class="row">
            <div class="col-md-5">
                <img src="{{ relatedFiles[item.getId].getImageThumbUrl(200,150,2) }}" class="img-thumbnail img-responsive" />
            </div>
            <div class="col-md-7">
                <div class="row">
                <label class="product-item-title">{{ item.getTitle }}</label>
                - {% lang product_price = "Giá" %}: {{ item.getPrice|number_format('2','.',',') }}<br />
                - {% lang product_quantity = "Số lượng" %}: {{ item.getQuantity }}<br />
                <div class="pull-right">
                    {% if product.getId or addType == 'edit' %}
                    <button data-id="{{ item.getId }}" type="button" class="remove-product btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                    {% else %}
                    <button type="button" class="remove-product btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                    {% endif %}
                </div>
                </div>
            </div>
        </div>
    </div>
</div>
{% endfor %}
