<?php if (!defined('FCRUD_PATH')) exit; ?>
<h1 id="<?php $this->e($this->id); ?>-header" style="border-bottom: 1px solid #DDD;"><?php $this->e($this->header());?>  <small style="font-size:medium; color: #BBB;"> <?php if ($this->action == 'del'){ ?>Delete<?php }else{?>View<?php }?></small></h1>
<div>
    <form id="<?php $this->e($this->id); ?>-form">
        <table class="gridtable">
            <?php foreach ($this->columns[$this->table] as $field){?>
            <?php if ($field['Key'] == 'PRI'){?>
                <?php
                    if ($this->action == 'del'){ 
                        $this->e($this->render_form_fields($field));
                    } 
                ?>
            <?php }else{ ?>
            <tr>
                <th valign="top" style="width: 200px; text-align: left;"><?php $this->e($this->field_label($field['Field']),true);?></th>
                <td><?php $this->e($this->form('value','fcrud.'.$this->table.'.'.$field['Field']),(!isset($this->tinymce_fields[$field['Field']]))?true:false); ?></td>
            </tr>
            <?php }?>
            <?php }?>
        </table>
    </form>
    <div style="padding-top: 15px;">
        <?php if ($this->action == 'del'){ ?>
        <button type="button" onclick="del<?php $this->e($this->id); ?>();"><?php $this->e($this->apply_lang('Delete'),true); ?></button>
        <input type="button" value="<?php $this->e($this->apply_lang('Cancel'),true); ?>" onclick="show_list<?php $this->e($this->id); ?>();"> 
        <?php }else{ ?> 
        <input type="button" value="<?php $this->e($this->apply_lang('Back'),true); ?>" onclick="show_list<?php $this->e($this->id); ?>();">
        <?php } ?> 
    </div>
</div>
<script>
<?php if ($this->action == 'del'){ ?>
function del<?php $this->e($this->id); ?>(){
	$("#<?php $this->e($this->id); ?>").mask("<?php $this->e($this->apply_lang('Loading...'),true); ?>");
	$.post('<?php $this->e($this->url()); ?>',$('#<?php $this->e($this->id); ?>-form').serialize(),function(data){
		var json = data_to_json<?php $this->e($this->id); ?>(data);
	    if (json.error == 0){
	    	$("#<?php $this->e($this->id); ?>").unmask();
	    	show_list<?php $this->e($this->id); ?>(json.message);
	    }else{
	    	$('#<?php $this->e($this->id); ?>').html(json.content);
	    	$("#<?php $this->e($this->id); ?>").unmask();
	    	if (json.message != undefined){
	    		  $('#<?php $this->e($this->id); ?>-header').after('<div style="margin-bottom:5px; color:red;">'+json.message+'</div>');
	    	}
	    }
	});
}
<?php } ?>
function show_list<?php $this->e($this->id); ?>(message){
	message = (message != undefined)?message:null;
	$("#<?php $this->e($this->id); ?>").mask("<?php $this->e($this->apply_lang('Loading...'),true); ?>");
	$.get('<?php $this->e($this->url($this->prefix.$this->act.'=index&'.$this->key_qs_empty())); ?>',function(data){
		var json = data_to_json<?php $this->e($this->id); ?>(data);
	    $('#<?php $this->e($this->id); ?>').html(json.content);
	    $("#<?php $this->e($this->id); ?>").unmask();
	    if (message != null){
	    	$('#<?php $this->e($this->id); ?>-header').after('<div style="margin-bottom:5px; color:green;">'+message+'</div>');
	    }
	});
}
</script>