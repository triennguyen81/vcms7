<?php
/**
 * Class VSProfilePublicController
 * @category Module
 * @package Profile
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5.4
 */

class VSProfilePublicController extends VSControllerPublic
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
        parent::__construct();
        $this->model = VSModel::load($this);

        // Module breadcrumb
        if (!empty(VSRequest::vs(0)) && VSSetting::s('profile_show_module_breadcrumb', 1)) {
            $this->view->addNav($this->lang->t('profile_nav', 'Hồ sơ'), 'profile');
        }
    }

    public function index() {
        $profiles = $this->model->getAll([
            'paging' => true,
            'limit' => VSSetting::s('profile_public_index_limit', 12)
        ]);
        
        $modelLink = VSModel::load($this->model, 'Link');
        $modelLink->loadByProfiles($profiles);

        VSFileHandler::requestFeatured('Profile', VSArray::keys($profiles));
        
        $this->view->setTitle($this->lang->t('profile_public_title', 'Hồ sơ'));
        $this->view->setTitleTag($this->lang->t('profile_public_title_tag', 'Hồ sơ'));
        $this->view->setMetaDescription($this->lang->t('profile_public_meta_description', 'Hồ sơ'));
        $this->view->setMetaKeyword($this->lang->t('profile_public_meta_keyword', 'Hồ sơ'));

        $this->view->make([ 'profiles' => $profiles ]);
    }

    public function detail() {
        $profileId = $this->request->vs(2);

        try {
            $profile = $this->model->getItem($profileId);
            // ddd(VSString::pageBreak($profile->getContent()));
            VSFileHandler::requestFeatured('Profile', [ $profile->getId() ]);
            
            $modelArticle = VSModel::load('Article');
            $articles = $modelArticle->getByAuthor($profile, [
                'modules' => VSString::explode(VSSetting::s('profile_article_filter_modules'),',')
            ]);

            VSFileHandler::requestFeatured('Article', VSArray::keys($articles));
            
            $this->view->addNav($profile->fullname(), $profile->getItemSlug());

            // Setting title & title tag
            $title = $profile->fullname();
            $this->view->setTitle($title);

            $titleTag = $profile->getTitleTag() ? $profile->getTitleTag() : $title;
            $this->view->setTitleTag($titleTag);
            // Generate meta description
            $metaDescription = $profile->getMetaDescription();
            // If user not input meta description, get profile introduction
            if (empty($metaDescription)) {
                $metaDescription = VSString::safeTruncate(
                    VSString::replaceHiddenLinebreak(
                        VSString::stripTags($profile->getIntro())
                    ), 320, ''
                );
            }

            // If user also not input introduction, cut it from the beginning of content
            if (empty($metaDescription)) {
                $metaDescription = VSString::safeTruncate(VSString::replaceHiddenLinebreak(
                    VSString::stripTags($profile->getContent()), 320, ''
                ));
            }

            // Facebook open graph markup
            if (VSSetting::s('facebook_enable_open_graph', 0)) {
                $og = VSFacebookOpenGraph::getInstance()->setType('profile')
                    ->setURL($canonical)->setTitle($titleTag)
                    ->setDescription($profile->getMetaDescription());
                $featuredImage = VSFileHandler::getFeaturedImageByObject('Profile', $profile->getId());
                if (false !== $featuredImage) {
                    $og->setImage($featuredImage->getURL());
                }

            }

            $this->view->setMetaDescription($metaDescription);
            $this->view->setMetaKeyword($profile->getKeyword());
            // Set canonical URL
            $canonical = BASE_URL . $profile->getItemSlug();
            $this->view->setCanonical($canonical, false);

            $this->view->make([
                'profile' => $profile,
                'articles' => $articles
            ]);
        }
        catch(VSException $e) {
            $this->error404();
        }
    }
}
