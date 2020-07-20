{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">
#map-container { width: 1000px; height: 500px; border: 2px solid #ccc; overflow: scroll; }
#map { position: relative; }
#map img { position: absolute; top: 0; left: 0}
.marker { position: absolute; cursor: pointer; }
.marker .marker-title { background: #fff; border: 1px solid #ccc; opacity: 0.8; padding: 5px; box-shadow: 3px 3px 1px -2px; position: absolute; top: 10px; left: 18px; min-width: 75px; text-align: center; }
.marker .marker-info { z-index: 10; padding: 10px; width: 250px; position: absolute; left: 20px; top: 0; background: #fff; opacity: 0.9; border: 1px solid #ccc; }
.marker .marker-info .marker-info-message { clear: both; }
</style>
{% endblock %}
{% block header %}{% lang map_mark_header = 'Quản lý địa điểm bản đồ' %} {% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header">
            <div class="btn-group">
                <button id="map-zoom-out" class="btn btn-default"><i class="fa fa-search-minus"></i></button>
                <button id="map-zoom-in" class="btn btn-default"><i class="fa fa-search-plus"></i></button>
                <button id="map-toggle-info" title="{% lang map_toggle_info = 'Bật/Tắt tiêu đề' %}" class="btn btn-info"><i class="fa fa-info"></i></button>
            </div>&nbsp;
            <div class="inline">
                <form class="inline" action="{{ MODULE_URL }}copymarkers" method="post">
                    <input type="hidden" name="map_id" value="{{ map.getId }}" />
                    {% lang map_copy_markers_from = 'Copy địa điểm từ' %}:
                    <select id="map-select-language" data-placeholder="Chọn ngôn ngữ" class="vs-select" style="width: 140px;">
                        <option></option>
                        {% for language in LANG.getAll(true) %}
                        <option value="{{ language.getId }}">{{ language.getName }}</option>
                        {% endfor %}
                    </select>
                    <select name="source" id="map-select-map" data-placeholder="Chọn bản đồ" class="vs-select" style="width: 140px;">
                        <option></option>
                    </select>
                    <button id="btn-copy-markers" type="submit" class="btn btn-primary disabled"><i class="fa fa-copy"></i> {% lang map_copy = 'Sao chép' %}</button>
                </form>
            </div>
            <div class="btn-group pull-right">
                <a href="{{ MODULE_URL }}" class="btn btn-default"><i class="fa fa-reply"></i> {% lang global_back = 'Trở về' %}</a>
                <a title="{% lang map_delete_this = 'Xoá bản đồ này' %}" class="btn btn-danger" data-url="{{ MODULE_URL }}delete/{{ map.getId }}" data-title="{{ map.getTitle }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="fa fa-close"></i> {% lang global_delete = 'Xoá' %}</a>
            </div>
        </div>
        <div class="box-body table-responsive">
            <div id="map-container" class="form-group">
                <div id="map">
                    <img src="{{ FILE.getFeatured(map).getURL(1000) }}" width="1000" />
                    {% for marker in map.markers %}
                    <div class="marker clickable draggable" data-id="{{ marker.getId }}" data-lat="{{ marker.lat }}" data-lng="{{ marker.lng }}" style="top:{{ (marker.lat-28)|number_format }}px; left: {{ (marker.lng-8)|number_format }}px">
                        <i class="text-red fa fa-map-marker fa-2x"></i>
                        <form class="frm-marker-info" action="{{ MODULE_URL }}updatemarker/{{ marker.getId }}" method="post">
                        <div class="marker-title" style="display: none;">{{ marker.getTitle }}</div>
                        <div class="marker-info clickable" style="display: none;"><label>{% lang map_info_content = 'Nội dung' %}</label>
                            <input value="{{ marker.getTitle }}" name="title" type="text" class="form-control form-group" placeholder="{% lang map_marker_info_title_placeholder = 'Nhập vào tiêu đề' %}" />
                            <textarea name="description" class="form-control form-group" placeholder="{% lang map_marker_info_description_placeholder = 'Nhập vào mô tả' %}">{{ marker.getDescription }}</textarea>
                            <input value="{{ marker.getUrl }}" name="url" type="text" class="form-control form-group" placeholder="{% lang map_marker_info_url_placeholder = 'Đường dẫn liên kết' %}" />
                            <div class="clearfix text-red marker-info-message" style="display: none"></div>
                            <div class="btn-group">
                                <button title="{% lang global_btn_cancel = 'Bỏ qua' %}" type="button" class="btn btn-default map-info-btn-close" data-id="{{ marker.getId }}"><i class="fa fa-reply"></i></button>
                                <button title="{% lang global_btn_save = 'Lưu' %}" type="submit" class="btn btn-primary map-info-btn-save"><i class="fa fa-save"></i></button>
                            </div>
                            <div class="pull-right">
                                <a title="{% lang noedit map_marker_delete_title = 'Xoá địa điểm này' %}" data-title="{{ marker.getTitle }}" data-url="{{ MODULE_URL }}deletemarker/{{ marker.getId }}/{{ map.getId }}" data-toggle="modal" data-target="#modal-confirm" data-confirm-title="{% lang noedit map_marker_delete_confirm_title = 'Bạn có chắc muốn <u>xoá địa điểm</u> này' %}" data-message="{% lang noedit map_marker_delete_message = 'Toàn bộ dữ liệu liên quan đến địa điểm sẽ bị xoá. Lưu ý, một địa điểm có thể được dùng ở nhiều bản đồ. Vui lòng cân nhắc kỹ lưỡng trước khi thực hiện tác vụ này.' %}"  href="#" class="btn btn-danger"><i class="fa fa-close"></i></a>
                            </div>
                        </div></form>
                    </div>
                    {% endfor %}
                </div>
            </div>
        </div>
    </div>
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/modal.confirm.tpl' %}
{% include 'Map/mark.js.tpl' %}
{% endblock %}
