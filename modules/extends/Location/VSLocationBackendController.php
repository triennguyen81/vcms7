<?php
/**
 * Class VSLocationBackendController
 * @category Module
 * @package Location
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VMCS 7.4.0, Location 1.0
 */

class VSLocationBackendController extends VSControllerBackend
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
        $this->model     = VSModel::load($this);
        $this->modelArea = VSModel::load($this->model, 'Area');

        $this->view->addNav($this->lang->t('location_nav', "Địa danh & Địa điểm"), 'location');
    }

    public function buildPath()
    {
        $maxArea = 30;

        $areas = $this->modelArea->getAll(array(
            'limit' => $maxArea,
        ));

        if (empty($areas) || count($areas) < $maxArea) {
            VSRedirect::to('location');
        }

        foreach ($areas as $area) {
            if ($area->isRoot()) {
                continue;
            }

            $paths = $this->modelArea->getPath($area->getId());
            $paths = array_reverse($paths);

            $pathAreas = [];
            foreach ($paths as $pathArea) {
                $pathAreas[] = $pathArea->getTitle();
            }

            $path = VSString::implode(', ', $pathAreas);
            $this->modelArea->updateField($area->getId(), 'path', $path);

            VSAlert::setSuccess(VSString::format(
                'Cập nhật path cho khu vực <b>%s</b> thành công!', $area->getTitle()
            ));
        }

        $page = intval(VSRequest::get('page'));
        if (empty($page)) {
            $page = 1;
        }

        $this->view->render('Location/buildpath', array(
            'page' => $page,
        ));
    }

    public function __importProvinces($locationController)
    {
        try {
            $provinces = $locationController->getProvinces();
            $rootArea  = $this->modelArea->getRoot();

            $count = 0;
            $maps  = array();
            foreach ($provinces as $province) {
                $area = $this->modelArea->add(array(
                    'parent_id' => $rootArea->getId(),
                    'title'     => $province->getTitle(),
                    'status'    => 1,
                ));

                $maps[$area->getId()] = $province->getId();
                $count++;
            }

            VSSession::set('location_import_provinces', $maps);
            VSAlert::setSuccess(sprintf(
                $this->lang->t('location_import_province_success', "Đã cập nhật %d tỉnh thành thành công!"),
                $count
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('location');
    }

    public function __importDistricts($locationController)
    {
        $maps = VSSession::get('location_import_provinces');

        $districtMaps = VSSession::get('location_import_districts');
        if (empty($districtMaps)) {
            $districtMaps = array();
        }

        if (empty($maps)) {
            VSAlert::setSuccess($this->lang->t('location_import_district_success', "Cập nhật Quận/Huyện vào các Tỉnh Thành thành công"));
            VSRedirect::to('location');
        }

        $quantity = intval($this->request->get('quantity'));

        $count              = 0;
        $importedAreas      = array();
        $totalImportedAreas = 0;
        foreach ($maps as $areaId => $shipchungAreaId) {
            if ($count >= $quantity) {
                break;
            }

            $districts = $locationController->getAreas($shipchungAreaId, 'district');
            foreach ($districts as $district) {
                $area = $this->modelArea->add(array(
                    'parent_id' => $areaId,
                    'title'     => $district->getTitle(),
                    'status'    => 1,
                ));

                $districtMaps[$area->getId()]  = $district->getId();
                $importedAreas[$area->getId()] = array(
                    'shipchungId' => $district->getId(),
                    'title'       => $area->getTitle(),
                );

                $totalImportedAreas++;
            }

            unset($maps[$areaId]);
            $count++;
        }

        VSSession::set('location_import_provinces', $maps);
        VSSession::set('location_import_districts', $districtMaps);

        VSAlert::setSuccess(sprintf(
            $this->lang->t('location_import_district_page_success', "Cập nhật %d Quận/Huyện vào %d Tỉnh Thành. Hệ thống sẽ tiếp tục cập nhật trong vòng 3s."),
            $totalImportedAreas, $count
        ));

        $this->view->render('Location/import', array(
            'importedAreas' => $importedAreas,
        ));
    }

    public function __importWards($locationController)
    {
        $districtMaps = VSSession::get('location_import_districts');

        if (empty($districtMaps)) {
            VSAlert::setSuccess($this->lang->t('location_import_ward_success', "Cập nhật Phường/Xã vào các Quận/Huyện thành công"));
            VSRedirect::to('location');
        }

        $quantity = intval($this->request->get('quantity'));

        $count              = 0;
        $wardMaps           = array();
        $importedAreas      = array();
        $totalImportedAreas = 0;
        foreach ($districtMaps as $areaId => $shipchungAreaId) {
            if ($count >= $quantity) {
                break;
            }

            $wards = $locationController->getAreas($shipchungAreaId, 'ward');
            foreach ($wards as $ward) {
                $area = $this->modelArea->add(array(
                    'parent_id' => $areaId,
                    'title'     => $ward->getTitle(),
                    'status'    => 1,
                ));

                $wardMaps[$area->getId()]      = $ward->getId();
                $importedAreas[$area->getId()] = array(
                    'shipchungId' => $ward->getId(),
                    'title'       => $area->getTitle(),
                );

                $totalImportedAreas++;
            }

            unset($districtMaps[$areaId]);
            $count++;
        }

        VSSession::set('location_import_districts', $districtMaps);

        VSAlert::setSuccess(sprintf(
            $this->lang->t('location_import_ward_page_success', "Cập nhật %d Phường/Xã vào %d Quận/Huyện. Hệ thống sẽ tiếp tục cập nhật trong vòng 3s."),
            $totalImportedAreas, $count
        ));

        $this->view->render('Location/import', array(
            'importedAreas' => $importedAreas,
        ));
    }

    public function import()
    {
        $locationController = $this->model->getAPIController();
        $type               = $this->request->vs(2);

        switch ($type) {
            case 'province':
                $this->__importProvinces($locationController);
                break;
            case 'district':
                $this->__importDistricts($locationController);
                break;
            case 'ward':
                $this->__importWards($locationController);
                break;
        }
    }

    public function suggest()
    {
        $keyword = $this->request->get('keyword');
        $page    = $this->request->get('page');

        if (strlen(trim($keyword)) < 3) {
            return VSJson::response(array());
        }

        $rootArea = $this->modelArea->getRoot();
        $areas    = $this->modelArea->suggest($keyword, $rootArea);

        $result = array();
        foreach ($areas as $area) {
            $a['id']   = $area->getId();
            $a['text'] = $area->getTitle();
            if ($area->getParentId() != $rootArea->getId()) {
                $paths = $this->modelArea->getPath($area->getId());
                $paths = array_reverse($paths);
                foreach ($paths as $item) {
                    if ($item->getId() == $area->getId()
                        || $item->getId() == $rootArea->getId()) {
                        continue;
                    }

                    $a['text'] .= ", " . $item->getTitle();
                }
            }
            $result[] = $a;
        }

        VSJson::response($result);
    }

    public function postLoadAreaChildren()
    {
        VSJson::process(function () {
            $parentId  = $this->request->post('id');
            $level     = intval($this->request->post('level')) + 1;
            $areaIds   = VSArray::parseInt($this->request->get('areaIds'));
            $itemId    = $this->request->post('itemId');
            $areaPrefix = $this->request->post('areaPrefix');

            $areas          = $this->modelArea->getChildren($parentId);

            $result['html'] = $this->view->render('Location/Area/checklist.children', [
                'parentId'   => $parentId,
                'areaPrefix' => $areaPrefix,
                'areas'      => $areas,
                'level'      => $level,
                'areaIds'   => $areaIds,
                'itemId'     => $itemId,
            ], false);

            return $result;
        });
    }

    public function loadChildren()
    {
        $parentId = $this->request->get('area_id');
        $result   = array('status' => true, 'message' => '');
        try {
            $areas          = $this->modelArea->getChildren($parentId);
            $result['html'] = $this->view->render('Location/list.areas', array(
                'areas' => $areas,
            ), false);
        } catch (VSException $e) {
            $result['status']  = false;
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
                'item' => $area,
            ), false);
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postEditItem()
    {
        $result = array('status' => true, 'message' => '');
        try {
            $areaId = $this->request->post('area_id');
            $title  = $this->request->post('area_title');

            if (empty($title)) {
                throw new VSException("Tiêu đề khu vực không được rỗng", 'area_edit_title_empty');
            }

            $this->modelArea->updateField($areaId, 'title', $title);
            $area = $this->modelArea->getItem($areaId);

            $result['message'] = $this->lang->t('area_title_save_success', "Tiêu đề khu vực đã được lưu");
            $result['html']    = $this->view->render('Location/list.area', array(
                'item' => $area,
            ), false);
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function editItem()
    {
        $areaId = $this->request->get('area_id');
        $result = array('status' => true, 'message' => '');

        try {
            $area           = $this->modelArea->getItem($areaId);
            $result['html'] = $this->view->render('Location/area.form', array(
                'item' => $area,
            ), false);
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postSave()
    {
        $area   = $this->_checkRequestId($this->modelArea);
        $errors = array();
        $data   = $this->validate->run($this->request->post(), array(
            'title' => 'required',
        ), true);

        if (false === $data) {
            $errors = $this->validate->getErrors($this);
        }

        if (empty($errors)) {
            try {
                $this->modelArea->start();

                if (false === $area) {
                    $area = $this->modelArea->add($data);
                    $msg  = sprintf($this->lang->t('location_add_area_success', "Thêm khu vực %s mới thành công!"), $area->getTitle());
                } else {
                    $this->modelArea->edit($area->getId(), $data);
                    $msg = sprintf($this->lang->t('location_edit_area_success', "Chỉnh sửa khu vực %s thành công!"), $area->getTitle());
                }

                $this->modelArea->end();

                VSAlert::setSuccess($msg);
                VSRedirect::to('location');
            } catch (VSException $e) {
                $this->modelArea->back();

                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            $areas = $this->modelArea->getChildren();
            VSAlert::setError($errors);
            $this->view->render('Location/index', array(
                'area'  => $this->model->parseEntity($data),
                'areas' => $areas,
            ));
        }
    }

    /**
     * Just for prevent parent call init to identify attribute.
     */
    public function init()
    {}

    public function edit()
    {
        $area  = $this->_checkRequestId($this->modelArea);
        $areas = $this->modelArea->getChildren();
        $this->view->render('Location/index', array(
            'area'  => $area,
            'areas' => $areas,
        ));
    }

    /**
     * Index process.
     */
    public function index()
    {
        $areas = $this->modelArea->getChildren();
        $this->view->render('Location/index', array(
            'areas' => $areas,
        ));
    }

    public function searchArea()
    {
        $keyword = $this->request->get('kw');
        $page    = $this->request->get('page');

        $root  = $this->labelModel->getModuleRootLabel('area');
        $areas = $this->labelModel->search($keyword, array(), array(
            'where' => array(
                'left >'  => $root->getLeft(),
                'right <' => $root->getRight(),
            ),
        ));
        $result = array();
        foreach ($areas as $area) {
            $a['id']    = $area->getId();
            $a['title'] = $area->getTitle();
            if ($area->getParentId() != $root->getId()) {
                $paths = $this->labelModel->getPath($area->getId());
                $paths = array_reverse($paths);
                foreach ($paths as $item) {
                    if ($item->getId() == $area->getId()
                        || $item->getId() == $root->getId()) {
                        continue;
                    }

                    $a['title'] .= ", " . $item->getTitle();
                }
            }
            $result[] = $a;
        }

        VSJson::response($result);
    }

    public function deleteArea()
    {
        $id = $this->request->vs(2);

        try {
            $item = $this->modelArea->getItem($id);

            $this->modelArea->start();
            $this->modelArea->remove($id);
            $this->modelArea->end();

            $msg = sprintf($this->lang->t('delete_success', 'Danh mục %s (#%d) được cập nhật thành công!'),
                $item->getTitle(), $item->getId());
            VSAlert::setSuccess($msg);
        } catch (VSException $e) {
            $this->modelArea->back();
            VSAlert::setError($e->message());
        }

        VSRedirect::to(VSRequest::vs(0));
    }
}
