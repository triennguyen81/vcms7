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
                        <input type="text" name="add_map"></input>                       
                        <textarea rows="3" class="form-control vcms-rte" id="info_cp" 
                        name="contact_info" placeholder="">{{ content | raw }}</textarea>
                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary">{% lang contact_save = 'Lưu' %}</button>
                            <button  type="button" name="cancel" class="btn btn-default" onclick="location.href='{{ MODULE_URL }}'">{% lang contact_cancel = 'Bỏ qua' %}</button>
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