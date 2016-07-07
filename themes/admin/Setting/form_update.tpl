<div class="col-md-6">
<form id="frm_list_setting_{{ group.setting_groups_key }}" role="form" action="{{ MODULE_URL }}Update/{{ firstGroup.setting_groups_key }}" method="post">
    <div class="box box-info">
        <div class="box-header width-border">
            <h3 class="box-title">{{ group.setting_groups_name }}</h3>
            <div class="btn-group btn-group-xs pull-right">
                <button class="btn btn-default" data-widget="collapse"><i class="fa fa-minus"></i></button>
            </div><!-- .box-tools -->
        </div>
        <div class="box-body">
            {% for s in group['list_settings'] %}
                <div class="form-group" id="frm_{{ s.getKey }}">
                    <label for="{{ s.getKey }}" class="control-label">
                    {{ s.getTitle ? s.getTitle : s.getKeyHumanize }}</label>
                    {% if s.getDescription %}
                        <p class="help-block">{{ s.getDescription }}</p>
                    {% endif %}
                    <!-- <div class="input-group"> -->
                        {% if s.getFieldType == 'number' %}
                            <div class="row">
                                <div class="col-md-4">
                                    <input id="{{ s.getKey }}" class="form-control setting_number" name="{{ s.getKey }}" type="text" value="{{ s.getValue }}">
                                </div>
                            </div>
                        {% endif %}
                        {% if s.getFieldType == 'text' %}
                            <input id="{{ s.getKey }}" class="form-control" name="{{ s.getKey }}" type="text" value="{{ s.getValue }}">
                        {% endif %}
                        {% if s.getFieldType == "textarea" %}
                            <textarea id="{{ s.getKey }}" class="form-control" name="{{ s.getKey }}">{{ s.getValue }}</textarea>
                        {% endif %}
                        {% if s.getFieldType == "rte" %}
                            <textarea id="{{ s.getKey }}" class="form-control vcms-rte" name="{{ s.getKey }}">{{ STRING.htmlDecode(s.getValue) }}</textarea>
                        {% endif %}
                        {% if s.getFieldType == 'boolean' %}
                            <div class="radio" style="margin-top: 0">
                                <label class="no-padding">
                                    <input type="radio" name="{{ s.getKey }}" value="1"{{ s.getValue ? 'checked="checked"' }} class="minimal" />
                                    {% lang global_yes = "Có" %}
                                </label>
                            </div>
                            <div class="radio">
                                <label class="no-padding">
                                    <input type="radio" name="{{ s.getKey }}" value="0"{{ s.getValue ? '' : 'checked="checked"' }} class="minimal" />
                                    {% lang global_no = "Không" %}
                                </label>
                            </div>
                        {% endif %}
                        {% if s.getFieldType == "image" %}
                            {% if s.getValue is not empty %}
                                <div class="thumbnail">
                                    <img src="{{ s.getValue }}" class="img-responsive">
                                </div>
                            {% endif %}
                            <div class="input-group">
                                <input id="{{ s.getKey }}" type="text" name="{{ s.getKey }}" value="{{ s.getValue }}" class="form-control">
                                <span class="input-group-btn">
                                    <a href="{{ REQUEST.r }}file/index/&call-from=setting&type=image&setting={{ s.getKey }}&limit=1" class="btn btn-default" data-popup="vsbox" data-type="iframe" data-title="{% lang noedit file_list = 'Danh sách file' %}" title="{% lang noedit file_list = 'Danh sách file' %}">
                                        <i class="fa fa-image"></i>
                                    </a>
                                </span>
                            </div>
                        {% endif %}
                        {% if s.getFieldType not in ['number','text','textarea','rte','boolean','image'] %}
                            {% set list = STRING.convertStr2ListOption(s.getFieldType) %}
                            <select id="{{ s.getKey }}" class="form-control" name="{{ s.getKey }}">
                                {% for k, v in list %}
                                    <option value="{{ v }}"{{ v == s.getValue ? 'selected="selected"' }}>
                                        {{ LANG.t(REQUEST.vs(0) ~ '_' ~ k, STRING.convertDataKey2Humanize(k)) }}
                                    </option>
                                {% endfor %}
                            </select>
                        {% endif %}
                    <!-- </div>.input-group -->
                </div><!-- .form-group -->
            {% endfor %}
        </div><!-- .box-body -->
        <div class="box-footer">
            <button type="submit" class="btn btn-primary" title="{{ LANG.t('global_update', "Lưu") }}">
                <i class="fa fa-save"></i> {{ LANG.t('global_update', "Lưu") }}
            </button>
        </div><!-- .box-footer -->
    </div><!-- .box.box-info -->
</form>
</div>