<div style="clear:both"></div>
{% set pagingURL = BASE_URL~REQUEST.get('vs') %}
{% if paging %}

{% set currentpage = REQUEST.get('page') %}
<div class="paging">
                        <ul>
                            <li><a href="{{ pagingURL }}?page={% if currentpage>=2 %}{{ currentpage-1 }}{% else %}1{% endif %}"><i class="fa fa-long-arrow-left"></i></a></li>
							{% for key,page in paging %}
                            <li><a href="{{ pagingURL }}?page={{ page }}">{{ page }}</a></li>
							{% endfor %}
                            <li><a href="{{ pagingURL }}?page={% if currentpage < count %}{{ currentpage + 1 }}{% else %}{{ count }}{% endif %}"><i class="fa fa-long-arrow-right"></i></a></li>
                        </ul>
</div>
{% endif %}

