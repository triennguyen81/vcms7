<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.2/jquery.min.js"></script>
<script type="text/javascript">
    $(document).ready(function(){
        $(".changetype").change(function(){
                var id= $(this).val();
                var arr = [ 1,2,3,4 ];
                var html='<h4><a href="#" id="addScnt" onclick="add()">Add Item</a></h4><div id="p_scents"><p><input type="text" id="p_scnt" class="form-control" size="20" name="fieldlist_item[]" value=""  placeholder="Input Value" /></p></div>';
                var html1= '<div class="form-group" id="no-value"><input autocomplete="off" class=" form-control" name="field"  type="text" placeholder="Default value" value="" placeholder="Type something" /></div>';
                if(id in arr){
                    document.getElementById("item-attribute").innerHTML= html1;
                }
                else{
                    document.getElementById("item-attribute").innerHTML = html;
                }
               
        });
    });
</script>
<script type="text/javascript">
function add(){
    var scntDiv = $('#p_scents');
        var i = $('#p_scents p').size() + 1;

                $('<p><input type="text" id="p_scnt" class="form-control" size="20" name="fieldlist_item[]" value="" placeholder="Input Value" /><a href="#" id="remScnt">Remove</a></p>').appendTo(scntDiv);
                i++;
                return false;
}

$(document).on('click', '#remScnt', function() {
    var scntDiv = $('#p_scents');
    var i = $('#p_scents p').size() + 1;
    if( i > 2 ) {   
        $(this).parents('p').remove();
        i--;
    }
    return false;
});

</script>
<div id='item-attribute'>
    <div class="form-group" id="no-value"><input autocomplete="off" class=" form-control" name="field"  type="text" placeholder="Default value" value="{{ attribute.getValueDefault }}" /></div>
</div>






