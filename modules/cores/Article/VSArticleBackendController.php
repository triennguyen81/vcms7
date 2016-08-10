<?php
/**
 * Class VSArticleBackendController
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
        $authorIds = array_unique($authorIds);
        $adminModel = VSModel::getInstance()->load('Admin');
        $authors   = $adminModel->getAdmins($authorIds);
        $users = $adminModel->getAll(true);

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
                'data'       => $this->model->getEntity($this->request->post()),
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
            }

            $msg = $this->lang->t('article_add_success', "Thêm Bài viết mới thành công!");
            $this->setMessage($msg);
            VSRedirect::to('article' . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('Article/form', array(
                'data'       => $this->model->getEntity($data),
                'list'       => $list,
                'paging'     => $paging,
                'categories' => $categories,
            ));
        }
    }

    public function search()
    {
        $title = $this->request->get('title');
        $author = $this->request->get('author');
        $from = VSDatetime::getDateTimeString(
            VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $this->request->get('from').' 00:00:00');
        $to = VSDatetime::getDateTimeString(
            VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $this->request->get('to').' 24:00:00');

        try {
            // If title is not empty, using fulltext search for title
            if(!empty($title)) {
                if(strlen($title) < 4) {
                    $this->setErrors($this->lang->t('article_filter_title_length',"Bạn phải nhập vào ít nhất 4 ký tự cho tiêu đề"));
                    VSRedirect::to('article');
                }

                // Other filters
                $extra = array(
                    'author_id' => $author,
                    'published_at >=' => $from,
                    'published_at <=' => $to,
                    'lang' => $this->lang->getContentLanguage()->getCode()
                );

                $list   = $this->model->search($title,array(),$extra);
            }
            else {
                if(empty($author) && empty($from) && empty($to)) {
                    $this->setErrors($this->lang->t('article_filter_empty',"Bạn không có lựa chọn nào, hệ thống hiển thị tất cả bài viết"));
                    VSRedirect::to('article');
                }

                $where = array('articles_lang =' => $this->lang->getContentLanguage()->getCode());
                $elms = array();
                if(!empty($author)) $where['AND articles_author_id ='] = $author;
                if(!empty($from)) $where['AND articles_published_at >='] = $from;
                if(!empty($to)) $where['AND articles_published_at <='] = $to;

                $elms['where'] = $where;
                $elms['order'] = 'articles_published_at DESC';
                $articles = $this->model->getPaging($elms);

                $list = array();
                foreach($articles as $data) {
                    $article = $this->model->getEntity($data);
                    $list[$article->getId()] = $article;
                }
            }

            $paging = array();
            $categories = array();
            $adminModel = VSModel::getInstance()->load('Admin');
            if(!empty($list)) {
                // Get categories
                $categoryModel       = VSModel::getInstance()->load('Category');
                $categoryObjectModel = VSModel::getInstance()->load($categoryModel, "Object");
                $requestModule = VSRequest::vs(0);
                $categories    = array();
                if (!empty($requestModule)) {
                    $categories                             = $categoryModel->getModuleCategories($requestModule);
                }
                $categoryObjectModel->addCategoriesToItems($list,$categories);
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
                'list'       => $list,
                'paging'     => $paging,
                'getParams'  => array('title='.$title,'author='.$author,'from='.$from,'to='.$to),
                'categories' => $categories,
                'authors'    => $authors,
                'users'      => $users,
                'listFiles'  => VSFile::getInstance()->getRepresentative('article', array_keys($list)),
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
                'data'       => $this->model->getEntity($this->request->post()),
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
            $this->model->edit($id, $data);

            if ($id) {
                if ($listFileIds = $this->request->post('hd_file_article_ids')) {
                    VSFile::getInstance()->addData($listFileIds, 'article', $id);
                }

                if (VSModule::checkInstall('product')) {
                    $listProductIds = $this->request->post('list_products');
                    $productModel   = VSModel::getInstance()->load('Product');

                    $productModel->addObjects($this, $id, $listProductIds);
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
