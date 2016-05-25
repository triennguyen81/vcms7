<<<<<<< HEAD
<?php
/**
 * Class VSArticlePublicController
 * @author Nam Nguyen (nam.nv@vietsol.net)
 */

class VSArticlePublicController extends VSControllerPublic
{
    private static $__instance = null;
    public $model;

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
        $this->model         = VSModel::getInstance()->load($this);
        $this->modelFile     = VSFile::getInstance();
        $this->categoryModel = VSModel::getInstance()->load("VSCategoryModel");

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . "_nav", ucfirst(VSRequest::vs(0))), $link);
    }

    public function index()
    {
        // ddd('dadsa');
        // $item       = $this->model->getFirst(VSRequest::vs(0));
        // $categories = $this->categoryModel->getModuleCategories($this->request->vs(0));

        // if ($item !== false && count($categories) == 1) {
        //     VSRedirect::r301(VSRequest::vs(0) . '/detail/' . $item->getId());
        // }

         // $recentArticles = $this->model->virtualFilters(array(VSRequest::vs(0)))->getRecent(VSSetting::s(VSRequest::vs(0).'_limit', 10));
        $recentArticles = $this->model->getAll();

        $listFiles      = VSFile::getInstance()->getRepresentative('article', array_keys($recentArticles));
        $paging = $this->model->getPagingElements();
        // ddd($paging);
        $this->view->setTitle($this->lang->t(VSRequest::vs(0) . '_public_title', 'Bài viết'));
        $this->view->setTitleTag($this->lang->t(VSRequest::vs(0) . '_public_title_tag', 'Bài viết'));
        $this->view->setMetaDescription($this->lang->t(VSRequest::vs(0) . '_public_meta_description', 'Bài viết'));
        $this->view->setMetaKeyword($this->lang->t(VSRequest::vs(0) . '_public_meta_keyword', 'bài viết, bai viet'));
        $this->view->render('Article/home', array(
            "articles"    => $recentArticles,
            "listFiles"   => $listFiles,
            "moduleTitle" => $this->view->getModuleTitle($this),
            'paging'    => $this->model->getPagingElements(),
        ));

    }

    public function category()
    {
        $id       = intval($this->request->vs(2));
        $category = $this->categoryModel->getItem($id);

        // Get articles
        $articleIds = array();
        $limit      = VSSetting::s(VSRequest::vs(0) . '_category_public_limit', 8);
        // $showCategory = VSSetting::s(VSRequest::vs(0) . '_list_show_category', 0);
        $articles   = $this->model->getByCategory(array($id), $limit);
        $articleIds = array_keys($articles);
        $listFiles  = VSFile::getInstance()->getRepresentative('Article', $articleIds);
        $this->view->setTitle($category->getTitle());
        $this->view->setTitleTag($category->getTitleTag());
        $this->view->make(array(
            'category'  => $category,
            'articles'  => $articles,
            'listFiles' => $listFiles,
            'paging'    => $this->model->getPagingElements(),

        ));
    }

    public function detail()
    {
        $id = $this->request->vs(2);

        try {
            // Getting item to view detail
            $data       = $this->model->getItem($id);
            $category   = current($data->getCategories());
            $articleIds = array($data->getId());

            // Getting related article
            if (VSSetting::s('article_show_related', 1)) {
                $limit           = VSSetting::s('article_related_limit', 6);
                $relatedArticles = $this->model->getSameCategory($data->getId(), false, $limit);
                $this->view->addGlobal('relatedArticles', $relatedArticles);
                $articleIds = array_merge(array_keys($relatedArticles), $articleIds);

            }

            $arrData = array(
                'data'            => $data,
                'relatedArticles' => $relatedArticles,

            );

            //Get all article
            $requestModule = $this->request->vs(0);
            $listItem      = $this->model->getItemByObject(array($requestModule), VSSetting::s('article_show_recent_by_category', 10));
            // If product module installed then get products link to article id
            if (VSModule::checkInstall('product')) {
                $productModel                 = VSModel::getInstance()->load('Product');
                $arrData['listProducts']      = $productModel->getByObject($this, $data->getId());
                $arrData['listFilesProducts'] = $this->modelFile->getRepresentative('product', array_keys($arrData['listProducts']));
            }

            $arrData['listFiles']        = $this->modelFile->getRepresentative('article', $articleIds);
            $arrData['listArticleFiles'] = $this->modelFile->getDataByListIds('article', $data->getId());
            $arrData['listArticle']      = $listItem;

            // Setting title & title tag
            $this->view->setTitle($data->getTitle());
            $this->view->setTitleTag($data->getTitleTag() ? $data->getTitleTag() : $data->getTitle());
            $this->view->setMetaDescription($data->getMetaDescription());
            $this->view->setMetaKeyword($data->getMetaKeyword());
            if (!$category->isRoot()) {
                $this->view->addNav($category->getTitle(), $category->getItemSlug());
            }
            $this->view->make($arrData);
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('/');
        }
    }
}
=======
<?php
/**
 * Class VSArticlePublicController
 * @author Nam Nguyen (nam.nv@vietsol.net)
 */

