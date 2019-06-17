<div class="box">
    <div class="box-header">
        <i class="fa fa-bars text-light-blue"></i>
        <h3 class="box-title">{% lang label_list = 'Danh sách' %} {{ module.getName }}</h3>
        {% if ADMIN.isRoot %}<div class="pull-right"><button data-toggle="modal" data-target="#modal-reset" data-objurl="{{ MODULE_URL }}reset" title="{% lang noedit label_btn_reset = 'Thiết lập lại vị trí' %}" class="btn btn-default"><i class="fa fa-retweet"></i></button></div>{% endif %}
    </div>
    <!-- /.box-header -->
    <div class="box-body no-padding">
        <ul class="label-items" id="label-items">
            {% set previousLevel = 1 %} {# khởi tạo level để so sánh #}
            {% set openUl = 0 %} {# biến để track có bao nhiêu ul được mở #}
            {% set openLi = 0 %} {# biến để track có bao nhiêu li được mở #}
            {% for item in labels %}
                {% if not item.isRoot %}
                {# menu hiện tại ngang cấp với menu trước, đóng li #}
                {% if item.getLevel == previousLevel and openLi > 0 %}</li>
                    {% set openLi = openLi-1 %}
                {% endif %}
                {# menu hiện tại không ngang cấp, không phải menu con => nhảy cấp #}
                {% if (item.getLevel < previousLevel) %}
                    {% set jumpLevel = previousLevel-item.getLevel %} {# tính toán số cấp nhảy #}
                    {% for i in 1..jumpLevel %}
                </li></ul></li>
                        {% set openUl=openUl-1 %}
                        {% set openLi=openLi-2 %}
                    {% endfor %}
                {% endif %}
                {# menu hiện tại là menu con của menu trước, mở thêm ul #}
                {% if item.getLevel == previousLevel+1 %}
                {% set openUl = openUl+1 %}
                <ul>
                {% endif %}
                <li class="label-item" id="{{ item.getId }}"><div>
                    <div id="label-content-{{ item.getId }}" data-target="#btn-edit-open-{{ item.getId }}" class="label-content">
                        {% include 'Label/label.html.tpl' %}
                    </div>
                </div>
                {% set openLi = openLi+1 %}
                {% set previousLevel = item.getLevel %}
                {% endif %}
            {% endfor %}

            {% if openUl > 0 %}
                {% for j in 1..openUl %}
                </li></ul>
                {% set openLi=openLi-1 %}
                {% endfor %}
            {% endif %}
            {% if openLi %}{% for k in 1..openLi %}</li>{% endfor %}{% endif %}
        </ul><!-- .lv1 -->
    </div>
<!-- /.box-body -->
</div>
<!-- /.box -->
