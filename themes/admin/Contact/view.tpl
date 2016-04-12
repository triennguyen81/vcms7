<div id="frm-project" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
    		<div class="modal-header">
            	<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>            	
	            <h4 class="modal-title">
	                {% lang fcontact_view_title = 'Thông tin liên hệ' %}
	            </h4>
            </div>
             <div class="box-body">
             	<h3> {% lang fcontact_view_name = 'Tên: ' %}{{ data.getName}} </h3>
             	<p> {% lang fcontact_view_phone = 'Số điện thoại: ' %}{{ data.getPhone}} </p>
             	<p> {% lang fcontact_view_address = 'Địa chỉ: ' %}{{ data.getAddress}} </p>
             	<p> {% lang fcontact_view_Email = 'Email: ' %}{{ data.getEmail}} </p>
             	<p> {% lang fcontact_view_tit = 'Tiêu đề: ' %}{{ data.getTitle}} </p>
             	<p> {% lang fcontact_view_content = 'Nội dung: ' %}{{ data.getContent}} </p>
             </div>
        </div>
    </div>
</div>