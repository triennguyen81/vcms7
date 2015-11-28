<?php
if (! defined ( 'FCRUD_PATH' ))
    exit ();

$labels = array ();
$search_fields = array();

if (!empty($this->cols)){
    foreach ( $this->cols as $tbl => $flds ) {
        foreach ( $flds as $fld ) {
            $labels [$tbl . '_' . $fld] = $this->field_label($tbl . '.' . $fld);
        }
    }
}else{
    foreach ( $this->fields as $tbl => $flds ) {
        foreach ( $flds as $fld ) {
            $labels [$tbl . '_' . $fld] = $this->field_label($tbl . '.' . $fld);
        }
    }
}
if (!empty($this->search_fields)){
    foreach ( $this->search_fields as $tbl => $flds ) {
        foreach ( $flds as $fld ) {
            $search_fields [$tbl . '_' . $fld] = $this->field_label($tbl . '.' . $fld);
        }
    }
}else{
    foreach ( $this->fields as $tbl => $flds ) {
        foreach ( $flds as $fld ) {
            $search_fields [$tbl . '_' . $fld] = $this->field_label($tbl . '.' . $fld);
        }
    }
}

?>
<h1 id="<?php $this->e($this->id); ?>-header" style="border-bottom: 1px solid #DDD;"><?php $this->e($this->header());?></h1>
<?php if (!in_array('add', $this->disable_actions) || !in_array('search', $this->disable_actions)){ ?>
<div class="toolbar">
    <form id="fcrud-search<?php $this->e($this->id); ?>" onsubmit="return false;">
        <div class="clear">
        <div style="float: left; width:30%;">
            <?php if (!in_array('add', $this->disable_actions)){ ?>
            <button type="button" onclick="add<?php $this->e($this->id); ?>();"><?php $this->e($this->apply_lang('Add new'),true); ?></button>
            <?php }else{ ?>&nbsp; <?php }?>
        </div>
        <div style="float: left; text-align: right; width:70%;">
        <?php if (!in_array('search', $this->disable_actions)){ ?>
<?php 
            $this->e($this->form('text',$this->prefix.'search.keyword',array('id' => 'fcrud_searchKeyword'.$this->id ))); 
            $search_fields = array_merge(array('all_fields' => $this->h($this->apply_lang('All fields'))), $search_fields);
            $this->e($this->form('selectbox',$this->prefix.'search.field',$search_fields));
?>
        <button type="button" onclick="search<?php $this->e($this->id); ?>();"><?php $this->e($this->apply_lang('Search'),true); ?></button>
        <button type="button" onclick="search_reset<?php $this->e($this->id); ?>();"><?php $this->e($this->apply_lang('Reset'),true); ?></button>
        <?php }else{ ?>&nbsp;<?php }?>
        </div>
        </div>
    </form>
</div>
<?php } ?>
<div style="clear: both;"><span></span></div>
<div class="clear">
    <?php $total_row = $this->db->found_rows();?>
    <div style="float:left; padding: 5px 0px; width:50%;">
        <?php $this->e(sprintf($this->h($this->apply_lang('Displaying records %s - %s of %s')),($offset + 1), ((($offset + $this->row_per_page) <= $total_row)?($offset + $this->row_per_page):$total_row),$total_row),true);?>
    </div>
    <div style="float:left; text-align:right; width:50%;"><?php $this->e($this->pagination($this->id,'?'.$this->prefix.'id='.$this->id,$page_index,$this->row_per_page, $total_row,$this->prefix.$this->page));?></div>
</div>
<table class="gridtable">
    <thead>
        <tr>
            <?php if ($this->no_col == true){?>
            <th style="width:30px;">No.</th>
            <?php } ?>
            <?php foreach ($labels as $field => $lbl) {?>
            <th style="<?php $this->e((!empty($this->cols_width[$field])?$this->cols_width[$field]:''));?>"><?php $this->e($lbl,true); ?></th>
            <?php } ?>
            <?php if (!in_array('copy', $this->disable_actions) || !in_array('view', $this->disable_actions) || !in_array('edit', $this->disable_actions) || !in_array('delete', $this->disable_actions)){ ?>
            <th style="width: 30px;">Actions</th>
            <?php } ?>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($rs as $index =>  $v){ ?>
        <?php $token = $this->csrf->token($this->id.sha1($this->key_qs($v))); ?>
        <tr>
            <?php if ($this->no_col == true){?>
            <td style="white-space: nowrap; text-align: center;"><?php $this->e($offset + $index + 1); ?></td>
            <?php } ?>
            <?php foreach ($labels as $field => $lbl) {?>
            <td style="<?php $this->e((!empty($this->cols_align[$field])?$this->cols_align[$field]:''))?>">
                <?php $this->e($this->apply_col_format($field,$v,(isset($v[$field]))?$v[$field]:'')); ?>
            </td>
            <?php } ?>
            <?php if (!in_array('copy', $this->disable_actions) || !in_array('view', $this->disable_actions) || !in_array('edit', $this->disable_actions) || !in_array('delete', $this->disable_actions)){ ?>
            <td style="white-space: nowrap; text-align: center">
                <?php if (!in_array('copy', $this->disable_actions)){ ?>
                <a href="<?php $this->e($this->url('?'.$this->prefix.'id='.$this->id.'&token='.$token.'&'.$this->prefix.$this->act.'=copy&'.$this->key_qs($v))); ?>" onclick="redirect<?php $this->e($this->id); ?>(this); return false;" title="<?php $this->e($this->apply_lang('Copy'),true); ?>"><?php $this->e($this->apply_lang('Copy'),true); ?></a> 
                <?php } ?>
                <?php if (!in_array('view', $this->disable_actions)){ ?>
                <a href="<?php $this->e($this->url('?'.$this->prefix.'id='.$this->id.'&token='.$token.'&'.$this->prefix.$this->act.'=view&'.$this->key_qs($v))); ?>" onclick="redirect<?php $this->e($this->id); ?>(this); return false;" style="color: black;" title="<?php $this->e($this->apply_lang('View'),true); ?>"><?php $this->e($this->apply_lang('View'),true); ?></a> 
                <?php } ?>
                <?php if (!in_array('edit', $this->disable_actions)){ ?>
                <a href="<?php $this->e($this->url('?'.$this->prefix.'id='.$this->id.'&token='.$token.'&'.$this->prefix.$this->act.'=edit&'.$this->key_qs($v))); ?>" onclick="redirect<?php $this->e($this->id); ?>(this); return false;" title="<?php $this->e($this->apply_lang('Edit'),true); ?>"><?php $this->e($this->apply_lang('Edit'),true); ?></a> 
                <?php } ?>
                <?php if (!in_array('delete', $this->disable_actions)){ ?>
                <a href="<?php $this->e($this->url('?'.$this->prefix.'id='.$this->id.'&token='.$token.'&'.$this->prefix.$this->act.'=del&'.$this->key_qs($v))); ?>" onclick="redirect<?php $this->e($this->id); ?>(this); return false;" title="<?php $this->e($this->apply_lang('Delete'),true); ?>" style="color: red;"><?php $this->e($this->apply_lang('Delete'),true); ?></a>
                <?php } ?>
            </td>
            <?php } ?>
        </tr>
        <?php } ?>
    </tbody>
