<?php
/**
 * Class VSPosAdminEventHandler
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Pos 1.0
 */

class VSPosAdminEventHandler extends VSEventHandler implements VSEventHandlerInterface {
    public function __construct() {
        parent::__construct();
    }

    public function init() {
        VSEvent::listen('admin/permission/load','VSPosAdminEventHandler::loadAdminPermissions');

        VSEvent::listen('admin/route/group', 'VSPosAdminEventHandler::routeGroup');

        VSEvent::listen('admin/list/header','VSPosAdminEventHandler::displayHeader');
        VSEvent::listen('admin/list/row','VSPosAdminEventHandler::displayRow');

        VSEvent::listen('admin/form/tab','VSPosAdminEventHandler::displayFormTab');
        VSEvent::listen('admin/form/tabcontent','VSPosAdminEventHandler::displayFormTabContent');
        VSEvent::listen('admin/form/js','VSPosAdminEventHandler::renderJS');

        VSEvent::listen('admin/create', 'VSPosAdminEventHandler::addAdminRoles');
    }

    public static function routeGroup(VSAdminEntity $admin) {
        $modelPos = VSModel::load('Pos');
        $modelPos->routeGroup($admin);
    }

    public static function addAdminRoles($adminId = 0, $data = array()) {
        if(empty($adminId) || !isset($data['pos_roles'])) return;

        $modelPos = VSModel::load('Pos');
        foreach($data['pos_roles'] as $posId => $groupId) {
            if(empty($groupId)) continue;

            $modelPos->changeGroup($posId, $adminId, $groupId);
        }
    }

    public static function renderJS(VSAdminEntity $admin = null) {
        $view = VSView::getInstance();
        $view->render('Pos/Role/form.js', array(
            'user' => $admin,
            'isSingleUser' => true
        ));
    }

    public static function displayFormTabContent(VSAdminEntity $user = null) {
        $admin = VSAdmin::getInstance()->getAuthenticated();
        if(!$admin->hasPermission('pos/owner')) return;

        try {
            $posModel = VSModel::load('Pos');
            $poss = $posModel->getAll(array('status' => true));
            $posModel->loadRoleByPoss($poss);

            $modelPermission = VSModel::load('Permission');
            $modelGroup      = VSModel::load($modelPermission, 'Group');
            $groups          = $modelGroup->getAll(array(
                'view_in_other' => 1
            ));

            $view = VSView::getInstance();
            $view->render('Pos/Role/admin.form.tabcontent',array(
                'user' => $user,
                'poss' => $poss,
                'groups' => $groups
            ));
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
        }
    }

    public static function displayFormTab() {
        $admin = VSAdmin::getInstance()->getAuthenticated();
        if(!$admin->hasPermission('pos/owner')) return;

        echo '<li>
            <a href="#admin-pos-role" data-toggle="tab">'.self::$lang->t('pos_admin_tab_role', 'Vai trò cửa hàng').'</a>
        </li>';
    }

    public static function loadAdminPermissions(VSAdminEntity $admin) {
        $modelPos = VSModel::load('Pos');
        $modelPos->loadAdminPermissions($admin);
    }

    /**
     * A process called when admin list page display.
     */
    public static function displayHeader() {
        echo '<th>'.self::$lang->t('pos_admin_list_header', 'Phân quyền').'</th>';
    }

    /**
     * A process called when admin list page display row.
     */
    public static function displayRow(VSAdminEntity $admin = null) {
        echo '<td><a href="'.VSURL::base().'pos/role/'.$admin->getId().'" class="btn btn-default"><i class="fa fa-key"></i></a>';
    }
}
