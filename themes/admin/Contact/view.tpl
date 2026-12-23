<div id="frm-project" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content contact-detail-modal">
            <div class="modal-header contact-detail-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Đóng"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">
                    <i class="fa fa-envelope-o"></i>
                    {% lang contact_view_title = 'Thông tin liên hệ' %}
                </h4>
            </div>

            <div class="modal-body contact-detail-body">
                <div class="contact-person-card">
                    <div class="contact-avatar">{{ data.getName|slice(0, 1)|upper }}</div>
                    <div>
                        <h3>{{ data.getName }}</h3>
                        <span class="contact-status">
                            {% if data.getView == 1 %}<span class="label label-danger">{% lang contact_receive_status = 'Mới nhận' %}</span>{% endif %}
                            {% if data.getView == 2 %}<span class="label label-primary">{% lang contact_viewed = 'Đã xem' %}</span>{% endif %}
                            {% if data.getView == 3 %}<span class="label label-success">{% lang contact_replyed = 'Đã trả lời' %}</span>{% endif %}
                        </span>
                    </div>
                </div>

                <div class="contact-info-grid">
                    {% if SETTING.s(REQUEST.vs(0) ~ '_view_show_address', 1) %}
                    <div class="contact-info-item">
                        <span class="contact-info-icon"><i class="fa fa-building-o"></i></span>
                        <div><small>{% lang contact_view_address = 'Doanh nghiệp' %}</small><strong>{{ data.getAddress|default('-') }}</strong></div>
                    </div>
                    {% endif %}

                    <div class="contact-info-item">
                        <span class="contact-info-icon"><i class="fa fa-phone"></i></span>
                        <div><small>{% lang contact_view_phone = 'Số điện thoại' %}</small><strong>{{ data.getPhone|default('-') }}</strong></div>
                    </div>

                    <div class="contact-info-item">
                        <span class="contact-info-icon"><i class="fa fa-envelope-o"></i></span>
                        <div><small>{% lang contact_view_Email = 'Email' %}</small><strong>{{ data.getEmail|default('-') }}</strong></div>
                    </div>

                    {% if SETTING.s(REQUEST.vs(0) ~ '_view_show_path', 1) %}
                    <div class="contact-info-item">
                        <span class="contact-info-icon"><i class="fa fa-link"></i></span>
                        <div><small>{% lang contact_view_from = 'Nơi liên hệ' %}</small><strong><a href="{{ BASE_URL }}{{ data.getPath }}">{{ data.getPageTitle is empty ? data.getPath : data.getPageTitle }}</a></strong></div>
                    </div>
                    {% endif %}
                </div>

                {% if SETTING.s(REQUEST.vs(0) ~ '_view_show_title', 1) %}
                <div class="contact-section">
                    <h5><i class="fa fa-tag"></i> {% lang contact_view_title = 'Tiêu đề' %}</h5>
                    <div class="contact-title-box">{{ data.getTitle|default('-') }}</div>
                </div>
                {% endif %}

                {% if SETTING.s(REQUEST.vs(0) ~ '_view_show_content', 1) %}
                <div class="contact-section">
                    <h5><i class="fa fa-align-left"></i> {% lang contact_view_content = 'Nội dung yêu cầu' %}</h5>
                    <div class="contact-content-box">{{ data.getContent|nl2br|raw }}</div>
                </div>
                {% endif %}

                {% if SETTING.s(REQUEST.vs(0) ~ '_allow_select_attribute', 0) %}
                    {% for attr in attributes %}
                        {% if data.attribute(attr.getKey) is not empty %}
                        <div class="contact-section">
                            <h5>{{ attr.getPublicTitle }}</h5>
                            <div class="contact-content-box">{{ data.attribute(attr.getKey) }}</div>
                        </div>
                        {% endif %}
                    {% endfor %}
                {% endif %}

                {% if data.getReply %}
                <div class="contact-section">
                    <h5><i class="fa fa-reply"></i> {% lang contact_reply_content_title = 'Nội dung đã trả lời' %}</h5>
                    <div class="contact-reply-box">{{ data.getReply|raw }}</div>
                </div>
                {% else %}
                <div class="contact-section contact-reply-section">
                    <h5><i class="fa fa-envelope"></i> {% lang contact_reply_title = 'Trả lời mail' %}</h5>
                    <form method="post" name="view" action="{{ MODULE_URL }}view/">
                        <input type="hidden" name="id" value="{{ data.getId }}">
                        <input type="hidden" name="name" value="{{ data.getName }}">
                        <input type="hidden" name="back_url" value="{{ MODULE_URL }}{{ back_url }}">
                        <input type="hidden" name="contact-email" value="{{ data.getEmail }}">
                        <textarea rows="6" class="form-control vcms-rte" id="reply_content" name="contact_reply" placeholder="Nhập nội dung phản hồi cho khách hàng..."></textarea>
                        <div class="contact-modal-actions">
                            <button type="button" class="btn btn-default" onclick="location.href='{{ MODULE_URL }}{{ back_url }}'">
                                {% lang contact_cancel = 'Bỏ qua' %}
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-paper-plane"></i> {% lang contact_send = 'Gửi phản hồi' %}
                            </button>
                        </div>
                    </form>
                </div>
                {% endif %}
            </div>
        </div>
    </div>
