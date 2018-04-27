<?php
/**
 * Class VSThemeLoader.
 * This class go together with themes to differentiate loading for global parts or home page.
 * @category Theme
 * @package Theme
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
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
        $this->modelArticle  = VSModel::load('Article');
        $this->modelBanner   = VSModel::load('Banner');
    }
    public function initArticle()
    {
        if (VSRequest::vs(1) == 'download') {
            // require VS_VENDOR_PATH.'Mobile_Detect.php';
            // $detect = new Mobile_Detect;
            // if( $detect->isiOS() ){
            //      VSRedirect::to('https://itunes.apple.com/app/id1169038528');
            //  }

            //  if( $detect->isAndroidOS() ){
            //      VSRedirect::to('https://play.google.com/store/apps/details?id=banca.doithuong.online');
            //  }
            // VSRedirect::to('http://bancadoithuong.com');
        }
    }

    public function finalGlobalLoad($controller)
    {
        $articles = $this->modelArticle->getItems();
        if (!empty($articles)) {
            VSFileHandler::requestFeatured('Article', VSArray::keys($articles));
        }
    }

    public function globalLoad($controller)
    {
        if (!$controller instanceof VSControllerPublic) {
            throw new VSException(__METHOD__ . ' - This function can be only called from class inherit VSControllerPublic');
        }
        if (VSRequest::vs(1) == 'download') {
            require VS_VENDOR_PATH . 'Mobile_Detect.php';
            $detect = new Mobile_Detect;
            if ($detect->isiOS()) {
                VSRedirect::to('https://itunes.apple.com/app/id1161946045');
            }

            if ($detect->isAndroidOS()) {
                VSRedirect::to('https://play.google.com/store/apps/details?id=banca.doithuong.online');
            }
            //VSRedirect::to('http://bancadoithuong.com');
        }
    }

    public function home($controller)
    {
        if (!$controller instanceof VSFrontpagePublicController) {
            throw new VSException(__METHOD__ . ' - This function can be only called from VSFrontpagePublicController');
        }

        $banner = $this->modelBanner->publicGet('home_banners');
        if (false !== $banner) {
            VSFileHandler::request('Banner', $banner->getId());
        }

        $about          = $this->modelArticle->getItem(1);
        $recentArticles = $this->modelArticle->virtualFilters(array('news'))
            ->getRecent(VSSetting::s('news_home_limit', 4));

        // Set meta information
        // Title tag
        $titleTag = $controller->lang->t('home_title_tag', 'Game Bắn Cá Đổi Thưởng - Đổi Thẻ Cào - Đổi Xu');
        $controller->view->setTitleTag($titleTag);
        $controller->view->setMetaDescription($controller->lang->t('home_meta_description', 'Game bắn cá đổi Thẻ Cào, Xu, đổi Thưởng, , chơi trên các hệ điều hành khác nhau CỰC HOT với nhiều QUÀ TẶNG hấp dẫn, Nhanh tay Click chơi game và Trúng Thưởng!'));

        $controller->view->render('Frontpage/home', array(
            'banner'               => $banner,
            'about'                => $about,
            'recentArticles'       => $recentArticles
        ));
    }

    public function finalDetailArticle($controller) {
        $articleId = $controller->request->vs(2);

        $modelArticle = VSModel::load('Article');
        $article = $modelArticle->getItem($articleId);

        if(VSModule::checkInstall('Bbcode')) {
            $modelBbcode = VSModel::load('Bbcode');
            $bbcodes = $modelBbcode->getForParsing();
            $article->setContent(strtr($article->getContent(), $bbcodes));
        }

        // preg_match_all('<img (.*) \/>', $article->getContent(), $matches);ddd($matches);
        // $replacedContent = preg_replace('<img (.*) \/>', 'amp-img layout="responsive" $1></amp-img><noscript><img $1 /></noscript', $article->getContent());
        $replacedContent = str_replace('"uploads/','"/uploads/', $article->getContent());
        $replacedContent = str_replace('"wp-content/','"/wp-content/', $replacedContent);
        $replacedContent = str_replace('href="','href="'.VSURL::base(), $replacedContent);
        $replacedContent = str_replace('href="'.VSURL::base().'http://','href="http://', $replacedContent);
        $replacedContent = str_replace('href="'.VSURL::base().'https://','href="https://', $replacedContent);

        $replacedContent = VSGoogleAmp::convertHTML($replacedContent);
        $article->setContent($replacedContent);
    }
}
