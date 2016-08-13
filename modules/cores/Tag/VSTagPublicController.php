<?php
/**
 * Class VSTagPublicController
 * @category Module
 * @package Tag
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS GroupGroup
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
        $this->model = VSModel::getInstance()->load($this);

        // $this->__loadContent();
    }

    private function __getTemplatePath($moduleName = "")
    {
        $moduleName   = ucfirst($moduleName);
        $themePath    = VSView::getInstance()->getPath();
        $templatePath = $themePath . $moduleName . DS . 'tags' . VIEW_EXT;
        if (file_exists($templatePath)) {
            return $moduleName . DS . 'tags';
        }

        return "Tag" . DS . "tags";
    }

    private function __loadContent()
    {
        $moduleName = $this->request->vs(1);
        $tagSlug    = $this->request->vs(2);

        try {
            $tag = $this->model->getBySlug($tagSlug);
            $this->view->setTitleTag(empty($tag->getMetaTitle()) ? $tag->getName() : $tag->getMetaTitle());
            $contents = $this->model->getContents($moduleName, $tagSlug);

            $templatePath = $this->__getTemplatePath($moduleName);
            $listFiles    = VSFile::getInstance()->getRepresentative($moduleName, array_keys($contents));
            $this->view->render($templatePath, array(
                'tag'         => $tag,
                'tagContents' => $contents,
                'moduleName'  => $moduleName,
                'listFiles'   => $listFiles,
            ));
        } catch (VSException $e) {
            ddd($e->message());
        }
    }

    public function detail()
    {
        $moduleName = VSVirtual::getInstance()->revertPath($this->request->vs(2));
        $tagSlug    = $this->request->vs(3);

        try {
            $tag = $this->model->getBySlug($tagSlug);
            $this->view->setTitleTag(empty($tag->getMetaTitle()) ? $tag->getName() : $tag->getMetaTitle());
            $contents = $this->model->getContents($moduleName, $tagSlug, VSSetting::s(VSRequest::vs(2) . '_tag_pagesize', 12));

            $templatePath = $this->__getTemplatePath($moduleName);
            $listFiles    = VSFile::getInstance()->getRepresentative($moduleName, array_keys($contents));
            $this->view->render($templatePath, array(
                'tag'         => $tag,
                'tagContents' => $contents,
                'moduleName'  => $moduleName,
                'listFiles'   => $listFiles,
                'paging'      => $this->model->getPagingElements(),
            ));
        } catch (VSException $e) {
            ddd($e->message());
        }
    }
}
