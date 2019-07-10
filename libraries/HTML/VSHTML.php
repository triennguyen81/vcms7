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
     * Generate content TOC from HTML Heading tags.
     * @param  string $htmlContent - HTML content to extract heading.
     * @return array
     */
    public static function createToc($htmlContent = '') {
        $tagSlugs = [];
        $toc = VSHTMLToc::create();
        preg_match_all('#<h([1-6]).*?>(.+?)</h\1>#is', $htmlContent, $matches);
        foreach($matches[0] as $i => $tag) {
            $text = self::decode(strip_tags($tag));
            if(empty(trim($text))) continue;

            $slug = VSString::slugify($text);
            if(empty($slug)) continue;

            $tagLevel = $matches[1][$i];
            $toc->addHeading(
                VSHTMLTocHeading::create([
                    'level' => $tagLevel,
                    'text' => $text,
                    'slug' => $slug
                ])
            );

            // Save slug to replace id later
            $tagSlugs[$tagLevel][] = $slug;
        }

        $dom = self::domLoad($htmlContent);
        foreach($tagSlugs as $level => $slugs) {
            $count = 0;
            foreach($dom->getElementsByTag('h'.$level) as $tag) {
                $tag->setAttribute('id', $slugs[$count]);
                $count++;
            }
        }

        $toc->setContent($dom->__toString());

        return $toc;
    }

    /**
     * Load string with HTML format to DOM object.
     * @param  string $html
     * @return [type]       [description]
     * @author BabyWolf (Tony Nguyen)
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
