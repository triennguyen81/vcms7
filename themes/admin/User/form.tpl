{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('user_index_header',"User") }} {% endblock %}
{% block body %}

<div class="col-md-12">
    <form method="post" action="{{ MODULE_URL }}save/{{ data.getId ? data.getId }}">
     	<div class="box">
	        <div class="box-body">
	            <div class="col-md-6">
	                <div class="form-group">
	                    <label>{% lang global_name = "Tên" %} <small class="label bg-red">{% lang global_required = "Bắt buộc" %}</small></label>
	                    <input tabindex=1 class="form-control" type="text" name="users_name" value="{{ data.getName }}" />
	                </div>
	                
	                <div class="form-group">
	                    <label>{% lang users_email = "Email" %} <small class="label bg-red">{% lang global_required = "Bắt buộc" %}</small></label>
	                    <input tabindex=3 class="form-control" type="email" name="users_email" value="{{ data.getEmail }}" />
	                </div> 

	                <div class="form-group">
	                    <label>{% lang users_gender = "Giới tính" %} <small class="label bg-red">{% lang global_required = "Bắt buộc" %}</small></label>
	                     <div class="btn-group" data-toggle="buttons">
			                <label class="btn btn-default">
			                    <input type="radio" name="gender" value="Nam" /> Male
			                </label>
			                <label class="btn btn-default">
			                    <input type="radio" name="gender" value="Nữ" /> Female
			                </label>
			                <label class="btn btn-default">
			                    <input type="radio" name="gender" value="Khác" /> Other
			                </label>
			            </div>
	                </div>
	                          
	            </div>
	        </div><!-- .box-body -->
	    </div>
    </form>
</div>


{% endblock %}
