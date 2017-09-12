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
    public $admin = null;

    public function __construct() {
        parent::__construct();

        $this->admin = VSAdmin::getInstance()->getAuthenticated();
    }

    public function init() {
        VSEvent::listen('admin/accounting/list','VSPosAccountingEventHandler::getAccountingFilters');
    }

    public static function getAccountingFilters() {
        $user = VSAdmin::getInstance()->getAuthenticated();
        $modelPos = VSModel::getInstance()->load('Pos');
        $ids = $modelPos->getIdsByUser($user);

        $filters = array(
            'object' => array(
                'type' => 'Pos',
                'ids' => $ids
            )
        );

        return $filters;
    }
}
