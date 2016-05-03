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
        $this->model     = VSModel::getInstance()->load($this);
        $this->modelFile = VSFile::getInstance();
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . "_nav", ucfirst(VSRequest::vs(0))), VSRequest::vs(0));
    }

    public function index()
    {
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . "_nav", ucfirst(VSRequest::vs(0))), VSRequest::vs(0));

        $recentArticles = $this->model->virtualFilters(array(VSRequest::vs(0)))
            ->getRecent(VSSetting::s('article_recent_limit', 10));

        $articleIds = array_keys($recentArticles);

        $listFiles = VSFile::getInstance()->getRepresentative('Article', $articleIds);
        $this->view->render('article/home', array(
            "articles"    => $recentArticles,
            "listFiles"   => $listFiles,
            "moduleTitle" => $this->view->getModuleTitle($this),
        ));

    }

    public function category()
    {
        $id = $this->request->vs(2);
        // Get category
        $categoryModel = VSModel::getInstance()->load("Category");
        $category      = $categoryModel->getItem($id);

        // Breadcrumb & Meta
        if (VSSetting::s('global_show_breadcrumb', 1)) {
            $this->view->setTitle($category->getTitle());
            $this->view->setTitleTag($category->getTitleTag());
            $this->view->addNav($this->lang->t(VSRequest::vs(0) . "_nav", ucfirst(VSRequest::vs(0))), VSRequest::vs(0));
        }

        // Get articles
        $articleIds   = array();
        $limit        = VSSetting::s('article_category_limit', 10);
        $showCategory = VSSetting::s('article_list_show_category', 0);
        $articles     = $this->model->getByCategory(array($id), $limit, 0, $showCategory);
        $articleIds   = array_keys($articles);

        $listFiles = VSFile::getInstance()->getRepresentative('Article', $articleIds);
        $this->view->make(array(
            'category'  => $category,
            'articles'  => $articles,
            'listFiles' => $listFiles,
        ));
    }

    public function detail()
    {
        $id = $this->request->vs(2);

        try {
            // Getting item to view detail
            $data       = $this->model->getItem($id);
            $articleIds = array($data->getId());

            // Setting title & title tag
            $this->view->setTitle($data->getTitle());
            $this->view->setTitleTag($data->getTitleTag() ? $data->getTitleTag() : $data->getTitle());
            // $this->view->addNav($data->getTitle());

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

            // If product module installed then get products link to article id
            if (VSModule::checkInstall('product')) {
                $productModel                 = VSModel::getInstance()->load('Product');
                $arrData['listProducts']      = $productModel->getByObject($this, $data->getId());
                $arrData['listFilesProducts'] = $this->modelFile->getRepresentative('product', array_keys($arrData['listProducts']));
            }

            $arrData['listFiles'] = $this->modelFile->getRepresentative('article', $articleIds);

            $this->view->make($arrData);
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('/');
        }

    }
}
