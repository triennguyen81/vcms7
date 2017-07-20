{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t(REQUEST.vs(0) ~ '_send_email_header',"Gửi email") }} {% endblock %}
{% block custom_css %}
<style type="text/css">
.modal-dialog { width: 100%; }
</style>
{% endblock %}
{% block body %}
<div class="col-md-12">
    <form id="frm-send" action="{{ MODULE_URL }}send" method="post">
    <div class="box box-info">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang email_send = 'Gửi email' %}</h3>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-12" id="send-result">
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="from-name">{% lang email_send_from_name = "Tên người gửi" %}</label>
                        <input placeholder="{{ SETTING.s('global_public_email_from_name','Admin') }}" id="from-name" name="from_name" type="text" class="form-control" />
                        <p class="help-block">{% lang email_send_from_name_help = "Để trống nếu sử dụng tên mặc định" %}.</p>
                    </div>
                    <div class="form-group">
                        <label for="from">{% lang email_send_from = "Địa chỉ người gửi" %}</label>
                        <input placeholder="{{ SETTING.s('global_public_email_from_address','cms@vietsol.net') }}" id="from" name="from" type="email" class="form-control" />
                        <p class="help-block">{% lang email_send_from_help = "Để trống nếu sử dụng email mặc định" %}.</p>
                    </div>
                    <div class="form-group">
                        <label for="to-name">{% lang email_send_to_name = "Tên người nhận" %}</label>
                        <input id="to-name" name="to_name" type="text" class="form-control" />
                        <p class="help-block">{% lang email_send_to_name_help = "Để trống nếu không hiển thị tên" %}.</p>
                    </div>
                    <div class="form-group">
                        <label for="to">{% lang email_send_to = "Địa chỉ người nhận" %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                        <input id="to" name="to" type="email" class="form-control" />
                    </div>
                    <div class="form-group">
                        <label for="title">{% lang email_send_title = "Tiêu đề email" %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                        <input id="title" name="title" type="text" class="form-control" />
                    </div>
                </div>
                <div class="col-md-8">
                    <label for="html">{% lang email_content = "Nội dung" %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                    <div class="row">
                        <div class="col-md-12 btn-group">
                            <input id="use-html" type="hidden" name="use_html" value="1" />
                            <button title="{% lang email_send_use_html = "Sử dụng mã HTML" %}" data-ishtml="true" type="button" id="btn-html" class="btn btn-info">HTML</button>
                            <button data-toggle="modal" data-target="#preview" type="button" id="btn-preview" class="btn btn-default">{% lang email_send_preview = "Xem thử" %}</button>
                        </div>
                    </div>
                    <textarea name="content" id="html" rows="15" class="form-control email-editor"></textarea>
                    <p class="help-block">{% lang email_send_content_help = "Dán mã HTML vào nội dung nếu bạn muốn gửi với định dạng mã này" %}.</p>
                    {% include 'Email/send.preview.tpl' %}
                </div>
            </div>
        </div><!-- .box-body -->
        <div class="box-footer">
            <div class="pull-right">
                <button type="submit" class="btn btn-primary">Gửi</button>
            </div>
        </div><!-- .box-footer -->
    </div><!-- .box -->
    </form>
</div>
{% endblock %}
{% block custom_js %}
<script type="text/javascript">
function nl2br (str, is_xhtml) {
    var breakTag = (is_xhtml || typeof is_xhtml === 'undefined') ? '<br />' : '<br>';
    return (str + '').replace(/([^>\r\n]?)(\r\n|\n\r|\r|\n)/g, '$1'+ breakTag +'$2');
}

$('#btn-html').click(function(){
    if($(this).data('ishtml')==false) {
        $(this).removeClass('btn-default');
        $(this).addClass('btn-info');
        $(this).data('ishtml',true);
        $('#use-html').val(1);
    }
    else {
        $(this).removeClass('btn-info');
        $(this).addClass('btn-default');
        $(this).data('ishtml',false);
        $('#use-html').val(0);
    }
});
$('#preview').on('show.bs.modal', function (event) {
    var $content = $('#html').val();
    if($('#btn-html').data('ishtml') == false) {
        $content = nl2br($content);
    }

    $('#preview-body').html($content);
});

$('#preview').draggable({handle: ".modal-header"});

// $('#frm-send').submit(function(e){

    // e.preventDefault();
// });

$("#frm-send").validate({
    rules: {
        to: {
            required: true,
            email: true
        },
        title: {
            required: true
        },
        content: {
            required: true
        }
    },
    messages: {
        to: {
            required: "{% lang noedit email_send_required_email = "Bạn chưa nhập vào địa chỉ mail "%}",
            email: "{% lang noedit email_send_invalid_email = "Địa chỉ email không hợp lệ" %}"
        },
        title: {
            required: "{% lang noedit email_send_required_title = "Bạn chưa nhập vào tiêu đề" %}"
        },
        content: {
            required: "{% lang noedit email_send_required_content = "Bạn chưa nhập vào nội dung" %}"
        }
    },
    submitHandler: function(){
        var $url = $(this).attr('action');
        $.post($url,$('#frm-send').serialize())
        .done(function(data){
            if(data.status==true) {
                $('#to-name').val('');
                $('#to').val('');
            }

            $('#send-result').html(data.html);
        })
        .fail(function(jqXHR, textStatus) {
            notie.alert(3, "Request failed: " + textStatus,3 );
        });
    }
});
</script>
{% endblock %}
