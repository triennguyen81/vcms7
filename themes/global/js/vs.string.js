/**
 * String library of VCMS.
 * VCMS javascript framework. All script that are common use should be here.
 * @since 7.4.2
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
*/
$vsString = {
    /**
     * Replace matched elements of string by another.
     * @param  {string} $needle   - Needle string to replace.
     * @param  {string} $haystack - New value replaced with.
     * @param  {string} $string   - String need to replace.
     * @return {string}
     */
    replace: function($needle, $haystack, $string, $separator) {
        var $array = $string.toString().split($separator);
        $.each($array, function(index, value) {
            if(value == $needle) $array[index] = $haystack;
        });

        return $array.join($separator);
    },
    /**
     * Remove matched element from a string.
     * @param  {string} $needle Element to remove.
     * @param  {string} $string    String want to remove element.
     * @param  {string} $separator Separator to explode string.
     * @return {string}
     */
    remove: function($needle, $string, $separator) {
        var $array = $string.toString().split($separator);
        $array = $.grep($array, function(value){
            return value != $needle;
        });

        return $array;
    }
}
