<?php
/**
 * Class VSTagPublicController
 * @category Module
 * @package Tag
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS GroupGroup
 * @version 1.0
 */
class VSTagPublicController extends VSControllerPublic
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
    }

    private function __getTemplatePath($moduleName = '')
    {
        $moduleName   = ucfirst($moduleName);
        $themePath    = VSView::getInstance()->getPath();
        $templatePath = $themePath . $moduleName . DS . 'tag.detail' . VIEW_EXT;
        if (file_exists($templatePath)) {
            return $moduleName . '/tag.detail';
        }

        return 'Tag/detail';
    }

    public function detail()
    {
        $moduleName = VSVirtual::getInstance()->revertPath($this->request->vs(2));
        $tagSlug    = $this->request->vs(3);

        try {
            $tag = $this->model->getBySlug($tagSlug);

            // Load attribute for this category
            if (VSSetting::s('tag_allow_select_attribute', 0)) {
                $modelAttribute = VSModel::load('Attribute');
                $modelAttribute->loadByObjects([$tag->getId() => $tag]);
            }

            $titleTag = $tag->getTitleTag();
            if (empty($titleTag)) {
                $titleTag = $this->lang->t(VSRequest::vs(2) . '_tag_title_tag_prefix', 'Chủ đề: ')
                . $tag->getName();
            }

            $this->view->setTitleTag($titleTag);

            // Generate meta description
            $metaDescription = $tag->getMetaDescription();
            // If user not input meta description, get article introduction
            if (empty($metaDescription)) {
                $metaDescription = VSString::stripTags($tag->getDescription());
            }

            // If user also not input introduction, cut it from the beginning of content
            if (empty($metaDescription)) {
                $metaDescription = VSString::safeTruncate(
                    VSString::stripTags($tag->getContent()), 320, ''
                );
            }
            if (empty($metaDescription)) {
                $metaDescription = $titleTag . " - " . $this->lang->t('seo_default_meta_description', 'Viet Solution');
            }
            $this->view->setMetaDescription($metaDescription);

            $contents = $this->model->getContents($moduleName, $tagSlug, [
                'limit' => VSSetting::s(VSRequest::vs(2) . '_tag_public_limit', 12),
            ]);

            $templatePath = $this->__getTemplatePath($moduleName);
            VSFileHandler::requestFeatured(VSString::ucFirst($moduleName), VSArray::keys($contents));
            // For breadcrumb
            $tagPath = VSString::toLower(VSPath::getInstance()->getAlias('tag/detail/' . $moduleName));
            $this->view->addNav($tag->getName(), $tagPath . '/' . $tag->getSlug());
            $canonical = VSURL::base() . $tagPath . '/' . $tag->getSlug();
            $this->view->setCanonical();

            // Get tags
            $tags = [];
            if(VSSetting::s('tag_public_detail_load_tags',0)) {
                $modelTag = VSModel::load('Tag');
                $tags     = $modelTag->getPopular(VSSetting::s('tag_public_detail_tags_limit', 10));
            }

            // Facebook open graph markup
            if (VSSetting::s('facebook_enable_open_graph', 0)) {
                $og = VSFacebookOpenGraph::getInstance()->setType('website')
                    ->setURL($canonical)->setTitle($titleTag)
                    ->setDescription($metaDescription);
                $featuredImage = VSFileHandler::getFeaturedImageByObject('Tag', $tag->getId());
                if (false !== $featuredImage) {
                    $og->setImage($featuredImage->getThumbURL(1200, 628, 2));
                }
            }

            $this->view->render($templatePath, [
                'tag'         => $tag,
                'tagContents' => $contents,
                'moduleName'  => $moduleName,
                'tags'        => $tags,
            ]);
        } catch (VSException $e) {
            $this->error404();
        }
    }
}
