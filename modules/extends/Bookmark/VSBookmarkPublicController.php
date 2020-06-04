<?php
/**
 * Class VSBookmarkPublicController
 * @category Module
 * @package Bookmark
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMs 7.2
 * This module previously named Favorite.
 */

class VSBookmarkPublicController extends VSControllerPublic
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

        $this->model = VSModel::load($this);
        $this->modelItem = VSModel::load($this->model, 'Item');

        // Module breadcrumb
        if (!empty($this->request->vs(0)) && VSSetting::s($this->request->vs(0) . '_show_module_breadcrumb', 1)) {
            $link = (!$this->request->vs(1) || $this->request->vs(1) == 'index') ? '' : $this->request->vs(0);
            $this->view->addNav($this->lang->t($this->request->vs(0) . '_nav', ucfirst($this->request->vs(0))), $link);
        }
    }

    /**
     * Listing Bookmark user default page.
     */
    public function index()
    {
        $user = VSUserLoginHandler::check();

        try {
            $bookmarkItems = $this->modelItem->getByUser($user, [
                'limit' => VSSetting::s('bookmark_index_pagesize', 9),
                'paging' => true,
            ]);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        $this->view->setTitle($this->lang->t('bookmark_page_title', 'Bookmark'));
        $this->view->render('Bookmark/index', [
            'bookmarkItems' => $bookmarkItems,
        ]);
    }

    /**
     * Remove bookmark item process
     */
    public function remove()
    {
        $user = VSUserLoginHandler::check('', true);
        $itemId = $this->request->vs(2);

        try {
            $this->modelItem->start();
            $bookmarkItem = $this->modelItem->remove($itemId);
            $this->modelItem->end();

            VSAlert::setSuccess(
                $this->lang->t('bookmark_remove_item_success', 'Xoá đối tượng khỏi danh mục ưa thích thành công')
            );
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('bookmark');
    }

    /**
     * Ajax remove.
     */
    public function postRemove()
    {
        VSJson::process(function() {
            $user = VSUserLoginHandler::check('', true);
            $itemId = $this->request->post('id');

            $this->modelItem->start();
            $bookmarkItem = $this->modelItem->remove($itemId);
            $this->modelItem->end();

            $result['objectId'] = $bookmarkItem->getObjectId();
            $result['message'] = $this->lang->t('bookmark_remove_item_success', 'Xoá đối tượng khỏi danh mục ưa thích thành công');
            
            return $result;
        });
    }

    /**
     * Add to bookmark process.
     */
    public function postAdd()
    {
        VSJson::process(function () {
            $user = VSUserLoginHandler::check('', true);

            $bookmarkId = $this->request->post('bid');
            $data = [
                'object_type' => $this->request->post('type'),
                'object_id' => $this->request->post('id'),
            ];

            $this->model->start();
            // Get bookmark list
            if (empty($bookmarkId)) {
                $bookmark = $this->model->getDefaultOfLoggedInUser();
            } else {
                $bookmark = $this->model->getItemByUser($user, $bookmarkId);
            }

            $result['itemId'] = $this->modelItem->addToBookmark($bookmark, $data);
            $this->model->end();

            $result['message'] = $this->lang->t('bookmark_add_item_success', 'Thêm bookmark thành công');
            $result['totalItems'] = $this->modelItem->countByUser($user);
            
            return $result;
        }, $this->model);
    }
}
