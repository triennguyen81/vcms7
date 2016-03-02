$(document).ready(function() {
    var cartDropdown = $("#list-min-cart");
    $.ajax({
        cache: false,
        type: "GET",
        url: baseURL + '/cart',
        dataType: "json",
        contentType: "application/json; charset=utf-8",
        success: function(data) {
            cartDropdown.html('');
            var result = '', total = 0;
            if(typeof data[0] != 'undefined' ) {
                total = data[0].total;
            }
            result += '<header class="title">Giỏ hàng</header>';
            result += '<main>';
            $.each(data, function(index, row) {
                result += '<div class="item">';
                    result += '<a class="delete" href="' + baseURL +  '/cart/remove/' + data[index].rowid + '" data=' + data[index].rowid + '><i class="fa fa-remove"></i></a>';
                    result += '<a class="img" href="' + data[index].url + '">';
                        result += '<img class="img-responsive" src="' + data[index].image + '" alt=""/>';
                    result += '</a>';
                    result += '<div class="info">';
                        result += '<h3 class="title"><a href="' + data[index].url + '">' + data[index].name +'</a></h3>';
                        result += '<div class="price">Giá: <span class="fm-price-2">' + data[index].price +'</span></div>';
                        result += '<div class="quantity">Số lượng: <span>' + data[index].qty +'</span></div>';
                    result += '</div>';
                    result += '<div class="clearfix"></div>';
                result += '</div><!-- .item -->';
            });
            result += '</main>';
                result += '<footer>';
                    result += '<div class="pull-left">';
                        result += '<div class="total-price">Tổng: <span class="fm-price-2">' + total +'</span></div>';
                    result += '</div>';
                    result += '<div class="pull-right">';
                        result += '<a href="' + checkoutURL + '" class="btn-primary btn">Thanh toán</a>';
                    result += '</div>';
                    result += '<div class="clearfix"></div>';
                result += '</footer>';
            cartDropdown.html(result);
            formatPrice('.fm-price-2');
        },
        error: function(xhr, ajaxOptions, thrownError) {
            var result = '<header class="title">Giỏ hàng</header>';
            result += '<main>';
            result += '</main>';
            result += '<footer>';
            result += '<div class="pull-left">';
            result += '<div class="total-price">Tổng: <span class="fm-price">0 đ</span></div>';
            result += '</div>';
            result += '<div class="pull-right">';
            result += '<a href=" ' + checkoutURL + '" class="btn-primary btn">Thanh toán</a>';
            result += '</div>';
            result += '<div class="clearfix"></div>';
            result += '</footer>';
            cartDropdown.html(result);
        }
    });
});
