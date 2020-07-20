{% extends 'layout.tpl' %}

{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/css/bootstrap-iconpicker.min.css"/>
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/colorpicker/bootstrap-colorpicker.min.css"/>
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}Profile/assets/css/dist/style.css"/>
{% endblock %}

{% block header %}{% lang profile_edit_header = 'Chỉnh sửa hồ sơ cá nhân' %}{% endblock %}
{% block body %}
<form action="{{ MODULE_URL }}save/{{ profile.getId }}" method="post">
    <input type="hidden" name="return" value="{{ returnURL }}">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
                {% if not profile.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
                {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
                <h3 class="box-title">
                    {% if not profile.getId %}{% lang profile_create_title = 'Tạo hồ sơ mới' %}
                    {% else %}{% lang profile_edit_title = 'Chỉnh sửa hồ sơ: ' %} <b>{{ profile.fullname }}</b>{% endif %}
                </h3>
                <div class="pull-right">
                    <div id="sticker" class="pull-right">
                        <div class="pull-right btn-group">
                            <button type="button" class="btn btn-default vs-back"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</button>
                            <button type="submit" class="pull-left btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="col-lg-9 col-md-8 col-sm-12 col-xs-12">
                        <div class="row">
                            <div class="col-lg-3 col-xs-5">
                                <div class="form-group">
                                    <label for="first_name">{% lang profile_first_name = 'Tên' %} <small class="label label-danger">{% lang global_required = 'Bắt buộc' %}</small></label>
                                    <input type="text" class="inputSlug form-control" name="first_name" placeholder="" value="{{ profile.getFirstName }}">
                                    <p class="help-block">{% lang profile_firstname_help = 'Tên của bạn. Ví dụ: Tony.' %}</p>
                                </div>
                            </div>
                            <div class="col-lg-4 col-xs-7">
                                <div class="form-group">
                                    <label for="last_name">{% lang profile_last_name = 'Họ' %}</label>
                                    <input type="text" class="inputSlug form-control" name="last_name" placeholder="" value="{{ profile.getLastName }}">
                                    <p class="help-block">{% lang profile_lastname_help = 'Họ và chữ lót. Ví dụ: Nguyễn Văn.' %}</p>
                                </div>
                            </div>
                            <div class="col-lg-4 col-xs-7">
                                <div class="form-group">
                                    <label for="slug">{% lang profile_slug = 'Slug' %} <small class="label label-danger">{% lang global_required = 'Bắt buộc' %}</small></label>
                                    <input type="text" class="returnSlug form-control" name="slug" placeholder="" value="{{ profile.getSlug }}">
                                    <p class="help-block">{% lang profile_slug_help = 'Đường dẫn trang hồ sơ. Ví dụ: tony-nguyen.' %}</p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6 col-xs-6">
                                <div class="form-group">
                                    <label for="email">{% lang profile_phone = 'Phone' %}</label>
                                    <input type="text" class="form-control" name="phone" placeholder="+84-24-0123-4567" value="{{ profile.getPhone }}">
                                </div>
                            </div>
                            <div class="col-lg-6 col-xs-6">
                                <div class="form-group">
                                    <label for="email">{% lang profile_email = 'Email' %}</label>
                                    <input type="email" class="form-control" name="email" placeholder="" value="{{ profile.getEmail }}">
                                    <p class="help-block">{% lang profile_email_help = 'Nhập vào đúng địa chỉ email để thuận tiện cho việc lấy lại mật khẩu.' %}</p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>{% lang profile_address = 'Địa chỉ' %}</label>
                                    <textarea rows="4" name="address" class="form-control">{{ profile.getAddress }}</textarea>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>{% lang profile_intro = 'Giới thiệu' %}</label>
                                    <textarea rows="4" name="intro" class="form-control">{{ profile.getIntro }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-12 form-group">
                                <label for="content">{% lang profile_content = 'Nội dung' %}</label>
                                <textarea style="height: 500px;" rows="3" class="form-control vcms-rte" id="content" name="content" placeholder="">{{ profile.getContent }}</textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <h4>{% lang profile_seo = 'Tối ưu hóa kết quả tìm kiếm' %}</h4>
                                <div class="form-group">
                                    <label for="title-tag">Tiêu đề</label>
                                    <input type="text" class="form-control" id="title-tag" value="{{ profile.getTitleTag }}">
                                    <p class="help-block">Nội dung xuất hiện ở tiêu đề trình duyệt và kết quả tìm kiếm.</p>
                                </div>
                                <div class="form-group">
                                    <label for="meta-keyword">Từ khóa</label>
                                    <input type="text" class="form-control" id="meta-keyword" value="{{ profile.getMetaKeyword }}">
                                    <p class="help-block">Từ khóa xuất hiện ở thẻ meta keyword.</p>
                                </div>
                                <div class="form-group">
                                    <label for="meta-description">Mô tả</label>
                                    <textarea rows="4" class="form-control" id="meta-description">{{ profile.getMetaDescription }}</textarea>
                                    <p class="help-block">Nội dung xuất hiện trong thẻ meta description và mô tả trên kết quả tìm kiếm.</p>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <h4>{% lang profile_links = 'Hồ sơ liên kết' %}</h4>
                                <p class="help-block">Các đường dẫn hồ sơ khác hoặc blog, mạng xã hội.</p>
                                <div id="profile-links">
                                    {% for link in profile.links %}
                                    <div class="dragable link-item form-group input-group">
                                        <input type="hidden" name="links[{{ loop.index }}][id]" value="{{ link.getId }}">
                                        <input class="link-order" type="hidden" name="links[{{ loop.index }}][order]" value="{{ link.getOrder is empty?loop.index:link.getOrder }}">
                                        <div class="handle input-group-addon">
                                            <i class="fa fa-bars"></i>
                                        </div>
                                        <input name="links[{{ loop.index }}][url]" class="link-url form-control" placeholder="https://www.facebook.com/username" value="{{ link.getUrl }}">
                                        <div class="input-group-addon" style="padding: 0; border-left: none; border-right: none">
                                            <input type="text" class="color-value" name="links[{{ loop.index }}][color]" value="{{ link.getColor }}">
                                            <i class="saved-color icon-color" style="background: {{ link.getColor }}"></i>
                                        </div>
                                        <div class="input-group-btn">
                                            <button class="link-icon btn btn-info" name="links[{{ loop.index }}][icon]" role="iconpicker" data-icon="{{ link.getIcon }}" data-iconset="fontawesome" data-unselected-class="btn-info" data-cols="10"></button>
                                        </div>
                                        <div class="input-group-btn">
                                            <button data-id="{{ link.getId }}" type="button" class="btn-link-delete btn btn-default"><i class="fa fa-trash"></i></button>
                                        </div>
                                    </div>
                                    {% endfor %}
                                    <div id="link-item-template" class="dragable link-item form-group input-group" style="display:none">
                                        <input class="link-order" type="hidden">
                                        <div class="handle input-group-addon">
                                            <i class="fa fa-bars"></i>
                                        </div>
                                        <input class="link-url form-control" placeholder="https://www.facebook.com/username">
                                        <div class="input-group-addon" style="padding: 0; border-left: none; border-right: none">
                                            <input type="text" class="color-value">
                                            <i class="icon-color"></i>
                                        </div>
                                        <div class="input-group-btn">
                                            <button class="link-icon btn btn-info" name="icon" data-iconset="fontawesome" data-unselected-class="btn-info" data-cols="10"></button>
                                        </div>
                                        <div class="input-group-btn">
                                            <button type="button" class="btn-link-delete btn btn-default"><i class="fa fa-trash"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <button id="btn-add-link" type="button" class="pull-right btn btn-default"><i class="fa fa-plus"></i> Thêm URL</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4">
                        <div class="form-group">
                            <label>{% lang profile_status = 'Trạng thái' %}</label>
                            <div class="checkbox">
                                <input type="hidden" name="status" value="0">
                                <input type="checkbox" id="status" name="status" class="minimal" value="1" {% if not profile.profile or profile.getStatus %} checked {% endif %}> {% lang profile_active = 'Kích hoạt' %}
                            </div>
                        </div>
                        <div class="form-group">
                            <label for = "order">{% lang profile_order = 'Thứ tự' %}</label>
                            <input  id="order" class ="form-control " type="number"  name="order" value="{{ profile.getOrder }}" >
                        </div>
                        <div class="form-group">
                            {% fileinput 'profile' = profile.getId group='image' %}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
{% endblock %}

{% block custom_js %}
{% include 'File/Input/container.js.tpl' %}
<!-- Bootstrap-Iconpicker Iconset All -->
<script src="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/js/bootstrap-iconpicker-iconset-all.min.js"></script>
<!-- Bootstrap-Iconpicker -->
<script src="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/js/bootstrap-iconpicker.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/colorpicker/bootstrap-colorpicker.min.js"></script>
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}jquery-ui/jquery-ui.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js" type="text/javascript"></script>
{% include 'partials/slug.tpl' %}
<script>
$("#sticker").sticky({topSpacing: 60, zIndex: 999});
/** Drag & Drop links to sort them **/
$( function() {
    $( '#profile-links' ).sortable({
      revert: true,
      axis: 'y'
    });
    $('.draggable').draggable({
        handle: '.handle',
        connectToSortable: '#profile-links',
        helper: 'clone',
        revert: 'invalid',
        stop: function() {

        }
    });
});

$isSlugModified = {{ profile.getSlug is empty?'false':'true' }};
$(document).ready(function() {
    addURL();
    makeColorPicker($('.saved-color'));
    
    $('#profile-links').on('click','.btn-link-delete', function() {
        var $deleteBtn = $(this);
        
        if($(this).data('id') > 0) {
            // Remove link by ajax
            $vsAdmin.post('{{ MODULE_URL }}deletelink', {
                data: { id: $(this).data('id') },
                success: function($response) {
                    $deleteBtn.parents('.link-item').remove();
                },
                fail: function($response) {
                    notie.alert(3, $response.message, 3);
                }
            });

            return;
        }
        
        $deleteBtn.parents('.link-item').remove();
    });
});

$('#btn-add-link').click(function() {
    addURL();
});

var $itemCount = {{ (profile.links|length) + 1 }};
var $lastOrder = {{ (profile.links|last).getOrder + 1 }};
function addURL() {
    var $linkItem = $('#link-item-template').clone().show().removeAttr('id');
    $('#profile-links').append($linkItem);

    $linkItem.find('.link-order').attr('name', 'links['+ $itemCount +'][order]').val($itemCount);
    $linkItem.find('.link-url').attr('name', 'links['+ $itemCount +'][url]');
    $linkItem.find('.link-icon').attr('name', 'links['+ $itemCount +'][icon]')
        .iconpicker().iconpicker('setIcon', 'fa-globe');
    $linkItem.find('.color-value').attr('name', 'links['+$itemCount+'][color]');
    
    makeColorPicker($linkItem.find('.icon-color'));
    
    $itemCount++;
}

$('#profile-links').on('change', '.color-value', function() {
    $(this).next().colorpicker('setValue',$(this).val());
});

function makeColorPicker($picker) {
    $picker.colorpicker().on('changeColor', function($e) {
        var $color = $e.color.toHex();
        $(this).css({ background: $color }).prev().val($color);
    });

    if($picker.prev().val() == '') {
        $picker.colorpicker('setValue','#00c0ef');
    }
}
</script>
{% endblock %}