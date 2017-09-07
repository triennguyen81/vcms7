{# Render items when select related products on pop up #}
{% for key,item in items %}
<div class="col-lg-4 col-md-6 col-xs-6 product-item">
    {% if not objectId %}<input type="hidden" name="product_ids[]" value="{{ item.getId }}" />{% endif %}
    <input type="hidden" name="ignore_product_ids[]" value="{{ item.getId }}" />
    <div class="product-item-border{{ selectProduct is defined and selectProduct == item.getId ? ' selected' }}">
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
            </div><!-- .col-md-7 -->
        </div><!-- .row -->
    </div><!-- .product-item-border -->
    {% if selectProduct is defined %}
        <div class="select">
            <label for="selected-{{ item.getId }}">{{ selectProductLabel }}</label>
            <input id="selected-{{ item.getId }}" type="radio" name="product_id_selected" value="{{ item.getId }}"{{ selectProduct == item.getId ? ' checked="checked"' }}>
        </div>
    {% endif %}
    {% if productQuantity is defined %}
        <div class="quantity form-inline col-md-4">
            <div class="form-group">
                <label>{{ productQuantityLabel }}</label>
                <input value="{{ productQuantity[item.getId] ?: 1 }}" name="product_quantity[{{ item.getId }}]" type="number" class="form-control" style="text-align: right; width: 70px"/>
            </div>
        </div>
    {% endif %}
</div>
{% endfor %}
