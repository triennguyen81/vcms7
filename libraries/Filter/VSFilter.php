<?php
/**
 * Class VSFilter
 * @category Library
 * @package Filter
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0.1
 * @since VCMS 7.0
 */

class VSFilter
{
    /**
     * Filter string if its a valid email.
     * @param  string  $string - String to filter.
     * @return mixed - FALSE if not valid, otherwise email address.
     */
    public static function email($string = '') {
        return filter_var($string, FILTER_VALIDATE_EMAIL);
    }

    /**
     * The XSS filter: This simply removes "code" from any data, used to prevent Cross-Site Scripting Attacks.
     *
     * A very simple introduction: Let's say an attackers changes its username from "John" to these lines:
     * "<script>var http = new XMLHttpRequest(); http.open('POST', 'example.com/my_account/delete.php', true);</script>"
     * This means, every user's browser would render "John" anymore, instead interpreting this JavaScript code, calling
     * the delete.php, in this case inside the project, in worse scenarios something like performing a bank transaction
     * or sending your cookie data (containing your remember-me-token) to somebody else.
     *
     * What is XSS ?
     * @see http://phpsecurity.readthedocs.org/en/latest/Cross-Site-Scripting-%28XSS%29.html
     *
     * Deeper information:
     * @see https://www.owasp.org/index.php/XSS_Filter_Evasion_Cheat_Sheet
     *
     * XSSFilter expects a value, checks if the value is a string, and if so, encodes typical script tag chars to
     * harmless HTML (you'll see the code, it wil not be interpreted). Note that this method uses reference to the
     * passed variable, not a copy, meaning you can use this methods like this:
     *
     * CORRECT: VSFilter::XSSFilter($myVariable);
     * WRONG: $myVariable = VSFilter::XSSFilter($myVariable);
     *
     * This works like some other popular PHP functions, for example sort().
     * @see http://php.net/manual/en/function.sort.php
     *
     * @see http://stackoverflow.com/questions/1676897/what-does-it-mean-to-start-a-php-function-with-an-ampersand
     * @see http://php.net/manual/en/language.references.pass.php
     *
     * FYI: htmlspecialchars() does this (from PHP docs):
     *
     * '&' (ampersand) becomes '&amp;'
     * '"' (double quote) becomes '&quot;' when ENT_NOQUOTES is not set.
     * "'" (single quote) becomes '&#039;' (or &apos;) only when ENT_QUOTES is set.
     * '<' (less than) becomes '&lt;'
     * '>' (greater than) becomes '&gt;'
     *
     * @see http://www.php.net/manual/en/function.htmlspecialchars.php
     *
     * @param $value
     * @return mixed
     */
    public static function XSSFilter(&$value)
    {
        if (VSString::valid($value)) {
            $value = VSHTML::specialChars($value, ENT_QUOTES);
        }

        return $value;
    }
}
