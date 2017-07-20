<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric-min.js"></script>
<script id="templateAddProduct" type="text/x-handlebars-template">
    <tr class="class_{ID}" data-id="{ID}">
        <td>{TITLE}<div style="display: none"><input type="hidden" name="product_id[]"  value="{ID}"></div></td>
        <td><input type="text" style="text-align: right;" data-v-min="0" data-v-max="1000000000000" class="vsnumber form-control valid" aria-invalid="false" name="quantity[]" value="1" data-id="{ID}"></td>
        <td>{DVT}</td>
        <td><i data-id="{ID}" class="text-red fa-2x fa fa-close remove_product" style="cursor: pointer"></i></td> 
    </tr>
</script>

<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        
        $("#product").on('change', function(){
			var id = this.value;
            k = $("tbody").find("tr.class_"+ id).length;;
            if(id=="" || id == null || !$.isNumeric(id)){
                return false;
            }
            if(k > 0){
                var val = $("#quantity_" + id).val();
                $("#quantity_" + id).val(++val);
                var price = $("#price_" + id).val();
                var total_price = price * val;
                $("#total_" + id).html(total_price + ".00");
                return false;
            }
            blockPage();
			var url = '{{ MODULE_URL }}add_product';
			$.get(url,{ id: id })
		    .done(function(data) {
                json = JSON.parse(data);
                var str = $('#templateAddProduct').html();
                str = str.replace(/{ID}/g,json.id);
                str = str.replace(/{TITLE}/g,json.title);
                str = str.replace(/{DVT}/g,json.dvt);	
                $('#table_add_product tbody').append(str);
                $('#table_add_product tbody').find('.vsnumber').autoNumeric('init');
		    })
		    .fail(function( jqXHR, textStatus ) {
		        notie.alert(3, "Request failed: " + textStatus,3 );
		    });
			unBlockPage();
		});
        
        //This is function remove item product from list order
        $("body").on('click', '.remove_product', function(){
            id = $(this).attr('data-id');
            $('tr.class_'+id).remove();
        });

        $("#frm").submit(function(){
            var store = $("#stores_id").val();
            var flag = false;
            var msg ="";
            if(store == null || store =="" || !$.isNumeric(store) ){
                msg ="Chọn cửa hàng trước khi submit\n";
                flag = true;
            }

            var rowCount = $('#table_add_product tbody tr').length;

            if(!rowCount){
                msg +="Chưa có sản phẩm nào được chọn\n";
                flag = true;
            }

            if(flag){
                alert(msg);
                return false;
            }
            
            $('.vsnumber').each(function(){
                    $(this).val($(this).autoNumeric('get'));
            });
            return true;
        });

        $('.detail_fridge').on('click',function(){
            fridgeid = $(this).attr("data-id");
            var url = '{{ MODULE_URL }}detail';
            $.ajax({
                url: url,
                type: 'GET',
                data: {id:fridgeid},
                dataType:'html',
                success:function(data){
                    $('.modal-body').html(data);
                    $('#myModal').modal('show');
                }
            });
        })
    });
});
</script>