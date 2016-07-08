{% extends 'layout.tpl' %}

{% block custom_css %}

{% endblock custom_css %}

{% block body %}
    

<div id="main" role="main">
    <div class="banner-slider img-banner">
        <img src="{{ PUBLIC_ASSETS_URL }}img/bk-about.jpg" alt="">
    </div>
    <!--end banner slider-->

    <!--breadrumd-->
    <section class="container">
        {% include 'partials/breadcrumb.tpl' %}

        <div class="content-about">
            <div class="title">
                <h3>So sánh sản phẩm</h3>
                <img src="{{ PUBLIC_ASSETS_URL }}img/border-bot-title.png" alt="">
            </div>

            <div class="content-productss" style="overflow-x:auto;">
            {% if arrCompare | length == 3 %}
                <table class="table table-bordered table-responsive">
                    <thead>
                        <tr>
                           <th><h5>sản phẩm / thuộc tính</h5></th> 
                           <th>
                               <div class="product-img">
                                   <img src="{{ listFilesProduct[arrCompare[0].getId].getImageThumbUrl(244, 151, 2) }}" alt="">
                                   <h5>{{ arrCompare[0].getTitle }}</h5>
                               </div>
                           </th> 
                           <th>
                               <div class="product-img">
                                   <img src="{{ listFilesProduct[arrCompare[1].getId].getImageThumbUrl(244, 151, 2) }}" alt="">
                                   <h5>{{ arrCompare[1].getTitle }}</h5>
                               </div>
                           </th> 
                           <th>
                               <div class="product-img">
                                   <img src="{{ listFilesProduct[arrCompare[2].getId].getImageThumbUrl(244, 151, 2) }}" alt="">
                                   <h5>{{ arrCompare[2].getTitle }}</h5>
                               </div>
                           </th> 
                        </tr> 
                    </thead> 
                    <tbody> 
                        <tr> 
                            <th scope="row"><h5>Giá</h5></th> 
                            <td><p>{{ arrCompare[0].getPrice | number_format }} {{ LANG.t('product_unit',' VND') }} </p></td> 
                            <td><p>{{ arrCompare[1].getPrice | number_format }} {{ LANG.t('product_unit',' VND') }}  </p></td> 
                            <td><p>{{ arrCompare[2].getPrice | number_format }} {{ LANG.t('product_unit',' VND') }}  </p></td> 
                        </tr> 
                        <tr> 
                            <th scope="row"><h5>Xuất xứ</h5></th> 
                            {% for listDistribute in listDistri %}
                           <!--  {% set i = i+1 %}
                              {% if i == 1 %} -->
                                  <td><p>{{ listDistribute.getTitle }}</p></td> 
                              <!-- {% endif %} -->

                              <!-- {% if i == 2 %} -->
                                  <td><p>{{ listDistribute.getTitle }}</p></td>
                              <!-- {% endif %}

                              {% if i == 3 %} -->
                                  <td><p>{{ listDistribute.getTitle }}</p></td>
                              <!-- {% endif %} -->
                            {% endfor %}
                        </tr> 
                        <tr> 
                            <th scope="row"><h5>Ứng dụng</h5></th> 
                            <td><p>{{ arrCompare[0].getApplication | raw }}</p></td> 
                            <td><p>{{ arrCompare[1].getApplication | raw }}</p></td> 
                            <td><p>{{ arrCompare[2].getApplication | raw }}</p></td> 
                        </tr> 
                        <tr> 
                            <th scope="row"><h5>Công suất</h5></th> 
                            <td><p>{{ arrCompare[0].getCapacity }}</p></td> 
                            <td><p>{{ arrCompare[1].getCapacity }}</p></td> 
                            <td><p>{{ arrCompare[2].getCapacity }}</p></td>  
                        </tr> 
                        <tr> 
                            <th scope="row"><h5>Kích thước</h5></th> 
                            <td><p>{{ arrCompare[0].getSize }}</p></td> 
                            <td><p>{{ arrCompare[1].getSize }}</p></td> 
                            <td><p>{{ arrCompare[2].getSize }}</p></td> 
                        </tr> 
                        <tr> 
                            <th scope="row"><h5>Trọng lượng</h5></th> 
                            <td><p>{{ arrCompare[0].getWeight }}</p></td> 
                            <td><p>{{ arrCompare[1].getWeight }}</p></td> 
                            <td><p>{{ arrCompare[2].getWeight }}</p></td> 
                        </tr>
                        <tr> 
                            <th scope="row"><h5>Chức năng</h5></th> 
                            <td><p>{{ arrCompare[0].getFunction }}</p></td> 
                            <td><p>{{ arrCompare[1].getFunction }}</p></td> 
                            <td><p>{{ arrCompare[2].getFunction }}</p></td> 
                        </tr>
                        <tr> 
                            <th scope="row"><h5>Phụ kiện đi kèm</h5></th> 
                            <td><p>{{ arrCompare[0].getAccessories }}</p></td> 
                            <td><p>{{ arrCompare[1].getAccessories }}</p></td> 
                            <td><p>{{ arrCompare[2].getAccessories }}</p></td> 
                        </tr>
                        <tr> 
                            <th scope="row"><h5>Nguồn điện áp dụng</h5></th> 
                            <td><p>{{ arrCompare[0].getPower }}</p></td> 
                            <td><p>{{ arrCompare[1].getPower }}</p></td> 
                            <td><p>{{ arrCompare[2].getPower }}</p></td> 
                        </tr>
                        <tr> 
                            <th scope="row"><h5>Chất liệu</h5></th> 
                            <td><p>{{ arrCompare[0].getMaterial }}</p></td> 
                            <td><p>{{ arrCompare[1].getMaterial }}</p></td> 
                            <td><p>{{ arrCompare[2].getMaterial }}</p></td>  
                        </tr>
                        <tr> 
                            <th scope="row"><h5>Màu sắc</h5></th> 
                            <td><p>{{ arrCompare[0].getColor }}</p></td> 
                            <td><p>{{ arrCompare[1].getColor }}</p></td> 
                            <td><p>{{ arrCompare[2].getColor }}</p></td> 
                        </tr>
                    </tbody> 
                </table>
            {% endif %}

            {% if arrCompare | length == 2 %}
                <table class="table table-bordered table-responsive">
                    <thead>
                        <tr>
                           <th><h5>sản phẩm / thuộc tính</h5></th> 
                           <th>
                               <div class="product-img">
                                   <img src="{{ listFilesProduct[arrCompare[0].getId].getImageThumbUrl(244, 151, 2) }}" alt="">
                                   <h5>{{ arrCompare[0].getTitle }}</h5>
                               </div>
                           </th> 
                           <th>
                               <div class="product-img">
                                   <img src="{{ listFilesProduct[arrCompare[1].getId].getImageThumbUrl(244, 151, 2) }}" alt="">
                                   <h5>{{ arrCompare[1].getTitle }}</h5>
                               </div>
                           </th> 
                           <!-- <th>
                               <div class="product-img">
                                   <img src="{{ listFilesProduct[arrCompare[2].getId].getImageThumbUrl(244, 151, 2) }}" alt="">
                                   <h5>{{ arrCompare[2].getTitle }}</h5>
                               </div>
                           </th>  -->
                        </tr> 
                    </thead> 
                    <tbody> 
                        <tr> 
                            <th scope="row"><h5>Giá</h5></th> 
                            <td><p>{{ arrCompare[0].getPrice | number_format }} {{ LANG.t('product_unit',' VND') }} </p></td> 
                            <td><p>{{ arrCompare[1].getPrice | number_format }} {{ LANG.t('product_unit',' VND') }}  </p></td> 
                            <!-- <td><p>{{ arrCompare[2].getPrice | number_format }} {{ LANG.t('product_unit',' VND') }}  </p></td>  -->
                        </tr> 
                        <tr> 
                            <th scope="row"><h5>Xuất xứ</h5></th> 
                            {% for listDistribute in listDistri %}
                                  <td><p>{{ listDistribute.getTitle }}</p></td> 
                            {% endfor %}
                        </tr> 
                        <tr> 
                            <th scope="row"><h5>Ứng dụng</h5></th> 
                            <td><p>{{ arrCompare[0].getApplication | raw }}</p></td> 
                            <td><p>{{ arrCompare[1].getApplication | raw }}</p></td> 
                            <!-- <td><p>{{ arrCompare[2].getApplication | raw }}</p></td>  -->
                        </tr> 
                        <tr> 
                            <th scope="row"><h5>Công suất</h5></th> 
                            <td><p>{{ arrCompare[0].getCapacity }}</p></td> 
                            <td><p>{{ arrCompare[1].getCapacity }}</p></td> 
                            <!-- <td><p>{{ arrCompare[2].getCapacity }}</p></td>   -->
                        </tr> 
                        <tr> 
                            <th scope="row"><h5>Kích thước</h5></th> 
                            <td><p>{{ arrCompare[0].getSize }}</p></td> 
                            <td><p>{{ arrCompare[1].getSize }}</p></td> 
                            <!-- <td><p>{{ arrCompare[2].getSize }}</p></td>  -->
                        </tr> 
                        <tr> 
                            <th scope="row"><h5>Trọng lượng</h5></th> 
                            <td><p>{{ arrCompare[0].getWeight }}</p></td> 
                            <td><p>{{ arrCompare[1].getWeight }}</p></td> 
                            <!-- <td><p>{{ arrCompare[2].getWeight }}</p></td>  -->
                        </tr>
                        <tr> 
                            <th scope="row"><h5>Chức năng</h5></th> 
                            <td><p>{{ arrCompare[0].getFunction }}</p></td> 
                            <td><p>{{ arrCompare[1].getFunction }}</p></td> 
                            <!-- <td><p>{{ arrCompare[2].getFunction }}</p></td>  -->
                        </tr>
                        <tr> 
                            <th scope="row"><h5>Phụ kiện đi kèm</h5></th> 
                            <td><p>{{ arrCompare[0].getAccessories }}</p></td> 
                            <td><p>{{ arrCompare[1].getAccessories }}</p></td> 
                            <!-- <td><p>{{ arrCompare[2].getAccessories }}</p></td>  -->
                        </tr>
                        <tr> 
                            <th scope="row"><h5>Nguồn điện áp dụng</h5></th> 
                            <td><p>{{ arrCompare[0].getPower }}</p></td> 
                            <td><p>{{ arrCompare[1].getPower }}</p></td> 
                            <!-- <td><p>{{ arrCompare[2].getPower }}</p></td>  -->
                        </tr>
                        <tr> 
                            <th scope="row"><h5>Chất liệu</h5></th> 
                            <td><p>{{ arrCompare[0].getMaterial }}</p></td> 
                            <td><p>{{ arrCompare[1].getMaterial }}</p></td> 
                            <!-- <td><p>{{ arrCompare[2].getMaterial }}</p></td>   -->
                        </tr>
                        <tr> 
                            <th scope="row"><h5>Màu sắc</h5></th> 
                            <td><p>{{ arrCompare[0].getColor }}</p></td> 
                            <td><p>{{ arrCompare[1].getColor }}</p></td> 
                            <!-- <td><p>{{ arrCompare[2].getColor }}</p></td>  -->
                        </tr>
                    </tbody> 
                </table>
            {% endif %}
            </div>
            
        </div>
    </section>

</div>

{% include 'partials/partner.tpl' %}
{% endblock body %}

{% block custom_js %}
<script>
    $(document).ready(function(){
        $(".compare").click(function(){
            var id=$(this).attr('id');
            $.ajax({url: "{{ BASE_URL }}product/createcompare/"+id, success: function(result){
                // ?$(this).parent().parent().find(".resoult").html(result);
                alert(result);
            }});
        });
    });
</script>
{% endblock custom_js %}