<?php
/**
 * Class VSArticlePublicController
 * @category Module
 * @package Article
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Nam Nguyen (nam.nv@vietsol.net)
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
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
        $this->model        = VSModel::getInstance()->load($this);
        $this->modelBackend = VSModelBackend::getInstance()->load('VSArticleModel');

        $this->modelFile     = VSFile::getInstance();
        $this->categoryModel = VSModel::getInstance()->load("VSCategoryModel");

        if (VSSetting::s($this->request->vs(0) . "_show_module_breadcrumb", 1)) {
            $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : $this->request->vs(0);
            $this->view->addNav($this->lang->t($this->request->vs(0) . "_nav", ucfirst($this->request->vs(0))), $link);
        }
    }

    /**
     * Index action.
     */
    public function index()
    {
        $categories = array();
        $limit = VSSetting::s($this->request->vs(0) . '_public_index_limit', 10);
        if (VSSetting::s($this->request->vs(0) . '_public_view_index_by', 'category') == 'category') {
            $categories = $this->categoryModel->getModuleCategories($this->request->vs(0));
            // Remove root category
            VSArray::shift($categories);
            $articles = $this->model->loadForCategories($categories,$limit);
        } else {
            // Getting recent articles
            $articles = $this->model->virtualFilters(array($this->request->vs(0)))
                ->getRecent($limit);
        }

        $articleImgs = VSFile::getInstance()->getRepresentative('article', array_keys($articles));

        $this->view->setTitle($this->lang->t($this->request->vs(0) . '_public_title', 'Bài viết'));
        $this->view->setTitleTag($this->lang->t($this->request->vs(0) . '_public_title_tag', 'Bài viết'));
        $this->view->setMetaDescription($this->lang->t($this->request->vs(0) . '_public_meta_description', 'Bài viết'));
        $this->view->setMetaKeyword($this->lang->t($this->request->vs(0) . '_public_meta_keyword', 'bài viết, bai viet'));
        $this->view->render('Article/home', array(
            "articles"    => $articles,
            "articleImgs" => $articleImgs,
            'categories'  => $categories
        ));

    }

    public function category()
    {
        $id        = intval($this->request->vs(2));
        $category  = $this->categoryModel->getItem($id);
        $articles  = $this->model->getByCategories(array($id), VSSetting::s($this->request->vs(0) . '_public_category_limit', 8));
        $articleImgs = VSFile::getInstance()->getRepresentative('article', array_keys($articles));

        $this->view->setTitle($category->getTitle());
        $this->view->setTitleTag($category->getTitleTag());
        $this->view->make(array(
            'category'  => $category,
            'articles'  => $articles,
            'articleImgs' => $articleImgs,
        ));
    }

    /**
     * View article detail.
     */
    public function detail()
    {
        $id = intval($this->request->vs(2));

        try {
            // Getting item to view detail
            $data            = $this->model->getItem($id);
            $articleIds      = array($data->getId());
            $listCategories  = $data->getParents();
            $articleCategory = array();

            if (!empty($listCategories)) {
                $articleCategory = reset($listCategories);
            }

            // Getting related article
            if (VSSetting::s($this->request->vs(0) . '_public_show_related', 1)) {
                $limit = VSSetting::s($this->request->vs(0) . '_public_related_limit', 6);

                if ($articleCategory) {
                    $relatedArticles = $this->model->getSameCategory($id, false, $limit);
                } else {
                    $relatedArticles = $this->model->virtualFilters(array($this->request->vs(0)))->getRecent($limit);
                }

                $articleIds = array_merge(array_keys($relatedArticles), $articleIds);

                $this->view->addGlobal('relatedArticles', $relatedArticles);
            }

            $arrData = array(
                'data' => $data,
            );

            $arrData['listFiles']        = $this->modelFile->getRepresentative('article', $articleIds);
            $arrData['listArticleFiles'] = $this->modelFile->getDataByListIds('article', $data->getId());

            // Setting title & title tag
            $this->view->setTitle($data->getTitle());
            $this->view->setTitleTag($data->getTitleTag() ? $data->getTitleTag() : $data->getTitle());
            // $this->view->setMetaDescription($category->getDescription());
            // $this->view->setMetaKeyword($category->getKeyword());
            if ($articleCategory) {
                if (!$articleCategory->isRoot()) {
                    $this->view->addNav($articleCategory->getTitle(), $articleCategory->getItemSlug());
                }
            }

            $this->view->addNav($data->getTitle(), $data->getItemSlug());

            $this->view->make($arrData);
        } catch (VSException $e) {
            VSDebug::logError($e->message());
            VSRedirect::to('/');
        }
    }

    public function postSearch()
    {
        $kw   = $this->request->post('kw');
        $cate = $this->request->post('cate');

        VSSession::set($this->request->vs(0) . '_search_keyword', $kw);
        VSRedirect::to($this->request->vs(0) . '/searching');
    }

    public function searching()
    {
        $searchKw = VSSession::get($this->request->vs(0) . '_search_keyword');

        try {
            $data = $this->model->searchTitle($searchKw);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        if (count($data) > 0) {
            $this->setMessage(sprintf($this->lang->t('article_search_success', 'Tìm được %d bài viết.'), count($data)));
        } else {
            $this->setMessage($this->lang->t('article_find_not_found', 'Không có bài viết nào phù hợp với yêu cầu tìm kiếm.'));
        }

        $paging = $this->model->getPagingElements();

        $this->view->addGlobal('articleSearchKeyword', $searchKw);
        $this->view->renderWithFile('Article/searching', array(
            'articles'  => $data,
            'listFiles' => $this->modelFile->getRepresentative('article', array_keys($data)),
        ));
    }
}