</table>
<div class="clear">
    <div style="float:left; padding: 5px 0px; width:50%;">
        <?php $this->e(sprintf($this->h($this->apply_lang('Displaying records %s - %s of %s')),($offset + 1), ((($offset + $this->row_per_page) <= $total_row)?($offset + $this->row_per_page):$total_row),$total_row),true);?>
    </div>
    <div style="float:left; text-align:right; width:50%;"><?php $this->e($this->pagination($this->id,'?'.$this->prefix.'id='.$this->id,$page_index,$this->row_per_page, $total_row,$this->prefix.$this->page));?></div>
</div>

<script>
$(document).ready(function(){
	$('#fcrud_searchKeyword<?php $this->e($this->id); ?>').keyup(function(e){
	    if(e.keyCode == 13){
	    	search<?php $this->e($this->id); ?>();
	    }
	});
});
function add<?php $this->e($this->id); ?>(){
	$("#<?php $this->e($this->id); ?>").mask("<?php $this->e($this->apply_lang('Loading...'),true); ?>");
	$.get('<?php $this->e($this->url($this->prefix.'id='.$this->id.'&'.$this->prefix.$this->act.'=add')); ?>',function(data){
		var json = data_to_json<?php $this->e($this->id); ?>(data);
	    $('#<?php $this->e($this->id); ?>').html(json.content);
	    $("#<?php $this->e($this->id); ?>").unmask();
	});
}

function redirect<?php $this->e($this->id); ?>(obj){
	$("#<?php $this->e($this->id); ?>").mask("<?php $this->e($this->apply_lang('Loading...'),true); ?>");
	$.get($(obj).attr('href'),function(data){
		var json = data_to_json<?php $this->e($this->id); ?>(data);
		if (json.content != undefined){
			   $('#<?php $this->e($this->id); ?>').html(json.content);
		}
	    if (json.message != undefined){
	    	$('.fcrud-error-message').remove();
	    	$('#<?php $this->e($this->id); ?>-header').after('<div style="margin-bottom:5px; color:red;" class="fcrud-error-message">'+json.message+'</div>');
	    }
	    $("#<?php $this->e($this->id); ?>").unmask();
	});
}

function search<?php $this->e($this->id); ?>(){
	$("#<?php $this->e($this->id); ?>").mask("<?php $this->e($this->apply_lang('Loading...'),true); ?>");
	$.get('<?php $this->e($this->url($this->prefix.'id='.$this->id.'&'.$this->prefix.$this->act.'=index')); ?>', $('#fcrud-search<?php $this->e($this->id); ?>').serialize(), function(data){
		var json = data_to_json<?php $this->e($this->id); ?>(data);
		$('#<?php $this->e($this->id); ?>').html(json.content);
		$("#<?php $this->e($this->id); ?>").unmask();
	});
}

function search_reset<?php $this->e($this->id); ?>(){
	$("#<?php $this->e($this->id); ?>").mask("<?php $this->e($this->apply_lang('Loading...'),true); ?>");
	$.get('<?php $this->e($this->url($this->prefix.'id='.$this->id.'&'.$this->prefix.$this->act.'=index',false)); ?>',function(data){
		var json = data_to_json<?php $this->e($this->id); ?>(data);
	    $('#<?php $this->e($this->id); ?>').html(json.content);
	    $("#<?php $this->e($this->id); ?>").unmask();
	});	
}

function data_to_json<?php $this->e($this->id); ?>(data){
	var begin_str = '[[FCRUD-OBJECT-BEGIN]]';
	var end_str = '[[FCRUD-OBJECT-END]]';
	var begin = data.indexOf(begin_str) + begin_str.length;
	var end = data.lastIndexOf(end_str);
	var json = $.parseJSON(data.substring(begin, end));
	
	return json;
}

function pagination<?php $this->e($this->id); ?>(obj){
	$("#<?php $this->e($this->id); ?>").mask("<?php $this->e($this->apply_lang('Loading...'),true); ?>");
	$.get($(obj).attr('href'),function(data){
		var json = data_to_json<?php $this->e($this->id); ?>(data);
	    $('#<?php $this->e($this->id); ?>').html(json.content);
	    $("#<?php $this->e($this->id); ?>").unmask();
	});
}
</script>
