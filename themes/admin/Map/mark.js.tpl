<script type="text/javascript" src="{{ VENDOR_THEME_URL }}jquery-ui/jquery-ui.min.js"></script>
<script type="text/javascript">
var $currentMapId = {{ map.getId }};
/**
 * Initialize script
 */
$(document).ready(function(){
    /**
     * Markers drag & drop.
     */
    $('.draggable').draggable({
        stop: function(event, ui) {
            var $url = '{{ MODULE_URL }}movemarker';
            $vsAdmin.post($url,{
                data: {
                    map_id: $currentMapId,
                    marker_id: $(event.target).data('id'),
                    lat: ui.position.top+28,
                    lng: ui.position.left+8
                },
                success: function($response) {},
                fail: function($response) {}
            });
        }
    });
});
/**
 * Map copy functions.
 */
$('#map-select-map').change(function() {
    if($(this).val() > 0) {
        $('#btn-copy-markers').removeClass('disabled');
    } else {
        $('#btn-copy-markers').addClass('disabled');
    }
});
$('#map-select-language').change(function(){
    var $url = '{{ MODULE_URL }}getbylanguage';
    $vsAdmin.post($url, {
        data: { languageId: $(this).val() },
        success: function($response) {
            $('#map-select-map').html('<option/>');
            $.each($response.maps, function($mapId, $mapName) {
                if($mapId != $currentMapId) $('#map-select-map').append('<option value="'+$mapId+'">'+$mapName+'</option>');
            });
        }
    });
});
/**
 * For map zoom.
 */
var $currentZoom = 0;
var $eachZoomPercent = 20; // 20% for each zoom
$('#map-zoom-in').click(function(){
    $currentZoom++;
    if($currentZoom > 10) $currentZoom = 10;
    doZoom($currentZoom);
});

$('#map-zoom-out').click(function(){
    $currentZoom--;
    if($currentZoom < 0) $currentZoom = 0;
    doZoom($currentZoom);
});

var doZoom = function() {
    var $zoom = $eachZoomPercent*$currentZoom;
    $width = 100+$zoom;
    $('#map').find('img').css({ width: $width+'%' });
    $('.marker').each(function(){
        var $markerTop = parseInt($(this).data('lat'));
        var $markerLeft = parseInt($(this).data('lng'));

        $markerTop = $markerTop*(1+$zoom/100);
        $markerLeft = $markerLeft*(1+$zoom/100);
        $(this).css({ top: $markerTop-28, left: $markerLeft-8 });
    });
}

var getBaseLatLng = function($position) {
    var $zoom = $eachZoomPercent*$currentZoom;
    var $basePosition = {};

    $basePosition.x = $position.x/(1+$zoom/100);
    $basePosition.y = $position.y/(1+$zoom/100);

    return $basePosition;
}
/**
 * Toggle marker info.
 */
$('#map-toggle-info').click(function(){
    $('.marker-title').toggle();
});
/**
 * Mouse hover & out on markers.
 */
$('#map').on('mouseover','.marker', function(){
    $(this).find('.marker-title').show();
});

$('#map').on('mouseout','.marker', function(){
    $(this).find('.marker-title').hide();
});

$('#map').on('click','.marker', function(e){
    if($(e.target).closest('.btn').length > 0) return;

    $('.marker-info').hide();
    $(this).find('.marker-info').show();
});

$('#map').on('submit','.frm-marker-info', function(e){
    e.preventDefault();
    var $form = $(this);
    var $url = $form.attr('action');
    var $button = $(this);

    $vsAdmin.post($url, {
        data: $form.serialize(),
        success: function($response) {
            $('.marker-info-message').hide();
            $button.parents('.marker-info').hide();
        },
        fail: function($response) {
            $form.find('.marker-info-message').show()
            .html($response.message);
        }
    });
});

$('#map').on('click', '.map-info-btn-close', function() {
    if($(this).data('id') == 0) $(this).parents('.marker').remove();
    else $(this).parents('.marker-info').hide();
});

$('#map').click(function(e) {
    if($(e.target).closest('.clickable').length > 0) {
        return;
    } else {
        $('.marker-info').hide();
    }

    var $position = $vsAdmin.getPositionByContainer(e, $('#map'));
    var $basePosition = getBaseLatLng($position);
    var $marker = $(
        '<div class="marker clickable dragable" data-lat="'+ $basePosition.y +'" data-lng="'+ $basePosition.x +'">'
            +'<i class="text-red fa fa-map-marker fa-2x"></i>'
            +'<form class="frm-marker-info" action="{{ MODULE_URL }}addmarker" method="post">'
            +'<input name="map_id" type="hidden" value="{{ map.getId }}" />'
            +'<input name="longitude" type="hidden" value="'+ $position.x +'" />'
            +'<input name="latitude" type="hidden" value="'+ $position.y +'" />'
            +'<div class="marker-info clickable"><label>{% lang map_info_content = 'Nội dung' %}</label>'
                +'<input name="title" type="text" class="form-control form-group" placeholder="{% lang map_marker_info_title_placeholder = 'Nhập vào tiêu đề' %}" />'
                +'<textarea name="description" class="form-control form-group" placeholder="{% lang map_marker_info_description_placeholder = 'Nhập vào mô tả' %}"></textarea>'
                +'<input name="url" type="text" class="form-control form-group" placeholder="{% lang map_marker_info_url_placeholder = 'Đường dẫn liên kết' %}" />'
                +'<div class="clearfix text-red marker-info-message" style="display: none"></div>'
                +'<div class="btn-group">'
                    +'<button type="button" class="btn btn-default map-info-btn-close" data-id="0"><i class="fa fa-reply"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</button>'
                    +'<button type="submit" class="btn btn-primary map-info-btn-add"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>'
                +'</div>'
            +'</div></form>'
        +'</div>'
    );
    $(this).append($marker);

    $marker.css({ top: $position.y-28, left: $position.x-8 });
});
</script>
