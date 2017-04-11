<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric-min.js"></script>
<script id="templateAddProduct" type="text/x-handlebars-template">
<tr class="class_{ID}" data-id="{ID}">
    <td>{TITLE}<div style="display: none"><input type="hidden" name="product_id[]"  value="{ID}"></div></td>
    {% if REQUEST.vs(1) != 'inventory' and REQUEST.vs(1) != 'inventorywater' %}
    <td><input type="text" class="form-control vsnumber" name="price[]" readonly="" value="{PRICE}" data-id="{ID}"></td>
    {% endif %}
    <td><input type="text" class="form-control vsnumber valid" data-v-min="0" data-v-max="1000000000000" size="6" name="quantity[]" value="{QUANTITY}" data-id="{ID}"></td>
    <td>{DVT}</td>
    {% if REQUEST.vs(1) != 'inventory' and REQUEST.vs(1) != 'inventorywater' %}
    <td id="total_{ID}" class="form-control vsnumber">{TOTAL}</td>
    {% endif %}
    <td><i data-id="{ID}" class="text-red fa-2x fa fa-close remove_product" style="cursor: pointer"></i></td> 
</tr>
</script>

<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
       
        $('#frm').submit(function(){
            $('.vsnumber').each(function(){
                $(this).val($(this).autoNumeric('get'));
            });
        });
        
        $("#product").on('change', function(){
			var id = this.value;
            k = $("tbody").find("tr.class_"+ id).length;;
            if(id=="" || id == null || !$.isNumeric(id)){
                return false;
            }
            if(k > 0){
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
                str = str.replace(/{PRICE}/g,json.price);
                str = str.replace(/{DVT}/g,json.dvt);
                str = str.replace(/{QUANTITY}/g,1);
                str = str.replace(/{TOTAL}/g,json.price);	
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

        $("body").on('change', '.vsnumber', function(){
            data_id = $(this).attr('data-id');
            var quantity = $(this).autoNumeric('get');
            
            var price = $("input[name='price[]'][data-id='" + data_id + "']").autoNumeric('get');
            var total_price = quantity * price;
            $("#total_" + data_id).html(total_price);
            $("#total_" + data_id).autoNumeric('set', total_price);
        })
        $("#frm").submit(function(){
            var store = $("#stores_id").val();
            var flag = false;
            var msg ="";
            if(store == null || store =="" || !$.isNumeric(store) ){
                msg ="Chưa có cửa hàng nào được chọn\n";
                flag = true;
            }

            var rowCount = $('#table_add_product tbody tr').length;

            if(!rowCount){
                msg +="Chưa có nguyên liệu nào được chọn\n";
                flag = true;
            }

            if(flag){
                alert(msg);
                return false;
            }
            return true;
        });

        $('.detail_purchase').on('click',function(){$("#saveChange").hide();
            var purchaseid = $(this).attr("data-id");
            var purchaseType = $("#purchases_type").val();
            var url = '{{ MODULE_URL }}order_detail';
            $.ajax({
                url: url,
                type: 'GET',
                data: {id:purchaseid,type:purchaseType},
                dataType:'html',
                success:function(data){
                    $('.modal-body').html(data);
                    $('#myModal').modal('show');
                }
            });
        })

        $('.edit_purchases').on('click',function(){
            $("#saveChange").show();
            var purchaseid = $(this).attr("data-id");
            var purchaseType = $("#purchases_type").val();
            var option ='editinput';
            var url = '{{ MODULE_URL }}order_detail';
            $.ajax({
                url: url,
                type: 'GET',
                data: {id:purchaseid,type:purchaseType,option:option},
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