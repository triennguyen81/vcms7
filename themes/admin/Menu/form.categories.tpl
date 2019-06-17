<div class="panel box box-danger">
    <div class="box-header with-border">
        <h4 class="box-title">
            <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">
                {% lang menu_category_list = 'Danh mục' %}
            </a>
        </h4>
    </div>
    <div id="collapseTwo" class="panel-collapse collapse">
        <form id="frm-category" action="{{ MODULE_URL }}category" method="post">
            <div class="box-body">
                <select class="form-control" id="module-category">
                    <option value=""> --- </option>
                    {% for row in moduleCategories %}
                    {% if SETTING.s((row.getKey|replace({'@':''}))|lower~'_show_categories', 0) == 1 %}
                    <option value="{{ row.getKey }}">{{ row.getTitle }}</option>
                    {% endif %}
                    {% endfor %}
                </select>
                <div id="categories" class="form-group">
                    {% include 'Menu/list.categories.tpl' %}
                </div>
            </div>
            <div class="box-footer">
                <input id="chkAllCat" name="chkAllCat" type="checkbox" class="minimal" /> &nbsp; <b>{% lang menu_check_all = 'Chọn tất cả' %}</b>
                <button class="btn btn-primary pull-right">{% lang menu_btn_add = 'Thêm' %}</button>
            </div>
        </form>
    </div>
</div>
