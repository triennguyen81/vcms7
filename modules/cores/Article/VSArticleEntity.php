<?php
/**
 * Class VSArticleEntity
 * @category Module
 * @package Article
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.1
 * @since VCMS 7.0, Article 1.0
 */

class VSArticleEntity extends VSEntity
{
    private static $__instance = null;
    /**
     * Store article author. This usually just used for SEO author.
     * @var VSAdminEntity
     */
    private $__author   = null;
    private $__tagNames = [];
    /**
     * Store tags entity
     * @var [ key => value ]
     */
    private $__tags = [];

    protected $__products = [];
    private $__articles   = [];
    /**
     * View object.
     * @var VSArticleViewEntity
     */
    private $__tracking = null;
    /**
     * Store custom attributes and theirs values
     * @var [ key => value ]
     */
    private $__attributes  = [];
    private $__publishedAt = null;
    private $__review      = null;
    private $__logs        = [];
    private $__toc         = null;

    public function getContentWithToc() {
        $view = VSView::getInstance();
        $tocContent = $view->render('Article/toc', [
            'article' => $this
        ], false);

        $content = str_replace('[vs-toc]', $tocContent, $this->getContent());

        return $content;
    }

    private function __createToc()
    {
        $content = $this->getContent();
        $this->__toc = VSHTMLToc::createFromHTML($content);
        $this->setContent($this->__toc->replaceContent($content));

        return $this->__toc;
    }

    public function getToc()
    {
        if (null === $this->__toc) {
            $this->__createToc();
        }

        return $this->__toc;
    }

    public function getLogs()
    {
        return $this->__logs;
    }

    public function setLogs($logs)
    {
        $this->__logs = $logs;
    }

    public function addLog($log)
    {
        $this->__logs[] = $log;
    }

    public function review()
    {
        return $this->__review;
    }

    public function setReview(VSReview $review)
    {
        $this->__review = $review;

        return $this;
    }

    public function __toString()
    {
        return $this->getTitle();
    }

    public function getContent($length = null, $raw = false, $substr = '...')
    {
        $content = parent::getContent();

        if ($raw) {
            $content = VSString::stripTags($content);
        }

        if (null === $length) {
            return $content;
        }

        return VSString::safeTruncate($content, $length, $substr);
    }

    public function getIntro($length = null, $substr = '...')
    {
        $intro = parent::getIntro();

        if (null === $length) {
            return $intro;
        }

        return VSString::safeTruncate($intro, $length, $substr);
    }

    /**
     * Retrieve author profile
     *
     * @return VSProfileEntity|null
     */
    public function author():?VSProfileEntity
    {
        return $this->__author;
    }

    /**
     * Set author with specified profile
     *
     * @param VSProfileEntity $author
     * @return self
     */
    public function setAuthor(VSProfileEntity $author = null):self
    {
        $this->__author = $author;
        return $this;
    }

    public function tracking()
    {
        return $this->__tracking;
    }

    public function setTracking(VSEntity $tracking)
    {
        $this->__tracking = $tracking;

        return $this;
    }

    public function getTitleTag()
    {
        $titleTag = parent::getTitleTag();
        if (empty($titleTag)) {
            return $this->getTitle();
        }

        return $titleTag;
    }

    public function attributes()
    {
        return $this->__attributes;
    }

    public function attribute($key = '')
    {
        if (empty($key) || !isset($this->__attributes[$key])) {
            return null;
        }

        return $this->__attributes[$key];
    }

    public function addAttribute(VSAttribute $attribute)
    {
        $this->__attributes[$attribute->key()] = $attribute;
    }

    public function addAttributeItem($key = '', $item)
    {
        $this->__attributes[$key][$item->getId()] = $item;
    }

    public function hasArticles()
    {
        return !empty($this->__articles);
    }

    public function articles()
    {
        return $this->__articles;
    }

    public function addArticle(VSArticleEntity $article)
    {
        $this->__articles[$article->getId()] = $article;
    }

    public function addArticles($articles = [])
    {
        $this->__articles = $articles;
    }

    public function hasProducts()
    {
        return !empty($this->__products);
    }

    public function products()
    {
        return $this->__products;
    }

    public function addProducts($products = [])
    {
        if (empty($products)) {
            return;
        }

        $this->__products += $products;
    }

    public function addRelatedProduct(VSProductEntity $product)
    {
        $this->__products[$product->getId()] = $product;
    }

    /**
     * Check if this entity is new
     * @return boolean
     */
    public function isNew()
    {
        $module = VSRequest::vs(0);
        if (empty($module)) {
            $module = 'article';
        }

        $newDuration = VSSetting::s($module . '_new_duration', 7);
        $duration    = time() - $this->unixTime();
        if ($duration < $newDuration * 86400) {
            return true;
        }

        return false;
    }

    public function unixTime()
    {
        return strtotime($this->getPublishedAt());
    }

    public function getTagsString()
    {
        return implode(', ', $this->__tagNames);
    }

    public function addTagNames($tagNames = [])
    {
        if (!is_[$tagNames]) {
            return;
        }

        $this->__tagNames = array_merge($tagNames, $this->__tagNames);
    }

    public function getTags()
    {
        return $this->__tags;
    }

    public function addTags($tags = [])
    {
        if (!VSArray::valid($tags)) {
            return;
        }

        $this->__tags += $tags;
    }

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

    public function publishedAt()
    {
        if (null === $this->__publishedAt) {
            $this->__publishedAt = VSDateTime::createFromFormat(
                VSDateTime::DB_DATETIME, parent::getPublishedAt()
            );
        }

        return $this->__publishedAt;
    }

    public function getMetaDescription()
    {
        return $this->getDescription();
    }

    public function getMetaKeyword()
    {
        return $this->getKeyword();
    }

    public function parseBbcode($property = 'Content')
    {
        if (empty($property)) {
            return null;
        }

        if (VSModule::checkInstall('Bbcode')) {
            $modelBbcode = VSModel::load('Bbcode');
            $bbcodes     = $modelBbcode->getForParsing();

            if (!empty($bbcodes)) {
                $this->{"set$property"}(strtr($this->{"get$property"}(), $bbcodes));
            }
        }

        return $this->{"get$property"}();
    }
}
