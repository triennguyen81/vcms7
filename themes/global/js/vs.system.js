/**
 * System library of VCMS.
 * VCMS javascript framework. All script that are common use should be here.
 * @since 7.4.2
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
*/
$vsSystem = {
    isFunction: function($functionName) {
        return typeof $functionName === 'function' || typeof window[$functionName] === 'function';
    },
    /**
     * Call a function by its name.
     * @param  {string} $functionName - Name of function to call.
     * @param  {mixed}  $data         - Data pass to function.
     */
    call: function($functionName, $data, $target = window) {
        if(typeof $functionName === 'function') {
            return $functionName($data);
        }

        if(typeof $target[$functionName] === 'function') {
            return $target[$functionName]($data);
        }

        console.log($functionName + ' is not a function.');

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
