{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block header %}{{ LANG.t('categories_header',"Quản lý Danh mục") }}{% endblock %}
{% block body %}
<div class="col-md-6">
    <!-- Default box -->
    <div class="box">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not edit %}{{ LANG.t('categories_create_title',"Tạo Danh mục mới") }}
                {% else %}{{ LANG.t('categories_edit_title',"Chỉnh sửa Danh mục: ") }} <b>{{ data.getTitle }}</b>{% endif %}
            </h3>
        </div>
        <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}{% if not edit %}index{%else%}edit{% endif %}" method="post" enctype="multipart/form-data">
            <div class="box-body">
                <div class="form-group">
                    <label for="categories_title">{{ LANG.t('categories_title','Tiêu đề') }} <small class="label bg-red">{{ LANG.t('categories_required', 'Bắt buộc') }}</small></label>
                    <input type="text" class="form-control" id="categories_title" name="categories_title" placeholder="" value="{{ data.getTitle }}">
                </div>
                <div class="form-group">
                    <label for="categories_slug">{{ LANG.t('categories_slug','SEO link') }} <small class="label bg-red">{{ LANG.t('categories_required', 'Bắt buộc') }}</small></label>
                    <input type="text" class="form-control" id="categories_slug" name="categories_slug" placeholder=""/>
                </div>
                <div class="form-group">
                    <label>{{ LANG.t('categories_parent',"Danh mục cha") }} <small class="label bg-red">{{ LANG.t('categories_required', 'Bắt buộc') }}</small></label>
                    <select class="form-control select2" id="categories_parent_id" name="categories_parent_id">
                        {% for key, row in list %}
                        <option value="{{ row.getId }}"{% if row.getId == data.getParentId %} selected{% endif %}>{{ row.getCategoryTitle(levels[key]) }}</option>
                        {% endfor %}
                    </select>
                    <p class="help-block">{{ LANG.t('categories_parent_help',"Chọn menu cha") }}</p>
                </div>
                <div class="form-group">
                    <label for="categories_key">{{ LANG.t('categories_key','Khóa') }}</label>
                    <input type="text" class="form-control" id="categories_key" name="categories_key" placeholder="" value="{{ data.getKey }}"/>
                </div>
                <div class="form-group">
                    <label for="categories_modules_class">{{ LANG.t('categories_modules_class','Tên lớp module') }} <small class="label bg-red">{{ LANG.t('categories_required', 'Bắt buộc') }}</small></label>
                    <input type="text" class="form-control" id="categories_modules_class" name="categories_modules_class" placeholder="" value="{{ data.getModuleClass }}"/>
                </div>
                <div class="form-group">
                    <label for="categories_intro">{{ LANG.t('categories_intro','Intro') }}</label>
                    <textarea rows="3" class="form-control" id="categories_intro" name="categories_intro" placeholder="">{{ data.getIntro }}</textarea>
                </div>
                <div class="form-group">
                    <label for="category_data_content">{{ LANG.t('categories_data_content','Nội dung') }}</label>
                    <textarea rows="3" class="form-control vcms_tinymce" id="category_data_content" name="category_data_content" placeholder="">{{ categoryData.getContent }}</textarea>
                </div>
                <div id="actions">
                <div class="form-group">
                    <label for="category_data_image">{{ LANG.t('categories_image','Hình ảnh') }}</label>
                    <input type="file" id="category_data_image" name="category_data_image" class="dropzone" placeholder=""/>
                    {% if categoryData.getImage %}{{ categoryData.getImage }}{% endif %}
                    <!-- The fileinput-button span is used to style the file input field as button -->
                    <span class="btn btn-success fileinput-button">
                        <i class="glyphicon glyphicon-plus"></i>
                        <span>{{ LANG.t('categories_image_choose','Chọn hình ảnh...') }}</span>
                    </span>
                    <button type="submit" class="btn btn-primary start">
                        <i class="glyphicon glyphicon-upload"></i>
                        <span>{{ LANG.t('categories_image_start','Tải lên') }}</span>
                    </button>
                    <button type="reset" class="btn btn-warning cancel">
                        <i class="glyphicon glyphicon-ban-circle"></i>
                        <span>{{ LANG.t('categories_image_cancel','Hủy') }}</span>
                    </button>
                </div>
                <div class="form-group">
                    <!-- HTML heavily inspired by http://blueimp.github.io/jQuery-File-Upload/ -->
                    <div class="table table-striped" class="files" id="previews">
                        <div id="template" class="file-row">
                            <!-- This is used as the file preview template -->
                            <div>
                                <span class="preview"><img data-dz-thumbnail /></span>
                            </div>
                            <div>
                                <p class="name" data-dz-name></p>
                                <strong class="error text-danger" data-dz-errormessage></strong>
                            </div>
                            <!-- The global file processing state -->
                            <div>
                                <p class="size" data-dz-size></p>
                                <div id="total-progress" class="progress progress-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                                    <div class="progress-bar progress-bar-success" style="width:0%;" data-dz-uploadprogress></div>
                                </div>
                            </div>
                            <div>
                                <button class="btn btn-primary start">
                                    <i class="glyphicon glyphicon-upload"></i>
                                    <span>{{ LANG.t('categories_image_start','Tải lên') }}</span>
                                </button>
                                <button data-dz-remove class="btn btn-warning cancel">
                                    <i class="glyphicon glyphicon-ban-circle"></i>
                                    <span>{{ LANG.t('categories_image_cancel','Hủy') }}</span>
                                </button>
                                <button data-dz-remove class="btn btn-danger delete">
                                    <i class="glyphicon glyphicon-trash"></i>
                                    <span>{{ LANG.t('categories_image_delete','Xóa') }}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
                <div class="form-group">
                    <label for="category_data_image_title">{{ LANG.t('categories_data_image_title','Tiêu đề Hình ảnh') }}</label>
                    <input type="text" class="form-control" id="category_data_image_title" name="category_data_image_title" placeholder="" value="{{ categoryData.getImageTitle }}" />
                </div>
                <div class="form-group">
                    <label for="category_data_image_description">{{ LANG.t('categories_data_image_description','Mô tả Hình ảnh') }}</label>
                    <textarea rows="3" class="form-control" id="category_data_image_description" name="category_data_image_description" placeholder="">{{ categoryData.getImageDescription }}</textarea>
                </div>
                <div class="form-group">
                    <label for="categories_title_tag">{{ LANG.t('categories_title_tag','Tag tiêu đề') }}</label>
                    <input type="text" class="form-control" id="categories_title_tag" name="categories_title_tag" placeholder="" value="{{ data.getTitleTag }}"/>
                </div>
                <div class="form-group">
                    <label for="categories_keyword">{{ LANG.t('categories_keyword','Từ khóa') }}</label>
                    <input type="text" class="form-control" id="categories_keyword" name="categories_keyword" placeholder="" value="{{ data.getKeyword }}"/>
                </div>
                <div class="form-group">
                    <label for="categories_description">{{ LANG.t('categories_description','Mô tả') }}</label>
                    <input type="text" class="form-control" id="categories_description" name="categories_description" placeholder="" value="{{ data.getDescription }}"/>
                </div>
                <div class="row">
                    <div class="col-xs-4"><label>{{ LANG.t('categories_status','Trạng thái') }}</label>
                        <div class="checkbox">
                            <input type="hidden" name="categories_status" value="0">
                            <input type="checkbox" id="categories_status" name="categories_status" class="minimal" value="1" {% if not data or data.getStatus %} checked {% endif %}> {{ LANG.t('categories_active',"Kích hoạt") }}
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.box-body -->
            {% if data.getId %}<input type="hidden" id="categories_id" name="categories_id" value="{{ data.getId }}" />{% endif %}
            {% if categoryData.getId %}<input type="hidden" id="category_data_id" name="category_data_id" value="{{ categoryData.getId }}" />{% endif %}
            <div class="box-footer">
                <button type="submit" class="btn btn-primary">{{ LANG.t('categories_save','Lưu') }}</button>
                <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL }}'">{{ LANG.t('categories_cancel',"Bỏ qua") }}</button>
            </div>
            <!-- /.box-footer-->
        </form>
    </div>
    <!-- /.box -->