</div>

<style type="text/css">
    .contact-detail-modal{border:0;border-radius:12px;overflow:hidden;box-shadow:0 20px 60px rgba(21,38,63,.22)}
    .contact-detail-header{background:#f6f8fb;border-bottom:1px solid #e5eaf0;padding:18px 22px}
    .contact-detail-header .modal-title{font-size:18px;font-weight:700;color:#26374d}
    .contact-detail-header .modal-title i{color:#3c8dbc;margin-right:8px}
    .contact-detail-header .close{margin-top:1px;font-size:28px;font-weight:300}
    .contact-detail-body{padding:22px;max-height:78vh;overflow-y:auto}
    .contact-person-card{display:flex;align-items:center;gap:14px;padding:16px;background:#fff;border:1px solid #e5eaf0;border-radius:10px;margin-bottom:16px}
    .contact-avatar{width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,#4b93c6,#31749a);color:#fff;display:flex;align-items:center;justify-content:center;font-size:22px;font-weight:700;flex:none}
    .contact-person-card h3{margin:0 0 6px;font-size:20px;font-weight:700;color:#26374d}
    .contact-status .label{font-size:12px;padding:5px 9px}
    .contact-info-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;margin-bottom:18px}
    .contact-info-item{display:flex;align-items:center;gap:12px;min-height:72px;padding:12px 14px;background:#f8fafc;border:1px solid #e8edf3;border-radius:9px}
    .contact-info-icon{width:36px;height:36px;border-radius:8px;background:#eaf3f8;color:#397da5;display:flex;align-items:center;justify-content:center;flex:none}
    .contact-info-item small,.contact-info-item strong{display:block}
    .contact-info-item small{color:#7b8796;font-size:12px;margin-bottom:3px}
    .contact-info-item strong{color:#29384a;font-size:14px;word-break:break-word}
    .contact-section{margin-top:16px}
    .contact-section h5{font-size:13px;text-transform:uppercase;letter-spacing:.04em;color:#66758a;font-weight:700;margin:0 0 8px}
    .contact-section h5 i{color:#4b93c6;margin-right:5px}
    .contact-title-box,.contact-content-box,.contact-reply-box{background:#fff;border:1px solid #e5eaf0;border-radius:9px;padding:14px 16px;color:#344256}
    .contact-content-box{white-space:pre-line;line-height:1.75;background:#fbfcfd}
    .contact-reply-box{background:#f3faf5;border-color:#dceadf}
    .contact-reply-section{padding-top:4px}
    .contact-modal-actions{display:flex;justify-content:flex-end;gap:8px;margin-top:12px}
    #reply_content_ifr{height:185px!important}
    @media (max-width:767px){.contact-detail-body{padding:16px}.contact-info-grid{grid-template-columns:1fr}.contact-detail-modal{margin:8px}.contact-person-card h3{font-size:17px}}
</style>
