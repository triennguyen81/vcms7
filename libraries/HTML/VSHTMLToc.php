<?php
/**
 * Class VSHTMLToc
 * This class handle Table of Content extracting from HTML Document.
 * @category Library
 * @package HTML
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since 7.5.3
 */

class VSHTMLToc
{
    private $__headings = [];
    private $__tagSlugs = [];

    public function getFirstHeading()
    {
        return VSArray::first($this->__headings);
    }

    public function getHeadings()
    {
        return $this->__headings;
    }

    public function addHeading(VSHTMLTocHeading $heading)
    {
        $this->__headings[] = $heading;
    }

    /**
     * Replace HTML content by created TOC.
     * @param  string $htmlContent
     * @return string - Replaced content
     */
    public function replaceContent($htmlContent = '') {
        $dom = VSHTML::domLoad($htmlContent);
        foreach ($this->__tagSlugs as $level => $slugs) {
            $count = 0;
            foreach ($dom->getElementsByTag('h' . $level) as $tag) {
                $tag->setAttribute('id', $slugs[$count]);
                $count++;
            }
        }

        return $dom->__toString();
    }

    /**
     * Generate content TOC from HTML Heading tags.
     * @param  string $htmlContent - HTML content to extract heading.
     * @return array
     */
    public static function createFromHTML($htmlContent = '')
    {
        $toc      = self::create();
        preg_match_all('#<h([1-6]).*?>(.+?)</h\1>#is', $htmlContent, $matches);

        $tagLevel = 1;
        $previousHeadingLevel = $matches[1][0];
        foreach ($matches[0] as $i => $tag) {
            $text = VSHTML::decode(strip_tags($tag));
            if (empty(trim($text))) {
                continue;
            }

            $slug = VSString::slugify($text);
            if (empty($slug)) {
                continue;
            }

            $headingLevel = $matches[1][$i];
            if($previousHeadingLevel < $headingLevel) $tagLevel++;
            if($previousHeadingLevel > $headingLevel) {
                $temp = $previousHeadingLevel-$headingLevel;
                $tagLevel = $tagLevel-$temp;
            }

            $toc->addHeading(
                VSHTMLTocHeading::create([
                    'level' => $tagLevel,
                    'text'  => $text,
                    'slug'  => $slug,
                ])
            );

            // Save slug to replace id later
            $toc->__tagSlugs[$headingLevel][] = $slug;
            $previousHeadingLevel = $matches[1][$i];
        }

        return $toc;
    }

    public static function create()
    {
        return new self();
    }

    private function __construct()
    {
    }
}
