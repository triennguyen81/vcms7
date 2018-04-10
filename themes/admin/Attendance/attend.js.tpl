<script src="{{ GLOBAL_ASSETS_URL }}js/vcms.js" type="text/javascript"></script>
<script src="{{ GLOBAL_ASSETS_URL }}js/vs.cookie.js" type="text/javascript"></script>
<script type="text/javascript">
var $internalCheckin = false;
$(document).ready(function() {
    $vsAdmin.post('{{ apiURL }}attendance/internalvalidate', {
        timeout: 10000,
        data: { id: '{{ attendanceSid.getSid }}', user_id: {{ attendanceSid.getUserId }} },
        success: function($response) {
            if($response.code == 300) {
                $internalCheckin = true;
                $('#note').remove();
            }
        },
        fail: function($response) {
            $('#note').show();
            $('#attend-footer-note').show();
        },
        always: function() {
            $('#attend-validate-panel').remove();
            $('#attend-panel').show();
        }
    });
});

window.RTCPeerConnection = window.RTCPeerConnection || window.mozRTCPeerConnection || window.webkitRTCPeerConnection;   //compatibility for firefox and chrome
var pc = new RTCPeerConnection({iceServers:[]}), noop = function(){};
pc.createDataChannel("");    //create a bogus data channel
pc.createOffer(pc.setLocalDescription.bind(pc), noop);    // create offer and set local description
pc.onicecandidate = function(ice){  //listen for candidate events
    if(!ice || !ice.candidate || !ice.candidate.candidate)  return;
    var clientLANIP = /([0-9]{1,3}(\.[0-9]{1,3}){3}|[a-f0-9]{1,4}(:[a-f0-9]{1,4}){7})/.exec(ice.candidate.candidate)[1];
    $('#client_lan_ip').val(clientLANIP);
    pc.onicecandidate = noop;
};

$('#frm-attend').submit(function(e) {
    e.preventDefault();

    if($vsSystem.isDefined($('#note').val())) {
        if($('#note').val().length < 1) {
            $vsAdmin.showError('Bạn chưa nhập vào lý do');
            return;
        }

        if($('#note').val().length < 5) {
            $vsAdmin.showError('Lý do của bạn quá ngắn');
            return;
        }
    }

    $("#btn-checking").prop('disabled', true);

    var $url = $(this).attr('action');
    $vsAdmin.post($url, {
        data: $(this).serialize(),
        success: function($response) {
            $('#attend-panel').html($response.html);
            setTimeout(reloadPanel, 5000);
        },
        fail: function() {}
    });
});

var reloadPanel = function() {
    $url = '{{ MODULE_URL }}panel';
    $vsAdmin.get($url,{
        success:function($response) {
            $('#attend-panel').html($response.html);
            window.RTCPeerConnection = window.RTCPeerConnection || window.mozRTCPeerConnection || window.webkitRTCPeerConnection;   //compatibility for firefox and chrome
            var pc = new RTCPeerConnection({iceServers:[]}), noop = function(){};
            pc.createDataChannel("");    //create a bogus data channel
            pc.createOffer(pc.setLocalDescription.bind(pc), noop);    // create offer and set local description
            pc.onicecandidate = function(ice){  //listen for candidate events
                if(!ice || !ice.candidate || !ice.candidate.candidate)  return;
                var clientLANIP = /([0-9]{1,3}(\.[0-9]{1,3}){3}|[a-f0-9]{1,4}(:[a-f0-9]{1,4}){7})/.exec(ice.candidate.candidate)[1];
                $('#client_lan_ip').val(clientLANIP);
                pc.onicecandidate = noop;
            };

            $vs.post('{{ apiURL }}attendance/internalvalidate', {
                data: { id: '{{ attendanceSid.getSid }}', user_id: {{ attendanceSid.getUserId }} },
                success: function($response) {
                    if($response.code == 300) {
                        $internalCheckin = true;
                        $('#note').remove();
                    }
                },
                fail: function($response) {
                    $('#note').show();
                }
            });
        },
        fail: function($response) {
        }
    });
}
</script>
