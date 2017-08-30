<?php
/**
 * Class VSPosAccountingEventHandler
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Pos 1.0
 */

class VSPosAccountingEventHandler extends VSEventHandler implements VSEventHandlerInterface {
    public function __construct() {
        parent::__construct();
    }

    public function init() {
        VSEvent::listen('admin/accounting/operatingcost','VSPosAccountingEventHandler::extendOperatingCostSQL');
    }

    public static function extendOperatingCostSQL(&$joins, &$conditions) {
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
