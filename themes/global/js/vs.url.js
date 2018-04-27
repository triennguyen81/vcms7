/**
 * URL library of VCMS.
 * VCMS javascript framework. All script that are about URL should be here.
 * @since 7.5
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
*/
$vsURL = {
    remove: function($param) {
        var $qsa = this.queryString().split('&');
        $.each($qsa, function($index, $value) {
            var $va = $value.split('=');
            if($va[0] != $param) return;

            $qsa.splice($index,1);
        });

        window.location.search = '?'+$qsa.join('&');
    },
    setParam: function($param, $value) {
        var $qsa = this.queryString().split('&');
        var $count = 0;
        $.each($qsa, function($index, $val) {
            var $va = $val.split('=');
            if($va[0] != $param) return;

            $va[1] = $value;
            $qsa[$index] = $va.join('=');
            $count++;
        });

        if($count == 0) {
            $qsa.push($param+'='+$value);
        }
        
        window.location.search = '?'+$qsa.join('&');
    },
    queryString: function() {
        return window.location.search.substring(1);
    },
    current: function() {
        return window.location.href;
    }
}
