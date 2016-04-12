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
        $this->modelCategory = VSModel::getInstance()->load("VSCategoryModel");
        $this->modelFile     = VSFile::getInstance();
        $this->modelFileData = VSModel::getInstance()->load($this->modelFile, "VSFileDataModel");
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . "_nav", ucfirst(VSRequest::vs(0))), VSRequest::vs(0));
    }

    public function index()
    {
        $this->view->render('article/home', array());
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . "_nav", ucfirst(VSRequest::vs(0))), VSRequest::vs(0));
    }

    public function category()
    {
        $slug = $this->request->vs(2);

        $articles = $this->modelCategory->getItemsBySlug("Article", $slug);
        $this->view->setTitle($articles);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . "_nav", ucfirst(VSRequest::vs(0))), VSRequest::vs(0));
        $items = array();

        foreach ($articles as $key => $row) {
            $items[] = $row['categories_objects_item_id'];
        }

        $articles = array();
        foreach ($items as $key => $row) {
            $item                     = $this->model->getItem($row);
            $articles[$item->getId()] = $item;
        }

        $fileData = $this->modelFileData->getDataByItemIds('Article', array_keys($articles));
        //s($fileData);exit;

        $this->view->make(array(
            'list'      => $articles,
            'listImage' => $fileData,
        ));
    }

    public function detail()
    {
        $id = $this->request->vs(2);

        try {
            // Getting item to view detail
            $data = $this->model->getItem($id);
            $articleIds = array($data->getId());

            // Setting title & title tag
            $this->view->setTitle($data->getTitle());
            $titleTag = $data->getTitleTag() ? $data->getTitleTag() : $data->getTitle();
            $this->view->setTitleTag($titleTag);
            // Set breadcrumb
            if(VSSetting::s('global_show_breadcrumb',1))
                $this->view->addNav($this->lang->t(VSRequest::vs(0) . "_nav", ucfirst(VSRequest::vs(0))), VSRequest::vs(0));
            // Getting related article
            if(VSSetting::s('article_show_related',1)) {
                $limit = VSSetting::s('article_related_limit',6);
                $relatedArticles = $this->model->getSameCategory($data->getId(),false,$limit);
                $this->view->addGlobal('relatedArticles',$relatedArticles);
                $articleIds = array_merge(array_keys($relatedArticles),$articleIds);
            }
            // Getting recent by specific categories
            if(VSSetting::s('article_show_recent_by_category')) {
                $categoryIds = VSSetting::s("article_category_recent","0");
                $limit = VSSetting::s("article_category_recent_limit",10);
                $recentArticles = $this->model->getByCategory(explode(",",$categoryIds),$limit);
                $this->view->addGlobal('recentByCategories',$recentArticles);
                $articleIds = array_merge(array_keys($recentArticles),$articleIds);
            }

            if(VSSetting::s('article_show_category_in_detail',1)) {
                $category = VSCategory::getInstance();
                $this->view->addGlobal('category',$category);
            }

            $listFiles = VSFile::getInstance()->getRepresentative('Article', $articleIds);

            $this->view->make(array(
                'data'      => $data,
                'relatedArticles' => $relatedArticles,
                'listFiles' => $listFiles,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('/');
        }

    }
}
