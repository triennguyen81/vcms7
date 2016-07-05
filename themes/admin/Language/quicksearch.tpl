<div class="box box-info">
    <div class="box-header with-border">
        <form action="{{ MODULE_URL }}search" method="post">
        <div class="row">
            <div class="col-md-3"><i class="fa fa-search text-light-blue"></i>
            <h3 class="box-title">
                {% lang language_quick_search = "Tìm nhanh và dịch" %}
            </h3>
        </div>
        <div class="col-md-9">
            <div class="row">
                <div class="col-sm-6">
                    <input name="lang_search_value" type="text" class="form-control" placeholder="{% lang noedit language_search_keywords = "Nhập vào từ khoá" %}" />
                </div>
                <div class="col-sm-2">
                    <label><input type="radio" class="minimal" name="lang_search_type" value="admin" checked /> Admin</label>
                </div>
                <div class="col-sm-2">
                    <label><input type="radio" class="minimal" name="lang_search_type" value="public" /> Public</label>
                </div>
                <div class="col-sm-2">
                    <button type="submit" class="btn btn-primary">
                    {% lang language_btn_search = "Tìm" %}
                    </button>
                </div>
            </div>
        </div>
    </div>
        </form>
    </div>
</div>
