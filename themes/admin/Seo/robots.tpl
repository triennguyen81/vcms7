<div id="frm-project" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
    		<div class="modal-header">
            	<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	            <h4 class="modal-title">
	                {% lang seo_manage_robots_title = 'Quản lý file robots' %}
	            </h4>
            </div>
            <div class="box-body">
                <div class="col-md-12">
                    <h3>{% lang seo_robots_title = 'Nội dung file robots' %}</h3>
                    <form method="post" name="manage_robots" action="{{ MODULE_URL }}ManageRobots">
                        <textarea rows="10" class="form-control vcms-rte" id="robots_content" name="robots_content" placeholder="">{{ data }}</textarea>
                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary">{% lang globle_save = 'Lưu' %}</button>
                            <button type="button" name="cancel" class="btn btn-default" onclick="location.href='{{ MODULE_URL }}'">{% lang globle_cancel = 'Bỏ qua' %}</button>
                        </div>
                    </form>
                </div>
             </div>
        </div>
    </div>
</div>
<style type="text/css">
    #robots_content{
        height: 350px !important;
    }
</style>
