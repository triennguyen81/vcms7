<?php
/**
 * Class VSLocationBackendController
 * @category Module
 * @package Location
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VMCS 7.4.0, Location 1.0
 */

class VSLocationBackendController extends VSControllerBackend {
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
        $this->model = VSModel::getInstance()->load($this);
        $this->modelArea = VSModel::getInstance()->load($this->model,'Area');

        $this->view->addNav($this->lang->t('location_nav',"Địa danh & Địa điểm"),'location');
    }

    public function suggest() {
        $keyword = $this->request->get('keyword');
        $page = $this->request->get('page');

        if(strlen($keyword) < 3) return VSJson::response(array());

        $rootArea = $this->modelArea->getRoot();
        $areas = $this->modelArea->search($keyword,array(), array(
            'left >' => $rootArea->getLeft(),
            'right <' => $rootArea->getRight()
        ));

        $result = array();
        foreach($areas as $area) {
            $a['id'] = $area->getId();
            $a['text'] = $area->getTitle();
            if($area->getParentId() != $rootArea->getId()) {
                $paths = $this->modelArea->getPath($area->getId());
                $paths = array_reverse($paths);
                foreach($paths as $item) {
                    if($item->getId() == $area->getId()
                    || $item->getId() == $rootArea->getId()) continue;
                    $a['text'] .= ", ".$item->getTitle();
                }
            }
            $result[] = $a;
        }

        VSJson::response($result);
    }

    public function loadChildren() {
        $parentId = $this->request->get('area_id');
        $result = array('status' => true, 'message' => '');
        try {
            $areas = $this->modelArea->getChildren($parentId);
            $result['html'] = $this->view->render('Location/list.areas', array(
                'areas' => $areas
            ), false);
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function areaItem()
    {
        $areaId = $this->request->get('area_id');

        $result = array('status' => true, 'message' => '');
        try {
            $area = $this->modelArea->getItem($areaId);

            $result['html'] = $this->view->render('Location/list.area', array(
                'item' => $area
            ), false);
        } catch (VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postEditItem()
    {
        $result = array('status' => true, 'message' => '');
        try {
            $areaId    = $this->request->post('area_id');
            $title = $this->request->post('area_title');

            if (empty($title)) {
                throw new VSException("Tiêu đề khu vực không được rỗng", 'area_edit_title_empty');
            }

            $this->modelArea->updateField($areaId, 'title', $title);
            $area   = $this->modelArea->getItem($areaId);

            $result['message'] = $this->lang->t('area_title_save_success', "Tiêu đề khu vực đã được lưu");
            $result['html'] = $this->view->render('Location/list.area', array(
                'item' => $area
            ), false);
        } catch (VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function editItem()
    {
        $areaId = $this->request->get('area_id');
        $result = array('status' => true, 'message' => '');

        try {
            $area = $this->modelArea->getItem($areaId);
            $result['html'] = $this->view->render('Location/area.form', array(
                'item' => $area,
            ), false);
        } catch (VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postSave() {
        $area = $this->_checkRequestId($this->modelArea);

        $errors = array();
        $data = $this->validate->run($this->request->post(), array(
            'title'     => 'required'
        ), true);
        if(false === $data) $errors = $this->validate->getErrors($this);

        if(empty($errors)) {
            try {
                if(false === $area) {
                    $area = $this->modelArea->add($data);
                    $msg = sprintf($this->lang->t('location_add_area_success', "Thêm khu vực %s mới thành công!"), $area->getTitle());
                }
                else {
                    $this->modelArea->edit($area->getId(), $data);
                    $msg = sprintf($this->lang->t('location_edit_area_success', "Chỉnh sửa khu vực %s thành công!"), $area->getTitle());
                }

                $this->setMessage($msg);
                VSRedirect::to('location');
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if(!empty($errors)) {
            $areas = $this->modelArea->getChildren();
            $this->setErrors($errors);
            $this->view->render('Location/index', array(
                'area'   => $this->model->parseEntity($data),
                'areas'   => $areas
            ));
        }
    }

    /**
     * Just for prevent parent call init to identify attribute.
     */
    public function init() {}

    public function edit() {
        $area = $this->_checkRequestId($this->modelArea);
        $areas = $this->modelArea->getChildren();
        $this->view->renderWithFile('Location/index', array(
            'area'  => $area,
            'areas' => $areas
        ));
    }

    /**
     * Index process.
     */
    public function index()
    {
        $areas = $this->modelArea->getChildren();
        $this->view->renderWithFile('Location/index', array(
            'areas'        => $areas
        ));
    }

    public function searchArea() {
        $keyword = $this->request->get('kw');
        $page = $this->request->get('page');

        $root = $this->labelModel->getModuleRootLabel('area');
        $areas = $this->labelModel->search($keyword,array(),array(
            'where' => array(
                'left >' => $root->getLeft(),
                'right <' => $root->getRight()
            )
        ));
        $result = array();
        foreach($areas as $area) {
            $a['id'] = $area->getId();
            $a['title'] = $area->getTitle();
            if($area->getParentId() != $root->getId()) {
                $paths = $this->labelModel->getPath($area->getId());
                $paths = array_reverse($paths);
                foreach($paths as $item) {
                    if($item->getId() == $area->getId()
                    || $item->getId() == $root->getId()) continue;
                    $a['title'] .= ", ".$item->getTitle();
                }
            }
            $result[] = $a;
        }

        VSJson::response($result);
    }
}
