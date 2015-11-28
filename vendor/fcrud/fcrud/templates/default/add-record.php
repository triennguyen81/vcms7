<?php if (!defined('FCRUD_PATH')) exit; ?>
<h1 id="<?php $this->e($this->id); ?>-header" style="border-bottom: 1px solid #DDD;"><?php $this->e($this->header());?>  <small style="font-size:medium; color: #BBB;"> <?php if ($this->action == 'copy'){ ?>Copy<?php }else{ ?>Add<?php } ?></small></h1>
<div>
    <form id="<?php $this->e($this->id); ?>-form">
        <table class="gridtable">
            <?php foreach ($this->columns[$this->table] as $field){?>
            <?php if ($field['Key'] == 'PRI'){?>
                
            <?php }else{ ?>
            <tr>
                <th valign="top" style="width: 200px; text-align: left;"><?php $this->e($this->field_label($field['Field'],true));?></th>
                <td><?php $this->e($this->render_form_fields($field)); ?></td>
            </tr>
            <?php }?>
            <?php }?>
        </table>
    </form>
    <div style="padding-top: 15px;">
        <button type="button" onclick="save<?php $this->e($this->id); ?>();"><?php $this->e($this->apply_lang('Save'),true); ?></button> 
        <input type="button" value="<?php $this->e($this->apply_lang('Cancel'),true); ?>" onclick="show_list<?php $this->e($this->id); ?>();"> 
    </div>
</div>
<script>
function save<?php $this->e($this->id); ?>(){
	try{
	   tinymce.triggerSave();
	}catch(e){}
	$("#<?php $this->e($this->id); ?>").mask("<?php $this->e($this->apply_lang('Loading...'),true); ?>");
	$.post('<?php $this->e($this->url()); ?>',$('#<?php $this->e($this->id); ?>-form').serialize(),function(data){
		var json = data_to_json<?php $this->e($this->id); ?>(data);
	    if (json.error == 0){
	    	$("#<?php $this->e($this->id); ?>").unmask();
	    	show_list<?php $this->e($this->id); ?>(json.message);
	    }else{
	    	if (json.content == undefined){
		    	$('.fcrud-error-message').remove();
		    }else{
		    	try{
		 		   tinymce.remove();
		 		}catch(e){}
		    	$('#<?php $this->e($this->id); ?>').html(json.content);
		    }
	    	
	    	$("#<?php $this->e($this->id); ?>").unmask();
	    	if (json.message != undefined){
	    		  $('#<?php $this->e($this->id); ?>-header').after('<div style="margin-bottom:5px; color:red;" class="fcrud-error-message">'+json.message+'</div>');
	    	}
	    }
	});
}
function show_list<?php $this->e($this->id); ?>(message){
	message = (message != undefined)?message:null;
	$("#<?php $this->e($this->id); ?>").mask("<?php $this->e($this->apply_lang('Loading...'),true); ?>");
	$.get('<?php $this->e($this->url($this->prefix.$this->act.'=index&'.$this->key_qs_empty())); ?>',function(data){
		var json = data_to_json<?php $this->e($this->id); ?>(data);
		try{
		   tinymce.remove();
		}catch(e){}
	    $('#<?php $this->e($this->id); ?>').html(json.content);
	    $("#<?php $this->e($this->id); ?>").unmask();
	    if (message != null){
	    	$('#<?php $this->e($this->id); ?>-header').after('<div style="margin-bottom:5px; color:green;">'+message+'</div>');
	    }
	});
}
</script>