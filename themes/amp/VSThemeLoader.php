<?php
/**
 * Class VSThemeLoader.
 * This class go together with themes to differentiate loading for global parts or home page.
 * @category Theme
 * @package Theme
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSThemeLoader
{
    private static $__instance;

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

    private function __construct()
    {
        $this->modelBanner  = VSModel::load('Banner');
        $this->modelArticle = VSModel::load('Article');
    }

    public function finalProfile($controller) {
        $this->__loadSidebarHighlightArticles($controller);

        // Load right banners
        $this->modelBanner->loadByKey('banner_home_right_ads', 'bannerHomeRightAds');
    }

    private function __parseAMP($article) {
        $replacedContent = str_replace('"uploads/','"'.VSURL::base().'uploads/', $article->getContent());
        $replacedContent = str_replace('"wp-content/','"'.VSURL::base().'/wp-content/', $replacedContent);
        $replacedContent = str_replace('href="','href="'.VSURL::base(), $replacedContent);
        $replacedContent = str_replace('href="'.VSURL::base().'http://','href="http://', $replacedContent);
        $replacedContent = str_replace('href="'.VSURL::base().'https://','href="https://', $replacedContent);

        $replacedContent = VSGoogleAmp::convertHTML($replacedContent);
        $article->setContent($replacedContent);
    }

    public function finalDetailArticle($controller) {
        $articleId = VSRequest::vs(2);
        $article = $this->modelArticle->getItem($articleId);

        $htmlTags = [];

        // for($i = 1; $i <= 6; $i++) {
        //     foreach($dom->getElementsByTag('h'.$i) as $tag) {ddd($tag);
        //         $text = strip_tags($tag->innerHtml());
        //         if(empty(trim($text))) continue;
        //
        //         $slug = VSString::slugify($text);
        //         if(empty($slug)) continue;
        //
        //         $tag->setAttribute('id', $slug);
        //         $htmlTags[] = [
        //             'level' => $i,
        //             'text' => $text,
        //             'slug' => $slug
        //         ];
        //     }
        // }
        // Grabbing list of heading tags
        $tagSlugs = [];
        preg_match_all('#<h([1-6]).*?>(.+?)</h\1>#is', $article->getContent(), $matches);
        // ddd($matches);
        foreach($matches[0] as $i => $tag) {
            $text = VSHTML::decode(strip_tags($tag));
            if(empty(trim($text))) continue;

            $slug = VSString::slugify($text);
            if(empty($slug)) continue;

            // $tag->setAttribute('id', $slug);
            $tagLevel = $matches[1][$i];
            $htmlTags[] = [
                'level' => $tagLevel,
                'text' => $text,
                'slug' => $slug
            ];

            $tagSlugs[$tagLevel][] = $slug;
        }

        $dom = VSHTML::domLoad($article->getContent());
        foreach($tagSlugs as $level => $slugs) {
            $count = 0;
            foreach($dom->getElementsByTag('h'.$level) as $tag) {
                // ddd($slugs);
                $tag->setAttribute('id', $slugs[$count]);
                $count++;
            }
        }

        foreach($dom->getElementsByTag('img') as $tag) {
            if(!empty($tag->getAttribute('width')) && !empty($tag->getAttribute('height'))) continue;
            
            $tag->removeAttribute('width');
            $tag->removeAttribute('height');
        }

        $article->setContent($dom->__toString());
        $controller->view->addGlobal('toc', $htmlTags);

        if(VSModule::checkInstall('Bbcode')) {
            $modelBbcode = VSModel::load('Bbcode');
            $bbcodes = $modelBbcode->getForParsing();
            $article->setContent(strtr($article->getContent(), $bbcodes));
        }

        $this->__parseAMP($article);
    }

    public function finalSearchArticle($controller) {
        $this->__loadSidebarHighlightArticles($controller);
        // Load right banners
        $this->modelBanner->loadByKey('banner_home_right_ads', 'bannerHomeRightAds');
    }

    public function finalDetailTag($controller) {
        $this->__loadSidebarHighlightArticles($controller);

        // Load right banners
        $this->modelBanner->loadByKey('banner_home_right_ads', 'bannerHomeRightAds');
    }

    public function finalCategoryArticle($controller) {
        $this->__loadSidebarHighlightArticles($controller);

        $categoryId = VSRequest::vs(2);
        if(!empty($categoryId)) {
            try {
                $modelCategory = VSModel::load('Category');
                $category = $modelCategory->getItem($categoryId);
                // Load right banners
        		$this->modelBanner->loadByKey('banner_category_right_ads', 'bannerRightAds');
            }
            catch(VSException $e) {}
        }
        // Load right banners
        $this->modelBanner->loadByKey('banner_home_right_ads', 'bannerHomeRightAds');
    }

    public function globalLoad($controller)
    {
        $this->modelBanner->loadByKey('banner_header_ads', 'bannerHeaderAds');
		// Load recent news
        $recentArticles = $this->modelArticle->virtualFilters(['Article'])
            ->getRecent(VSSetting::s('footer_recent_article_limit', 3), 'Article');
		$controller->view->addGlobal('footerRecentArticles', $recentArticles);
		// Load highlight articles
        $highlightArticles = $this->modelArticle->getByStatus(VSArticleStatus::HIGHLIGHT, [
            'modules' => ['Article'],
            'limit'   => VSSetting::s('footer_highlight_article_limit', 3),
        ]);
		$controller->view->addGlobal('footerHiglightArticles', $highlightArticles);

		VSFileHandler::requestFeatured('Article', VSArray::unique(VSArray::merge(
            VSArray::keys($highlightArticles), VSArray::keys($recentArticles)
        )));
    }

    public function __loadSidebarHighlightArticles($controller) {
        // Load highlight articles
        $highlightArticles = $this->modelArticle->getByStatus(VSArticleStatus::HIGHLIGHT, [
            'modules' => ['Article'],
            'limit'   => VSSetting::s('home_highlight_article_limit', 10),
        ]);

        $controller->view->addGlobal('highlightArticles', $highlightArticles);

        VSFileHandler::requestFeatured('Article', VSArray::unique(VSArray::merge(
            VSArray::keys($highlightArticles)
        )));
    }

    public function home($controller)
    {
        // Load hight article
        $homeArticles = $this->modelArticle->getByStatus(VSArticleStatus::ON_HOME, [
            'modules' => ['Article'],
            'limit'   => VSSetting::s('home_home_article_limit', 3),
        ]);

        // Load recent news
        $recentArticles = $this->modelArticle->virtualFilters(['Article'])
            ->getRecent(VSSetting::s('home_recent_article_limit', 5), 'Article');

        // Load news by categories
        $modelCategory      = VSModel::load('Category');
        $topLevelCategories = $modelCategory->getModuleTopLevelCategories('Article');
        $categorizedArticles = $this->modelArticle->loadByCategories($topLevelCategories, [
            'limit' => VSSetting::s('home_category_article_limit', 4)
        ]);

		// Load highlight articles
        $this->__loadSidebarHighlightArticles($controller);

        VSFileHandler::requestFeatured('Article', VSArray::unique(VSArray::merge(
            VSArray::keys($homeArticles), VSArray::keys($recentArticles), VSArray::keys($categorizedArticles)
        )));

		// Load right banners
		$this->modelBanner->loadByKey('banner_home_right_ads', 'bannerRightAds');

        $controller->view->render('Frontpage/index', [
			'homeArticles' => $homeArticles,
            'recentArticles'     => $recentArticles,
            'topLevelCategories' => $topLevelCategories,
        ]);
    }

}
