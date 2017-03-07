{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">
	.item-mid {
    font-size: 15px;
    font-family: Roboto-Light;
    display: inline-block; 
    padding: 5px 20px 10px; 
    color: #333;
    border-bottom: 1px solid #eee;
}
.item {
    color: #333;
    padding: 10px 5px;
    border: 1px solid #eee;
    font-size: 15px;
    font-family: Roboto-Light;
    display: inline-block;
    margin-bottom: 20px;
    position: relative;
    padding-bottom: 20px;
    background: #fafafa;
}
.name {
    font-size: 15px;
    font-family: Roboto-Bold;
    font-weight: bold;
    margin-left: 30px;
}
.information {
    display: inline-flex;
    margin-bottom: 5px;
    margin-top: 10px;
}
.time{
	margin-left: 25px;
}
.intro {
    width: 95%;
    float: left;
}
.list-comment{
	font-size: 16px;
    font-family: Roboto-Bold;
    font-weight: bold;
    margin-left: 0px;
}
.active-comment{
	color: green;
	font-weight: bold;
}
.inactive-comment{
	color: red;
	font-weight: bold;
}
</style>
{% endblock %}
{% block header %}{{ LANG.t('forum_header',"Diễn đàn Nội Bộ") }} {% endblock %}
{% block body %}
<div class="col-md-12">
    <!-- Default box -->
    <div class="box">
        <div class="box-header with-border">  
            <h3 class="box-title">
                {% lang forum_topics_title = "Tiêu đề: " %}
                <b>{{ topic.getTitle }}</b>
            </h3>
        </div><!-- .box-header -->
        <div class="box-body">
            <div class="item">{{topic.getContent|raw}}</div>
            <div class="col-md-12"><span class="list-comment">{% lang forum_comment_list ="Danh Sách Bình Luận:" %}</span></div>
            {% for row in comment %}
	            <div class="intro" id="comment{{row.getId}}">
	            	<div class="information">
		            	<span class="name">{{user[row.getUserId].getFirstName}} {{user[row.getUserId].getLastName}}</span>
						<div class="time">
							<span class="hour">{{row.getCreateAt|date('h')}} giờ</span>
							<span class="date">{{row.getCreateAt|date('d/m/Y')}}</span>
							<i class="fa fa-trash" data-id='{{row.getId}}' aria-hidden="true"></i>	<!-- <i class="fa fa-check active-comment" data-id='{{row.getId}}' aria-hidden="true"></i> -->
						</div>
					</div>
	            	<div class="item-mid">{{row.getContent}}</div>
	            </div>
            {% endfor %}
            <div class="col-md-12">{% include "partials/paging.tpl" %}</div>
        </div><!-- /.box-body -->
    </div><!-- /.box -->

</div>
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
</script>
{% endblock custom_js %}