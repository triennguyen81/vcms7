<form id="frm_list_setting_{{ group.setting_groups_key }}" role="form" action="{{ MODULE_URL }}MultiUpdateSettings{{ REQUEST.vs(1) == 'group' ? '/group/' ~ REQUEST.vs(2) }}" method="post">
    <div class="box box-info">
        <div class="box-header width-border">
            <h3 class="box-title">{{ group.setting_groups_name }}</h3>
            <div class="btn-group btn-group-xs pull-right">
                <a href="{{ MODULE_URL }}add/{{ group.setting_groups_id }}" class="btn btn-info" title="{{ LANG.t(REQUEST.vs(0) ~ '_create', "Thêm mới cấu hình") }}"><i class="fa fa-cog"></i></a>
                <a href="{{ MODULE_URL }}editGroup/{{ group.setting_groups_id }}" class="btn btn-info" title="{{ LANG.t('global_edit',"Sửa") }}"><i class="fa fa-edit"></i></a>
                <a href="{{ MODULE_URL }}deleteGroup/{{ group.setting_groups_id }}" class="btn btn-danger" title="{{ LANG.t('global_delete',"Xóa") }}"><i class="fa fa-remove"></i></a>
                <button class="btn btn-default" data-widget="collapse"><i class="fa fa-minus"></i></button>
            </div><!-- .box-tools -->
        </div>
        <div class="box-body">
            {% for s in group.list_settings %}
                <div class="form-group" id="frm_{{ s.settings_key }}">
                    <label for="{{ s.settings_key }}" class="control-label">
                    {{ s.settings_key }}</label>
                    {% if s.settings_description %}<p class="help-block">{{ s.settings_description }}</p>{% endif %}
                    <div class="input-group">
                        <div class="input-group-addon">
                            <input name="list_setting_ids[]" class="minimal chk_setting_item" type="checkbox" value="{{ s.settings_id }}">
                        </div>
                        {% if s.settings_field_type in ['number', 'text'] %}
                            <input id="{{ s.settings_key }}" class="form-control" name="{{ s.settings_key }}" type="text" value="{{ s.settings_value }}">
                        {% endif %}
                        {% if s.settings_field_type in ['textarea', 'rte'] %}
                            <textarea id="{{ s.settings_key }}" class="form-control" name="{{ s.settings_key }}">{{ s.settings_value }}</textarea>
                        {% endif %}
                        {% if s.settings_field_type == 'image' %}
                            <div class="input-group-btn pull-left">
                                <a href="{{ REQUEST.r }}file/popup/image/Setting/{{ s.settings_id }}" class="btn btn-default" data-popup="vsbox" data-type="iframe">
                                    <i class="fa fa-image"></i>
                                </a>
                            </div>
                        {% endif %}
                        {% if s.settings_field_type == 'boolean' %}
                            <select id="{{ s.settings_key }}" class="form-control" name="{{ s.settings_key }}">
                                <option value="1"{{ s.settings_value ? ' selected="selected"' }}>
                                    {{ LANG.t('global_yes', 'Có') }}
                                </option>
                                <option value="0"{{ s.settings_value ? '' : ' selected="selected"' }}>
                                    {{ LANG.t('global_no', 'Không') }}
                                </option>
                            </select>
                        {% endif %}
                        {% if s.settings_field_type == 'list' %}
                            {% set list = STRING.convertStr2ListOption(s.settings_field_type) %}
                            <select id="{{ s.settings_key }}" class="form-control" name="{{ s.settings_key }}">
                                {% for k, v in list %}
                                    <option value="{{ v }}"{{ v == s.settings_value ? 'selected="selected"' }}>
                                        {{ LANG.t(REQUEST.vs(0) ~ '_' ~ k, STRING.convertDataKey2Humanize(k)) }}
                                    </option>
                                {% endfor %}
                            </select>
                        {% endif %}
                        <div class="input-group-btn">
                            {% if s.settings_field_type != "image" %}
                                <button class="btn btn-success quick_update_single" type="button" value="{{ s.settings_key }}" title="{{ LANG.t('setting_quick_update', "Cập nhật nhanh cấu hình này") }}"><i class="fa fa-save"></i></button>
                            {% endif %}
                            <a href="{{ MODULE_URL }}edit/{{ s.settings_id }}" class="btn btn-info" value="{{ s.settings_key }}" title="{{ LANG.t('global_edit',"Sửa") }}"><i class="fa fa-edit"></i></a>
                            <button class="btn btn-danger quick_delete_single" type="button" value="{{ s.settings_key }}" title="{{ LANG.t(REQUEST.vs(0) ~ '_quick_delete', "Xóa nhanh cấu hình này") }}"><i class="fa fa-remove"></i></button>
                        </div>
                    </div><!-- .input-group -->
                </div><!-- .form-group -->
            {% endfor %}
        </div><!-- .box-body -->
        <div class="box-footer">
            <div class="col-md-8 no-padding">
                <div class="input-group">
                    <div class="input-group-addon">
                        <input id="pick_all_setting_{{ group.setting_groups_key }}" class="minimal" type="checkbox" value="{{ s.settings_key }}">
                    </div>
                    <select name="to_group_id" class="form-control">
                    {% for g in firstGroup.list_groups_lv2 %}
                        <option value="{{ g.setting_groups_id }}">
                            {{ g.setting_groups_name }}
                        </option>
                    {% endfor %}
                    </select>
                    <div class="input-group-btn">
                        <button name="action_change_group" type="submit" class="btn btn-success" title="{{ LANG.t('setting_button_move_group', "Chuyển nhóm") }}" value="1"><i class="fa fa-save"></i></button>
                        <button name="action_delete_multi_setting" class="btn btn-danger" type="submit" title="{{ LANG.t('setting_button_multi_delete', "Xóa hết các cấu hình đã chọn") }}" value="1"><i class="fa fa-remove"></i></button>
                    </div>
                </div><!-- .input-group -->
            </div><!-- .col-md-8 -->
        </div><!-- .box-footer -->
    </div><!-- .box.box-info -->
</form>