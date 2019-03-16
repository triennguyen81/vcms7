<link href="{{ ADMIN_THEME_URL }}assets/css/admin.css" rel="stylesheet"/>
<link href="{{ GLOBAL_ASSETS_URL }}fonts/Myriad.css" rel="stylesheet"/>
<div class="admin-panel hidden-xs">
    <ul>
        <li><a href="{{ ADMIN_URL }}"><i class="fa fa-sign-in"></i> {% lang admin_page = 'Trang quản trị' %}</a></li>
        <li><a id="new-link" href="#"><i class="fa fa-plus"></i> {% lang admin_new = 'Thêm mới' %}</a>
            <div id="new-panel">
                <ul>
                    <li><a href="{{ ADMIN_URL }}article/create">{% lang admin_article_new = 'Bài viết' %}</a></li>
                    {% for module in virtualModules %}
                    <li><a href="{{ ADMIN_URL }}{{ module.getClass|lower }}/create">{{ module.getName }}</a></li>
                    {% endfor %}
                </ul>
            </div>
        </li>
        {% if paths[1] == 'detail' %}
        <li><a href="{{ ADMIN_URL }}{{ paths[0] }}/edit/{{ paths[2] }}"><i class="fa fa-edit"></i> {% lang admin_panel_edit_detail = 'Sửa' %}</a></li>
        {% endif %}
        {% if hasSEO %}<li><a id="seo-link" href="#"><i class="fa fa-search"></i> SEO</a></li>{% endif %}
        <li><a id="path-link" href="#"><i class="fa fa-code-fork"></i> Đường dẫn</a></li>
    </ul>
    {% if hasSEO %}
    <div id="seo-panel" class="admin-bar-panel">
        <form id="frm-seo" action="{{ ADMIN_URL }}seo/publicsave">
            <input type="hidden" name="path" value="{{ path }}" />
            <input type="hidden" name="from" value="{{ realPath }}" />
            <input type="hidden" name="code" value="{{ langCode }}" />
            <div class="col-md-4">
                <div class="form-group">
                    <label>{% lang seo_title_tag = 'Thẻ tiêu đề' %}</label><div class="pull-right text-muted">{% lang seo_character_count = 'Số ký tự' %}: <strong><span id="seo-title_count">{{ seo['title']|length }}</span></strong>/70</div>
                    <input id="seo-title" data-max-length="70" name="title" value="{{ seo['title'] }}" type="text" class="ch-count form-control" />
                </div>
                <div class="form-group">
                    <label>Meta keywords</label>
                    <input name="keywords" value="{{ seo['keywords'] }}" type="text" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>Meta description</label><div class="pull-right text-muted">{% lang seo_character_count = 'Số ký tự' %}: <strong><span id="seo-description_count">{{ seo['description']|length }}</span></strong>/320</div>
                    <textarea id="seo-description" data-max-length="320" name="description" rows="5" class="ch-count form-control">{{ seo['description'] }}</textarea>
                </div>
            </div>
            <div class="col-md-8">
                <div class="pull-right">
                    <span id="seo-message"></span>
                    <div class="btn-group">
                        <button type="button" class="admin-bar-panel-btn-cancel btn btn-danger"><i class="fa fa-close"></i> {% lang admin_panel_cancel = 'Bỏ qua' %}</button>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang admin_panel_save = 'Lưu' %}</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    {% endif %}
    <div id="path-panel" class="admin-bar-panel">
        <form id="frm-path" action="{{ ADMIN_URL }}path/index" method="post">
            <input type="hidden" name="language_code" value="{{ LANG.getContentLanguage.getCode }}" />
            <div class="col-md-4">
                <p class="help-block">{% lang admin_bar_path_help = 'Chức năng này được sử dụng để chuyển hướng đường dẫn đến đường dẫn mới. Nhập vào đường dẫn mà bạn muốn chuyển hướng đến đường dẫn đích mới.' %}</p>
                <div class="form-group">
                    <label>{% lang path_real = 'Đường dẫn nguồn' %}</label>
                    <input id="path-real" name="real" value="{{ path }}" type="text" class="form-control" />
                </div>
                <div class="form-group">
                    <label>{% lang path_alias = 'Đường dẫn đích'%}</label>
                    <input name="alias" type="text" class="form-control" />
                </div>
                <div class="pull-right btn-group">
                    <button type="button" class="admin-bar-panel-btn-cancel btn btn-danger"><i class="fa fa-close"></i> {% lang admin_panel_cancel = 'Bỏ qua' %}</button>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang admin_panel_save = 'Lưu' %}</button>
                </div>
            </div>
        </form>
    </div>
    <div class="pull-right admin-user">
        <ul>
            <li><a class="admin-bar-toggle" href="#" title="{% lang noedit admin_bar_collapse_title = 'Thu hẹp admin bar' %}"><i class="fa fa-bars"></i></a></li>
            <li><a target="_blank" href="{% if ADMIN.getRestId > 0 %}{{ ADMIN_URL }}admin/edit/{{ ADMIN.getId }}{% else %}http://rest.vietsol.net/vsadmin.php?vs=admin/edit/{{ ADMIN.getRestId }}{% endif %}"><i class="fa fa-user"></i> {% lang admin_panel_hi = 'Hi' %} {{ ADMIN.getFirstName }}</a></li>
            <li><a href="{{ ADMIN_URL }}admin/logout"><i class="fa fa-sign-out"></i> {% lang admin_logout = 'Thoát' %}</a>
        </ul>
    </div>
