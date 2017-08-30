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
        VSEvent::listen('admin/list/header','VSPosAdminEventHandler::displayHeader');
        VSEvent::listen('admin/list/row','VSPosAdminEventHandler::displayRow');
    }

    public static function loadAdminPermissions(VSAdminEntity $admin) {
        $modelPos = VSModel::getInstance()->load('Pos');
        $modelPos->loadAdminPermissions($admin);
    }

    /**
     * A process called when admin list page display.
     */
    public static function displayHeader() {
        $language = VSLanguageBackend::getInstance();
        echo '<th>'.$language->t('pos_admin_list_header', 'Phân quyền').'</th>';
    }

    /**
     * A process called when admin list page display row.
     */
    public static function displayRow($params = array()) {
        $admin = VSArray::first($params);
        echo '<td><a href="'.VSURL::base().'pos/role/'.$admin->getId().'" class="btn btn-default"><i class="fa fa-key"></i></a>';
    }
}
