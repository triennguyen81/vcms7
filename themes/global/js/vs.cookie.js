/**
 * Cookie library of VCMS.
 * VCMS javascript framework. All script that are common use should be here.
 * @since 7.5
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
*/
$vsCookie = {
    getPHPSessionId: function() {
        return this.get('PHPSESSID');
    },
    get: function($cname) {
        var $name = $cname + "=";
        var $decodedCookie = decodeURIComponent(document.cookie);
        var $ca = $decodedCookie.split(';');
        for(var $i = 0; $i < $ca.length; $i++) {
            var $c = $ca[$i];
            while ($c.charAt(0) == ' ') {
                $c = $c.substring(1);
            }
            if ($c.indexOf($name) == 0) {
                return $c.substring($name.length, $c.length);
            }
        }
        return "";
    }
}
