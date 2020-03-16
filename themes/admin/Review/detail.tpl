<div id="view-detail" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
    		<div class="modal-header">
            	<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	            <h4 class="modal-title">
	                {% lang contact_view_title = 'Thông tin liên hệ' %}
	            </h4>
            </div>
            <div class="box-body">
                <div class="col-md-12">
                    <div class="row">
                    <div class="col-md-6">
                        <p>{% lang global_name = 'Tên ' %}: {{ item.getFirstName }}<p>
                    </div>
                 	<div class="col-md-6">
                        <p>{% lang global_email = 'Email ' %}: {{ item.getEmail }}<p>
                    </div>
                </div>
                <p>{% lang global_review = 'Đánh giá ' %}: {% for i in 1 .. item.getRate %}
										<i data-index="{{ i }}" class="star fa fa-star"></i>
							{% endfor %} </p>
                    <p> {% lang global_content = 'Nội dung: ' %}: </p>
                    <p>
                        {{ item.getComment }}
                    </p>
                    
                </div>
                
             </div>
        </div>
    </div>
</div>
<style type="text/css">
    #reply_content_ifr{
        height: 185px !important;
    }
</style>
