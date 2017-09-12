{# Declear javascript $profileQuickCreateCallback function name to process after creating account success #}
<script type='text/javascript'>
var $profileQuickCreateCallback = null;
$('#modal-profile').on('hide.bs.modal', function ($event) {
    $('#frm-profile').trigger('reset');
});

$('#modal-profile').on('show.bs.modal', function (e) {
    var $button = $(e.relatedTarget); // Button that triggered the modal
    if(!$vsSystem.isEmpty($button.data('callback'))) {
        $profileQuickCreateCallback = $button.data('callback');
    }
});

$('#frm-profile').submit(function(e){
    e.preventDefault();
});
$('#frm-profile').validate({
    rules: {
        first_name: {
            required: true
        }
    },
    messages: {
        first_name: {
            required: '{% lang noedit profile_required_firstname = 'Bạn chưa nhập vào tên' %}'
        }
    },
    submitHandler: function(form) {
        var $url = $('#frm-profile').attr('action');
        $.post($url, $('#frm-profile').serialize())
        .done(function(data) {
            if(false == data.status) {
                $('#profile-modal-error-message').html(data.message);
                $('#profile-modal-error').show('slow');
            }
            else {
                $vsSystem.call($profileQuickCreateCallback, data);
            }
        })
        .fail(function( jqXHR, textStatus ) {
            $('#profile-modal-error-message').html(data.message);
            $('#profile-modal-error').show('slow');
        });
    }
});
</script>
