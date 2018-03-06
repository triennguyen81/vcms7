{% if CANONICAL == "https://www.bancadoithuong.com/gioi-thieu" %}
<link href="https://www.bancadoithuong.com" rel="canonical">
{% else %}
<link href="{{ CANONICAL }}" rel="canonical">
{% endif %}
{# for prev & next #}
{% if paging is not empty %}
    {% set pagingURL = BASE_URL~REQUEST.get('vs') %}
    {% set currentPage = REQUEST.get('page') is not empty?REQUEST.get('page'):1 %}
    {% if currentPage > 2 %}<link rel="prev" href="{{ pagingURL }}?page={{ currentPage-1 }}" />{% endif %}
    {# First page doesn't have `page` parameter #}
    {% if currentPage == 2 %}<link rel="prev" href="{{ pagingURL }}" />{% endif %}
    {% if currentPage < paging|last %}<link rel="next" href="{{ pagingURL }}?page={{ currentPage+1 }}" />{% endif %}
{% endif %}
