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
        $this->model        = VSModel::getInstance()->load($this);
        $this->modelBackend = VSModelBackend::getInstance()->load('VSArticleModel');

        $this->modelFile     = VSFile::getInstance();
        $this->categoryModel = VSModel::getInstance()->load("VSCategoryModel");

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . "_nav", ucfirst(VSRequest::vs(0))), $link);
    }

    public function index()
    {
        $item       = $this->model->getFirst(VSRequest::vs(0));
        $categories = $this->categoryModel->getModuleCategories($this->request->vs(0));

        /*if ($item !== false && count($categories) == 1) {
        VSRedirect::r301(VSRequest::vs(0) . '/detail/' . $item->getId());
        }*/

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
            $data            = $this->model->getItem($id);
            $articleIds      = array($data->getId());
            $listCategories  = $data->getCategories();
            $articleCategory = reset($listCategories);

            // Getting related article
            if (VSSetting::s(VSRequest::vs(0) . '_public_show_related', 1)) {
                $limit = VSSetting::s(VSRequest::vs(0) . '_public_related_limit', 6);

                if ($articleCategory) {
                    $relatedArticles = $this->model->getSameCategory($data->getId(), false, $limit);
                } else {
                    $relatedArticles = $this->model->getByVirtual(array(VSRequest::vs(0)), $limit);
                }

                $articleIds = array_merge(array_keys($relatedArticles), $articleIds);

                $this->view->addGlobal('relatedArticles', $relatedArticles);
            }

            $arrData = array(
                'data' => $data,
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
            if ($articleCategory) {
                if (!$articleCategory->isRoot()) {
                    $this->view->addNav($articleCategory->getTitle(), $articleCategory->getItemSlug());
                }
            }

            $this->view->make($arrData);
        } catch (VSException $e) {
            VSDebug::logError($e->message());
            VSRedirect::to('/');
        }
    }
}
