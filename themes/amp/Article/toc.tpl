{% if article.getToc.getHeadings is not empty %}
<div class="article-toc">
    <h6><span>Nội dung chính</span></h6>
    <ol class="lv1">
    {% set previousLevel = article.getToc.getFirstHeading.getLevel %} {# khởi tạo level để so sánh #}
    {% set openOl = 0 %} {# biến để track có bao nhiêu ul được mở #}
    {% set openLi = 0 %} {# biến để track có bao nhiêu li được mở #}
    {% for item in article.getToc.getHeadings %}
        {# menu hiện tại ngang cấp với menu trước, đóng li #}
        {% if item.getLevel == previousLevel and openLi > 0 %}</li>
            {% set openLi = openLi - 1 %}
        {% endif %}
        {# menu hiện tại không ngang cấp, không phải menu con => nhảy cấp #}
        {% if (item.getLevel < previousLevel) %}
            {% set jumpLevel = previousLevel - item.getLevel %} {# tính toán số cấp nhảy #}
            {% for i in 1 .. jumpLevel %}
        </li></ol></li>
                {% set openOl = openOl - 1 %}
                {% set openLi = openLi - 2 %}
            {% endfor %}
        {% endif %}
        {# menu hiện tại là menu con của menu trước, mở thêm ul #}
        {% if item.getLevel == previousLevel + 1 %}
        {% set openOl = openOl + 1 %}
        <ol class="lv{{ item.getLevel - 1 }}">
        {% endif %}
        <li>
            <a href="{{ BASE_URL }}{{ article.getItemSlug }}#{{ item['slug'] }}" title="Xem: {{ item['text'] }}">
                {{ item['text'] }}
            </a>
        {% set openLi = openLi + 1 %}
        {% set previousLevel = item.getLevel %}
    {% endfor %}
    {% if openOl > 0 %}
        {% for j in 1 .. openOl %}
    </li></ol>
        {% set openLi = openLi - 1 %}
        {% endfor %}
    {% endif %}
    {% if openLi %}{% for k in 1 .. openLi %}</li>{% endfor %}{% endif %}
    </ol>
</div>
{% endif %}
