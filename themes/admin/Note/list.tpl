{% for list in lists %}
<li class="list-group-item">
    <a href="{{ MODULE_URL }}index/{{ list.getId }}">{{ list.getName }}</a>
    <div class="btn-group btn-group-xs pull-right">
        <button class="btn btn-info"><i class="fa fa-edit"></i></button>
        <button class="btn btn-danger"><i class="fa fa-close"></i></button>
    </div>
</li>
{% endfor %}
