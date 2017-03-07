{# Render items when select related products on pop up #}
{% for key,item in items %}
<div class="col-md-4 product-item">
    {% if not objectId %}<input type="hidden" name="product_ids[]" value="{{ item.getId }}" />{% endif %}
    <input type="hidden" name="ignore_product_ids[]" value="{{ item.getId }}" />
    <div class="product-item-border">
        <div class="row">
            <div class="col-md-5">
                <img src="{{ productImgs[item.getId].getImageThumbUrl(200,150,2) }}" class="img-thumbnail img-responsive" />
            </div>
            <div class="col-md-7">
                <div class="row">
                <label class="product-item-title"><a href="{{ ROOT_URL }}product/detail/{{ item.getId }}" target="_blank" title="{% lang noedit product_view_detail="Xem sản phẩm này ngoài public" %}">{{ item.getTitle }}</a></label>
                - {% lang product_price = "Giá" %}: {{ item.getPrice|number_format('2','.',',') }}<br />
                - {% lang product_quantity = "Số lượng" %}: {{ item.getQuantity }}<br />
                <div class="pull-right">
                    <button data-id="{{ item.getId }}" type="button" class="remove-product btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                </div>
                </div>
            </div>
        </div>
    </div>
</div>
{% endfor %}
