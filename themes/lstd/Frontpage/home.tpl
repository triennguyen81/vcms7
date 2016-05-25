{% extends 'layout.tpl' %}
{% block body %}
<section id="main-slider">
    <div id="slider">
        <ul class="slides">
            <li><a title="Tư vấn sử hữu trí tuệ" href="{{ BASE_URL }}tu-van-phap-luat/tu-van-so-huu-tri-tue" target="_self"><img  u="image" src="{{ PUBLIC_ASSETS_URL }}img/slider/tuvanluattritue.jpg" title="Tư vấn sử hữu trí tuệ" alt="Tư vấn sử hữu trí tuệ" /></a></li>
            <li><a title="Tư vấn luật doanh nghiệp" href="{{ BASE_URL }}tu-van-phap-luat/tu-van-luat-doanh-nghiep" target="_self"><img  u="image" src="{{ PUBLIC_ASSETS_URL }}img/slider/tuvanluatdoanhnghiep.jpg" title="Tư vấn luật doanh nghiệp" alt="Tư vấn luật doanh nghiệp" /></a></li>
            <li><a title="Án hình sự" href="{{ BASE_URL }}tu-van-phap-luat/an-hinh-su" target="_self"><img  u="image" src="{{ PUBLIC_ASSETS_URL }}img/slider/Anhinhsu.jpg" title="Án hình sự" alt="Án hình sự" /></a></li>
            <li><a title="Thủ tục đầu tư nước ngoài" href="{{ BASE_URL }}tu-van-phap-luat/tu-van-dau-tu" target="_self"><img  u="image" src="{{ PUBLIC_ASSETS_URL }}img/slider/thutucdautunuocngoai.jpg" title="Thủ tục đầu tư nước ngoài" alt="Thủ tục đầu tư nước ngoài" /></a></li>
            <li><a title="Tu vấn hôn nhân gia đình" href="{{ BASE_URL }}tu-van-phap-luat/tu-van-hon-nhan-gia-dinh" target="_self"><img  u="image" src="{{ PUBLIC_ASSETS_URL }}img/slider/Tuvanhonnhanvagiadinh.jpg" title="Tu vấn hôn nhân gia đình" alt="Tu vấn hôn nhân gia đình" /></a></li>
            <li><a title="Án dân sự" href="{{ BASE_URL }}tu-van-phap-luat/an-dan-su" target="_self"><img  u="image" src="{{ PUBLIC_ASSETS_URL }}img/slider/dansu.jpg" title="Án dân sự" alt="Án dân sự" /></a></li>
            <li><a title="Tư vấn xin giấy phép" href="{{ BASE_URL }}tu-van-phap-luat/tu-van-xin-giay-phep" target="_self"><img  u="image" src="{{ PUBLIC_ASSETS_URL }}img/slider/tuvanxinhgiayphep.jpg" title="Tư vấn xin giấy phép" alt="Tư vấn xin giấy phép" /></a></li>
        </ul>
    </div><!-- #slider -->
