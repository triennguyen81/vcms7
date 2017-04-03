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
        $this->modelCategory              = VSModel::getInstance()->load("VSCategoryModel");
        $this->modelCategory->dataSetting = VSSetting::s('article_category_data', 0);

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', 'Quản lý bài viết'), $link);
        $this->view->addGlobal('hasProduct', VSModule::checkInstall('product'));
    }

    public function postMigrate() {
        $moduleClass = VSString::toUpper($this->request->post('to_module'));
        $articleIds = $this->request->get('chkId');

        try {
            $moduleName = $this->lang->t('article_module_name',"Bài viết");
            $module = VSVirtual::getInstance()->getByClass($moduleClass);
            if(false !== $module) {
                $moduleName = $module->getName();
            }

            $quantity = $this->model->migrate($moduleClass,$articleIds);

            $msg = sprintf($this->lang->t('article_migrate_success',"Chuyển %d bài viết sang module [%s - %s] thành công"),
                $quantity, $moduleClass,$moduleName);
            $this->setMessage($msg);
            VSRedirect::to($moduleClass);
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
        }

        VSRedirect::to(VSRequest::referrer());
    }

    public function modules() {
        $result = array('status' => true);

        try {
            $virtualModel = VSModel::getInstance()->load("Virtual");
            $modules = $virtualModel->getByParentClass("Article");

            $data = array();
            $moduleName = VSString::toLower(VSRequest::vs(0));
            if($moduleName != 'article') {
                $data['article'] = $this->lang->t('article_module_name',"Bài viết");
            }

            foreach($modules as $id => $module) {
                if($moduleName == VSString::toLower($module->getClass())) continue;
                $data[$module->getClass()] = $module->getName();
            }

            $result['data'] = $data;
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postMigrateModule() {

    }

    /**
     * Delete a related article from an object.
     */
    public function deleteRelated()
    {
        $objectId   = $this->request->vs(2);
        $objectType = $this->request->get('type');
        $relatedId  = $this->request->get('article_id');

        $result = array('status' => true, 'message' => '');

        try {
            $this->model->deleteRelated($objectType, $objectId, array($relatedId));
            $response['message'] = $this->lang->t('article_delete_related_success', "Xoá bài viết liên quan thành công!");
        } catch (VSException $e) {
            $response['status']  = false;
            $response['message'] = $e->message();
        }

        VSJson::response($response);
    }

    /**
     * Action called when select product to add to a bundle option.
     */
    public function postSelectList()
    {
        $itemIds = $this->request->post('chkId');
        $items   = $this->model->getByIds($itemIds);

        $customTemplate = $this->request->post('template');
        if (empty($customTemplate)) {
            $template = 'Article/list.articles';
        } else {
            $template = $customTemplate;
        }

        $articleImgs = VSFile::getInstance()->getRepresentative('Article', VSArray::keys($items));

        $this->view->render($template, array(
            'items'       => $items,
            'articleImgs' => $articleImgs,
            'ajax'        => true,
        ));
    }

    /**
     * Listing products action to add to somewhere (an HTML container).
     */
    public function selectList()
    {
        $containerId = $this->request->get('containerId');

        $filters               = $this->request->get();
        $filters['ignore_ids'] = $this->request->get('ignore_article_ids');
        $filters['paging'] = true;

        try {
            // Flag to get all article, no virtual module filter
            $this->model->virtualFilter = false;
            $articles   = $this->model->getAll($filters);
            // $categories = $this->modelCategory->getModuleCategories('Article');
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        $articleImgs = VSFile::getInstance()->getRepresentative('Article', array_keys($articles));

        // Get virtual modules to filter
        $modelVirtual = VSModel::getInstance()->load("Virtual");
        $modules = $modelVirtual->getByParentClass('Article');

        $this->view->render('Article/list.select', array(
            'articles'    => $articles,
            'articleImgs' => $articleImgs,
            'containerId' => $containerId,
            'modules' => $modules,
            // 'categories'  => $categories,
            'filters'     => $filters,
        ));
    }

    public function postUpdateFieldCategory()
    {
        $id    = $this->request->post('pk');
        $name  = $this->request->post('name');
        $value = $this->request->post('value');

        try {
            $this->modelCategory->updateField($id, $name, $value);
            echo 'true';
        } catch (VSException $e) {
            echo $e->message();
        }
    }

    public function create()
    {
        $categories = $this->modelCategory->getModuleCategories($this->request->vs(0));

        $this->view->renderWithFile('Article/form', array(
            'categories' => $categories,
        ));
    }

    public function index()
    {
        $filters = array(
            'author'   => $this->request->get('author'),
            'sort'     => $this->request->get('sort'),
            'order'    => $this->request->get('order'),
            'category' => $this->request->get('category'),
            'paging' => true
        );

        $list   = $this->model->getAll($filters);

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
            'authors'   => $authors,
            'users'     => $users,
            'listFiles' => VSFile::getInstance()->getRepresentative('article', array_keys($list)),
        ));
    }

    public function postNew()
    {
        // $this->validate->filterRules(array(
        //     'content' => 'basic_tags',
        // ));

        $data = $this->validate->run($this->request->post(), array(
            'title' => 'required',
            'slug'  => 'required',
        ), false);

        $categories = $this->modelCategory->getModuleCategories($this->request->vs(0));

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->renderWithFile('Article/form', array(
                'data'       => $this->model->parseEntity($this->request->post()),
                'categories' => $categories,
            ));
            return;
        }

        $categoryIds = $this->request->post('categories');
        if (!empty($categoryIds)) {
            $data['categories'] = $categoryIds;
        }

        try {
            $data['article_tags'] = $this->request->post('article_tags');
            $articleId = $this->model->add($data);

            if ($articleId) {
                if ($listFileIds = $this->request->post('hd_file_article_ids')) {
                    VSFile::getInstance()->addData($listFileIds, 'article', $articleId);
                }

                if ($listFileIds = $this->request->post('hd_file_article_docs_ids')) {
                    VSFile::getInstance()->addData($listFileIds, 'article_docs', $articleId);
                }
            }

            $msg = $this->lang->t('article_add_success', "Thêm Bài viết mới thành công!");
            $this->setMessage($msg);
            VSRedirect::to('article' . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->renderWithFile('Article/form', array(
                'data'       => $this->model->parseEntity($data),
                'list'       => $list,
                'categories' => $categories,
            ));
        }
    }

    public function postSearch() {
        $paramsString = VSUrl::serialize(VSArray::removeKeys($this->request->post(), array('vs', 'page')));
        VSRedirect::to(VSRequest::vs(0) . '/search&' . $paramsString);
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

            $adminModel = VSModel::getInstance()->load('Admin');
            if (!empty($list)) {
                // Get authors
                $authorIds = array();
                foreach ($list as $article) {
                    $authorIds[] = intval($article->getAuthorId());
                }
                $authorIds = array_unique($authorIds);
                $authors   = $adminModel->getAdmins($authorIds);
            }

            $users = $adminModel->getAll(true);

            $this->view->renderWithFile('article/index', array(
                'list'      => $list,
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
            $categories = $this->modelCategory->getModuleCategories($this->request->vs(0));
            $arrData    = array(
                'categories' => $categories,
                'data'       => $data,
                'edit'       => true,
                'listFiles'  => VSFile::getInstance()->getDataByListIds('article', $id),
            );

            if(VSSetting::s(VSRequest::vs(0)."_has_related_product",0)
            && VSModule::checkInstall("Product")) {
                // Get product images
                $arrData['productImgs'] = VSFile::getInstance()->getRepresentative("Product", VSArray::keys($data->products()));
            }

            $this->view->renderWithFile('Article/form', $arrData, $id);
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }

    public function postEdit()
    {
        $list       = $this->model->getAll();
        $categories = $this->modelCategory->getModuleCategories($this->request->vs(0));

        // $this->validate->filterRules(array(
        //     'content' => 'basic_tags',
        // ));

        $data = $this->validate->run($this->request->post(), array(
            'title' => 'required',
            'slug'  => 'required',
        ), false);

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->renderWithFile('Article/form', array(
                'data'       => $this->model->parseEntity($this->request->post()),
                'list'       => $list,
                'categories' => $categories,
                'edit'       => true,
            ));
            return;
        }

        $categoryIds = $this->request->post('categories');
        if (!empty($categoryIds)) {
            $data['categories'] = $categoryIds;
        }

        $id    = $this->request->post('id');
        $title = $this->request->post('title');

        try {
            $data['tags'] = $this->request->post('tags');
            $this->model->edit($id, $data);

            if ($id) {
                if ($listFileIds = $this->request->post('hd_file_article_ids')) {
                    VSFile::getInstance()->addData($listFileIds, 'article', $id);
                }

                if ($listFileIds = $this->request->post('hd_file_article_docs_ids')) {
                    VSFile::getInstance()->addData($listFileIds, 'article_docs', $id);
                }
            }

            $publicURL = $this->request->vs(0)."/detail/".$id;
            $msg = sprintf(
                $this->lang->t('article_edit_success', "Bài viết %s (#%d) được cập nhật thành công! <a href=\"%s\" target=\"_blank\">Xem nội dung ngoài website</a>."),
                $title, $id, $publicURL);
            $this->setMessage($msg);
            VSRedirect::to(VSRequest::vs(0) . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->renderWithFile('Article/form', array(
                'data'       => $this->model->parseEntity($data),
                'list'       => $list,
                'categories' => $categories,
                'edit'       => true,
            ), $id);
        }
    }
}