</div>
<div id="admin-bar-collapse">
    <a class="admin-bar-toggle" href="#" title="{% lang noedit admin_bar_expand_title = 'Mở rộng admin bar' %}"><i class="fa fa-bars"></i></a>
</div>
<script>
$(document).ready(function(){
    adminBarInit();
});

function adminBarInit() {
    if(typeof localStorage.adminBarDisplay == 'undefined') localStorage.adminBarDisplay = 1;
    if(localStorage.adminBarDisplay == 1) {
        $('body').removeClass('adminbar-collapse').addClass('adminbar-expand');
    } else {
        $('body').removeClass('adminbar-expand').addClass('adminbar-collapse');
    }
}
$('.admin-bar-toggle').click(function(){
    if(localStorage.adminBarDisplay == 1) {
        localStorage.adminBarDisplay = 0;
        $('body').removeClass('adminbar-expand').addClass('adminbar-collapse');
    } else {
        localStorage.adminBarDisplay = 1;
        $('body').removeClass('adminbar-collapse').addClass('adminbar-expand');
    }
});
$('#new-link').hover(function(){
    $('#new-panel').show()
}, function(){
    $('#new-panel').hide();
});
$('#new-panel').hover(function(){
    $('#new-panel').show()
}, function(){
    $('#new-panel').hide();
});
{# SEO panel #}
{% if hasSEO %}
$('#seo-link').click(function(e){
    $('#seo-panel').toggle('slow');
    e.preventDefault();
});
$('#frm-seo').submit(function(e){
    var $url = $(this).attr('action');
    $.post($url,$(this).serialize())
    .done(function(data){
        if(data.status == true) {
            $('#seo-message').removeClass('text-danger');
            $('#seo-message').addClass('text-success');
        }
        else {
            $('#seo-message').removeClass('text-success');
            $('#seo-message').addClass('text-danger');
        }

        $('#seo-message').text(data.message);
    })
    .fail(function( jqXHR, textStatus ) {
        $('#seo-message').removeClass('text-success');
        $('#seo-message').addClass('text-danger');
        $('#seo-message').text(textStatus);
    });
    e.preventDefault();
});
$(document).click(function(e){
    if($(e.target).closest('#seo-link').length!=0) return;
    if($(e.target).closest('#seo-panel').length == 0) {
        if($('#seo-panel').is(':visible')) $('#seo-panel').hide('slow');
    }
});
$('.ch-count').keyup(function(){
    var $id = $(this).attr('id');
    var $maxLength = $(this).data('max-length');
    var $length = $(this).val().length;
    var $counter = $('#'+$id+'_count');
    $counter.text($length);
    if($length > $maxLength) {
        $counter.removeClass('text-success');
        $counter.addClass('text-danger');
    }
    else {
        $counter.removeClass('text-danger');
        $counter.addClass('text-success');
    }
});
{% endif %}
{# End SEO panel #}
$('#path-link').click(function(e){
    $('#path-panel').toggle('slow');
    e.preventDefault();
});
$('.admin-bar-panel-btn-cancel').click(function(){
    $(this).parents('.admin-bar-panel').hide('slow');
});
</script>
