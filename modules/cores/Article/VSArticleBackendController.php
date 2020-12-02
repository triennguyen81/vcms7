<?php
/**
 * Class VSArticleBackendController
 * @category Module
 * @package Article
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.5
 * @since VCMS 7.0, Article 1.0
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
        $this->model         = VSModel::load($this);
        $this->modelCategory = VSModel::load('VSCategoryModel');

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', 'Quản lý bài viết'), $link);
        $this->view->addGlobal('hasProduct', VSModule::checkInstall('product'));
    }

    public function postReplace()
    {
        $from = $this->request->post('from');
        $to   = $this->request->post('to');

        try {
            $this->model->start();
            $rowNumber = $this->model->replace($from, $to);
            $this->model->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('article_replace_success', 'Bạn đã thay thế toàn bộ <b>%s</b> sang <b>%s</b> cho <b>%d</b> bài viết thành công!'),
                $from, $to, $rowNumber
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }
        VSRedirect::to(VSRequest::referrer());
    }

    public function suggest()
    {
        $keyword = $this->request->get('keyword');
        $page    = $this->request->get('page');

        if (strlen($keyword) < 3) {
            return VSJson::response([]);
        }

        $articles = $this->model->suggest($keyword);

        $result = [];
        foreach ($articles as $article) {
            $a['id']   = $article->getId();
            $a['text'] = $article->getTitle();
            $result[]  = $a;
        }

        VSJson::response($result);
    }

    public function postMigrate()
    {
        $moduleClass = $this->request->post('to_module');
        $articleIds  = $this->request->get('chkId');

        try {
            $moduleName = $this->lang->t('article_module_name', 'Bài viết');
            $module     = VSVirtual::getInstance()->getByClass($moduleClass);
            if (false !== $module) {
                $moduleName = $module->getName();
            }

            $quantity = $this->model->migrate($moduleClass, $articleIds);

            $msg = sprintf($this->lang->t('article_migrate_success', 'Chuyển %d bài viết sang module [%s - %s] thành công'),
                $quantity, $moduleClass, $moduleName);
            VSAlert::setSuccess($msg);
            VSRedirect::to($moduleClass);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to(VSRequest::referrer());
    }

    public function modules()
    {
        $result = ['status' => true];

        try {
            $virtualModel = VSModel::load('Virtual');
            $modules      = $virtualModel->getByParentClass('Article');

            $data       = [];
            $moduleName = VSString::toLower(VSRequest::vs(0));
            if ($moduleName != 'article') {
                $data['article'] = $this->lang->t('article_module_name', 'Bài viết');
            }

            foreach ($modules as $id => $module) {
                if ($moduleName == VSString::toLower($module->getClass())) {
                    continue;
                }

                $data[$module->getClass()] = $module->getName();
            }

            $result['data'] = $data;
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    /**
     * Delete a related article from an object.
     */
    public function postDeleteRelated()
    {
        VSJson::process(function () {
            $objectId   = $this->request->post('object_id');
            $objectType = VSVirtual::translateModule($this->request->post('object_type'));
            $relatedId  = $this->request->post('article_id');

            $this->model->start();
            $this->model->deleteRelated($objectType, $objectId, [$relatedId]);
            $this->model->end();
        });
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

        VSFileHandler::requestFeatured('Article', VSArray::keys($items));

        $this->view->render($template, array(
            'articleItems' => $items,
            'ajax'         => true,
        ));
    }

    /**
     * Listing articles action to add to somewhere (an HTML container).
     */
    public function selectList()
    {
        $containerId = $this->request->get('containerId');

        $filters               = $this->request->get();
        $filters['ignore_ids'] = $this->request->get('ignore_article_ids');
        $filters['paging']     = true;

        try {
            if (!isset($filters['module']) || empty($filters['module'])) {
                // Flag to get all article, no virtual module filter
                $this->model->virtualFilter = false;
            }

            $articles = $this->model->getAll($filters);
            // $categories = $this->modelCategory->getByModule('Article');
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSFileHandler::requestFeatured('Article', VSArray::keys($articles));

        // Get virtual modules to filter
        $modelVirtual = VSModel::load('Virtual');
        $modules      = $modelVirtual->getByParentClass('Article');

        $this->view->render('Article/list.select', array(
            'articles'    => $articles,
            'containerId' => $containerId,
            'modules'     => $modules,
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
        $categories = [];
        if (VSSetting::s(VSRequest::vs(0) . '_show_categories', 1)) {
            $categories = $this->modelCategory->getByModule($this->request->vs(0));
        }

        /**
         * Get default profile of current login admin
         */
        $modelProfile = VSModel::load('Profile');
        $modelProfile->loadByAdmin($this->admin);

        $this->view->render('Article/form', [
            'categories' => $categories,
        ]);
    }

    public function index()
    {
        // Permission checking
        if (!$this->admin->hasPermission(VSRequest::vs(0) . '/all')) {
            VSRedirect::to('permission/denied');
        }

        $filters = [
            'author'   => $this->request->get('author'),
            'sort'     => [
                $this->request->get('sort') => $this->request->get('order'),
            ],
            'category' => $this->request->get('category'),
            'paging'   => true,
        ];

        if (VSRequest::get('status') != '') {
            $filters['status'] = intval(VSRequest::get('status'));
        }

        $articles = $this->model->getAll($filters);

        if(VSSetting::s(VSRequest::vs(0).'_public_view_tracking', 0)) {
            $modelTracking = VSModel::load($this->model, 'Tracking');
            $modelTracking->loadByArticles($articles);
        }

        $authorIds = [];
        foreach ($articles as $article) {
            $authorIds[] = intval($article->getAuthorProfileId());
        }

        $authorIds  = array_unique($authorIds);
        $modelProfile = VSModel::load('Profile');
        $authors    = $modelProfile->getByIds($authorIds);
        $users      = $modelProfile->getAll([
            'active' => true,
            'paging' => false,
        ]);

        VSFileHandler::requestFeatured('Article', VSArray::keys($articles));

        // Check if article in list are editing by others
        $actions   = VSAction::load('Article');
        $modelAdmin = VSModel::load('Admin');
        $actioners = $modelAdmin->getAdmins($actions);

        $this->view->make([
            'list'         => $articles,
            'authors'      => $authors,
            'users'        => $users,
            'actions'      => $actions,
            'actioners'    => $actioners,
            'paramsReturn' => VSString::replace(VSURL::serialize(VSArray::removeKeys($this->request->get(), ['page'])), 'vs=', 'return='),
        ]);
    }

    public function postTakeOverAction()
    {
        VSJson::process(function () {
            $articleId = $this->request->post('articleId');
            // Remove action
            VSAction::removeById('Article', $articleId);

            $article = $this->model->getItem($articleId);
            // Saving actions
            VSAction::save('Article', [$article->getId() => $this->admin->getId()]);
        });
    }

    public function postRemoveEditAction()
    {
        $articleId = $this->request->post('articleId');
        // Remove action
        VSAction::removeById('Article', $articleId);
    }

    public function postUpdate()
    {
        VSJson::process(function () {
            $result = [
                'data'        => ['articleId' => 0],
                'isTakenOver' => false,
            ];

            $data = $this->request->post();
            if (!empty($data['title']) || !empty($data['title_tag']) || !empty($data['keyword'])
                || !empty($data['intro'] || !empty($data['description'] || !empty($data['content'])))) {
                if (empty($data['title'])) {
                    $data['title'] = $this->lang->t('article_no_title', 'Chưa có tiêu đề');
                }

                if (empty($data['slug'])) {
                    $data['slug'] = VSString::slugify($data['title']);
                }

                // Not saving files for autosave because it conflict on key contrainst
                unset($data['files'], $data['attribute_group_select'], $data['article_ids'], $data['articles_categories']);

                $this->model->start();
                // Id is empty the author is creating new article
                if (empty($data['id'])) {
                    // Forcing status is disable for first autosave
                    $data['status'] = 0;
                    $articleId      = $result['data']['articleId']      = $this->model->add($data);
                    $article        = $this->model->getItem($articleId);
                } else {
                    $article = $this->model->getItem($data['id']);
                    // Load editing state
                    $actions = VSAction::load('Article');
                    // Check if article is editing by another person
                    if (isset($actions[$article->getId()]) && $this->admin->getId() != $actions[$article->getId()]) {
                        // Log and archieve
                        $log = VSLog::save(VSString::format(
                            $this->lang->t('article_log_edit', 'Bài viết <b>%s (#%d)</b> được chỉnh sửa bởi <b>%s</b>'),
                            $article->getTitle(), $article->getId(), $this->admin->getFullname()
                        ), '', $article);

                        $article->addLog($log);
                        $modelArchieve = VSModel::load($this->model, 'Archieve');
                        $modelArchieve->save($article);
                        $result['isTakenOver'] = true;

                        $modelAdmin        = VSModel::load('Admin');
                        $takener           = $modelAdmin->getItem($actions[$article->getId()]);
                        $result['takener'] = $takener->getFullname();
                    } else {
                        // Not update status with autosave
                        unset($data['status']);
                        $updatedArticle = $this->model->edit($data['id'], $data);

                        // if (VSSetting::s('path_auto_add', 1)) {
                        //     $modelPath = VSModel::load('Path');
                        //     $modelPath->editPath($article, $updatedArticle);
                        // }
                    }
                }
                $this->model->end();

                // Saving actions
                VSAction::save('Article', [$article->getId() => $this->admin->getId()]);
            }

            return $result;
        });
    }

    /**
     * Save article (add & edit).
     */
    public function postSave()
    {
        $articleId = $this->request->post('id');
        if (!empty($articleId)) {
            $article = $this->model->getItem($articleId);
        }
        $valid=['title' => 'required','slug' => 'required'];
        $virtualModel = VSModel::load('Virtual');
        $modules      = $virtualModel->getByParentClass('Article');

        $moduleName = VSString::toLower(VSRequest::vs(0));
        if (VSSetting::s($moduleName.'_allow_edit_profile ')==1) {
            $valid['author_profile_id']='required';
        }
        $data = $this->validate->run($this->request->post(), $valid, false);

        $errors = $this->validate->getErrors($this);

        // Check if specified profile id existed
        $modelProfile = VSModel::load('Profile');
        $profileId = $this->request->post('author_profile_id');
        if(!empty($profileId) && !$modelProfile->hasProfileId($profileId)) {
            $errors[] = $this->lang->t('article_profile_id_not_existed', 'Tác giả mà bạn cung cấp không tồn tại');
        }

        if (empty($errors)) {
            try {
                // Force disabled status if no approve permission
                if(!$this->admin->hasPermission(VSRequest::vs(0).'/approve')) {
                    $data['status'] = 0;
                }

                $this->model->start();

                $language     = $this->lang->getContentLanguage();
                $languageCode = '';
                if (!$language->isDefault()) {
                    $languageCode = $language->getCode() . '/';
                }
                if (null !== $article) {
                    // Assign for later use
                    $articleId      = $article->getId();
                    $oldArticle     = clone $article;
                    $oldArticle->setId($articleId);
                    $updatedArticle = $this->model->edit($articleId, $data);
                    //add $modelFAQs
                    if (VSSetting::s(VSRequest::vs(0) . '_show_faqs', 0)) {
                        $modelFAQs = VSModel::load('Faqs');
                        $faqs = $modelFAQs->loadByObject('Article',$articleId);
                        if (intval($data['faqs_id']) != intval($faqs->getId())) {
                            $modelFAQs = VSModel::load('Faqs');
                            $modelFAQs->addObject('Article',$articleId,$data['faqs_id']);
                        }
                    }
                    // Set real path of article
                    $realPath = $this->request->vs(0) . '/detail/' . $articleId;
                    // Deleting cache
                    VSCache::delete($realPath);
                    // Log and archieve
                    $log = VSLog::save(VSString::format(
                        $this->lang->t('article_log_edit', 'Bài viết <b>%s (#%d)</b> được chỉnh sửa bởi <b>%s</b>'),
                        $article->getTitle(), $article->getId(), $this->admin->getFullname()
                    ), '', $article);

                    $oldArticle->addLog($log);
                    $modelArchieve = VSModel::load($this->model, 'Archieve');
                    $modelArchieve->save($oldArticle);

                    // Get public URL
                    $publicURL = $languageCode . VSPath::getAlias($realPath, VSPath::NON_REDIRECT);
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('article_edit_success', 'Bài viết <b>%s (#%d)</b> được cập nhật thành công! <a href=\'%s\' target=\'_blank\'>Xem nội dung ngoài website</a>.'),
                        $article->getTitle(), $articleId, $publicURL
                    ));

                    if (VSSetting::s('path_auto_add', 1)) {
                        $modelPath = VSModel::load('Path');
                        $modelPath->editPath($article, $updatedArticle);
                    }
                } else {
                    $articleId = $this->model->add($data);
                    $article   = $this->model->getItem($articleId);
                    $publicURL = $languageCode . VSPath::getAlias($this->request->vs(0) . '/detail/' . $articleId, VSPath::NON_REDIRECT);
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('article_add_success', 'Thêm bài viết mới <b>%s (#%d)</b> thành công! <a href=\'%s\' target=\'_blank\'>Xem nội dung ngoài website</a>.'),
                        $data['title'], $articleId, $publicURL
                    ));
                    if (VSSetting::s(VSRequest::vs(0) . '_show_faqs', 0) && !empty($data['faqs_id'])) {
                        $modelFAQs = VSModel::load('Faqs');
                        $modelFAQs->addObject('Article',$articleId,$data['faqs_id']);
                    }
                    VSLog::save(VSString::format(
                        $this->lang->t('article_log_add', 'Bài viết <b>%s (#%d)</b> được tạo bởi <b>%s</b>'),
                        $data['title'], $articleId, $this->admin->getFullname()
                    ), '', $article);

                    // Add article path
                    if (VSSetting::s('path_auto_add', 1)) {
                        $modelPath = VSModel::load('Path');
                        $modelPath->addPath($article);
                    }
                }

                // Add & edit both adding new hreflangs if specified
                if (VSSetting::s('seo_enable_hreflang', 0)) {
                    $modelSEO = VSModel::load('Seo');
                    $modelSEO->addHrefLang('Article', $articleId, $data);
                }

                // Submiting Google
                // if(VSModule::checkInstall('Seo')) {
                //     $URL = BASE_URL.$this->lang->getContentLanguage()->getItemSlug().'/'.$article->getItemSlug();
                //     if(VSGoogleIndexing::updateURL($URL)) {
                //         VSLog::save(VSString::format(
                //             $this->lang->t('article_log_add_google_success', 'Bài viết <b><a href="%s">%s (#%d)</a></b> được gửi đến Google index thành công'),
                //             $URL, $data['title'], $articleId
                //         ), '', $article);
                //     }
                //     else {
                //         VSLog::save(VSString::format(
                //             $this->lang->t('article_log_add_google_fail', 'Bài viết <b><a href="%s">%s (#%d)</a></b> được gửi đến Google index thất bại'),
                //             $URL, $data['title'], $articleId
                //         ), '', $article);
                //     }
                // }

                $this->model->end();

                if (!empty(VSRequest::get('return'))) {
                    VSRedirect::to(VSURL::base() . VSRequest::get('return') . '&' . VSURL::serialize(
                        VSArray::removeKeys(VSRequest::get(), ['vs', 'return'])
                    ));
                }

                VSRedirect::to(VSRequest::vs(0) . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
            } catch (VSException $e) {
                $this->model->back();
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);

            VSFileHandler::request('Article', $this->request->post('id'));
            $categories = $this->modelCategory->getByModule($this->request->vs(0));

            $article = $this->model->parseInput($this->request->post());
            $article->setId($this->request->post('id'));

            $this->view->render('Article/form', [
                'article'    => $article,
                'categories' => $categories,
            ]);
        }
    }

    public function postSearch()
    {
        $paramsString = VSURL::serialize(VSArray::removeKeys($this->request->post(), ['vs', 'page']));
        VSRedirect::to(VSRequest::vs(0) . '/search&' . $paramsString);
    }

    public function search()
    {
        $title               = VSRequest::get('title');
        $cateIds             = VSRequest::get('categories');
        $extra               = [];
        $searchingCategories = [];

        if (!empty($cateIds)) {
            foreach ($cateIds as $k => $id) {
                if (!VSNumber::valid($id)) {
                    unset($cateIds[$k]);
                }
            }

            $searchingCategories = $this->modelCategory->getByIds($cateIds);
        }

        if (!empty(VSRequest::get('author'))) {
            $extra['author'] = VSRequest::get('author');
        }

        if (!empty(VSRequest::get('from'))) {
            $extra['from'] = VSRequest::get('from');
        }

        if (!empty(VSRequest::get('to'))) {
            $extra['to'] = VSRequest::get('to');
        }

        try {
            if (VSSetting::s('article_separated_virtual_search', 1) && (!empty($title) || !empty($cateIds))) {
                $extra['virtual'] = $this->request->vs(0);
            }

            $articles = $this->model->search($title, $cateIds, $extra);
            
            if(VSSetting::s(VSRequest::vs(0).'_public_view_tracking', 0)) {
                $modelTracking = VSModel::load($this->model, 'Tracking');
                $modelTracking->loadByArticles($articles);
            }

            $categories          = $this->modelCategory->getByModule(VSRequest::vs(0));
            $modelCategoryObject = VSModel::load($this->modelCategory, 'Object');
            $modelCategoryObject->mapItems($articles, $categories);

            $modelAdmin = VSModel::load('Admin');
            if (!empty($articles)) {
                $authorIds = [];
                foreach ($articles as $article) {
                    $authorIds[] = intval($article->getAuthorProfileId());
                }

                $authorIds  = array_unique($authorIds);
                $modelProfile = VSModel::load('Profile');
                $authors    = $modelProfile->getByIds($authorIds);
            }

            $users = $modelAdmin->getAll([
                'paging' => false,
            ]);

            VSFileHandler::requestFeatured('Article', VSArray::keys($articles));

            $this->view->render('article/index', [
                'list'                => $articles,
                'authors'             => $authors,
                'users'               => $users,
                'searchingCategories' => $searchingCategories,
                'paramsReturn'        => VSString::replace(VSURL::serialize(VSArray::removeKeys($this->request->get(), ['page'])), 'vs=', 'return='),
            ]);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('article');
        }
    }

    public function revertArchieve()
    {
        try {
            $archieveId       = $archieveId       = $this->request->vs(2);
            $modelArchieve    = VSModel::load($this->model, 'Archieve');
            $archievedArticle = $modelArchieve->getItem($archieveId);

            $article = $this->model->getItem($archievedArticle->getArticleId());

            $this->model->start();
            $this->model->edit($archievedArticle->getArticleId(), [
                'title'       => $archievedArticle->getTitle(),
                'slug'        => $article->getSlug(),
                'intro'       => $archievedArticle->getIntro(),
                'content'     => $archievedArticle->getContent(),
                'title_tag'   => $archievedArticle->getTitleTag(),
                'keyword'     => $archievedArticle->getKeyword(),
                'description' => $archievedArticle->getDescription(),
            ]);

            // Log and archieve
            $log = VSLog::save(VSString::format(
                $this->lang->t('article_log_archieve_revert', 'Bài viết <b>%s (#%d)</b> được phục hồi bởi <b>%s</b> với phiên bản <b>#%d</b>'),
                $archievedArticle->getTitle(), $archievedArticle->getArticleId(), $this->admin->getFullname(), $archievedArticle->getId()
            ), '', 'Article', $archievedArticle->getArticleId());

            $this->model->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('article_archieve_revert_sucess', 'Bài viết <b>%s (#%d)</b> được phục hồi thành công với phiên bản <b>#%d</b>'),
                $archievedArticle->getTitle(), $archievedArticle->getArticleId(), $archievedArticle->getId()
            ));
        } catch (VSExeption $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to($this->request->vs(0) . '/edit/' . $archievedArticle->getArticleId() . '&return=' . $this->request->get('return'));
    }

    public function viewArchieve()
    {
        try {
            $archieveId       = $this->request->vs(2);
            $modelArchieve    = VSModel::load($this->model, 'Archieve');
            $archievedArticle = $modelArchieve->getItem($archieveId);
        } catch (VSExeption $e) {

        }

        $this->view->render('Article/archieve', [
            'archievedArticle' => $archievedArticle,
        ]);
    }

    /**
     * Edit form.
     */
    public function edit()
    {
        $articleId = intval($this->request->vs(2));

        try {
            $article = $this->model->getItem($articleId);
            if (VSSetting::s(VSRequest::vs(0) . '_show_faqs', 0)) {
                $modelFAQs = VSModel::load('Faqs');
                $faqs = $modelFAQs->loadByObject('Article',$articleId);
                $article->setFaqs($faqs);
            }
            if(VSSetting::s($this->request->vs(0).'_allow_edit_profile')) {
                $modelProfile = VSModel::load('Profile');
                
                // Prevent error here
                try {
                    $author     = $modelProfile->getItem($article->getAuthorProfileId());
                    $article->setAuthor($author);
                } catch (VSException $e) {}

                /**
                 * Get default profile of current login admin
                 */
                $modelProfile->loadByAdmin($this->admin);
                // Permission checking
                if (!$this->admin->hasPermission(VSRequest::vs(0) . '/editAll') && $this->admin->getId() != $article->getAuthorId()) {
                    VSRedirect::to('permission/denied');
                }
            }

            $categories = [];
            if (VSSetting::s(VSRequest::vs(0) . '_show_categories', 1)) {
                $categories = $this->modelCategory->getByModule($this->request->vs(0));
            }

            $data = [
                'categories' => $categories,
                'article'    => $article,
            ];

            if (!empty(VSRequest::get('return'))) {
                $data['paramsReturn'] = VSURL::serialize(VSArray::removeKeys($this->request->get(), ['vs', 'page']));
            }

            if (VSSetting::s('seo_enable_hreflang', 0)) {
                $modelSEO          = VSModel::load('Seo');
                $data['hreflangs'] = $modelSEO->getHrefLang($article);
            }

            VSFileHandler::request('Article', $article->getId());
            VSFileHandler::requestFeatured('Product', VSArray::keys($article->products()));

            // Check if any other person editing
            $actions = VSAction::load('Article');
            if (isset($actions[$article->getId()]) && $this->admin->getId() != $actions[$article->getId()]) {
                try {
                    $modelAdmin            = VSModel::load('Admin');
                    $data['editingPerson'] = $modelAdmin->getItem($actions[$article->getId()]);
                } catch (VSException $e) {
                    // Remove action
                    VSAction::removeById('Article', $article->getId());
                }
            } else {
                // Saving actions
                VSAction::save('Article', [$article->getId() => $this->admin->getId()]);
            }
            //ddd($data['article']->getQuestions());
            $this->view->render('Article/form', $data);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }

    public function suggestCategories()
    {
        $keyword = $this->request->get('keyword');

        if (strlen($keyword) < 3) {
            return [];
        }

        $rootCategory = $this->modelCategory->getModuleRoot(VSRequest::vs(0));
        $categories   = $this->modelCategory->suggest($keyword, '', VSSetting::s(VSRequest::vs(0) . '_suggest_categories_limit', 10), $rootCategory);
        $result       = [[
            'id'   => $rootCategory->getId(),
            'text' => $this->lang->t('category_root_title', 'Danh mục gốc'),
        ]];

        foreach ($categories as $cate) {
            $result[] = [
                'id'   => $cate->getId(),
                'text' => $cate->getTitle(),
            ];
        }

        VSJson::response($result);
    }
}
