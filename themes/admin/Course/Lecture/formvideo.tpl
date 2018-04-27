{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/timepicker/bootstrap-timepicker.min.css">
{% if SETTING.s(REQUEST.vs(0)~'_has_related_product',0) %}
{% include 'Product/list.products.css.tpl' %}
{% endif %}
{% endblock %}
{% block header %}
    {{ LANG.t(REQUEST.vs(0) ~ '_header', 'Quản lý Bài viết') }}
{% endblock %}
{% block body %}
<div class="col-md-12">
    <!-- Default box -->
    <form id="frm-video" name="frm" role="form" action="{{ MODULE_URL }}saveVideo/{{ lecture.getId }}" method="post" enctype="multipart/form-data">
    <div class="box">
      <div class="box-header with-border">
            {% if not lecture.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not lecture.getId %}{% lang lecture_create_title = 'Chỉnh sửa ' %}
                {% else %}{% lang lecture_edit_title = 'Chỉnh sửa Bài viết: ' %} <b>{{ lecture.getTitle }}</b>{% endif %}
            </h3>
            <div id="sticker" class="pull-right">
                <div class="pull-right btn-group">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                    <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ paramsReturn is defined ? STRING.replace(MODULE_URL, REQUEST.vs(0) ~ '/', '') ~ STRING.replace(paramsReturn, 'return=', '') : MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'"><i class="fa fa-reply"></i> {% lang global_cancel = 'Bỏ qua' %}</button>
              </div>
        </div><!-- .box-header -->
        <div class="box-body">
            <div class="nav-tabs-custom">
                <ul class="nav nav-tabs">
                    <li class="active">
                        <a id="tab-article-info" href="#article-info" data-toggle="tab">{% lang lecture_tab_detail = "Thông tin" %}</a>
                    </li>
                    <li>
                        <a id="tab-article-attributes" href="#article-attributes" data-toggle="tab">{{ LANG.t(REQUEST.vs(0) ~ '_tab_attribute', 'Nội dung bài học') }}</a>
                    </li>
                </ul>
                <div class="tab-content">
                  <div id="article-info" class="tab-pane active">
                    <div class="box">
                        <div class="box-body">        
                            <div class="row">
                              <div class="col-md-12">
                                    <div class="col-md-6 form-group">
                                        <label for="lecture_title">{% lang lecture_title = 'Tên Bài Học' %}
                                        <small class="label bg-red">{% lang lecture_required = 'Bắt buộc' %}</small></label>
                                        <input type="text" rows="3" class="form-control inputSlug" id="lecture_title" name="title" value="{{lecture.getTitle }}"/>
                                    </div>
                                    <div class="col-md-6 form-group">
                                       <label for="lecture_introduce">{% lang lecture_introduce = 'Giới thiệu' %}
                                        <small class="label bg-red">{% lang lecture_required = 'Bắt buộc' %}</small></label>
                                        <textarea rows="3" class="form-control inputSlug" id="lecture_introduce" name="introduce" value="{{ lecture.getIntroduce }}">{{ lecture.getIntroduce }}</textarea>
                                    </div>
                              </div>    
                                    <div class="col-md-12">
                      <div class="col-md-4">
                              <label>{% lang global_status = "Trạng thái" %}</label>
                              <div class="radio">
                                  <label class="no-padding">
                                      <input type="radio" name="status" value="1"{{ lecture.getStatus or data is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = "Kích hoạt" %}
                                  </label>
                              </div>
                              <div class="radio">
                                  <label class="no-padding">
                                      <input type="radio" name="status" value="0"{{ data is defined and lecture.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = "Vô hiệu hóa" %}
                                  </label>
                              </div>
                         </div>     
                      <div class="col-md-4 form-group">
                              <label for="lecture_order">{% lang lecture_lecture_id = 'ID Chương' %}<small class="label bg-red">{% lang lecture_required = 'Bắt buộc' %}</small></label>
                              <div class="input-group">
                                  <input type="text" class="form-control inputSlug" id="lecture_section_id" name="section_id" value="{{ lecture.getSectionId }}" style="text-align: right;" />     
                              </div>
                      </div>
                      <div class="col-md-4 form-group" style="text-align: center;">
                              <label>{% lang lecture_type = 'Loại Bài học' %}</label>
                              <div class="checkbox">
                              {% for types,value in constant('VSCourseLectureType::TYPES') %}
                                  <label{{ loop.first ? ' class="no-padding"' }}>
                                      <input type="radio" name="type" class="minimal" value="{{ TYPES }}"{{ (lecture.getId and lecture.getType == types) or (not lecture.getId and types == constant('VSCourseLectureType::ARTICLE')) ? ' checked' }}> {{ LANG.t('lecture_type_' ~ types, value) }}
                                  </label>
                              {% endfor %}
                              </div>
                        </div>
                    </div>
                    <div class="col-md-12 form-group">
                     <div class="col-md-12 form-group">
                         <label for="lecture_description">{% lang lecture_description = 'Mô tả Bài Học' %}
                          <small class="label bg-red">{% lang lecture_required = 'Bắt buộc' %}</small></label>
                          <textarea rows="3" class="form-control inputSlug vcms-rte" id="lecture_description" name="description" value="{{lecture.getDescription }}">{{ lecture.getDescription }}</textarea>
                     </div>
                  </div>      
                </div>
              </div>
          </div>    
      </div>      
                    <div id="article-attributes" class="tab-pane">
						<div class="box-body">
			                {% fileinput REQUEST.vs(0) = banner.getId group = 'image' key = banner.getKey %}
            {% if SETTING.s(REQUEST.vs(0) ~ '_show_url', 0) %}
                <div class="form-group">
                    <label>{{ LANG.t(REQUEST.vs(0) ~ '_url', 'Link URL') }}</label>
                    <div class="input-group">
                        <input id="banner_{{ banner.getId }}" type="text" name="url" value="{{ banner.getUrl }}" class="form-control">
                        <span class="input-group-btn">
                            <a href="{{ REQUEST.r }}file/index/&call-from=setting&type={{ SETTING.s(REQUEST.vs(0) ~ '_url_file_type', 'video') }}&setting=banner_{{ banner.getId }}&limit=1" class="btn btn-default" data-popup="vsbox" data-type="iframe" data-title="{% lang noedit file_list = 'Danh sách file' %}" title="{% lang noedit file_list = 'Danh sách file' %}">
                                <i class="fa fa-file-video-o"></i>
                            </a>
                        </span>
                    </div>
                    <p class="help-block">
                        {{ LANG.t(REQUEST.vs(0) ~ '_url_helper', 'Chọn file video từ danh sách hoặc nhập link url của video') }}
                        {% if SETTING.s(REQUEST.vs(0) ~ '_file_' ~ fileType ~  '_show_extension_allow', 1) %}
                            <br/>{% lang file_data_extension_allow = 'Định dạng file cho phép:' %} <small class="label label-info">{{ SETTING.s('file_' ~ SETTING.s(REQUEST.vs(0) ~ '_url_file_type', 'video') ~ '_extension_allow') }}</small>
                        {% endif %}
                    </p>
                    {% if banner.getUrl and SETTING.s(REQUEST.vs(0) ~ '_show_video', 1) %}
                        <video controls>
                            <source src="{{ banner.getUrl }}" type="video/{{ STRING.getLast(banner.getData('video'), '.') }}">
                            {% lang banner_browser_not_support = 'Trình duyệt của bạn không hỗ trợ HTML video.' %}
                        </video>
                    {% endif %}
                </div>
            {% endif %}          
            </div>
					</div>
               </div><!-- /.box -->          
                    {% include 'Article/form.tab.attribute.tpl' %}  
                </div>
            </div>
        </div><!-- /.box-body -->
        
    </div><!-- /.box -->
    </form>
</div>
{% endblock %}
{% block custom_js %}
{% include 'Article/form.js.tpl' %}
{% include 'File/Input/container.js.tpl' %}
{% include 'partials/date.picker.tpl' %}
{% include 'partials/stick_button_save.js.tpl' %}
<script type="text/javascript">
$('#list_files_banner').on('select','.image-autosave',function(){
    updateTime($(this));
});
$('#list_files_banner').on('change','.image-autosave',function(){
    if($(this).val().length < 1) {
        updateTime($(this));
    }
});
function updateTime($obj) {
    var $url = "{{ MODULE_URL }}updatetime";
    var $id = $obj.data('id');
    var $field = $obj.data('field');
    var $value = $obj.val();
    $.post($url,{ id: $id, field: $field, value: $value })
    .done(function(result) {
        if(result.status == true)
            $obj.parent().addClass('has-feedback has-success');
        else {
            $obj.addClass('has-feedback has-error');
            notie.alert(3, result.status, 3);
        }
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus, 3);
    });
}
</script>
{% endblock %}
