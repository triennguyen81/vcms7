/**
 * System library of VCMS.
 * VCMS javascript framework. All script that are common use should be here.
 * @since 7.4.2
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
*/
$vsSystem = {
    isEmpty: function($variable) {
        return typeof $variable === 'undefined' || null == $variable || false === $variable
        || 0 == $variable || '' === $variable;
    },
    /**
     * Check if a variable is defined
     * @param  {mixed} $variable
     * @return {boolean}
     */
    isDefined: function($variable) {
        return typeof $variable !== 'undefined';
    }
}
