{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('supportonline_index_header',"Hỗ Trợ Trực Tuyến") }} {% endblock %}
{% block body %}
<div class="row">
    <div class="col-md-12">
    <form method="post" action="{{ MODULE_URL }}save/{{ supportOnline.getId ? supportOnline.getId }}">
        <div class="box box-info">
            <div class="box-header width-border">
                <i class="fa fa-bars text-light-blue"></i>
                <h3 class="box-title">
                    {% if supportOnline.getId %}
                        {{ LANG.t('global_edit', 'Sửa') }}
                    {% else %}
                        {{ LANG.t('global_add', 'Thêm') }}
                    {% endif %}
                </h3>
            </div><!-- .box-header -->
            <div class="box-body">
                <div class="form-group">
                    <label>{{ LANG.t('global_name', 'Tên') }} <small class="label bg-red">{{ LANG.t('global_required', 'Bắt buộc') }}</small></label>
                    <input class="form-control" type="text" name="support_online_name" value="{{ supportOnline.getName }}" />
                </div>
                <div class="form-group">
                    <label>{{ LANG.t('global_category', 'Danh mục') }}</label>
                    <select class="form-control" name="support_online_categories_id">
                    {% for cate in listCategory %}
                        <option value="{{ cate.getId }}"{{ supportOnline.getCategoriesId == cate.getId ? ' selected="selected"' }}>
                            {{ cate.getCategoryTitle }}
                        </option>
                    {% endfor %}
                    </select>
                </div>
                <div class="form-group">
                    <label>{{ LANG.t('global_phone', 'Số điện thoại') }}</label>
                    <input class="form-control" type="text" name="support_online_phone" value="{{ supportOnline.getPhone }}" />
                </div>
                <div class="form-group">
                    <label>{{ LANG.t('global_mobile', 'Điện thoại di động') }}</label>
                    <input class="form-control" type="text" name="support_online_mobile" value="{{ supportOnline.getMobile }}" />
                </div>
                <div class="form-group">
                    <label>{{ LANG.t('global_email', 'Thư điện tử') }}</label>
                    <input class="form-control" type="text" name="support_online_email" value="{{ supportOnline.getEmail }}" />
                </div>
                <div class="form-group">
                    <label>{{ LANG.t(REQUEST.vs(0) ~ '_skype', 'Nick skype') }}</label>
                    <input class="form-control" type="text" name="support_online_skype" value="{{ supportOnline.getSkype }}" />
                </div>
                <div class="form-group">
                    <label>{{ LANG.t(REQUEST.vs(0) ~ '_yahoo', 'Nick yahoo') }}</label>
                    <input class="form-control" type="text" name="support_online_yahoo" value="{{ supportOnline.getYahoo }}" />
                </div>
                <div class="form-group">
                    <label>{{ LANG.t('gloal_order',"Thứ tự") }}</label>
                    <input type="text" class="form-control" name="support_online_order" value="{{ supportOnline.getOrder }}" />
                </div>
                <div class="form-group">
                    <label>{{ LANG.t('global_status',"Trạng thái") }}</label>
                    <div class="radio">
                        <label class="no-padding">
                            <input class="minimal" type="radio" name="support_online_status" value="1"{{ supportOnline.getStatus or supportOnline.getStatus is not defined ? 'checked="checked"' }} /> {{ LANG.t('global_enable',"Kích hoạt") }}
                        </label>
                    </div>
                    <div class="radio">
                        <label class="no-padding">
                            <input class="minimal" type="radio" name="support_online_status" value="0"{{ supportOnline.getStatus is defined and supportOnline.getStatus == 0 ? 'checked="checked"' }} /> {{ LANG.t('global_disable',"Vô hiệu hóa") }}
                        </label>
                    </div>
                </div>
            </div><!-- .box-body -->

            <div class="box-footer">
                <button type="submit" name="submit" class="btn btn-primary">
                    {% if not supportOnline.getId %}{{ LANG.t('global_add',"Thêm mới") }}
                    {% else %}{{ LANG.t('global_edit',"Sửa") }}{% endif %}
                </button>
                {% if supportOnline.getId %}<button type="reset" class="btn btn-default pull-right">{{ LANG.t('global_reset_button',"Nhập lại") }}</button>
                {% else %}<a href="{{ MODULE_URL }}" class="btn btn-default pull-right" title="{{ LANG.t('global_cancel_button',"Bỏ qua") }}">{{ LANG.t('global_cancel_button',"Bỏ qua") }}</a>{% endif %}
            </div>
        </div>
    </form>
    </div><!-- .col-md-12 -->
</div><!-- .row -->
{% endblock %}
