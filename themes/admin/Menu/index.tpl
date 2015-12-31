{% extends 'layout.tpl' %}
{% block body %}
<section class="content">
    <div class="row">
        <div class="col-md-6">
            <div class="box box-info">
                <div class="box-header width-border">
                    <h3 class="box-title">Create New Menu</h3>
                </div>
                <div class="box-body">
<div class="form-group">
    <label>Title</label>
    <input type="text" class="form-control" name="menu_title" />
</div>
                    <div class="form-group">
                        <label>Parent</label>
                        <select class="form-control">
                            {% for key, menu in menus %}
                            <option value="{{ menu.getId }}">{{ menu.getTitle(levels[key]) }}</option>
                            {% endfor %}
                        </select>
                        <p class="help-block">Choose the parent menu.</p>
                    </div>
                    <div class="form-group">
                        <label>Key</label>
                        <input type="text" class="form-control" name="menu_title" />
                    </div>
                    <div class="form-group">
                        <label>URL</label>
                        <input type="text" class="form-control" name="menu_title" />
                    </div>
                    <div class="checkbox">
                  <label>
                    <input type="checkbox"> Use target="_blank"
                  </label>
                </div>
                <div class="checkbox">
              <label>
                <input type="checkbox"> Active
              </label>
            </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="box box-info">
                <div class="box-header width-border">
                    <h3 class="box-title">Create New Menu</h3>
                </div>
                <div class="box-body">
                    <div class="form-group">
                        <label>Parent</label>
                        <select class="form-control">
                            <option>Root</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{% endblock %}
