<?php
/**
 * Class VSMapBackendController
 * @category Module
 * @package Location
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VMCS 7.5, Map 1.0
 */

class VSMapBackendController extends VSControllerBackend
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

        $this->view->addNav($this->lang->t('map_nav', 'Bản đồ'), 'map');
    }

    public function postCopyMarkers() {
        $mapId = $this->request->post('map_id');
        $sourceId = $this->request->post('source');

        try {
            if($mapId == $sourceId) {
                throw new VSExeption('Bản đồ nguồn và đích trùng nhau', 'map_copy_same_map');
            }

            $map = $this->model->getItem($mapId);
            $source = $this->model->getItem($sourceId);

            $modelMarker = VSModel::load($this->model, 'Marker');
            $modelMarker->copy($source, $map);

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('map_copy_success', 'Địa điểm của bản đồ <b>%s</b> đã được copy sang cho bản đồ <b>%s</b> thành công!'),
                $source->getTitle(), $map->getTitle()
            ));

            VSRedirect::to('map/mark/'.$map->getId());
        }
        catch(VSExeption $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('map/mark/'.$mapId);
        }
    }

    public function postGetByLanguage() {
        VSJson::process(function() {
            $languageId = $this->request->post('languageId');
            $modelLanguage = VSModel::load('Language');
            $language = $modelLanguage->getItem($languageId);

            $maps = $this->model->getByLanguage($language);

            $mapData = [];
            foreach($maps as $map) {
                $mapData[$map->getId()] = $map->getTitle();
            }

            $result['maps'] = $mapData;

            return $result;
        });
    }

    public function postMoveMarker() {
        VSJson::process(function() {
            $data = $this->request->post();

            $map = $this->model->getItem($data['map_id']);
            $modelMarker = VSModel::load($this->model, 'Marker');
            $marker = $modelMarker->getItem($data['marker_id']);
            $modelMarker->move($map, $marker, $data['lat'], $data['lng']);
        });
    }

    public function deleteMarker() {
        $markerId = $this->request->vs(2);
        $mapId = $this->request->vs(3);

        try {
            $modelMarker = VSModel::load($this->model, 'Marker');
            $modelMarker->start();
            $marker = $modelMarker->remove($markerId);
            $modelMarker->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('map_marker_delete_success', 'Địa điểm <b>%s (#%d) đã được xoá khỏi hệ thống.</b>'),
                $marker->getTitle(), $marker->getId()
            ));
        }
        catch(VSExeption $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('map/mark/'.$mapId);
    }

    public function postUpdateMarker() {
        VSJson::process(function(){
            $markerId = $this->request->vs(2);
            $data = $this->request->post();

            $modelMarker = VSModel::load($this->model, 'Marker');
            $modelMarker->start();
            $modelMarker->edit($markerId, $data);
            $modelMarker->end();
        });
    }

    public function postAddMarker() {
        VSJson::process(function(){
            $data = $this->request->post();

            if(empty($data['title'])) {
                throw new VSException('Tiêu đề không được để trống','map_save_marker_empty_title');
            }

            $map = $this->model->getItem($data['map_id']);
            $modelMarker = VSModel::load($this->model, 'Marker');

            $modelMarker->start();
            $modelMarker->addToMap($map, $data);
            $modelMarker->end();
        });
    }

    public function mark() {
        $map = $this->_checkRequestId();

        VSFileHandler::requestFeatured('Map', $map->getId());
        $modelMarker = VSModel::load($this->model, 'Marker');
        $modelMarker->loadByMap($map);

        $this->view->make(array(
            'map' => $map
        ));
    }

    public function postSave() {
        $map = $this->_checkRequestId();

        $data = $this->validate->run($this->request->post(), array(
            'title' => 'required'
        ), false);

        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                $this->model->start();

                if (false !== $map) {
                    $updatedMap = $this->model->edit($map->getId(), $data);
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('map_edit_success', 'Bản đồ <b>%s (#%d)</b> được cập nhật thành công!'),
                        $map->getTitle(), $map->getId()
                    ));
                } else {
                    $mapId = $this->model->add($data);

                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('map_add_success', 'Thêm bản đồ <b>%s (#%d)</b> thành công!'),
                        $data['title'], $mapId
                    ));
                }

                $this->model->end();

                if (!empty(VSRequest::get('return'))) {
                    VSRedirect::to(VSURL::base() . VSString::replace(VSURL::serialize(VSArray::removeKeys(VSRequest::get(), array('vs'))), 'return=', ''));
                }

                VSRedirect::to(VSRequest::vs(0) . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
            } catch (VSException $e) {
                $this->model->back();
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);

            VSFileHandler::request('Map', $this->request->post('id'));
            $categories = $this->modelCategory->getByModule($this->request->vs(0));

            $this->view->render('Map/form', array(
                'map'    => $this->model->parseInput($this->request->post()),
                'categories' => $categories,
            ));
        }
    }

    public function edit() {
        $map = $this->_checkRequestId();
        $maps = $this->model->getAll();

        VSFileHandler::requestFeatured('Map', VSArray::keys($maps));

        $this->view->render('Map/index', array(
            'map' => $map,
            'maps' => $maps
        ));
    }

    public function index() {
        $maps = $this->model->getAll();

        VSFileHandler::requestFeatured('Map', VSArray::keys($maps));

        $this->view->make(array(
            'maps' => $maps
        ));
    }
}
