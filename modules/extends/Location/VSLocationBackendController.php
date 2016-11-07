<?php
/**
 * Class VSLocationBackendController
 * @category Module
 * @package Location
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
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
        $this->labelModel = VSModel::getInstance()->load('Label');

        // $this->view->addNav($this->lang->t('project_nav',"Thông tin cá nhân"),'profile');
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
