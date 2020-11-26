<div id="frm-project" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
    		<div class="modal-header">
            	<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	            <h4 class="modal-title">
	                {% lang booking_view_title = 'Thông tin liên hệ' %}
	            </h4>
            </div>
            <div class="box-body">
                <div class="col-md-12">
                 	<p> {% lang global_name = 'Tên' %}: {{ detail.getName}} </p>
                 	<p> {% lang global_phone = 'Số điện thoại' %}: {{ detail.getPhone}} </p>
                 	<p> {% lang global_email = 'Email' %}: {{ detail.getEmail}} </p>
                 	<p> {% lang global_title = 'Tiêu đề' %}: </p>
                     <p>{{ detail.getTitle}}</p>
                    <p> {% lang question_answer_content = 'Nội dung trả lời: ' %}</p>
                    <p> {{ detail.getContent|raw}} </p>
                    
                </div>
                
             </div>
        </div>
    </div>
</div>

