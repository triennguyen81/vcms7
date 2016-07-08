{% set pagingURL = BASE_URL~REQUEST.get('vs') %}
{% if paging %}

{% set currentpage = REQUEST.get('page') %}

<div class="paging">
    {% if currentpage !='' %}
                    <ul class="pagination" style="margin: 2px 0px;">
                    
                    {% for key,page in paging %}
                        <li class="paginate_button {% if currentpage==page %} active{% endif %}"><a href="{{ pagingURL }}?page={{ page }}">{{ page }}</a></li>
                    {% endfor %}
                    
                    </ul>
     {% else %}
        <ul class="pagination" style="margin: 2px 0px;">
                    
                    
                    {% for key,page in paging %}

                        {% if page==1 %}
                        <li class="paginate_button active"><a href="{{ pagingURL }}?page={{ page }}">{{ page }}</a></li>
                        {% else %}
                        <li class="paginate_button "><a href="{{ pagingURL }}?page={{ page }}">{{ page }}</a></li>
                        {% endif %}
                    {% endfor %}
        </ul>
     {% endif %}               
</div>
{% endif %}


