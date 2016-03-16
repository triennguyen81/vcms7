<div class="panel box box-primary">
    <div class="box-header with-border">
        <h4 class="box-title">
            <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
            {{ LANG.t('menu_article_list',"Bài viết") }}
            </a>
        </h4>
    </div>
    <div id="collapseOne" class="panel-collapse collapse">
        <div class="nav-tabs-custom">
            <ul class="nav nav-tabs">
                <li class="active"><a href="#art_1" data-toggle="tab">{{ LANG.t('menu_recent_article',"Mới nhất") }}</a></li>
                <li><a href="#art_2" data-toggle="tab">{{ LANG.t('menu_search_article',"Tìm kiếm") }}</a></li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane active" id="art_1">
                    <form action="{{ MODULE_URL }}article" method="post">
                        <div class="box-body">
                            <ul class="check-list">
                            {% for row in recentarticles %}
                            <li><input value="{{ row.getId }}" name="chkIdArt[]" type="checkbox" class="minimal" /> {{ row.getTitle }}</li>
                            {% endfor %}
                            </ul>
                        </div>
                        <div class="box-footer">
                            <input type="checkbox" name="chkAllArt" class="minimal" /> {{ LANG.t('menu_check_all',"Chọn tất cả") }}
                            <button class="btn btn-primary pull-right">{{ LANG.t('menu_btn_add',"Thêm") }}</button>
                        </div>
                    </form>
                </div>
                <div class="tab-pane" id="art_2">
                    <div class="box-body">
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="menus_title" name="menus_title" placeholder="{{ LANG.t('menus_search_article_title',"Nhập vào tiêu đề tìm kiếm") }}">
                        </div>
                        <div class="col-sm-3">
                            <button class="btn btn-primary pull-right">{{ LANG.t('menu_article_search_btn',"Tìm") }}</button>
                        </div>
                        <div id="article-search-result">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
