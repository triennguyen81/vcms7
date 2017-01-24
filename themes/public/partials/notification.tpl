{% if ERRORS or MESSAGE %}

{% if ERRORS %}
		<div class="modal fade" id="myModalErr" role="dialog">
		    <div class="modal-dialog">		    
		      	<!-- Modal content-->
		      	<div class="modal-content">
		        	<div class="modal-header">
		          		<button type="button" class="close" data-dismiss="modal">&times;</button>
		          		<h4 class="modal-title">Thông báo</h4>
		        	</div>
		        	<div class="modal-body">
		        	{% for error in ERRORS %}
		          		<div class="alert alert-danger">
			  				<p>{{ error | raw }}</p>
						</div>
					{% endfor %}
		        	</div>	        
		      	</div>	      
		    </div>
	  </div>
			
	
	<script type="text/javascript">
		
	        $("#myModalErr").modal();
		
	</script>
{% endif %}

{% if MESSAGE %}

	<div class="modal fade" id="myModalSuc" role="dialog">
		    <div class="modal-dialog">		    
		      	<!-- Modal content-->
		      	<div class="modal-content">
		        	<div class="modal-header">
		          		<button type="button" class="close" data-dismiss="modal">&times;</button>
		          		<h4 class="modal-title">Thông báo</h4>
		        	</div>
		        	<div class="modal-body">
			        	<div class="alert alert-success">
							<p>{{ MESSAGE | raw }}</p>
						</div>
		        	</div>	        
		      	</div>	      
		    </div>
	  </div>
			
	
	<script type="text/javascript">
		
	        $("#myModalSuc").modal();
		
	</script>
{% endif %}


{% endif %}