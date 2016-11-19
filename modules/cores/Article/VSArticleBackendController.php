<?php
/**
 * Class VSArticleBackendController
 * @category Module
 * @package Article
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSArticleBackendController extends VSControllerBackend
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
        $this->model                      = VSModel::getInstance()->load($this);
        $this->categoryModel              = VSModel::getInstance()->load("VSCategoryModel");
        $this->categoryModel->dataSetting = VSSetting::s('article_category_data', 0);

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', 'Quản lý bài viết'), $link);
        $this->view->addGlobal('hasProduct', VSModule::checkInstall('product'));
    }

    public function postUpdateFieldCategory()
    {
        $id    = $this->request->post('pk');
        $name  = $this->request->post('name');
        $value = $this->request->post('value');

        try {
            $this->categoryModel->updateField($id, $name, $value);
            echo 'true';
        } catch (VSException $e) {
            echo $e->message();
        }
    }

    public function create()
    {
        $categories = $this->categoryModel->getModuleCategories($this->request->vs(0));

        $this->view->renderWithFile('Article/form', array(
            'categories' => $categories,
        ));
    }

    public function index()
    {
        $dataFilter = array(
            'author'   => $this->request->get('author'),
            'sort'     => $this->request->get('sort'),
            'order'    => $this->request->get('order'),
            'category' => $this->request->get('category'),
        );

        $list   = $this->model->getAll($dataFilter);
        $paging = $this->model->getPagingElements();

        $authorIds = array();
        foreach ($list as $article) {
            $authorIds[] = intval($article->getAuthorId());
        }
        $authorIds  = array_unique($authorIds);
        $adminModel = VSModel::getInstance()->load('Admin');
        $authors    = $adminModel->getAdmins($authorIds);
        $users      = $adminModel->getAll(true);

        $this->view->make(array(
            'list'      => $list,
            'paging'    => $paging,
            'authors'   => $authors,
            'users'     => $users,
            'listFiles' => VSFile::getInstance()->getRepresentative('article', array_keys($list)),
        ));
    }

    public function postNew()
    {
        // $this->validate->filterRules(array(
        //     'articles_content' => 'basic_tags',
        // ));

        $data = $this->validate->run($this->request->post(), array(
            'articles_title' => 'required',
            'articles_slug'  => 'required',
        ), false);

        $categories = $this->categoryModel->getModuleCategories($this->request->vs(0));

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->renderWithFile('Article/form', array(
                'data'       => $this->model->parseEntity($this->request->post()),
                'categories' => $categories,
            ));
            return;
        }

        $categoryIds = $this->request->post('articles_categories');
        if (!empty($categoryIds)) {
            $data['articles_categories'] = $categoryIds;
        }

        try {
            $articleId = $this->model->add($data);

            if ($articleId) {
                if ($listFileIds = $this->request->post('hd_file_article_ids')) {
                    VSFile::getInstance()->addData($listFileIds, 'article', $articleId);
                }

                if ($listFileIds = $this->request->post('hd_file_article_docs_ids')) {
                    VSFile::getInstance()->addData($listFileIds, 'article_docs', $articleId);
                }

                if (VSModule::checkInstall('product') && VSSetting::s(VSRequest::vs(0) . '_link_to_product', 0)) {
                    $listProductIds = VSRequest::post('list_products');
                    $productModel   = VSModel::getInstance()->load('Product');

                    $productModel->addObjects($this, $articleId, $listProductIds);
                }
            }

            $msg = $this->lang->t('article_add_success', "Thêm Bài viết mới thành công!");
            $this->setMessage($msg);
            VSRedirect::to('article' . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('Article/form', array(
                'data'       => $this->model->parseEntity($data),
                'list'       => $list,
                'paging'     => $paging,
                'categories' => $categories,
            ));
        }
    }

    public function search()
    {
        $title = $this->request->get('title');
        // Other filters
        $extra = array(
            'author' => $this->request->get('author'),
            'from'   => $this->request->get('from'),
            'to'     => $this->request->get('to')
        );

        try {
            if(VSSetting::s('article_separated_virtual_search',1)) {
                $extra['virtual'] = $this->request->vs(0);
            }

            $list = $this->model->search($title, array(), $extra);

            $paging     = array();
            $adminModel = VSModel::getInstance()->load('Admin');
            if (!empty($list)) {
                // Get authors
                $authorIds = array();
                foreach ($list as $article) {
                    $authorIds[] = intval($article->getAuthorId());
                }
                $authorIds = array_unique($authorIds);
                $authors   = $adminModel->getAdmins($authorIds);
                // Get paging
                $paging = $this->model->getPagingElements();
            }

            $users = $adminModel->getAll(true);

            $this->view->renderWithFile('article/index', array(
                'list'      => $list,
                'paging'    => $paging,
                'getParams' => array('title=' . $title, 'author=' . $extra['author'], 'from=' . $extra['from'], 'to=' . $extra['to']),
                'authors'   => $authors,
                'users'     => $users,
                'listFiles' => VSFile::getInstance()->getRepresentative('article', array_keys($list)),
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('article');
        }
    }

    public function edit()
    {
        $id = intval($this->request->vs(2));

        try {
            $data       = $this->model->getItem($id);
            $categories = $this->categoryModel->getModuleCategories($this->request->vs(0));
            $arrData    = array(
                'categories' => $categories,
                'data'       => $data,
                'edit'       => true,
                'listFiles'  => VSFile::getInstance()->getDataByListIds('article', $id),
            );
            $this->view->renderWithFile('Article/form', $arrData, $id);
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }

    public function postEdit()
    {
        $list       = $this->model->getAll();
        $categories = $this->categoryModel->getModuleCategories($this->request->vs(0));
        $paging     = $this->model->getPagingElements();

        // $this->validate->filterRules(array(
        //     'articles_content' => 'basic_tags',
        // ));

        $data = $this->validate->run($this->request->post(), array(
            'articles_title' => 'required',
            'articles_slug'  => 'required',
        ), false);

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('Article/form', array(
                'data'       => $this->model->parseEntity($this->request->post()),
                'list'       => $list,
                'categories' => $categories,
                'paging'     => $paging,
                'edit'       => true,
            ));
            return;
        }

        $categoryIds = $this->request->post('articles_categories');
        if (!empty($categoryIds)) {
            $data['articles_categories'] = $categoryIds;
        }

        $id    = $this->request->post('articles_id');
        $title = $this->request->post('articles_title');

        try {
            $data['articles_tags'] = $this->request->post('articles_tags');
            $this->model->edit($id, $data);

            if ($id) {
                if ($listFileIds = $this->request->post('hd_file_article_ids')) {
                    VSFile::getInstance()->addData($listFileIds, 'article', $id);
                }

                if ($listFileIds = $this->request->post('hd_file_article_docs_ids')) {
                    VSFile::getInstance()->addData($listFileIds, 'article_docs', $id);
                }

                if (VSModule::checkInstall('product') && VSSetting::s(VSRequest::vs(0) . '_link_to_product', 0)) {
                    $listProductIds = VSRequest::post('list_products');
                    $productModel   = VSModel::getInstance()->load('Product');

                    $productModel->addObjects($this, $articleId, $listProductIds);
                }
            }

            $msg = sprintf($this->lang->t('article_edit_success', "Bài viết %s (#%d) được cập nhật thành công!"), $title, $id);
            $this->setMessage($msg);
            VSRedirect::to('article' . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->renderWithFile('Article/form', array(
                'data'       => $data,
                'list'       => $list,
                'categories' => $categories,
                'paging'     => $paging,
                'edit'       => true,
            ), $id);
        }
    }
}
