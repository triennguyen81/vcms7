<style type="text/css">
.item-image, .item-doc, .item-video {
	margin-bottom: 15px
}
.item-image .thumbnail, .item-video iframe, .item-video video {
	margin-bottom: 5px;
}
.item-image .thumbnail img{
	max-height: 200px
}
</style>
<div class="row">
{% if attributeGroup is defined %}
	{% for attr in attributes %}
	<div class="form-group col-md-6">
		<label>{{ attr.getTitle }}</label>
		{% if attr.getType  == constant('VSAttributeType::TEXT') %}
			<input type="text" data-id="{{ attr.getId }}" class="attribute-autosave form-control" value="{{ attributeValues[attr.getId] }}">
		{% endif %}
		{% if attr.getType  == constant('VSAttributeType::NUMBER') %}
			<input type="number" data-id="{{ attr.getId }}" class="attribute-autosave form-control" value="{{ attributeValues[attr.getId] }}">
		{% endif %}
		{% if attr.getType  == constant('VSAttributeType::TEXTAREA') %}
			<textarea data-id="{{ attr.getId }}" class="attribute-autosave form-control">{{ attributeValues[attr.getId] }}</textarea>
		{% endif %}

		{% if attr.getType  == constant('VSAttributeType::RTE') %}
			<textarea id="rte-{{ attr.getId }}" data-id="{{ attr.getId }}" class="attribute-autosave form-control attribute-rte vcms-rte vcms-attribute-rte">{{ attributeValues[attr.getId] }}</textarea>
		{% endif %}

		{% if attr.getType  == constant('VSAttributeType::YESNO') %}
			<select data-id="{{ attr.getId }}" class="attribute-autosave form-control">
				<option value="0">{% lang global_no = 'Không' %}</option>
				<option value="1"{{ attributeValues[attr.getId] ? ' selected="selected"' }}>
					{% lang global_yes = 'Có' %}
				</option>
			</select>
		{% endif %}
		{% if attr.getType == constant('VSAttributeType::DATE_TIME') %}
			<div class="row">
				<div class="col-md-6">
					<div class="input-group">
						<div class="input-group-addon">
							{% lang attribute_date = 'Ngày' %}:
						</div>
						<input type="text" id="datetime-date-{{ attr.getId }}" data-rel="time" data-id="{{ attr.getId }}" class="date-autosave date-picker form-control" value="{{ attributeValues[attr.getId]|date('d/m/Y') }}">
						<div class="input-group-addon">
							<i class="fa fa-calendar"></i>
						</div>
					</div>
				</div>
				<div class="col-md-6">
					<div class="input-group bootstrap-timepicker">
						<div class="input-group-addon">
							{% lang attribute_time = 'Thời gian' %}:
						</div>
						<input type="text" id="datetime-time-{{ attr.getId }}" data-rel="date" data-id="{{ attr.getId }}" class="time-autosave timepicker form-control" value="{{ attributeValues[attr.getId]|date('H:i') }}">
						<div class="input-group-addon">
							<i class="fa fa-clock-o"></i>
						</div>
					</div>
				</div>
			</div>
		{% endif %}
		{% if attr.getType in constant('VSAttributeType::HAS_ITEM') %}
			<select data-id="{{ attr.getId }}" class="attribute-autosave form-control vs-select" style="width: 100%"{{ attr.getItemType ? ' multiple' }}>
				<option value="">------</option>
			{% for item in attr.getItems %}
				<option value="{{ item.getId }}"{{ (not attr.getItemType and attributeValues[attr.getId] == item.getId) or (attr.getItemType and item.getId in attributeValues[attr.getId]) ? ' selected="selected"' }} data-id="{{ item.getValue }}">
					{{ item.getTitle }}
				</option>
			{% endfor %}
			</select>
		{% endif %}
		{% if attr.getType  == 'image_label' %}
			{% for item in attr.getItems %}
				<div class="item-image">
					{% if listAttributeItemValues[item.getId] %}
						<div class="thumbnail">
							<img id="attr_img_item_{{ item.getId }}" src="{{ listAttributeItemValues[item.getId] }}" class="img-responsive">
						</div>
					{% endif %}
					<div class="input-group">
						<span class="input-group-addon">{{ item.getTitle }}</span>
						<input id="attr_item_{{ item.getId }}" type="text" name="attribute_item_{{ item.getId }}" value="{{ listAttributeItemValues[item.getId] }}" class="form-control">
						<span class="input-group-btn">
							<a data-url="{{ BASE_URL }}file/browser&return=url&target=attr_item_{{ item.getId }}&target_image=attr_img_item_{{ item.getId }}" class="vs-box file-btn-select btn btn-info" data-vbtype="iframe">
								<i class="fa fa-image"></i>
							</a>
						</span>
					</div>
				</div>
				<input type="hidden" name="attribute_{{ attr.getId }}[]" value="{{ item.getId }}">
			{% endfor %}
		{% endif %}

		{% if attr.getType  == 'doc' %}
			{% for item in attr.getItems %}
				<div class="item-doc">
					<div class="input-group">
						<span class="input-group-addon">{{ item.getTitle }}</span>
						<input id="attr_item_{{ item.getId }}" type="text" name="attribute_item_{{ item.getId }}" value="{{ listAttributeItemValues[item.getId] }}" class="form-control">
						<span class="input-group-btn">
							<a href="{{ REQUEST.r }}file/index/&call-from=setting&type=doc&setting=attr_item_{{ item.getId }}&limit=1" class="btn btn-default" data-popup="vsbox" data-type="iframe" data-title="{% lang noedit file_list = 'Danh sách file' %}" title="{% lang noedit file_list = 'Danh sách file' %}">
								<i class="fa fa-file"></i>
							</a>
						</span>
					</div>
				</div>
				<input type="hidden" name="attribute_{{ attr.getId }}[]" value="{{ item.getId }}">
			{% endfor %}
		{% endif %}

		{% if attr.getType  == 'video' %}
			{% for item in attr.getItems %}
				<div class="item-video">
					{% if listAttributeItemValues[item.getId] %}
						{% if 'youtube' in listAttributeItemValues[item.getId] %}
							<iframe src="https://www.youtube.com/embed/{{ STRING.getLast(listAttributeItemValues[item.getId], '=') }}" frameborder="0" allowfullscreen></iframe>
						{% else %}
							<video controls>
								<source src="{{ listAttributeItemValues[item.getId] }}" type="video/{{ STRING.getLast(listAttributeItemValues[item.getId], '.') }}">
								{% lang banner_browser_not_support = 'Trình duyệt của bạn không hỗ trợ HTML video.' %}
							</video>
						{% endif %}
					{% endif %}
					<div class="input-group">
						<span class="input-group-addon">{{ item.getTitle }}</span>
						<input id="attr_item_{{ item.getId }}" type="text" name="attribute_item_{{ item.getId }}" value="{{ listAttributeItemValues[item.getId] }}" class="form-control">
						<span class="input-group-btn">
							<a href="{{ REQUEST.r }}file/index/&call-from=setting&type=video&setting=attr_item_{{ item.getId }}&limit=1" class="btn btn-default" data-popup="vsbox" data-type="iframe" data-title="{% lang noedit file_list = 'Danh sách file' %}" title="{% lang noedit file_list = 'Danh sách file' %}">
								<i class="fa fa-file"></i>
							</a>
						</span>
					</div>
				</div>
				<input type="hidden" name="attribute_{{ attr.getId }}[]" value="{{ item.getId }}">
			{% endfor %}
		{% endif %}
		{% if attr.getHelp is not empty %}
		<p class="help-block">{{ attr.getHelp }}</p>
		{% endif %}
	</div>
	{{ loop.index % 2 ? '' : '<div class="clearfix"></div>' }}
	{% endfor %}
{% else %}
	{% for attr in attributes %}
	<div class="form-group col-md-6">
		<label>{{ attr.getTitle }}</label>
		{% if attr.getType  == constant('VSAttributeType::TEXT') %}
			<input type="text" name="attribute_{{ attr.getId }}" class="form-control" value="{{ attributeValues[attr.getId] }}">
		{% endif %}
		{% if attr.getType  == constant('VSAttributeType::NUMBER') %}
			<input type="number" name="attribute_{{ attr.getId }}" class="form-control" value="{{ attributeValues[attr.getId] }}">
		{% endif %}
		{% if attr.getType  == constant('VSAttributeType::TEXTAREA') %}
			<textarea name="attribute_{{ attr.getId }}" class="form-control">{{ attributeValues[attr.getId] }}</textarea>
		{% endif %}

		{% if attr.getType  == constant('VSAttributeType::RTE') %}
			<textarea name="attribute_{{ attr.getId }}" class="form-control  vcms-rte vcms-attribute-rte">{{ attributeValues[attr.getId] }}</textarea>
		{% endif %}
		{% if attr.getType  == constant('VSAttributeType::YESNO') %}
			<select name="attribute_{{ attr.getId }}" class="form-control">
				<option value="0">{% lang global_no = 'Không' %}</option>
				<option value="1"{{ attributeValues[attr.getId] ? ' selected="selected"' }}>
					{% lang global_yes = 'Có' %}
				</option>
			</select>
		{% endif %}
		{% if attr.getType == constant('VSAttributeType::DATE_TIME') %}
			<div class="row">
				<div class="col-md-6">
					<div class="input-group">
						<div class="input-group-addon">
							{% lang attribute_date = 'Ngày' %}:
						</div>
						<input type="text" name="attribute_{{ attr.getId }}_date" class="date-picker form-control" value="{{ attributeValues[attr.getId] }}">
						<div class="input-group-addon">
							<i class="fa fa-calendar"></i>
						</div>
					</div>
				</div>
				<div class="col-md-6">
					<div class="input-group bootstrap-timepicker">
						<div class="input-group-addon">
							{% lang attribute_time = 'Thời gian' %}:
						</div>
						<input type="text" name="attribute_{{ attr.getId }}_time" class="timepicker form-control" value="{{ attributeValues[attr.getId] }}">
						<div class="input-group-addon">
							<i class="fa fa-clock-o"></i>
						</div>
					</div>
				</div>
			</div>
		{% endif %}
		{% if attr.getType in constant('VSAttributeType::HAS_ITEM') %}
			<select name="attribute_{{ attr.getId }}{{ attr.getItemType?'[]':'' }}" class="form-control vs-select" style="width: 100%"{{ attr.getItemType ? ' multiple' }}>
			{% for item in attr.getItems %}
				<option value="{{ item.getId }}"{{ item.getId in attributeValues[attr.getId] ? ' selected="selected"' }} data-id="{{ item.getValue }}">
					{{ item.getTitle }}
				</option>
			{% endfor %}
			</select>
		{% endif %}

		{# if attr.getType  == 'color' %}
			{% set type = attr.getItemType ? 'checkbox' : 'radio' %}
			{% for item in attr.getItems %}
				<div class="{{ type }}"{{ loop.first ? ' style="margin-top:0"' }}>
		            <label class="no-padding">
		                <input type="{{ type }}" name="attribute_{{ attr.getId }}[]" value="{{ item.getId }}" class="minimal"{{ item.getId in listAttributeItems ? ' checked="checked"' }} />
		                <span class="badge" style="background:{{ item.getValue }}">&nbsp;</span>
		                {{ item.getTitle }}
		            </label>
		        </div>
		    {% endfor %}
		{% endif #}

		{% if attr.getType  == 'image_label' %}
			{% for item in attr.getItems %}
				<div class="item-image">
					{% if listAttributeItemValues[item.getId] %}
		                <div class="thumbnail">
		                    <img id="attr_img_item_{{ item.getId }}" src="{{ listAttributeItemValues[item.getId] }}" class="img-responsive">
		                </div>
		            {% endif %}
			        <div class="input-group">
			        	<span class="input-group-addon">{{ item.getTitle }}</span>
		                <input id="attr_item_{{ item.getId }}" type="text" name="attribute_item_{{ item.getId }}" value="{{ listAttributeItemValues[item.getId] }}" class="form-control">
		                <span class="input-group-btn">
		                    <a data-url="{{ BASE_URL }}file/browser&return=url&target=attr_item_{{ item.getId }}&target_image=attr_img_item_{{ item.getId }}" class="vs-box file-btn-select btn btn-info" data-vbtype="iframe">
								<i class="fa fa-image"></i>
							</a>
		                </span>
		            </div>
		        </div>
		        <input type="hidden" name="attribute_{{ attr.getId }}[]" value="{{ item.getId }}">
	        {% endfor %}
		{% endif %}

		{% if attr.getType  == 'doc' %}
			{% for item in attr.getItems %}
				<div class="item-doc">
			        <div class="input-group">
			        	<span class="input-group-addon">{{ item.getTitle }}</span>
		                <input id="attr_item_{{ item.getId }}" type="text" name="attribute_item_{{ item.getId }}" value="{{ listAttributeItemValues[item.getId] }}" class="form-control">
		                <span class="input-group-btn">
		                    <a href="{{ REQUEST.r }}file/index/&call-from=setting&type=doc&setting=attr_item_{{ item.getId }}&limit=1" class="btn btn-default" data-popup="vsbox" data-type="iframe" data-title="{% lang noedit file_list = 'Danh sách file' %}" title="{% lang noedit file_list = 'Danh sách file' %}">
		                        <i class="fa fa-file"></i>
		                    </a>
		                </span>
		            </div>
		        </div>
		        <input type="hidden" name="attribute_{{ attr.getId }}[]" value="{{ item.getId }}">
	        {% endfor %}
		{% endif %}

		{% if attr.getType  == 'video' %}
			{% for item in attr.getItems %}
				<div class="item-video">
					{% if listAttributeItemValues[item.getId] %}
		                {% if 'youtube' in listAttributeItemValues[item.getId] %}
	                        <iframe src="https://www.youtube.com/embed/{{ STRING.getLast(listAttributeItemValues[item.getId], '=') }}" frameborder="0" allowfullscreen></iframe>
	                    {% else %}
	                        <video controls>
	                            <source src="{{ listAttributeItemValues[item.getId] }}" type="video/{{ STRING.getLast(listAttributeItemValues[item.getId], '.') }}">
	                            {% lang banner_browser_not_support = 'Trình duyệt của bạn không hỗ trợ HTML video.' %}
	                        </video>
	                    {% endif %}
		            {% endif %}
			        <div class="input-group">
			        	<span class="input-group-addon">{{ item.getTitle }}</span>
		                <input id="attr_item_{{ item.getId }}" type="text" name="attribute_item_{{ item.getId }}" value="{{ listAttributeItemValues[item.getId] }}" class="form-control">
		                <span class="input-group-btn">
		                    <a href="{{ REQUEST.r }}file/index/&call-from=setting&type=video&setting=attr_item_{{ item.getId }}&limit=1" class="btn btn-default" data-popup="vsbox" data-type="iframe" data-title="{% lang noedit file_list = 'Danh sách file' %}" title="{% lang noedit file_list = 'Danh sách file' %}">
		                        <i class="fa fa-file"></i>
		                    </a>
		                </span>
		            </div>
		        </div>
		        <input type="hidden" name="attribute_{{ attr.getId }}[]" value="{{ item.getId }}">
	        {% endfor %}
		{% endif %}
	</div>
	{{ loop.index % 2 ? '' : '<div class="clearfix"></div>' }}
	{% endfor %}
{% endif %}
</div>

{% if callByAjax is defined %}
<script>
$(document).ready(function() {
	initVSBox();
	$vsAdmin.initCheck();
	$vsAdmin.initSelect();

	if(typeof rteHeight === 'undefined') { var rteHeight = 300; }
	tinymce.init({
	    selector: 'textarea.vcms-attribute-rte',
	    height: rteHeight,
	    plugins: [
	        'advlist autolink link image lists charmap print preview hr anchor pagebreak',
	        'searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking',
	        'save table contextmenu directionality emoticons template paste textcolor colorpicker'
	    ],
	    toolbar: 'styleselect | fontselect | fontsizeselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent code | link unlink image media | print preview fullpage | forecolor backcolor | save',
	    toolbar_items_size: 'small',
	    image_advtab: true,
	    relative_urls: false,
	    convert_urls : false,
	    image_dimensions: true,
	    paste_word_valid_elements:"b,i,font,h1,h2,h3,h4,h5,strong,u,em,p,span",
	    paste_retain_style_properties:"all",
	    {% if SETTING.s('article_content_css','') is not empty %}
	    content_css: [
	        '{{ SETTING.s('article_content_css','') }}'
	    ],{% endif %}
	    file_browser_callback: function(field_name, url, type, win) {
	        tinyMCE.activeEditor.windowManager.open({
	            file : '{{ REQUEST.r }}file/index/&call-from=rte',
	            title : 'VS File Browser',
	            width : 1000,  // Your dimensions may differ - toy around with them!
	            height : 600,
	            resizable : "yes",
	            inline : "yes",  // This parameter only has an effect if you use the inlinepopups plugin!
	            close_previous : "no",
	            popup_css : false // Disable TinyMCE's default popup CSS,
	        }, {
	            window : win,
	            input : field_name
	        });
	    },
	    setup: function (ed) {
	        ed.on('change', function(args) {
	            if (typeof rteChange !== 'undefined' && $.isFunction(rteChange)) {
	                rteChange(args.target);
	            }
	        });
	    }
	});
});
</script>
{% endif %}
