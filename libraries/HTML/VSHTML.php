<?php
/**
 * Class VSHTML
 * @category Library
 * @package HTML
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since 7.4
 */

use PHPHtmlParser\Dom;

class VSHTML
{
    private static $__instance = null;

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
    }

    /**
     * Insert content after specified tag name and its index to Dom object.
     * @param  PHPHtmlParserDom $dom
     * @param  string           $content - Content to insert
     * @param  integer          $index   - Index to insert after it.
     * @param  string           $tagName - Tag name to find to insert after.
     * @return string - HTML content after inserted content.
     */
    public static function insertContentToDomAfterTagIndex(PHPHtmlParser\Dom $dom, $content = '', $index = 0, $tagName = 'p') {
		$count = 0;
		foreach($dom->getElementsByTag($tagName) as $tag) {
			// Render TOC after first p tag
			if($count == $index) {
                $html .= $tag->__toString();
				$html .= $content;
			}

			if($count > $index) break;

			// Delete current tag from Dom tree
			$tag->delete();
			$count++;
		}

		return self::domLoad($html.$dom->__toString())->__toString();
    }

    /**
     * Load string with HTML format to DOM object.
     * @param  string $html
     * @return PHPHtmlParser\Dom
     */
    public static function domLoad($html = '') {
        $dom = new Dom;
        $dom->load($html);

        return $dom;
    }

    public static function clean($content = '', $pureTag = false) {
        $config = HTMLPurifier_Config::createDefault();
        if($pureTag) {
            $config->set('CSS.AllowedProperties', []);
            $config->set('HTML.ForbiddenAttributes', ['class']);
        }

        $purifier = new HTMLPurifier($config);

        return $purifier->purify($content);
    }

    public static function minify($content = '') {
        $search = array(
            '/\>[^\S ]+/s',     // strip whitespaces after tags, except space
            '/[^\S ]+\</s',     // strip whitespaces before tags, except space
            '/(\s)+/s',         // shorten multiple whitespace sequences
            '/<!--(.|\s)*?-->/' // Remove HTML comments
        );

        $replace = array('>','<','\\1','');

        $result = preg_replace($search, $replace, $content);

        return $result;
    }
    /**
     * Convert special characters to HTML entities.
     * @param  string $string
     * @param  integer $flag
     * @param  string $encoding
     * @return string
     * @see http://php.net/manual/en/function.htmlspecialchars.php
     */
    public static function specialChars($string, $flag = ENT_COMPAT|ENT_HTML401, $encoding = "UTF-8", $doubleEncode = true) {
        return htmlspecialchars($string, $flag, $encoding, $doubleEncode);
    }

    public static function encode($str)
    {
        return htmlentities($str, ENT_QUOTES);
    }

    public static function decode($str)
    {
        return html_entity_decode($str, ENT_QUOTES);
    }
}
