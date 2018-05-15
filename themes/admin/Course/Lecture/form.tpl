{% extends "layout.tpl" %}
{% block header %}
    {% lang course_content_index_header = 'Quản lý nội dung khóa học' %}
{% endblock %}
{% block body %}
<div class="col-md-12">
    <form id="frm-lecture" name="frm" role="form" action="{{ MODULE_URL }}saveLecture/{{ lecture.getId }}/{{ lecture.getSectionId }}" method="post">
        <input type="hidden" name="type" value="{{ REQUEST.vs(5) }}">
        <input type="hidden" name="section_id" value="{{ section.getId }}">
        <div class="box">
            <div class="box-header with-border">
                {% if not lecture.getId %}
                    <i class="fa fa-plus-circle text-light-blue"></i>
                {% else %}
                    <i class="fa fa-edit text-light-blue"></i>
                {% endif %}
                <h3 class="box-title">
                {% if not lecture.getId %}
                    {% lang lecture_create_title = 'Tạo Bài Học mới' %}
                {% else %}
                    {% lang lecture_edit_title = 'Chỉnh sửa Bài học: ' %} <b>{{ lecture.getId }}</b>
                {% endif %}
                </h3>
                <div id="sticker" class="pull-right">
                    <div class="pull-right btn-group">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                        <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MANAGE_URL }}content'"><i class="fa fa-reply"></i> {% lang global_cancel = 'Bỏ qua' %}</button>
                    </div>
                </div>
            </div>
            <ul class="nav nav-tabs">
                <li class="active">
                    <a id="tab-article-info" href="#article-info" data-toggle="tab">{% lang lecture_tab_detail = "Thông tin" %}</a>
                </li>
                {% if (REQUEST.vs(5) == constant('VSCourseLectureType::ARTICLE') ) %}
                      <li>
                          <a id="tab-article-attributes" href="#article-attributes" data-toggle="tab">{{ LANG.t(REQUEST.vs(0) ~ '_tab_attribute', 'Nội dung bài học') }}</a>
                      </li>
                {% endif %}
                {% if (REQUEST.vs(5) == constant('VSCourseLectureType::VIDEO') ) %}
                    <li>
                        <a id="tab-article-attributes" href="#video-attributes" data-toggle="tab">{{ LANG.t(REQUEST.vs(0) ~ '_tab_attribute', 'Video') }}</a>
                    </li>
                {% endif %}
            </ul>
            <div class="tab-content">
                <div id="article-info" class="tab-pane active">
                    <div class="box">    
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="lecture_title">{% lang lecture_title = 'Tiêu đề bài học' %}
                                    <small class="label bg-red">{% lang lecture_required = 'Bắt buộc' %}</small></label>
                                    <input type="text"  class="form-control" id="lecture_title" name="title" value="{{ lecture.getTitle }}">
                                </div>
                                <div class="col-md-2 form-group">
                                    <label for="lecture_order">{% lang lecture_order = 'Thứ tự' %}</label>
                                    <input type="text" class="form-control" id="lecture_order" name="order" value="{{ lecture.getOrder }}"/>
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-md-6 form-group">
                                    <label for="lecture_description">{% lang lecture_description = 'Mô tả' %}</label>
                                    <textarea rows="3" class="form-control vcms-rte" id="lecture_description" name="description" value="{{ lecture.getDescription }}">{{ lecture.getDescription }}</textarea>
                                </div>
                                <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="lecture_introduce">{% lang lecture_introduce = 'Giới thiệu' %}</label>
                                            <textarea rows="3" class="form-control" id="lecture_introduce" name="introduce" value="{{ lecture.getIntroduce }}">{{ lecture.getIntroduce }}</textarea>
                                        </div>
                                        <div class="form-group">
                                                <label class="no-margin">{% lang global_status = "Trạng thái" %}</label>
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
                                </div>
                            </div>
                        </div><!-- .box-body -->
                    </div>    
                </div>
                {% if (REQUEST.vs(5) == constant('VSCourseLectureType::ARTICLE') ) %}      
                    <div id="article-attributes" class="tab-pane"> 
                        <div class="box-body">
                            <div class="col-md-12 form-group">
                                <label for="lecture_description">{% lang article_content = 'Nội  Bài Học' %}
                                </label>
                                <textarea rows="3" class="form-control vcms-rte" id="article_content" name="content" value="{{lecture.getArticles.getContent }}">{{lecture.getContent }}
                                </textarea>            
                            </div>        
                        </div>
                    </div>
                {% endif %}
                {% if (REQUEST.vs(5) == constant('VSCourseLectureType::VIDEO')) %}
                    <div id="video-attributes" class="tab-pane"> 
                        <div class="box-body">  
                            <label for="lecture_description">{% lang article_video = 'Video' %}</label> 
                                {% fileinput 'lecture' = lecture.getId group = 'video' %}  
                        </div>
                    </div>
                {% endif %}    
            </div>            
        </div><!-- .box -->
        {% include 'Article/form.tab.attribute.tpl' %} 
    </form>
</div>
{% endblock %}

{% block custom_js %}
{% include 'partials/rte.tpl' %}
{% include 'partials/stick_button_save.js.tpl' %}
<script type="text/javascript">
</script>
{% endblock %}