<div id="tier-price-container" class="form-group col-md-12">
    <label>{% lang product_tier_price = "Giá phân tầng" %}</label>
    <div class="row">
        <div class="col-md-5">
            <label>{% lang product_quantity = "Số lượng" %}</label>
        </div>
        <div class="col-md-5">
            <label>{% lang product_price = "Giá" %}</label>
        </div>
    </div>
    <div class="row tier-price">
        {% for tierPrice in shipping.tierPrices %}
        <div class="item">
            <div class="col-md-5 form-group">
                <input data-type="quantity" data-id="{{ tierPrice.getId }}" value="{{ tierPrice.getQuantity }}" style="text-align: right;" data-v-min="0" data-v-max="1000000000000" type="text" class="tier-autosave vsnumber form-control">
            </div>
            <div class="col-md-5 form-group">
                <input data-type="price" data-id="{{ tierPrice.getId }}" value="{{ tierPrice.getPrice }}" name="tier_prices[]" style="text-align: right;" type="text" class="tier-autosave vsnumber form-control">
            </div>
            <div class="col-md-2">
                <button data-id="{{ tierPrice.getId }}" type="button" class="remove-price btn btn-default"><i class="fa fa-trash"></i></button>
            </div>
        </div>
        {% endfor %}
    </div>
    <div class="row tier-price">
        <div class="col-md-5 form-group">
            <input name="tier_quantities[]" style="text-align: right;" data-v-min="0" data-v-max="1000000000000" type="text" class="vsnumber form-control">
        </div>
        <div class="col-md-5 form-group">
            <input name="tier_prices[]" style="text-align: right;" type="text" class="vsnumber form-control">
        </div>
        <div class="btn-group btn-group-xs col-md-2">
            <button type="button" class="remove-price btn btn-default"><i class="fa fa-trash"></i></button>
            <button type="button" class="more-price btn btn-default"><i class="fa fa-plus"></i></button>
        </div>
    </div>
</div>
