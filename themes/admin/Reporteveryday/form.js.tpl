<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric-min.js"></script>
<script type="text/javascript">
jQuery(function ($) {

    $('#frm').submit(function(){
        $('.vsnumber').each(function(){
            $(this).val($(this).autoNumeric('get'));
        });
    });
    $(document).ready(function() {
        $('.vsnumber').autoNumeric('init');
        $("#stores_id").change(function(){
            var store = $("#stores_id").val();
            var datetime = $("#date").val();
            if(store=='') return false;
            var url = '{{ MODULE_URL }}getQuanlityRequire';
            $.ajax({
                url: url,
                type: 'GET',
                data: {id:store, date:datetime},
                dataType:'text',
                success:function(data){
                    jsonData = JSON.parse(data);
                    for (var i = 0; i < jsonData.length; i++) {
                        var id = jsonData[i].product_id;
                        var quanity = jsonData[i].quanity;
                        $("input[name=quantity_require" + id + "]").val(quanity);
                    }
                }
            });
        })

        $("#date").change(function(){
            $("#stores_id").trigger("change");
        })
        // check submit form
        $("#frm").submit(function(){
            var store = $("#stores_id").val();
            var datetime = $("#date").val();
            var flag = false;
            var msg ="";
            if(store == null || store =="" || !$.isNumeric(store) ){
                msg ="Chọn cửa hàng trước khi Submit\n";
                flag = true;
            }       
            if(datetime == null || datetime ==""){
                msg += "Nhập ngày trước khi Submit\n";
                flag = true;
            }

            if(flag){
                alert(msg);
                return false;
            }
            return true;
        });

    });
});
</script>