<!-- Modal -->
  <div class="modal fade" id="listproduct" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Danh sách sản phẩm</h4>
          <div class="form-group">
              <input type="text" name="search" class="form-control" placeholder="Tìm kiếm sản phẩm">
          </div>          
        </div>
        <div class="modal-body">
          <table class="table">
            <thead>
              <tr>
                <th>Id</th>
                <th>Tên sản phẩm</th>
                <th>Hình ảnh</th>
                <th>Danh mục</th>
                <th>Thêm</th>
              </tr>
            </thead>
            <tbody>
            {%for pr in listProduct%}
              <tr>
                <td>{{pr.getId}}</td>
                <td>{{pr.getTitle}}</td>
                <td><img src="{{listFiles[pr.getId].getImageThumbUrl(70,70)}}"></td>
                <td>
                  {% for category in pr.getParents %}
                      <a href="{{ MODULE_URL }}&category={{ category.getId }}">
                          <span class="label label-default">{{ category.getTitle }}</span>
                      </a>
                  {% endfor %}
                </td>
                <td><a class="btn btn-primary add" href="#" data="{{pr.getId}}">Thêm</a></td>
              </tr>
            {%endfor%}
            </tbody>
          </table>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
      
    </div>
  </div>
  

<script>
$(document).ready(function(){
    $("#chose-product").click(function(){
        $("#listproduct").modal();
    });
});

$(".add").click(function(){
  id=$(this).attr('data');
  html=$("#showcoden").html();
  $.ajax({url: "{{ REQUEST.r }}promotion/getItemProduct/"+id, success: function(result){
    html=html+result;
    $("#showcoden").html(html);
  }});
  $(this).parent().parent().css('display','none');
});
</script>