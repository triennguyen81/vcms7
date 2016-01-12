{% extends 'layout.tpl' %}
{% block body %}
    <div class="row">
        <div class="col-md-6">
            <div class="box box-info">
                <div class="box-header width-border">
                    <h3 class="box-title">Create New Menu</h3>
                </div>
                <div class="box-body">
                    <form action="{{ MODULE_URL }}{{ BASE_ACTION | raw }}" method="post">
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" class="form-control" name="admin_menus_title" />
                    </div>
                    <div class="form-group">
                        <label>Parent</label>
                        <select class="form-control" name="admin_menus_parent_id">
                            <option value="0">Root</option>
                            {% for key, menu in menus %}
                            <option value="{{ menu.getId }}">{{ menu.getTitle() }}</option>
                            {% endfor %}
                        </select>
                        <p class="help-block">Choose the parent menu.</p>
                    </div>
                    <div class="form-group">
                        <label>Path</label>
                        <input type="text" class="form-control" name="admin_menus_path" />
                    </div>
                    <div class="form-group">
                        <label>Icon</label>
<!-- Button tag -->
<div role="iconpicker" name="admin_menus_icon" data-iconset="fontawesome" data-rows="2" data-cols="12" data-unselected-class="btn-info"></div>
                    </div>
                    <div class="row">
                        <div class="col-xs-2"><label>Order</label>
                        <input type="text" class="form-control" name="admin_menus_order" /></div>
                        <div class="col-xs-1">&nbsp;</div>
                        <div class="col-xs-4"><label>Status</label>
                            <div class="checkbox">
                              <input type="checkbox" name="admin_menus_status"> Active
                          </div></div>
                    </div>
                </div>
                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary">Add menu</button>
                    </div>
                </form>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box box-info">
                    <div class="box-header width-border">
                        <h3 class="box-title">Current Menu</h3>
                    </div>
                    <div class="box-body">
                        {% for key, menu in menus %}
                            {{ menu.getTitle() }}<br />
                        {% endfor %}
                    </div>
                </div>
            </div>
        </div>

{% endblock %}
