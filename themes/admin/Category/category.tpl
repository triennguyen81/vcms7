<span class="category-title">{{ item.getTitle }}</span>
<div class="btn-group btn-group pull-right">
{% hasperm 'category/' ~ module ~ '/edit' %}
	{% if item.isLeaf %}<a title="Convert this category to tag" class="btn btn-info btn-xs clickable" data-url="{{ MODULE_URL }}totag/{{ item.getId }}" data-title="{% lang category_convert_tag_cf_title = 'Xác nhận chuyển đổi' %}" data-name="{{ item.getTitle }}" data-message="{% lang category_convert_tag_cf_message = 'Bạn có chắc muốn chuyển đổi danh mục này thành Tag?' %}" data-help="{% lang category_convert_tag_cf_help = 'Danh mục này sẽ hoàn toàn xóa bỏ khỏi hệ thống và chuyển thành Tag. Toàn bộ bài viết hay sản phẩm thuộc danh mục sẽ chuyển sang liên kết với Tag sau khi chuyển đổi.' %}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="clickable fa fa-tags"></i></a>{% endif %}
    <a data-id="{{ item.getId }}" class="btn-edit btn btn-xs btn-info clickable" href="#"><i class="clickable fa fa-edit"></i></a>
	<a data-id="{{ item.getId }}" class="btn-edit-open btn btn-xs btn-info clickable" href="{{ MODULE_URL }}edit/{{ module }}/{{ item.getId }}"><i class="clickable fa fa-pencil"></i></a>
{% endperm %}
{% if item.isLeaf %}
	{% hasperm 'category/' ~ module ~ '/delete' %}
    	<a data-url="{{ MODULE_URL }}delete/{{ module }}/{{ item.getId }}" data-name="{{ item.getTitle }}" data-toggle="modal" data-target="#modal-confirm" class="clickable btn btn-xs btn-danger"><i class="clickable fa fa-remove"></i></a>
    {% endperm %}
{% endif %}
</div>
