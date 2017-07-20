{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">
.date-comment{
    position:absolute;
    right:5px;
    display: inline;
    top: 10px;
}
.customer-noread{
    background-color: rgba(95,184, 241, 0.8) !important;
}
.customer-read{
    background-color: rgba(95,184, 241, 0.8) !important;
}
</style>
{% endblock %}
{% block header %}{{ LANG.t('forum_header',"Diễn đàn Nội Bộ") }} {% endblock %}
{% block body %}
<section id="group-demo" class="panel">
    <header class="panel-heading">
        <h3 class="panel-title">{% lang forum_topics_title = "Tiêu đề: " %}
                <b>{{ topic.getTitle }}</b></h3>
    </header>
    <article class="panel-body">
        {{topic.getContent|raw}}
        <div class="panel-group" id="accordion" data-iconchange="true" data-click="clickchange" data-iconclass="chevron-up chevron-down">
            {% for row in comment %}
            <div class="panel panel-info" id="comment{{row.getId}}">
                <div class="panel-heading {% if  row.getRead == 0 %}customer-noread{% endif %}" style="position: relative;">
                    <h4 class="panel-title">
                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse{{row.getId}}" data-when="after" {% if  row.getRead == 0 %}  class="open" {% endif %} data-id={{row.getId}}>
                            {{user[row.getUserId].getFirstName}} {{user[row.getUserId].getLastName}}
                            <span class="glyphicon glyphicon-chevron-down"></span>
                        </a>
                        <i class="fa fa-trash" style="padding-left: 20px" data-id='{{row.getId}}' aria-hidden="true"></i>
                        <span class="date-comment">{{row.getCreateAt|date('h')}} giờ
                        ngày: {{row.getCreateAt|date('d/m/Y')}}</span>                        
                    </h4>
                    
                </div>
                <div id="collapse{{row.getId}}" class="panel-collapse collapse">
                    <div class="panel-body">
                       {{row.getContent|raw}} 
                    </div>
                </div>
            </div>
            {% endfor %}
        </div>
        <div class="col-md-12">{% include "partials/paging.tpl" %}</div>
    </article>

</section>

{% endblock %}
{% block custom_js %}
<script type="text/javascript">
$(".fa-trash").on('click', function(){
	var commentId = $(this).attr('data-id');
	var url = '{{ MODULE_URL }}deleteComment';
	$.ajax({
            url: url,
            type: 'GET',
            data: {id:commentId},
            dataType:'text',
            success:function(data){
                if(data !='DEL_FAIL'){
                	$("#comment" +commentId).remove();
                }
            }
        });
});
$("a.open").bind('click', function () {
        var commentId = $(this).attr('data-id');
        var url = '{{ MODULE_URL }}readComment';
        var headerp = $(this).parents('div[class^="panel-heading"]');
        $.ajax({
            url: url,
            type: 'GET',
            data: {id:commentId},
            dataType:'text',
            success:function(data){
                if(data =='READ'){
                    $(headerp).removeClass('customer-noread');
                }
            }
        });
    });
</script>
{% endblock custom_js %}