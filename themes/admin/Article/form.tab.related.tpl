{% if SETTING.s(REQUEST.vs(0) ~ '_has_related_article',0) %}
{% include 'Article/list.articles.css.tpl' %}
<div id="article-related" class="tab-pane">
    <div class="row">
        <div class="col-md-12 form-group">
            <div class="pull-right">
                <button id="add-articles" data-url="{{ BASE_URL }}{{ BASE_ADMIN }}?vs=article/selectList&containerId=article-list" data-toggle="modal" data-target="#modal-ajax" type="button" class="btn btn-info">{% lang product_choose_article_btn = "Chọn bài viết" %}</button>
            </div>
        </div>
    </div>
    <div id="article-list" class="row connected-related">
        {% if data.getId %}{% set objectId = data.getId %}{% endif %}
        {% set items = data.articles %}
        {% include 'Article/list.articles.tpl' %}
    </div>
    <div class="row">
        <div class="col-md-12 form-group">
            <div class="pull-right">
                <button id="add-articles" data-url="{{ BASE_URL }}{{ BASE_ADMIN }}?vs=article/selectList&containerId=article-list" data-toggle="modal" data-target="#modal-ajax" type="button" class="btn btn-info">{% lang product_choose_article_btn = "Chọn bài viết" %}</button>
            </div>
        </div>
    </div>
</div>
{% endif %}
