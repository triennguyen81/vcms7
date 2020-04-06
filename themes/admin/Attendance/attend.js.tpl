<script src="{{ GLOBAL_ASSETS_URL }}js/vcms.js" type="text/javascript"></script>
<script src="{{ GLOBAL_ASSETS_URL }}js/vs.cookie.js" type="text/javascript"></script>
<script src="{{ GLOBAL_ASSETS_URL }}js/vs.time.js" type="text/javascript"></script>
<script>
$vsTime.run($('#timer'), '{{ now|date('c') }}');

var $internalCheckin = false;
var $needToValidate = {{ attendanceSid?'true':'false'}};
$('#attend-validate-panel').ready(function() {
    if(false == $needToValidate) {
        $('#note').show();
        $('#attend-validate-panel').remove();
        $('#attend-panel').show();

        return;
    }
    internalValidate();
});

window.RTCPeerConnection = window.RTCPeerConnection || window.mozRTCPeerConnection || window.webkitRTCPeerConnection;   //compatibility for firefox and chrome
var pc = new RTCPeerConnection({iceServers:[]}), noop = function(){};
pc.createDataChannel("");    //create a bogus data channel
pc.createOffer(pc.setLocalDescription.bind(pc), noop);    // create offer and set local description
pc.onicecandidate = function(ice){  //listen for candidate events
    if(!ice || !ice.candidate || !ice.candidate.candidate)  return;
    var clientLANIP = /([0-9]{1,3}(\.[0-9]{1,3}){3}|[a-f0-9]{1,4}(:[a-f0-9]{1,4}){7})/.exec(ice.candidate.candidate)[1];
    
    $('.client-lan-ip').val(clientLANIP);
    pc.onicecandidate = noop;
};

$('#frm-attend').submit(function(e) {
    e.preventDefault();

    if($vsSystem.isDefined($('#note').val())) {
        if($('#note').val().length < 1) {
            $vsAdmin.showError('Bạn chưa nhập vào lý do');
            return;
        }

        if($('#note').val().length < 10) {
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
        fail: function($response) {
            console.log($response.message);
        }
    });
});

var internalValidate = function() {
    $vsAdmin.post('{{ apiURL }}attendance/internalvalidate', {
        timeout: 5000,
        data: { id: '{{ attendanceSid.getSid }}', user_id: {{ attendanceSid.getUserId is not empty?attendanceSid.getUserId:0 }} },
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
}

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
                $('.client-lan-ip').val(clientLANIP);
                pc.onicecandidate = noop;
            };

            internalValidate();
        },
        fail: function($response) {
        }
    });
}
</script>
