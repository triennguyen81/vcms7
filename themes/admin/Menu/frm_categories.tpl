<div class="panel box box-danger">
    <div class="box-header with-border">
        <h4 class="box-title">
            <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">
                {{ LANG.t('menu_category_list',"Danh mục") }}
            </a>
        </h4>
    </div>
    <div id="collapseTwo" class="panel-collapse collapse">
        <form action="{{ MODULE_URL }}category" method="post">
            <div class="box-body">
                <select class="form-control" id="module-category">
                    {% for row in modulecategories %}
                    <option value="{{ row.getKey }}">{{ row.getTitle }}</option>
                    {% endfor %}
                </select>
                <div id="categories" class="form-group">
                    {% include 'Menu/category.tpl' %}
                </div>
            </div>
            <div class="box-footer">
                <input name="chkAllCat" type="checkbox" class="minimal" /> &nbsp; <b>{{ LANG.t('menu_check_all',"Chọn tất cả") }}</b>
                <button class="btn btn-primary pull-right">{{ LANG.t('menu_btn_add',"Thêm") }}</button>
            </div>
        </form>
    </div>
</div>