class VSArticlePublicController extends VSControllerPublic
{
    private static $__instance = null;
    public $model;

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
        $this->model         = VSModel::getInstance()->load($this);
        $this->modelFile     = VSFile::getInstance();
        $this->categoryModel = VSModel::getInstance()->load("VSCategoryModel");

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . "_nav", ucfirst(VSRequest::vs(0))), $link);
    }

    public function index()
    {
        $item       = $this->model->getFirst(VSRequest::vs(0));
        $categories = $this->categoryModel->getModuleCategories($this->request->vs(0));

        if ($item !== false && count($categories) == 1) {
            VSRedirect::r301(VSRequest::vs(0) . '/detail/' . $item->getId());
        }

        $rootCate     = reset($categories);
        $listArticles = $this->model->getByCategory(array($rootCate->getId()), VSSetting::s(VSRequest::vs(0) . '_category_public_limit', 8));
        $listFiles    = VSFile::getInstance()->getRepresentative('article', array_keys($listArticles));

        $this->view->setTitle($this->lang->t(VSRequest::vs(0) . '_public_title', 'Bài viết'));
        $this->view->setTitleTag($this->lang->t(VSRequest::vs(0) . '_public_title_tag', 'Bài viết'));
        $this->view->setMetaDescription($this->lang->t(VSRequest::vs(0) . '_public_meta_description', 'Bài viết'));
        $this->view->setMetaKeyword($this->lang->t(VSRequest::vs(0) . '_public_meta_keyword', 'bài viết, bai viet'));
        $this->view->render('Article/home', array(
            "articles"    => $listArticles,
            "listFiles"   => $listFiles,
            "moduleTitle" => $this->view->getModuleTitle($this),
            'paging'      => $this->model->getPagingElements(),
        ));

    }

    public function category()
    {
        $id        = intval($this->request->vs(2));
        $category  = $this->categoryModel->getItem($id);
        $articles  = $this->model->getByCategory(array($id), VSSetting::s(VSRequest::vs(0) . '_category_public_limit', 8));
        $listFiles = VSFile::getInstance()->getRepresentative('article', array_keys($articles));

        $this->view->setTitle($category->getTitle());
        $this->view->setTitleTag($category->getTitleTag());
        $this->view->make(array(
            'category'  => $category,
            'articles'  => $articles,
            'listFiles' => $listFiles,
            'paging'    => $this->model->getPagingElements(),
        ));
    }

    public function detail()
    {
        $id = $this->request->vs(2);

        try {
            // Getting item to view detail
            $data       = $this->model->getItem($id);
            $category   = current($data->getCategories());
            $articleIds = array($data->getId());

            // Getting related article
            if (VSSetting::s('article_show_related', 1)) {
                $limit           = VSSetting::s('article_related_limit', 6);
                $relatedArticles = $this->model->getSameCategory($data->getId(), false, $limit);
                $articleIds      = array_merge(array_keys($relatedArticles), $articleIds);

                $this->view->addGlobal('relatedArticles', $relatedArticles);
            }

            $arrData = array(
                'data'            => $data,
                'relatedArticles' => $relatedArticles,
            );

            // If product module installed then get products link to article id
            if (VSModule::checkInstall('product')) {
                $productModel                 = VSModel::getInstance()->load('Product');
                $arrData['listProducts']      = $productModel->getByObject($this, $data->getId());
                $arrData['listFilesProducts'] = $this->modelFile->getRepresentative('product', array_keys($arrData['listProducts']));
            }

            $arrData['listFiles']        = $this->modelFile->getRepresentative('article', $articleIds);
            $arrData['listArticleFiles'] = $this->modelFile->getDataByListIds('article', $data->getId());

            // Setting title & title tag
            $this->view->setTitle($data->getTitle());
            $this->view->setTitleTag($data->getTitleTag() ? $data->getTitleTag() : $data->getTitle());
            $this->view->setMetaDescription($data->getMetaDescription());
            $this->view->setMetaKeyword($data->getMetaKeyword());
            if (!$category->isRoot()) {
                $this->view->addNav($category->getTitle(), $category->getItemSlug());
            }
            $this->view->make($arrData);
        } catch (VSException $e) {
            VSDebug::logError($e->message());
            VSRedirect::to('/');
        }
    }
}
>>>>>>> 64722b36a35888b47a721b046d85af430aa1a85f
