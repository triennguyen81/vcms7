
{%  if item is defined %}
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.2/jquery.min.js"></script>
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
<h4><a href="#" id="addScnt" onclick="add()">Add Item</a></h4><div id="p_scents">

{% for row in item %}
<p><input type="text" id="p_scnt" class="form-control" size="20" name="fieldlist_item[]" value="{{ row.getTitle }}" placeholder="Input Value" />{% if item | length > 1 %}<a href="#" id="remScnt">Remove</a>{% endif %}</p>
{% endfor %}
</div>
{% else %}
{% include 'Attribute/js.tpl' %}
{% endif %}
