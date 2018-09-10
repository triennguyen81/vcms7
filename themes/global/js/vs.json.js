/**
 * String library of VCMS.
 * VCMS javascript framework. All script that are common use should be here.
 * @since 7.5
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
*/
$vsJson = {
    render: function($templateId, $data) {
        
    },
    load: function() {
        $('.vs-json').each(function(){
            if(typeof $(this).attr('data-name') == 'undefined') return;

            var $caller = $(this);
            var $requestRender = typeof $(this).data('render') != 'undefined';
            $vs.get($(this).data('name')+'.json', {
                success: function($response) {
                    if($requestRender) {
                        $caller.html($response.html);
                    }
                },
                fail: function($response) {
                    if($requestRender) {
                        $caller.html($response.html);
                    }
                }
            });
        });
    }
}

$(document).ready(function() {
    $vsJson.load();
});