</div>
<div class="col-md-6">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{{ LANG.t('categories_list',"Danh sách Danh mục") }}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th>ID</th>
                    <th>{{ LANG.t('categories_title',"Tiêu đề") }}</th>
                    <th style="width: 80px">{{ LANG.t('categories_status',"Trạng thái") }}</th>
                    <th style="width: 40px">{{ LANG.t('categories_edit',"Sửa") }}</th>
                    <th style="width: 40px">{{ LANG.t('categories_delete',"Xoá") }}</th>
                </tr>
                {% for key, row in list %}
                    {% if row.getTitle == 'Root' %}
                    <tr>
                        <td>{{ row.getId }}</td>
                        <td>{{ row.getCategoryTitle(levels[key]) }}</td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    {% else %}
                    <tr>
                        <td>{{ row.getId }}</td>
                        <td>{{ row.getCategoryTitle(levels[key]) }}</td>
                        <td id="td-{{ row.getId }}">{% if row.getStatus %}<a href="javascript:setStatus({{ row.getId }},'disable')" title="{{ LANG.t('categories_btn_active',"Danh mục này đang được bật, bấm vào đây để TẮT") }}"><i class="fa fa-2x fa-toggle-on">
                        {% else %}<a href="javascript:setStatus({{ row.getId }},'enable')" title="{{ LANG.t('categories_btn_disable',"Danh mục này đang tắt, bấm vào đây để BẬT") }}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a></td>
                        <td><a href="{{ MODULE_URL }}edit/{{ row.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                        <td><a href="javascript:confirmDelete('{{ LANG.t('categories_confirm_delete',"Bạn có thật sự muốn xóa?") }}', '{{ MODULE_URL }}delete/{{ row.getId }}')"><i class="text-red fa fa-2x fa-close">&nbsp;</i></a></td>
                    </tr>
                    {% endif %}
                {% endfor %}
            </table>
        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
    </div>
{% endblock %}
{% block custom_js %}
{% include 'partials/rte.tpl' %}
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        $("#frm").validate({
            rules: {
                categories_title: {
                    required: true
                },
                categories_parent_id: {
                    required: true
                }
            }
        });
    });
});
function setStatus(id, status) {
    var url = '{{ MODULE_URL }}' + status;
    $.get(url,{ id: id})
    .done(function(data) {
        if(data == 'true') {
            var html = '';
            var msg = '';
            if(status=='disable') {
                msg = '{{ LANG.t('categories_disable_success',"Tắt menu thành công") }}';
                html = '<a href="javascript:setStatus('+id+',\'enable\')" title="{{ LANG.t('categories_btn_disable',"Danh mục này đang tắt, bấm vào đây để BẬT") }}"><i class="fa fa-2x fa-toggle-off"></i></a>';
            }
            else {
                msg = '{{ LANG.t('categories_enable_success',"Bật menu thành công") }}';
                html = '<a href="javascript:setStatus('+id+',\'disable\')" title="{{ LANG.t('categories_btn_active',"Danh mục này đang được bật, bấm vào đây để TẮT") }}"><i class="fa fa-2x fa-toggle-on"></i></a>';
            }
            notie.alert(1,msg,3);
            $('#td-'+id).html(html);
        }
        else {
            notie.alert(3,data,3);
        }
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
}
// Get the template HTML and remove it from the doumenthe template HTML and remove it from the doument
var previewNode = document.querySelector("#template");
previewNode.id = "";
var previewTemplate = previewNode.parentNode.innerHTML;
previewNode.parentNode.removeChild(previewNode);

var myDropzone = new Dropzone("#frm", { // Make the whole body a dropzone
    thumbnailWidth: 80,
    thumbnailHeight: 80,
    parallelUploads: 20,
    previewTemplate: previewTemplate,
    autoQueue: false, // Make sure the files aren't queued until manually added
    previewsContainer: "#previews", // Define the container to display the previews
    clickable: ".fileinput-button" // Define the element that should be used as click trigger to select files.
});

myDropzone.on("addedfile", function(file) {
    // Hookup the start button
    file.previewElement.querySelector(".start").onclick = function() { myDropzone.enqueueFile(file); };
});

// Update the total progress bar
myDropzone.on("totaluploadprogress", function(progress) {
    document.querySelector("#total-progress .progress-bar").style.width = progress + "%";
});

myDropzone.on("sending", function(file) {
    // Show the total progress bar when upload starts
    document.querySelector("#total-progress").style.opacity = "1";
    // And disable the start button
    file.previewElement.querySelector(".start").setAttribute("disabled", "disabled");
});

// Hide the total progress bar when nothing's uploading anymore
myDropzone.on("queuecomplete", function(progress) {
    document.querySelector("#total-progress").style.opacity = "0";
});

// Setup the buttons for all transfers
// The "add files" button doesn't need to be setup because the config
// `clickable` has already been specified.
document.querySelector("#actions .start").onclick = function() {
    myDropzone.enqueueFiles(myDropzone.getFilesWithStatus(Dropzone.ADDED));
};
document.querySelector("#actions .cancel").onclick = function() {
    myDropzone.removeAllFiles(true);
};
</script>
{% endblock custom_js %}