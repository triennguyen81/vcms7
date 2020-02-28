<footer id="footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6">
                <h6>Bài viết mới nhất</h6>
                {% for recentArticle in footerRecentArticles %}
                <article class="d-flex">
                    {% if FILE.hasFeatured(recentArticle) %}
                    <div class="img mr-3"><a href="{{ BASE_URL }}{{ recentArticle.getItemSlug }}">
                        <amp-img alt="{{ recentArticle.getTitle }}" layout="responsive" src="{{ FILE.getFeatured(recentArticle).getThumbURL(100,70,6) }}" width="100" height="70"></amp-img>
                        <noscript><img alt="{{ recentArticle.getTitle }}" class="img-fluid" src="{{ FILE.getFeatured(recentArticle).getThumbURL(100,70,6) }}"></noscript>
                    </a></div>
                    {% endif %}
                    <div class="info">
                        <strong><a href="{{ BASE_URL }}{{ recentArticle.getItemSlug }}">{{ recentArticle.getTitle }}</a></strong>
                        <time datetime="{{ recentArticle.getPublishedAt }}">{{ recentArticle.getPublishedAt }}</time>
                    </div>
                </article>
                {% endfor %}
            </div>
            <div class="col-lg-4 col-md-6">
                <h6>Bài viết nổi  bật</h6>
                {% for highlightArticle in footerHiglightArticles %}
                <article class="d-flex">
                    <div class="img mr-3"><a href="{{ BASE_URL }}{{ highlightArticle.getItemSlug }}">
                        <amp-img alt="{{ highlightArticle.getTitle }}" layout="responsive" src="{{ FILE.getFeatured(highlightArticle).getThumbURL(100,70,6) }}" width="100" height="70"></amp-img>
                        <noscript><img alt="{{ highlightArticle.getTitle }}" class="img-fluid" src="{{ FILE.getFeatured(highlightArticle).getThumbURL(100,70,6) }}"></noscript>
                    </a></div>
                    <div class="info">
                        <strong><a href="{{ BASE_URL }}{{ highlightArticle.getItemSlug }}">{{ highlightArticle.getTitle }}</a></strong>
                        <time datetime="{{ highlightArticle.getPublishedAt }}">{{ highlightArticle.getPublishedAt }}</time>
                    </div>
                </article>
                {% endfor %}
            </div>
            <div class="col-md-4">
                <h6>Danh mục bài viết</h6>
                {{ MENU.render('footer') }}
            </div>
        </div>
        <div id="footer-2" class="row">
            <div class="col-md-8 col-sm-12 mb-4">
                <div class="row">
                    <div class="col-sm-4 text-center">
                        <amp-img width="265" height="90" layout="responsive" alt="{{ SETTING.s('global_website_name', 'Thị trường today') }} footer logo" src="{{ BASE_URL }}{{ SETTING.s('global_footer_logo', '') }}"></amp-img>
                        <noscript><img class="img-fluid" alt="{{ SETTING.s('global_website_name', 'Thị trường today') }} footer logo" src="{{ BASE_URL }}{{ SETTING.s('global_footer_logo', '') }}"></noscript>
                    </div>
                    <div class="col-sm-8">
                        <h6>Giới thiệu</h6>
                        <strong>Trang cung cấp thông tin kinh tế, pháp luật, thị trường chính xác & nhanh nhất mỗi ngày.</strong>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <h6>Kết nối cộng đồng</h6>
                <div class="social">
                    <a href="{{ SETTING.S('social_facebook', '') }}"><i class="fa fa-facebook"></i></a>
                    <a href="{{ SETTING.S('social_twitter', '') }}"><i class="fa fa-twitter"></i></a>
                    <a href="{{ SETTING.S('social_youtube', '') }}"><i class="fa fa-youtube"></i></a>
                    <a href="{{ SETTING.S('social_pinterest', 'https://www.pinterest.com/tinthitruong68/') }}"><i class="fa fa-pinterest"></i></a>
                    <a href="{{ SETTING.S('social_linkedin', 'https://www.linkedin.com/company/tin-thi-truong/') }}"><i class="fa fa-linkedin"></i></a>
                    <a href="{{ SETTING.S('social_reddit', 'https://www.reddit.com/user/tinthitruong') }}"><i class="fa fa-reddit"></i></a>
                    <a href="{{ SETTING.S('social_medium', 'https://medium.com/@thitruong.today') }}"><i class="fa fa-medium"></i></a>
                </div>
            </div>
        </div>
    </div>
</footer><!-- .footer -->
<div id="copyright">
    <div class="container">
        Bản quyền &copy; <a href="{{ ROOT_URL }}">{{ SETTING.s('global_website_name', 'Viet Solution') }}</a>.
    </div>
</div>
