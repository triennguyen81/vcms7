<?php
/**
 * Class VSVideoBackendController
 * @category Module
 * @package Video
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5.4
 */

class VSVideoBackendController extends VSControllerBackend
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
        $this->modelCategory = VSModel::load('Category');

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
                $this->lang->t('video_replace_success', 'Bạn đã thay thế toàn bộ <b>%s</b> sang <b>%s</b> cho <b>%d</b> bài viết thành công!'),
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

        $videos = $this->model->suggest($keyword);

        $result = [];
        foreach ($videos as $video) {
            $a['id']   = $video->getId();
            $a['text'] = $video->getTitle();
            $result[]  = $a;
        }

        VSJson::response($result);
    }

    public function postMigrate()
    {
        $moduleClass = $this->request->post('to_module');
        $videoIds  = $this->request->get('chkId');

        try {
            $moduleName = $this->lang->t('video_module_name', 'Bài viết');
            $module     = VSVirtual::getInstance()->getByClass($moduleClass);
            if (false !== $module) {
                $moduleName = $module->getName();
            }

            $quantity = $this->model->migrate($moduleClass, $videoIds);

            $msg = sprintf($this->lang->t('video_migrate_success', 'Chuyển %d bài viết sang module [%s - %s] thành công'),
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
            $modules      = $virtualModel->getByParentClass('Video');

            $data       = [];
            $moduleName = VSString::toLower(VSRequest::vs(0));
            if ($moduleName != 'video') {
                $data['video'] = $this->lang->t('video_module_name', 'Bài viết');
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
     * Delete a related video from an object.
     */
    public function postDeleteRelated()
    {
        VSJson::process(function () {
            $objectId   = $this->request->post('object_id');
            $objectType = VSVirtual::translateModule($this->request->post('object_type'));
            $relatedId  = $this->request->post('video_id');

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
            $template = 'Video/list.videos';
        } else {
            $template = $customTemplate;
        }

        VSFileHandler::requestFeatured('Video', VSArray::keys($items));

        $this->view->render($template, array(
            'videoItems' => $items,
            'ajax'         => true,
        ));
    }

    /**
     * Listing videos action to add to somewhere (an HTML container).
     */
    public function selectList()
    {
        $containerId = $this->request->get('containerId');

        $filters               = $this->request->get();
        $filters['ignore_ids'] = $this->request->get('ignore_video_ids');
        $filters['paging']     = true;

        try {
            if (!isset($filters['module']) || empty($filters['module'])) {
                // Flag to get all video, no virtual module filter
                $this->model->virtualFilter = false;
            }

            $videos = $this->model->getAll($filters);
            // $categories = $this->modelCategory->getByModule('Video');
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSFileHandler::requestFeatured('Video', VSArray::keys($videos));

        // Get virtual modules to filter
        $modelVirtual = VSModel::load('Virtual');
        $modules      = $modelVirtual->getByParentClass('Video');

        $this->view->render('Video/list.select', array(
            'videos'    => $videos,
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

        $this->view->render('Video/form', [
            'categories' => $categories,
        ]);
    }

    public function index()
    {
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

        $videos = $this->model->getAll($filters);

        $this->view->make([
            'videos'         => $videos,
            'paramsReturn' => VSString::replace(VSURL::serialize(VSArray::removeKeys($this->request->get(), ['page'])), 'vs=', 'return='),
        ]);
    }

    public function postTakeOverAction()
    {
        VSJson::process(function () {
            $videoId = $this->request->post('videoId');
            // Remove action
            VSAction::removeById('Video', $videoId);

            $video = $this->model->getItem($videoId);
            // Saving actions
            VSAction::save('Video', [$video->getId() => $this->admin->getId()]);
        });
    }

    public function postRemoveEditAction()
    {
        $videoId = $this->request->post('videoId');
        // Remove action
        VSAction::removeById('Video', $videoId);
    }

    public function postUpdate()
    {
        VSJson::process(function () {
            $result = [
                'data'        => ['videoId' => 0],
                'isTakenOver' => false,
            ];

            $data = $this->request->post();
            if (!empty($data['title']) || !empty($data['title_tag']) || !empty($data['keyword'])
                || !empty($data['intro'] || !empty($data['description'] || !empty($data['content'])))) {
                if (empty($data['title'])) {
                    $data['title'] = $this->lang->t('video_no_title', 'Chưa có tiêu đề');
                }

                if (empty($data['slug'])) {
                    $data['slug'] = VSString::slugify($data['title']);
                }

                // Not saving files for autosave because it conflict on key contrainst
                unset($data['files'], $data['attribute_group_select'], $data['video_ids'], $data['videos_categories']);

                $this->model->start();
                // Id is empty the author is creating new video
                if (empty($data['id'])) {
                    // Forcing status is disable for first autosave
                    $data['status'] = 0;
                    $videoId      = $result['data']['videoId']      = $this->model->add($data);
                    $video        = $this->model->getItem($videoId);
                } else {
                    $video = $this->model->getItem($data['id']);
                    // Load editing state
                    $actions = VSAction::load('Video');
                    // Check if video is editing by another person
                    if (isset($actions[$video->getId()]) && $this->admin->getId() != $actions[$video->getId()]) {
                        // Log and archieve
                        $log = VSLog::save(VSString::format(
                            $this->lang->t('video_log_edit', 'Bài viết <b>%s (#%d)</b> được chỉnh sửa bởi <b>%s</b>'),
                            $video->getTitle(), $video->getId(), $this->admin->getFullname()
                        ), '', $video);

                        $video->addLog($log);
                        $modelArchieve = VSModel::load($this->model, 'Archieve');
                        $modelArchieve->save($video);
                        $result['isTakenOver'] = true;

                        $modelAdmin        = VSModel::load('Admin');
                        $takener           = $modelAdmin->getItem($actions[$video->getId()]);
                        $result['takener'] = $takener->getFullname();
                    } else {
                        // Not update status with autosave
                        unset($data['status']);
                        $updatedVideo = $this->model->edit($data['id'], $data);

                        // if (VSSetting::s('path_auto_add', 1)) {
                        //     $modelPath = VSModel::load('Path');
                        //     $modelPath->editPath($video, $updatedVideo);
                        // }
                    }
                }
                $this->model->end();

                // Saving actions
                VSAction::save('Video', [$video->getId() => $this->admin->getId()]);
            }

            return $result;
        });
    }

    /**
     * Save video (add & edit).
     */
    public function postSave()
    {
        $videoId = $this->request->post('id');
        if (!empty($videoId)) {
            $video = $this->model->getItem($videoId);
        }
        $valid = [
            'title' => 'required',
            'slug' => 'required',
            'url' => 'required'
        ];

        $data = $this->validate->run($this->request->post(), $valid, false);

        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                $this->model->start();

                $language     = $this->lang->getContentLanguage();
                $languageCode = '';
                if (!$language->isDefault()) {
                    $languageCode = $language->getCode() . '/';
                }

                if (null !== $video) {
                    // Assign for later use
                    $videoId      = $video->getId();
                    $updatedVideo = $this->model->edit($videoId, $data);
                    // Set real path of video
                    $realPath = $this->request->vs(0) . '/detail/' . $videoId;
                    // Deleting cache
                    VSCache::delete($realPath);

                    // Get public URL
                    $publicURL = $languageCode . VSPath::getAlias($realPath, VSPath::NON_REDIRECT);
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('video_edit_success', 'Bài viết <b>%s (#%d)</b> được cập nhật thành công! <a href=\'%s\' target=\'_blank\'>Xem nội dung ngoài website</a>.'),
                        $video->getTitle(), $videoId, $publicURL
                    ));

                    if (VSSetting::s('path_auto_add', 1)) {
                        $modelPath = VSModel::load('Path');
                        $modelPath->editPath($video, $updatedVideo);
                    }
                } else {
                    $videoId = $this->model->add($data);
                    $video   = $this->model->getItem($videoId);

                    $publicURL = $languageCode . VSPath::getAlias($this->request->vs(0) . '/detail/' . $videoId, VSPath::NON_REDIRECT);
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('video_add_success', 'Thêm bài viết mới <b>%s (#%d)</b> thành công! <a href=\'%s\' target=\'_blank\'>Xem nội dung ngoài website</a>.'),
                        $data['title'], $videoId, $publicURL
                    ));

                    // Add video path
                    if (VSSetting::s('path_auto_add', 1)) {
                        $modelPath = VSModel::load('Path');
                        $modelPath->addPath($video);
                    }
                }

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

            VSFileHandler::request('Video', $this->request->post('id'));
            $categories = $this->modelCategory->getByModule($this->request->vs(0));

            $video = $this->model->parseInput($this->request->post());
            $video->setId($this->request->post('id'));

            $this->view->render('Video/form', [
                'video'    => $video,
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
            if (VSSetting::s('video_separated_virtual_search', 1) && (!empty($title) || !empty($cateIds))) {
                $extra['virtual'] = $this->request->vs(0);
            }

            $videos = $this->model->search($title, $cateIds, $extra);
            
            if(VSSetting::s(VSRequest::vs(0).'_public_view_tracking', 0)) {
                $modelTracking = VSModel::load($this->model, 'Tracking');
                $modelTracking->loadByVideos($videos);
            }

            $categories          = $this->modelCategory->getByModule(VSRequest::vs(0));
            $modelCategoryObject = VSModel::load($this->modelCategory, 'Object');
            $modelCategoryObject->mapItems($videos, $categories);

            $modelAdmin = VSModel::load('Admin');
            if (!empty($videos)) {
                $authorIds = [];
                foreach ($videos as $video) {
                    $authorIds[] = intval($video->getAuthorProfileId());
                }

                $authorIds  = array_unique($authorIds);
                $modelProfile = VSModel::load('Profile');
                $authors    = $modelProfile->getByIds($authorIds);
            }

            $users = $modelAdmin->getAll([
                'paging' => false,
            ]);

            VSFileHandler::requestFeatured('Video', VSArray::keys($videos));

            $this->view->render('video/index', [
                'list'                => $videos,
                'authors'             => $authors,
                'users'               => $users,
                'searchingCategories' => $searchingCategories,
                'paramsReturn'        => VSString::replace(VSURL::serialize(VSArray::removeKeys($this->request->get(), ['page'])), 'vs=', 'return='),
            ]);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('video');
        }
    }

    public function revertArchieve()
    {
        try {
            $archieveId       = $archieveId       = $this->request->vs(2);
            $modelArchieve    = VSModel::load($this->model, 'Archieve');
            $archievedVideo = $modelArchieve->getItem($archieveId);

            $video = $this->model->getItem($archievedVideo->getVideoId());

            $this->model->start();
            $this->model->edit($archievedVideo->getVideoId(), [
                'title'       => $archievedVideo->getTitle(),
                'slug'        => $video->getSlug(),
                'intro'       => $archievedVideo->getIntro(),
                'content'     => $archievedVideo->getContent(),
                'title_tag'   => $archievedVideo->getTitleTag(),
                'keyword'     => $archievedVideo->getKeyword(),
                'description' => $archievedVideo->getDescription(),
            ]);

            // Log and archieve
            $log = VSLog::save(VSString::format(
                $this->lang->t('video_log_archieve_revert', 'Bài viết <b>%s (#%d)</b> được phục hồi bởi <b>%s</b> với phiên bản <b>#%d</b>'),
                $archievedVideo->getTitle(), $archievedVideo->getVideoId(), $this->admin->getFullname(), $archievedVideo->getId()
            ), '', 'Video', $archievedVideo->getVideoId());

            $this->model->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('video_archieve_revert_sucess', 'Bài viết <b>%s (#%d)</b> được phục hồi thành công với phiên bản <b>#%d</b>'),
                $archievedVideo->getTitle(), $archievedVideo->getVideoId(), $archievedVideo->getId()
            ));
        } catch (VSExeption $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to($this->request->vs(0) . '/edit/' . $archievedVideo->getVideoId() . '&return=' . $this->request->get('return'));
    }

    public function viewArchieve()
    {
        try {
            $archieveId       = $this->request->vs(2);
            $modelArchieve    = VSModel::load($this->model, 'Archieve');
            $archievedVideo = $modelArchieve->getItem($archieveId);
        } catch (VSExeption $e) {

        }

        $this->view->render('Video/archieve', [
            'archievedVideo' => $archievedVideo,
        ]);
    }

    /**
     * Edit form.
     */
    public function edit()
    {
        $videoId = intval($this->request->vs(2));

        try {
            $video = $this->model->getItem($videoId);
            if(VSSetting::s($this->request->vs(0).'_allow_edit_profile')) {
                $modelProfile = VSModel::load('Profile');
                
                // Prevent error here
                try {
                    $author     = $modelProfile->getItem($video->getAuthorProfileId());
                    $video->setAuthor($author);
                } catch (VSException $e) {}

                /**
                 * Get default profile of current login admin
                 */
                $modelProfile->loadByAdmin($this->admin);
                // Permission checking
                if (!$this->admin->hasPermission(VSRequest::vs(0) . '/editAll') && $this->admin->getId() != $video->getAuthorId()) {
                    VSRedirect::to('permission/denied');
                }
            }

            $categories = [];
            if (VSSetting::s(VSRequest::vs(0) . '_show_categories', 1)) {
                $categories = $this->modelCategory->getByModule($this->request->vs(0));
            }

            $data = [
                'categories' => $categories,
                'video'    => $video,
            ];

            if (!empty(VSRequest::get('return'))) {
                $data['paramsReturn'] = VSURL::serialize(VSArray::removeKeys($this->request->get(), ['vs', 'page']));
            }

            if (VSSetting::s('seo_enable_hreflang', 0)) {
                $modelSEO          = VSModel::load('Seo');
                $data['hreflangs'] = $modelSEO->getHrefLang($video);
            }

            VSFileHandler::request('Video', $video->getId());
            VSFileHandler::requestFeatured('Product', VSArray::keys($video->products()));

            // Check if any other person editing
            $actions = VSAction::load('Video');
            if (isset($actions[$video->getId()]) && $this->admin->getId() != $actions[$video->getId()]) {
                try {
                    $modelAdmin            = VSModel::load('Admin');
                    $data['editingPerson'] = $modelAdmin->getItem($actions[$video->getId()]);
                } catch (VSException $e) {
                    // Remove action
                    VSAction::removeById('Video', $video->getId());
                }
            } else {
                // Saving actions
                VSAction::save('Video', [$video->getId() => $this->admin->getId()]);
            }

            $this->view->render('Video/form', $data);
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
