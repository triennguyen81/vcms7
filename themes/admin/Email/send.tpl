{% extends 'layout.tpl' %}

{% block header %}{{ LANG.t(REQUEST.vs(0) ~ '_send_email_header',"Gửi email") }} {% endblock %}

{% block custom_css %}
<style type="text/css">
.modal-dialog { width: 100%; }
#list-selected .label {
    padding: 5px
}
#list-selected .close {
    float: none;
    margin-left: 5px;
    position: relative;
    top: 3px
}
</style>
{% endblock %}

{% block body %}
<div class="col-md-12">
    <form id="frm-send" action="{{ MODULE_URL }}send" method="post">
    <div class="box box-info">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang email_send = 'Gửi email' %}</h3>

            <div class="pull-right">
                <button type="submit" class="btn btn-primary">{% lang email_send_button = 'Gửi' %}</button>
            </div>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-12" id="send-result"></div>
                <div class="col-md-4">
                    {% include 'Email/send.form.tpl' %}
                </div>
                <div class="col-md-8">
                    <div class="nav-tabs-custom">
                        <ul class="nav nav-tabs">
                        {% if newsletterInstalled %}
                            <li class="active">
                                <a id="tab-email-content-newsletter" href="#email-content-newsletter" data-toggle="tab">{% lang email_content_newsletter = "Nội dung bản tin" %}</a>
                            </li>
                        {% endif %}
                            <li>
                                <a id="tab-email-content" href="#email-content" data-toggle="tab">{% lang email_content_html = "Nội dung tùy biến" %}</a>
                            </li>
                        </ul>
                        <div class="tab-content">
                        {% if newsletterInstalled %}
                            <div id="email-content-newsletter" class="tab-pane active">
                                {{ contentNewsletter|raw }}
                            </div>
                        {% endif %}
                            <div id="email-content" class="tab-pane">
                                {% include 'Email/send.tab.html.tpl' %}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- .box-body -->
        <div class="box-footer">
            <div class="pull-right">
                <button type="submit" class="btn btn-primary">{% lang email_send_button = 'Gửi' %}</button>
            </div>
        </div><!-- .box-footer -->
    </div><!-- .box -->
    </form>
</div>
{% endblock %}

{% block custom_js %}
{% include 'partials/rte.tpl' %}
<script type="text/javascript">
/*function nl2br (str, is_xhtml) {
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

$('#preview').draggable({handle: ".modal-header"});*/

// $('#frm-send').submit(function(e){

    // e.preventDefault();
// });

function sendMail() {
    blockPage();

    var $url = $('#frm-send').attr('action');
    $.post($url,$('#frm-send').serialize())
    .done(function(data){
        if (data.status === false) {
            $('#send-result').html(data.message);
        } else {
            $('#send-result').html(data.html);
        }

        unBlockPage();

        if (data.sending === true) {
            $vsAdmin.post('{{ MODULE_URL }}select', {
                success: function($response) {
                    $('#list-selected').html($response.data);

                    setTimeout(sendMail, 3000);
                },
                fail: function($response) {
                    $vsAdmin.showError($response.message);
                }
            });
        }
    })
    .fail(function(jqXHR, textStatus) {
        notie.alert(3, "Request failed: " + textStatus,3 );
        unBlockPage();
    });
}

$("#frm-send").validate({
    rules: {
        /*to: {
            required: true,
            email: true
        },*/
        title: {
            required: true
        },
        /*content: {
            required: true
        }*/
    },
    messages: {
        /*to: {
            required: "{% lang noedit email_send_required_email = "Bạn chưa nhập vào địa chỉ mail "%}",
            email: "{% lang noedit email_send_invalid_email = "Địa chỉ email không hợp lệ" %}"
        },*/
        title: {
            required: "{% lang noedit email_send_required_title = "Bạn chưa nhập vào tiêu đề" %}"
        },
        /*content: {
            required: "{% lang noedit email_send_required_content = "Bạn chưa nhập vào nội dung" %}"
        }*/
    },
    submitHandler: sendMail
});

$(document).on('click', '#list-selected .close', function() {
    $vsAdmin.post('{{ MODULE_URL }}unselect', {
        data: {
            id: $(this).data('id')
        },
        success: function($response) {
            $('#list-selected').html($response.data);
        },
        fail: function($response) {
            $vsAdmin.showError($response.message);
        }
    });
});
</script>
{% endblock %}
