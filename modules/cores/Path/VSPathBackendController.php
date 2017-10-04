<?php
/**
 * Class VSPathBackendController
 * @category Module
 * @package Path
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSPathBackendController extends VSControllerBackend
{
    private static $__instance = null;
    /**
     * getInstance
     * @return $instance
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
        $this->view->addNav($this->lang->t('path_nav', 'Đường dẫn hệ thống'), 'path');
    }

    /**
     * Clean all unused URL.
     */
    public function clean() {
        $virtual = VSVirtual::getInstance();
        $paging = VSPaging::getInstance();
        $paging->setCheckPage(false);

        $page = VSNumber::parseInt($this->request->get('page'));
        if($page < 1) $page = 1;
        $paths = $this->model->getAll();

        if($page == 1) {
            $pagingElements = $this->model->getPagingElements();
            VSSession::set('path_clean_max_page', $pagingElements['last']);
        }

        $maxPage = VSSession::get('path_clean_max_page');
        if($page > $maxPage) VSRedirect::to('path');

        $model = null;
        $changeModel = true;
        $previousModuleName = null;
        foreach($paths as $path) {
            $parts = VSString::explode($path->getReal());
            $moduleName = $parts[0];
            if($moduleName !== $previousModuleName) {
                $changeModel = true;
            }

            if(!isset($parts[1])) continue;
            if(!isset($parts[2])) continue;

            $actionName = $parts[1];
            if($actionName == 'category') {
                $changeModel == true;
                $moduleName = 'Category';
            }
            $previousModuleName = $moduleName;

            $itemId = $parts[2];
            if($changeModel) {
                $realModuleName = $moduleName;
                if($virtual->hasModule($moduleName)) {
                    $virtualModule = $virtual->getByClass($moduleName);
                    $realModuleName = $virtualModule->getParentClass();
                }

                if(VSModule::checkInstall($realModuleName)) {
                    $model = VSModel::load($realModuleName);
                    $changeModel = false;
                }
                else {
                    $this->model->remove($path->getId());
                    continue;
                }
            }

            try {

                $item = $model->getItem($itemId);
                continue;
            }
            catch(VSException $e) {
                $this->model->remove($path->getId());
            }
        }

        $this->view->render('path/clean', array(
            'page' => $page
        ));
    }

    /**
     * Rebuild alias of all content in a module.
     */
    public function postReset() {
        $moduleName = $this->request->post('module');
        $format = VSString::trim($this->request->post('format'));
        // Update new setting
        $setting = VSSetting::getInstance();
        $settingItem = $setting->getByKey($moduleName.'_slug_format');
        $setting->edit($settingItem->getId(), array(
            'value' => $format
        ));
        $setting->updateCacheFile($moduleName.'_slug_format', $format);

        VSRedirect::to('path/reset&module='.$moduleName);
    }

    public function reset() {
        $moduleName = $this->request->get('module');

        try {
            $virtual = VSVirtual::getInstance();
            $paging = VSPaging::getInstance();
            $paging->setCheckPage(false);

            $realModuleName = $moduleName;
            if($virtual->hasModule($moduleName)) {
                $virtualModule = $virtual->getByClass($moduleName);
                $realModuleName = $virtualModule->getParentClass();
            }
            $model = VSModel::load(VSString::toTitle($realModuleName));

            // Pagination identify
            $page = VSNumber::parseInt($this->request->get('page'));
            if($page < 1) $page = 1;
            $items = $model->getAll(array(
                'module' => $moduleName,
                'paging' => true
            ));

            if($page == 1) {
                $pagingElements = $model->getPagingElements();

                $maxPage = 1;
                if(!empty($pagingElements)) $maxPage = $pagingElements['last'];

                VSSession::set('path_clean_max_page', $maxPage);
            }

            $maxPage = VSSession::get('path_clean_max_page');
            if($page > $maxPage) VSRedirect::to($moduleName);

            $path = VSPath::getInstance();
            $this->model->setSlugFormat(VSSetting::s($moduleName.'_slug_format', '%detail%/%itemname%'));
            $this->model->setModuleName($moduleName);
            foreach($items as $item) {
                $detailPath = $moduleName.'/detail/'.$item->getId();
                $itemPath = $path->getByReal($detailPath, VSPath::NON_REDIRECT);
                $aliasPath = $this->model->buildSlug($item);
                if(false === $itemPath) {
                    $data = $this->model->validate($detailPath, $aliasPath);
                    if ($data !== true) {
                        $this->model->add($data);
                    }

                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('path_reset_add_success', 'Đường dẫn <b>%s (#%d)</b> đã được thêm thành công!'),
                        $item->getTitle(), $item->getId()
                    ));

                    continue;
                }

                $this->model->updateField($itemPath->getId(), 'alias', $aliasPath);
                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('path_reset_item_success', 'Đường dẫn <b>%s (#%d)</b> đã được thiết lập thành công!'),
                    $item->getTitle(), $item->getId()
                ));
            }
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
        }

        $this->view->render('path/reset', array(
            'module' => $moduleName,
            'page' => $page
        ));
    }

    public function switchView()
    {
        $view = VSSession::get('path_view_type');
        if ($view != 'content') {
            VSSession::set('path_view_type', 'content');
        } else {
            VSSession::set('path_view_type', 'redirect');
        }

        VSRedirect::to('path');
    }

    public function postAlias()
    {
        //$real = $this->request->post('real');
        $alias       = $this->request->post('alias');
        $real        = $this->request->post('view');
        $destination = $this->request->post('destination');
        $newInput    = $this->request->post('input_new');
        $inputReal   = VSSession::get('path_input_real');
        $inputAlias  = VSSession::get('path_input_alias');

        if ($destination == 'new') {
            if (empty($newInput)) {
                VSAlert::setError($this->lang->t('path_no_input_new', 'Bạn phải nhập vào đường dẫn mới'));
                $this->view->render('Path/alias', array(
                    'list'       => $list,
                    'real'       => $real,
                    'alias'      => $alias,
                    'inputreal'  => $inputReal,
                    'inputalias' => $inputAlias,
                    'redirect'   => VSPath::REDIRECT,
                ));
                return;
            }
            // Change alias to new input
            $alias = $newInput;

            try {
                $this->model->validate($real, $alias);
            } catch (VSException $e) {
                $this->view->render('Path/alias', array(
                    'list'       => $list,
                    'real'       => $real,
                    'alias'      => $alias,
                    'inputreal'  => $inputReal,
                    'inputalias' => $inputAlias,
                    'redirect'   => VSPath::REDIRECT,
                ));
                return;
            }
        } else {
            $alias = $destination;
        }

        try {
            $this->model->setValidate();
            $this->model->addByAlias($real, $alias);
            $msg = $this->lang->t('path_update_success', 'Hệ thống đường dẫn được cập nhật thành công');
            VSAlert::setSuccess($msg);
            VSRedirect::to('path');
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->view->render('Path/alias', array(
                'list'       => $list,
                'real'       => $real,
                'alias'      => $alias,
                'inputreal'  => $inputReal,
                'inputalias' => $inputAlias,
                'redirect'   => VSPath::REDIRECT,
            ));
        }
    }

    public function postReal()
    {
        $real        = $this->request->post('real');
        $alias       = $this->request->post('alias');
        $destination = $this->request->post('destination');
        $newInput    = $this->request->post('input_new');
        $list        = $this->model->getAllByReal($real);
        $inputReal   = VSSession::get('path_input_real');
        $inputAlias  = VSSession::get('path_input_alias');
        // ddd($real, $alias, $destination, $newInput, $inputReal, $inputAlias);

        if ($destination == 'new') {
            if (empty($newInput)) {
                VSAlert::setError($this->lang->t('path_no_input_new', 'Bạn phải nhập vào đường dẫn mới'));
                $this->view->render('Path/real', array(
                    'list'       => $list,
                    'real'       => $real,
                    'alias'      => $alias,
                    'inputreal'  => $inputReal,
                    'inputalias' => $inputAlias,
                    'redirect'   => VSPath::REDIRECT,
                ));
                return;
            }
            // Change alias to new input
            $alias = $newInput;

            try {
                $this->model->validate($real, $alias);
            } catch (VSException $e) {
                $this->view->render('Path/real', array(
                    'list'       => $list,
                    'real'       => $real,
                    'alias'      => $alias,
                    'inputreal'  => $inputReal,
                    'inputalias' => $inputAlias,
                    'redirect'   => VSPath::REDIRECT,
                ));
                return;
            }
        } else {
            $alias = $destination;
        }

        try {
            $this->model->start();
            $this->model->setValidate();
            $this->model->addByReal($real, $alias);
            $this->model->end();

            $msg = $this->lang->t('path_update_success', 'Hệ thống đường dẫn được cập nhật thành công');
            VSAlert::setSuccess($msg);
            VSRedirect::to('path');
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->view->render('Path/real', array(
                'list'       => $list,
                'real'       => $real,
                'alias'      => $alias,
                'inputreal'  => $inputReal,
                'inputalias' => $inputAlias,
                'redirect'   => VSPath::REDIRECT,
            ));
        }
    }

    public function confirm()
    {
        $type = $this->request->vs(2);

        $real       = VSSession::get('path_real');
        $alias      = VSSession::get('path_alias');
        $inputReal  = VSSession::get('path_input_real');
        $inputAlias = VSSession::get('path_input_alias');

        switch ($type) {
            case 'real':
                $list   = $this->model->getAllByReal($real);
                $render = 'Path/real';
                break;
            case 'alias':
                $list   = $this->model->getAllByReal($alias);
                $render = 'Path/alias';
                break;
        }

        $this->view->render($render, array(
            'list'       => $list,
            'real'       => $real,
            'alias'      => $alias,
            'inputreal'  => $inputReal,
            'inputalias' => $inputAlias,
            'redirect'   => VSPath::REDIRECT,
        ));
    }

    // public function postUpdateField($model = '')
    // {
    //     if (empty($model) || !($model instanceof VSModelBackend)) {
    //         $model = $this->model;
    //     }
    //
    //     $id    = $this->request->post('pk');
    //     $name  = $this->request->post('name');
    //     $value = $this->request->post('value');
    //
    //     try {
    //         $value = $model->editField($id, $name, $value);
    //         VSJson::response(array('value' => $value));
    //     } catch (VSException $e) {
    //         VSJson::response(array('status' => 'error', 'msg' => $e->message()));
    //     }
    // }

    public function postSearch()
    {
        $kw = $this->request->post('keyword');

        VSSession::set('path_search_keyword', $kw);

        VSRedirect::to(VSRequest::vs(0) . '/searching');
    }

    public function searching()
    {
        $keyword = VSSession::get('path_search_keyword');
        $list    = $this->model->search($keyword, array('real', 'alias', 'item_slug'));

        $this->view->addNav($this->lang->t('path_nav_search', 'Tìm đường dẫn'));
        $this->view->render('Path/index', array(
            'list'          => $list,
            'nonredirect'   => VSPath::NON_REDIRECT,
            'searchKeyword' => $keyword,
        ));
    }

    public function index()
    {
        $this->view->addNav($this->lang->t('path_nav_index', 'Danh sách'));
        $list   = $this->model->getAll();

        $this->view->make(array(
            'list'        => $list,
            'nonredirect' => VSPath::NON_REDIRECT,
        ));
    }

    public function postIndex()
    {
        $data = $this->validate->run($this->request->post(), array(
            'real'  => 'required',
            'alias' => 'required',
        ));

        $list   = $this->model->getAll();

        if ($data === false) {
            VSAlert::setError($this->validate->getErrors($this));
            $this->view->make(array(
                'data'        => $this->model->parseInput($this->request->post()),
                'list'        => $list,
                'edit'        => true,
                'nonredirect' => VSPath::NON_REDIRECT,
            ));
            return;
        }

        try {
            $data['alias'] = trim($data['alias']);
            $data['alias'] = trim($data['alias'],'/');
            if(empty($data['alias'])) $data['alias'] = 'home';

            $data = $this->model->validate($data['real'], $data['alias']);
            if ($data !== true) {
                $this->model->add($data);
            }
            $msg = $this->lang->t('path_add_success', 'Thêm đường dẫn mới thành công');
            VSAlert::setSuccess($msg);
            VSRedirect::to('path');
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->view->render('Path/index',array(
                'data'        => $this->model->parseEntity($data),
                'list'        => $list,
                'edit'        => true,
                'nonredirect' => VSPath::NON_REDIRECT,
            ));
        }
    }
}