</section><!-- #main-slider -->
<section id="home-service">
    <div id="service-wrap">
        <div class="outer" id="div-left"></div>
        <div class="outer" id="div-right"></div>
          <h1>{% lang home_main_title = "VĂN PHÒNG LUẬT SƯ UY TÍN, CHUYÊN NGHIỆP: CHUYÊN TƯ VẤN CÁC THỦ TỤC PHÁP LÝ" %}</h1>
          <ul class="service-slides">
          	<li>
                <a href="/dich-vu/luat-su-tu-van" alt="Luật sư tư vấn" class="img">
                    <img src="{{ PUBLIC_ASSETS_URL }}img/slider/to-tung-dan-su.jpg" alt="Luật sư tư vấn" />
                    <div class="over-mark"></div>
                </a>
                <a href="/dich-vu/luat-su-tu-van" alt="Luật sư tư vấn" class="name">Luật sư tư vấn</a>
                <p class="more">Khách hàng được Luật The Light cung cấp dịch vụ tư vấn pháp luật hoàn hảo trong mọi lĩnh vực qua tổng đài Hotline 19000069, email, facebook hoặc tư vấn trực tiếp tại văn phòng</p>
            </li>
          	<li><a href="/dich-vu/luat-su-tranh-tung" alt="Luật sư tranh tụng" class="img"><img src="{{ PUBLIC_ASSETS_URL }}img/slider/luat-su-tranh-tung.jpg" alt="Luật sư tranh tụng" /><div class="over-mark"></div></a>  <a href="/dich-vu/luat-su-tranh-tung" alt="Luật sư tranh tụng" class="name">Luật sư tranh tụng</a>  <p class="more">Với đội ngũ luật sư giàu kinh nghiệm, Luật The Light được quyền tham gia tố tụng tại các Tòa án, Viện kiểm sát và cơ quan cảnh sát điều tra các cấp, tại các tỉnh, thành trên toàn quốc.</p></li>
          	<li><a href="/dich-vu/tu-van-truc-tuyen" alt="Tư vấn trực tuyến" class="img"><img src="{{ PUBLIC_ASSETS_URL }}img/slider/tu-van-truc-tuyen.jpg" alt="Tư vấn trực tuyến" /><div class="over-mark"></div></a>  <a href="/dich-vu/tu-van-truc-tuyen" alt="Tư vấn trực tuyến" class="name">Tư vấn trực tuyến</a>  <p class="more">Hiểu rõ về chuyên môn cũng như nắm bắt được thị hiếu Quý khách hàng, Luật The Light đã xây dựng bộ phận tư vấn qua nhiều kênh khác nhau: Tổng đài 1900 0069, email, facebook, skype,…</p></li>
          	<li><a href="/dich-vu/dai-dien-ngoai-to-tung" alt="Đại diện ngoài tố tụng" class="img"><img src="{{ PUBLIC_ASSETS_URL }}img/slider/dai-dien-ngoai-to-tung.jpg" alt="Đại diện ngoài tố tụng" /><div class="over-mark"></div></a> <a href="/dich-vu/dai-dien-ngoai-to-tung" alt="Đại diện ngoài tố tụng" class="name">Đại diện ngoài tố tụng</a> <p class="more">Luật The Light được quyền thay mặt và đại diện cho khách hàng dưới hình thức ủy quyền tham gia giải quyết các vấn đề liên quan đối với các cơ quan nhà nước, các tổ chức và cá nhân khác.</p></li>
         	<li><a href="/dich-vu/dich-vu-phap-ly-khac" alt="Dịch vụ pháp lý khác" class="img"><img src="{{ PUBLIC_ASSETS_URL }}img/slider/dich-vu-phap-ly.jpg" alt="Dịch vụ pháp lý khác" /><div class="over-mark"></div></a> <a href="/dich-vu/dich-vu-phap-ly-khac" alt="Dịch vụ pháp lý khác" class="name">Dịch vụ pháp lý khác</a> <p class="more">Luật The Light tư vấn và thực hiện các dịch vụ pháp lý khác như dịch vụ cấp giấy phép, làm sổ đỏ...</p></li>
        </ul>
    </div>
</section>
<section id="main-home">
    <div class="col-md-8">
        <h2>{% lang home_news = "TIN TỨC PHÁP LUẬT" %}</h2>
        {% for article in recentarticles %}
            {% if loop.index == 1 %}
            <div class="first-post col-md-6">
                <div class="row">
            {% endif %}
            {% if loop.index == (SETTING.s('frontpage_main_post',2)+1) %}
            <div class="list-post col-md-6">
            {% endif %}
            {% if loop.index <= SETTING.s('frontpage_main_post',2) %}
            <article class="main-article">
                <figure>
                    <a title="{% lang article_view = "Xem bài viết" %}: {{ article.getTitle }}" href="{{ BASE_URL }}{{ article.getItemSlug }}">
                        <img alt="{{ article.getTitle }}" src="{{ listFiles[article.getId].getImageThumbUrl(330,170) }}" width="330" height="170" />
                    </a>
                </figure>
                <header>
                    <h3><a href="{{ BASE_URL }}{{ article.getItemSlug }}">{{ article.getTitle }}</a></h3>
                    <p>{{ article.getIntro }}</p>
                </header>
            </article>
            {% else %}
            <article>
                <figure>
                    <a title="{% lang article_view = "Xem bài viết" %}: {{ article.getTitle }}" href="{{ BASE_URL }}{{ article.getItemSlug }}">
                        <img alt="{{ article.getTitle }}" width="130" height="90" src="{{ listFiles[article.getId].getImageThumbUrl(130,90) }}" />
                    </a>
                </figure>
                <header>
                    <h4><a title="{% lang article_view = "Xem bài viết" %}: {{ article.getTitle }}" href="{{ BASE_URL }}{{ article.getItemSlug }}">
                        {{ article.getTitle }}
                    </a></h4>
                </header>
            </article>
            {% endif %}
            {% if loop.index == SETTING.s('frontpage_main_post',2) %}
                </div>
            </div>
            {% endif %}
            {% if loop.last %}
            </div>
            {% endif %}
        {% endfor %}
    </div>
    <div class="col-md-4">
        <div class="row">
            <div class="col-md-12 col-sm-6" id="home-consulting">
                <h3>{% lang home_consulting = "HỎI ĐÁP - TƯ VẤN" %}</h3>
                {% for article in rightrecent %}
                <article>
                    <figure>
                        <a href="{{ article.getItemSlug }}"><img src="{{ listFiles[article.getId].getImageThumbUrl(75,75) }}" width="75" height="75" /></a>
                    </figure>
                    <h5><a href="{{ article.getItemSlug }}">{{ article.getTitle }}</h5></a>
                </article>
                {% endfor %}
            </div>
            <div class="col-md-12 col-sm-6">
                {% include 'Supportonline/block.tpl' %}
            </div>
        </div>
    </div>
</section>
{% endblock %}
{% block rightsidebar %}
{# just for making global right sidebar blank in this view #}
{% endblock %}
