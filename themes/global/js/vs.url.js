/**
 * URL library of VCMS.
 * VCMS javascript framework. All script that are about URL should be here.
 * @since 7.5
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
*/
/**
 * Checking if JQuery is loaded and declare some global functions using Jquery.
 */
window.onload = function() {
    if (!window.jQuery) {
        console.log("Jquery is not included. Please include it before using this script to have full VCMS' Javasript functions.");
    }
    else {
        /**
         * Jquery global action
         */
        if(typeof $vsString == 'undefined') {
            console.log('VS String script is not included. Please include it while using this');
        }
    }
}

$vsURL = {
    setHash: function($hash) {
        window.location.hash = $hash;
    },
    /**
     * Change current URL with new URL and don't load page
     * @param {String} $newURL 
     */
    change: function($newURL, $title, $data) {
        window.history.pushState($data, $title, $newURL);
    },
    /**
     * Go to an URL (Redirect)
     * @param {String} $url 
     */
    goto: function($url) {
        window.location.href = $url;
    },
    hash: function() {
        return window.location.hash;
    },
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

        var $queryString = $qsa.join('&');
        $queryString = $vsString.trim($queryString,'&');
        window.location.search = '?'+$queryString;
    },
    queryString: function() {
        return window.location.search.substring(1);
    },
    path: function() {
        return window.location.pathname.substr(1);
    },
    current: function() {
        return window.location.href;
    }
}
