<div class="panel box box-primary">
    <div class="box-header with-border">
        <h4 class="box-title">
            <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
            {% lang menu_article_list = "Bài viết" %}
            </a>
        </h4>
    </div>
    <div id="collapseOne" class="panel-collapse collapse">
        <div class="nav-tabs-custom">
            <ul class="nav nav-tabs">
                <li class="active"><a href="#article-recent" data-toggle="tab">{% lang menu_recent_article = "Mới nhất" %}</a></li>
                <li><a href="#article-search" data-toggle="tab">{% lang menu_search_article = "Tìm kiếm" %}</a></li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane active" id="article-recent">
                    <form id="frm-articles" action="{{ MODULE_URL }}article" method="post">
                        <div class="box-body">
                            <ul class="check-list">
                            {% for row in articles %}
                            <li><input value="{{ row.getId }}" name="chkIdArt[]" type="checkbox" class="chkArticle minimal" /> {{ row.getTitle }}</li>
                            {% endfor %}
                            </ul>
                        </div>
                        <div class="box-footer">
                            <input type="checkbox" id="chkAllArt" name="chkAllArt" class="minimal" /> {% lang menu_check_all = "Chọn tất cả" %}
                            <button class="btn btn-primary pull-right">{% lang menu_btn_add = "Thêm" %}</button>
                        </div>
                    </form>
                </div>
                <div class="tab-pane" id="article-search">
                    <form id="frm-article-search" action="{{ MODULE_URL }}article" method="post">
                    <div class="box-body">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="input-group">
                                    <input type="text" class="form-control" id="article-keywords" placeholder="{% lang noedit menus_search_article_title = "Nhập vào tiêu đề tìm kiếm" %}">
                                    <span class="input-group-btn">
                                        <button type="button" id="btn-article-search" class="btn btn-default"><i class="fa fa-search"></i></button>
                                    </span>
                                </div>
                                <div id="article-result">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="box-footer">
                        <input type="checkbox" id="chksAllArt" name="chksAllArt" class="minimal" /> {% lang menu_check_all = "Chọn tất cả" %}
                        <button type="submit" class="btn btn-primary pull-right">{% lang menu_btn_add = "Thêm" %}</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
