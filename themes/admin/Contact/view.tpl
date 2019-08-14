<div id="frm-project" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
    		<div class="modal-header">
            	<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	            <h4 class="modal-title">
	                {% lang contact_view_title = 'Thông tin liên hệ' %}
	            </h4>
            </div>
            <div class="box-body">
                <div class="col-md-12">
                 	<h3>{% lang contact_view_name = 'Tên: ' %}{{ data.getName }}</h3>
                    {% if SETTING.s(REQUEST.vs(0) ~ '_view_show_path', 1) %}
                    <p>{% lang contact_view_from = 'Nơi liên hệ' %}: <a href="{{ BASE_URL }}{{ data.getPath }}">{% lang contact_page_title = 'Trang' %} <strong>{{ data.getPageTitle is empty?data.getPath:data.getPageTitle }}</strong></a></p>
                    {% endif %}
                 	<p>{% lang contact_view_phone = 'Số điện thoại: ' %}{{ data.getPhone }}</p>
                    {% if SETTING.s(REQUEST.vs(0) ~ '_view_show_address', 1) %}
                 	<p>{% lang contact_view_address = 'Địa chỉ: ' %}{{ data.getAddress }}</p>
                    {% endif %}
                 	<p>{% lang contact_view_Email = 'Email: ' %}{{ data.getEmail }}</p>
                    {% if SETTING.s(REQUEST.vs(0) ~ '_view_show_title', 1) %}
                 	<p>{% lang contact_view_title = 'Tiêu đề' %}: {{ data.getTitle }} </p>
                    {% endif %}
                    {% if SETTING.s(REQUEST.vs(0) ~ '_view_show_content', 1) %}
                        <p> {% lang contact_view_content = 'Nội dung: ' %}</p>
                    {% endif %}
                    <p> {{ data.getContent|raw}} </p>
                    {% if SETTING.s(REQUEST.vs(0) ~ '_allow_select_attribute', 0) %}
                        {% for attr in attributes %}
                            {% if contact.attribute(attr.getKey) is not empty %}
                                <p>{{ attr.getPublicTitle }}: {{ data.attribute(attr.getKey) }}</p>
                            {% endif %}
                        {% endfor %}
                    {% endif %}
                </div>
                <div class="col-md-12">
                    {% if data.getReply %}
                        <h3>{% lang contact_reply_content_title = 'Nội dung trả lời' %}</h3>
                        <div class="editor">
                            {{ data.getReply | raw }}
                        </div>
                    {% else %}
                    <h3>{% lang contact_reply_title = 'Trả lời mail' %}</h3>
                    <form method="post" name="view" action="{{ MODULE_URL }}view/">
                        <input type="hidden" name="id" value="{{ data.getId }}"></input>
                        <input type="hidden" name="name" value="{{ data.getName }}"></input>
                        <input type="hidden" name="back_url" value="{{ MODULE_URL }}{{ back_url }}"></input>
                        <input type="hidden" name="contact-email" value="{{data.getEmail}}"></input>
                        <textarea rows="3" class="form-control vcms-rte" id="reply_content" name="contact_reply" placeholder=""></textarea>
                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary">{% lang contact_send = 'Gửi' %}</button>
                            <button type="button" name="cancel" class="btn btn-default" onclick="location.href='{{ MODULE_URL }}{{ back_url }}'">{% lang contact_cancel = 'Bỏ qua' %}</button>
                        </div>
                    </form>
                    {% endif %}
                </div>
             </div>
        </div>
    </div>
</div>
<style type="text/css">
    #reply_content_ifr{
        height: 185px !important;
    }
</style>
