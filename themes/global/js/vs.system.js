/**
 * System library of VCMS.
 * VCMS javascript framework. All script that are common use should be here.
 * @since 7.4.2
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
*/
$vsSystem = {
    /**
     * Call a function by its name.
     * @param  {string} $functionName - Name of function to call.
     * @param  {mixed}  $data         - Data pass to function.
     */
    callback: function($functionName, $data) {
        if(!$vsSystem.isEmpty($functionName)
        && typeof window[$functionName] === 'function') {
            window[$functionName]($data);
            return true;
        } else console.log($functionName + ' is not a function.');

        return false;
    },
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
