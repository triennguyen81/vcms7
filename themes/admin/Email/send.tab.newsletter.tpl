{% set publicNewsletterImg = ROOT_URL ~ 'themes/' ~ SETTING.s('global_public_theme') ~ '/assets/images/newsletter/' %}
<table style="width: 100%; background: whitesmoke;" cellspacing="3" cellpadding="0" border="0">
    <tbody>
        <tr>
            <td colspan="3">
                <div style="width: 100%;height:auto;min-height: 70px;background-color: #e24220; color:#ffffff;font-size: 15px;margin: 0px;">
                    <div style="width:30%;padding: 20px 0px;text-align: center;float: left;" valign="top">
                        <img style="width: 12px;height:12px;margin: 5px;" src="{{ SETTING.s('newsletter_content_icon_phone', publicNewsletterImg ~ 'phone.png') }}" style="margin: 5px 7px;">{% lang newsletter_content_tel = '(84-28) 3715 8999' %}
                        <span style="margin-left: 20px;">|</span>
                    </div>
                    <div style="width:30%;padding: 20px 0px; margin-left: -15px;float: left;" valign="top">
                        <img style="width: 12px;height:12px;margin: 5px;" src="{{ SETTING.s('newsletter_content_icon_email', publicNewsletterImg ~ 'email.png') }}" style="margin: 5px 7px 5px 10px;">{% lang newsletter_content_email = 'qtsc@qtsc.com.vn' %}
                    </div>
                    <div  style="width:40%;padding: 20px 0px 0px 20px;float: left;" valign="top">
                        <div style="width:30px;height: 30px;border-radius: 50%;text-align: center;float: left;margin-left: 15px;">
                            <a style="color: #ffffff;text-decoration: none!important;" target="_blank" href="{{ SETTING.s('global_facebook_fanpage', 'https://www.facebook.com/quangtrungsoftwarecity') }}">
                                <img style="width: 30px;height:30px;" src="{{ SETTING.s('newsletter_content_icon_fb', publicNewsletterImg ~ 'facebook.png') }}">
                            </a>
                        </div>
                        <div style="width:30px;height: 30px;border-radius: 50%;text-align: center;float: left;margin-left: 15px;">
                            <a style="color: #ffffff;text-decoration: none!important;" target="_blank" href="{{ SETTING.s('global_google_plus', 'https://plus.google.com/+C%C3%B4ngvi%C3%AAnph%E1%BA%A7nm%E1%BB%81mQuangTrung') }}">
                                <img style="width: 30px;height:30px;" src="{{ SETTING.s('newsletter_content_icon_gp', publicNewsletterImg ~ 'google-plus.png') }}">
                            </a>
                        </div>
                        <div style="width:30px;height: 30px;border-radius: 50%;text-align: center;float: left;margin-left: 15px;">
                            <a style="color: #ffffff;text-decoration: none!important;" target="_blank" href="{{ SETTING.s('global_twitter', 'https://twitter.com/QTSC') }}">
                                <img style="width: 30px;height:30px;" src="{{ SETTING.s('newsletter_content_icon_twitter', publicNewsletterImg ~ 'twitter.png') }}">
                            </a>
                        </div>
                        <div style="width:30px;height: 30px;border-radius: 50%;text-align: center;float: left;margin-left: 15px;">
                            <a style="color: #ffffff;text-decoration: none!important;" target="_blank" href="{{ SETTING.s('global_linkedin', 'https://www.linkedin.com/company/quang-trung-software-city/') }}">
                                <img style="width: 30px;height:30px;" src="{{ SETTING.s('newsletter_content_icon_linkedin', publicNewsletterImg ~ 'linkedin.png') }}">
                            </a>
                        </div>
                        <div style="width:30px;height: 30px;border-radius: 50%;text-align: center;float: left;margin-left: 15px;">
                            <a style="color: #ffffff;text-decoration: none!important;" target="_blank" href="{{ SETTING.s('global_youtube', 'https://www.youtube.com/user/ThuyQTSC/videos') }}">
                                <img style="width: 30px;height:30px;" src="{{ SETTING.s('newsletter_content_icon_youtube', publicNewsletterImg ~ 'youtube.png') }}">
                            </a>
                        </div>
                        <div style="width:30px;height: 30px;border-radius: 50%;text-align: center;float: left;margin-left: 15px;">
                            <a style="color: #ffffff;text-decoration: none!important;" target="_blank" href="{{ SETTING.s('global_blogger', 'http://quangtrungsoftwarecity.blogspot.com/') }}">
                                <img style="width: 30px;height:30px;" src="{{ SETTING.s('newsletter_content_icon_blogger', publicNewsletterImg ~ 'blogger.png') }}">
                            </a>
                        </div>
                    </div>
                </div>
            </td>
        </tr>
        <tr>
            <td colspan="3">
                <table style="background: white; border-collapse: collapse;margin: 30px;" cellspacing="0" cellpadding="0" border="0">
                    <tbody style="box-shadow: -1px 3px 20px 0px rgb(127, 127, 127);">
                        <tr style="padding: 10px;">
                            <td colspan="3" style="width: 533.6pt;  border-top: solid  #e24220 4px;border-bottom: solid 1px rgb(127, 127, 127);" width="711" valign="top">
                                <p style="text-align: center;padding-top: 10px;" align="center"><a href="{{ SETTING.s('newsletter_banner_1_link', ROOT_URL) }}" target="_blank"><span style="color: windowtext; text-decoration: none!important;"><img src="{{ SETTING.s('newsletter_banner_1_img', publicNewsletterImg ~ 'bg-hd-newsletter.png') }}" width="98%" border="0"></span></a></p>
                                <table style="width: 523pt; border-collapse: collapse;" width="697" cellspacing="0" cellpadding="0" border="0">
                                    <tbody>
                                        <tr style="height: 120.15pt;">
                                            <td style="width: 523pt; padding: 0in 5.4pt 0in 5.4pt; height: 120.15pt;" width="697" valign="top">
                                                <h4 style="padding:0 10pt;"><span style="font-size: 10pt; font-family: &quot;Arial&quot;, sans-serif; color: rgb(0, 103, 141); font-weight: normal">{% lang newsletter_dear = 'Kính gửi quý độc giả,' %}</span><span style="font-size: 10pt; font-family: &quot;Arial&quot;, sans-serif; font-weight: normal"><br><br><span style="color: rgb(0, 103, 141)">{% lang newsletter_intro = 'QTSC trân trọng gửi đến Quý độc giả Bản tin QTSC (phát hành 02 lần/tháng) nhằm giới thiệu đến Quý vị những thông tin về các sự kiện nổi bật của QTSC và ngành công nghệ thông tin.' %}</span>&nbsp;</span></h4>

                                                <h4 style="margin-bottom: 25px;border-left: 5px solid #e24220;background: #fafafa;padding: 20px 10pt;line-height: 25px;margin-top: 25px;margin-left: 10pt;padding-right: -30px;"><span style="font-size: 10pt; font-family: &quot;Arial&quot;, sans-serif; color: red; font-weight: normal;text-decoration: none!important;">{% lang newsletter_content_title = 'Bản tin QTSC số 111, 12/2017' %}</span></h4>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            </td>
                        </tr>
                        <tr style="height: 124.55pt;">
                            <td colspan="3" style="width: 533.6pt; border-top: none; padding: 0in 5.4pt 0in 5.4pt; height: 124.55pt;margin:auto;" width="711" valign="top">
                                <br>
                                <table style="width: 515pt; border-collapse: collapse;margin-left: 10pt; border:solid 1px rgb(127, 127, 127);" width="635" cellspacing="0" cellpadding="0" border="0">
                                    <tbody>
                                        <tr style="height: 20.35pt; border:solid 1px  #e24220;background-color:  #e24220;color:#ffffff;">
                                            <td style="width: 359.6pt; padding: 0in 5.4pt 0in 5.4pt; height: 20.35pt" width="479" valign="top">
                                                <h4><span style="font-size: 10pt; font-family: &quot;Arial&quot;, sans-serif;text-transform: uppercase;">{% lang newsletter_content_cate1 = 'Sự kiện sắp diễn ra' %}</span></h4>
                                            </td>
                                            <td style="width: 116.85pt; padding: 0in 5.4pt 0in 5.4pt; height: 20.35pt" width="156" valign="top">
                                                <h4><span style="font-size: 10pt; font-family: &quot;Arial&quot;, sans-serif; text-transform: uppercase;">{% lang newsletter_time = 'Thời gian' %}</span></h4></td>
                                        </tr>
                                        {% set cate1 = categories|first %}
                                        {% for item in newsletters if cate1.getId in item.parentIds %}
                                        <tr style="height: 31.35pt">
                                            <td style="width: 359.6pt; border-top: none; border-left: none; border-bottom: solid rgb(89, 89, 89) 1pt; border-right: solid rgb(89, 89, 89) 1pt; padding: 0in 5.4pt 0in 5.4pt; height: 31.35pt" width="479" valign="top">
                                                <h4 style="margin-bottom: 12pt">
                                                    <a href="{{ item.getLink }}" target="_blank"><span style="font-size: 10pt; font-family: &quot;Arial&quot;, sans-serif; color: #e24220; font-weight: normal;text-decoration: none!important;">{{ item.getTitle }}</span></a><span style="font-size: 10pt; font-family: &quot;Arial&quot;, sans-serif; color: rgb(127, 127, 127); font-weight: normal"><br></span>
                                                </h4>
                                            </td>
                                            <td style="width: 116.85pt; border: none; border-bottom: solid rgb(89, 89, 89) 1pt; padding: 0in 5.4pt 0in 5.4pt; height: 31.35pt" width="156" valign="top">
                                                <h4><span style="font-size: 10pt; font-family: &quot;Arial&quot;, sans-serif; color: #e24220; font-weight: normal">{{ item.getTime|date('d/m/Y') }}</span></h4></td>
                                        </tr>
                                        {% endfor %}
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                        <tr style="height: 75.5pt">
                            <td colspan="3" style="width: 533.6pt;  border-top: none; padding: 0in 5.4pt 0in 5.4pt; height: 75.5pt" width="711" valign="top">
                                <h4 style="text-align: center;padding: 20px 0px;" align="center">
                                    <a href="{{ SETTING.s('newsletter_banner_2_link', ROOT_URL) }}" target="_blank"><span style="font-size: 10pt; font-family: &quot;Arial&quot;, sans-serif; color: rgb(31, 73, 125); text-decoration: none!important;">
                                        <img src="{{ SETTING.s('newsletter_banner_2_img', publicNewsletterImg ~ 'banner.png') }}" width="100%" border="0"></span>
                                    </a>
                                </h4>
                            </td>
                        </tr>
                        {% for cate in categories[1:] %}
                        <tr>
                            <td colspan="3" style="width: 533.6pt; border: solid rgb(191, 191, 191) 1pt; border-top: none; padding: 0in 5.4pt 0in 5.4pt" width="711" valign="top">
                                <br>
                                <br>
                                <h4 style="margin-left: 10pt;text-transform: uppercase;font-size: 17px;font-weight: bolder;"><span style="font-size: 10pt; font-family: &quot;Arial&quot;, sans-serif; color: #e24220">{{ cate.getTitle }}</span>&nbsp;&nbsp;<a style="color: #e24220;width: 10px;height: 3px;">____</a></h4>
                                <h4 style="margin-bottom: 25px;border-left: 5px solid #e24220;background: #fafafa;padding: 20px 10pt;line-height: 25px;margin-top: 25px;margin-left: 10pt;padding-right: -30px;color: rgb(127, 127, 127);">
                                {% for item in newsletters if cate.getId in item.parentIds %}
                                    <p style="overflow: hidden;">
                                        <a href="{{ item.getLink }}" target="_blank"><span style="font-size: 10pt; font-family: &quot;Arial&quot;, sans-serif; color: #e24220; font-weight: normal;text-decoration: none!important;">{{ item.getTitle }}</span></a>
                                    </p>
                                {% endfor %}
                                </h4>
                                <br>
                                <br>
                            </td>
                        </tr>
                        {% endfor %}
                        <tr><td>&nbsp;</td></tr>
                        <tr><td>&nbsp;</td></tr>
                        <tr>
                            <td colspan="3">
                            {% for banner in bannerBottom %}
                                <div style="float:left;width:33.33333333%;padding:0 15px">
                                {% if banner.link is not empty %}
                                    <a href="{{ banner.link }}">
                                {% endif %}
                                        <img src="{{ banner.getURL }}">
                                {% if banner.link is not empty %}
                                    </a>
                                {% endif %}
                                </div>
                                {{ loop.index % 3 == 0 ? '<div style="clear:both"></div>' }}
                            {% endfor %}
                            </td>
                        </tr>
                        <tr><td>&nbsp;</td></tr>
                        <tr><td>&nbsp;</td></tr>
                    </tbody>
                </table>
            </td>
        </tr>
        <tr style="height: 20.4pt">
            <td style="width: 99.44%; border: none; background: #e24220; padding: 0in 0in 0in 0in; height: 20.4pt" width="99%" valign="top">
                <div style="width: 400px;min-height: 70px;margin: auto;padding: 20px;margin-top: 10px;margin-bottom: 5px;">
                    <div style="width:40px;height:40px; border-radius: 50%;text-align: center;float: left;margin-left: 15px;">
                        <a style="color: #e24220;text-decoration: none!important;" target="_blank" href="{{ SETTING.s('global_facebook_fanpage', 'https://www.facebook.com/quangtrungsoftwarecity') }}">
                            <img style="width: 40px;height:40px;" src="{{ SETTING.s('newsletter_content_icon_fb', publicNewsletterImg ~ 'facebook.png') }}">
                        </a>
                    </div>
                    <div style="width:40px;height:40px; border-radius: 50%;text-align: center;float: left;margin-left: 15px;">
                        <a style="color: #e24220;text-decoration: none!important;" target="_blank" href="{{ SETTING.s('global_google_plus', 'https://plus.google.com/+C%C3%B4ngvi%C3%AAnph%E1%BA%A7nm%E1%BB%81mQuangTrung') }}">
                            <img style="width: 40px;height:40px;" src="{{ SETTING.s('newsletter_content_icon_gp', publicNewsletterImg ~ 'google-plus.png') }}">
                        </a>
                    </div>
                    <div style="width:40px;height:40px; border-radius: 50%;text-align: center;float: left;margin-left: 15px;">
                        <a style="color: #e24220;text-decoration: none!important;" target="_blank" href="{{ SETTING.s('global_twitter', 'https://twitter.com/QTSC') }}">
                            <img style="width: 40px;height:40px;" src="{{ SETTING.s('newsletter_content_icon_twitter', publicNewsletterImg ~ 'twitter.png') }}">
                        </a>
                    </div>
                    <div style="width:40px;height:40px; border-radius: 50%;text-align: center;float: left;margin-left: 15px;">
                        <a style="color: #e24220;text-decoration: none!important;" target="_blank" href="{{ SETTING.s('global_linkedin', 'https://www.linkedin.com/company/quang-trung-software-city/') }}">
                            <img style="width: 40px;height:40px;" src="{{ SETTING.s('newsletter_content_icon_linkedin', publicNewsletterImg ~ 'linkedin.png') }}">
                        </a>
                    </div>
                    <div style="width:40px;height:40px; border-radius: 50%;text-align: center;float: left;margin-left: 15px;">
                        <a style="color: #e24220;text-decoration: none!important;" target="_blank" href="{{ SETTING.s('global_youtube', 'https://www.youtube.com/user/ThuyQTSC/videos') }}">
                            <img style="width: 40px;height:40px;" src="{{ SETTING.s('newsletter_content_icon_youtube', publicNewsletterImg ~ 'youtube.png') }}">
                        </a>
                    </div>
                    <div style="width:40px;height:40px; border-radius: 50%;text-align: center;float: left;margin-left: 15px;">
                        <a style="color: #e24220;text-decoration: none!important;" target="_blank" href="{{ SETTING.s('global_blogger', 'http://quangtrungsoftwarecity.blogspot.com/') }}">
                            <img style="width: 40px;height:40px;" src="{{ SETTING.s('newsletter_content_icon_blogger', publicNewsletterImg ~ 'blogger.png') }}">
                        </a>
                    </div>
                </div>
                <div style="width: 100%;text-align: center;color: #ffffff; margin-bottom: 25px; font-size: 15px;font-weight: normal;">
                    {% lang newsletter_have_trouble_read = 'Bạn không xem được nội dung trên?' %} <a style="text-decoration: none!important;color: #ffffff;" href="{{ ROOT_URL}}newsletter">&nbsp; {% lang newsletter_view_in_browser = 'Xem bằng liên kết trực tiếp' %}</a>
                </div>
                <div style="width: 100%;height: 1px;background-color: rgb(127, 127, 127);">
                </div>
                <div style="width: 100%;min-height: 60px; text-align:  center;font-weight: normal;font-size: 15px;color: #fff;padding-top: 20px;">
                    {% lang newsletter_contact_us = 'Liên hệ' %}: Tel: {% lang newsletter_content_tel = '(84-28) 3715 8999' %} - Fax: {% lang newsletter_content_fax = '(84-28) 3715 5985' %} - Email: <a style="text-decoration: none !important;color: #fff;" href="mailto:{% lang newsletter_content_email = 'qtsc@qtsc.com.vn' %}" >{% lang newsletter_content_email = 'qtsc@qtsc.com.vn' %}</a>
                </div>
            </td>
        </tr>
    </tbody>
</table>