/**
 * String library of VCMS.
 * VCMS javascript framework. All script that are common use should be here.
 * @since 7.4.2
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
*/
$vsString = {
    trim: function($string, $char) {
        if(!$char) $char = ' '; //space by default
        $char = $char.replace(/([()[{*+.$^\\|?])/g, '\\$1'); //escape char parameter if needed for regex syntax.
        var regex_1 = new RegExp("^" + $char + "+", "g");
        var regex_2 = new RegExp($char + "+$", "g");
        return $string.replace(regex_1, '').replace(regex_2, '');
    },
    /**
     * Replace matched elements of string by another.
     * @param  {String} $needle   - Needle string to replace.
     * @param  {String} $haystack - New value replaced with.
     * @param  {String} $string   - String need to replace.
     * @return {String}
     */
    replace: function($needle, $haystack, $string, $separator) {
        var $array = $string.toString().split($separator);
        $.each($array, function(index, value) {
            if(value == $needle) $array[index] = $haystack;
        });

        return $array.join($separator);
    },
    /**
     * Get first element of a string splited by specified separator.
     * @param  {String}  $string         - String to get element.
     * @param  {Integer} $index          - The index of separator to get until it.
     * @param  {String}  [$separator=''] - Separator to split string.
     * @return {String}
     */
    getUntil: function($string, $index, $separator = ' ') {
        var $array = $string.toString().split($separator);
        var $string = '';

        for($i = 0; $i<$index; $i++) {
            $string += $array[$i];
            if($i!=$index-1) {
                $string += $separator;
            }
        }

        return $string;
    },
    removeLast: function($string, $separator = ' ') {
        var $array = $string.toString().split($separator);
        $array.splice($array.length-1);
        return $array.join($separator);
    },
    /**
     * Remove first elements of a string specified separator.
     * @param  {String} $string             - String need to remove its first element.
     * @param  {String} [$separator=' ']    - Optional. Default value is space.
     * @return {String}                     - String after removed.
     */
    removeFirst: function($string, $separator = ' ') {
        var $array = $string.toString().split($separator).splice(1,$string.length);
        return $array.join($separator);
    },
    /**
     * Remove matched element from a string.
     * @param  {String} $needle Element to remove.
     * @param  {String} $string    String want to remove element.
     * @param  {String} $separator Separator to explode string.
     * @return {String}
     */
    remove: function($needle, $string, $separator) {
        var $array = $string.toString().split($separator);
        $array = $.grep($array, function(value){
            return value != $needle;
        });

        return $array;
    }
}
