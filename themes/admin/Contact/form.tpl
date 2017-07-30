<div id="frm-contact" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
    		<div class="modal-header">
            	<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	            <h4 class="modal-title">
	                {% lang contact_cp_info = 'Thông tin công ty' %}
	            </h4>
            </div>
            <div class="box-body">
                <div class="col-md-12">
                    <form method="post" name="info" action="{{ MODULE_URL }}save/">
                        <div class="form-group">
                            <label for="add_map">{% lang contact_gmap_company_title = 'Tên công ty' %}</label>
                            <input class="form-control" type="text" name="add_name" value="{{ companyName }}"></input>
                        </div>
                        <div class="form-group">
                            <label for="add_map">{% lang contact_gmap_address_label = 'Địa chỉ Google Map' %}</label>
                            <input class="form-control" type="text" name="add_map" value="{{ gmapAddress }}"></input>
                            <p class="help-block">{% lang contact_address_help = 'Định dạng: A75/6F/14 đường Bạch Đằng, phường 2, quận Tân Bình, thành phố Hồ Chí Minh' %}</p>
                        </div>
                        <div class="form-group">
                            <label for="add_map">{% lang contact_gmap_info_label = 'Thông tin công ty' %}</label>
                            <textarea rows="3" class="form-control vcms-rte" id="info_cp"
                            name="contact_info" placeholder="">{{ contactContent | raw }}</textarea>
                        </div>
                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang contact_save = 'Lưu' %}</button>
                            <button  type="button" name="cancel" class="btn btn-default" onclick="location.href='{{ MODULE_URL }}'"><i class="fa fa-reply"></i> {% lang global_cancel = 'Bỏ qua' %}</button>
                        </div>
                    </form>
                </div>
             </div>
        </div>
    </div>
</div>
<style type="text/css">
#info_cp_ifr{
    height: 300px !important;
}
</style>
