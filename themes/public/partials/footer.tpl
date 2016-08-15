<footer class="footer">
    <section class="footer-bottom">
        <div class="container">
            <div class="col-md-6">
                <div class="content-footer-left">
                    <p><span>{{ LANG.t('global_address', 'Địa chỉ:') }}</span> {{ LANG.t('global_company_address', 'A75/6F/14 Bạch Đằng, Phường 2, Quận Tân Bình, TP.HCM') | raw }}</p>
                    <p><span> {{ LANG.t('global_phone', 'Điện thoại:') }}</span> {{ LANG.t('global_company_phone', '(08) 6297 2066') }}  -  <span>{{ LANG.t('global_email', 'Email:') }}</span> {{ LANG.t('global_company_email','info@vietsol.net') }}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="content-footer-right">
                    <form action="{{ BASE_URL }}email" method="post" class="form-group">
                        <label>{% lang email_title = 'Đăng ký nhận tin' %}</label>
                        <div class="input-group">
                            <input type="text" name="emails_email" class="form-control">
                            <span class="input-group-btn">
                                <button class="btn btn-default" title="{% lang emails_send = 'Gửi thông tin email' %}">
                                    <i class="fa fa-envelope"></i>
                                </button>
                            </span>
                        </div>
                    </form>
                    <div class="btn-group">
                        <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                            {% lang global_link = '--- Liên kết ---' %} <span class="caret"></span>
                        </button>
                        <ul class="dropdown-menu">
                        {% for link in listLinks %}
                            <li>
                                <a href="{{ link.getIntro | raw }}" title="{{ link.getTitle }}" target="_blank">
                                    {{ link.getTitle }}
                                </a>
                            </li>
                        {% endfor %}
                        </ul>
                    </div>
                    <p>{{ LANG.t('global_online','Đang online:') }}<span>{{ VISITORS_ONLINE }}</span></p>
                    <p>{{ LANG.t('global_total_visitors','Tổng truy cập:') }}<span>{{ TOTAL_VISITORS }}</span></p>
                </div>
            </div>
            <div class="clearfix"></div>
            <div class="footer-class">
                {% lang global_copyright = 'Phát hành năm 2016, Viet Solution giữ toàn quyền' %} |
                <a title="Thiet ke web chuyen nghiep" target="_blank" href="http://www.vietsol.net/">Thiết kế web</a> bởi <a title="Công ty thiết kế web" target="_blank" href="http://www.vietsol.net/gioi-thieu-cong-ty-thiet-ke-web/">Viet Solution</a>
            </div>
        </div><!-- .container -->
    </section><!-- .footer-bottom -->
</footer><!-- .footer -->