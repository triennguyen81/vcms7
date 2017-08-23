<?php
/**
 * Class VSCollaboratorInstall - Installer for User module.
 * Compatible with: VSInstaller 1.0, VSInstallerData 1.1
 * PHP version 5.6
 * @category Module
 * @package User
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Binh Dang Quang
 * @copyright 2004-2016 VCMS Group
 * @version 1.3
 *
 */

class VSCollaboratorInstall extends VSInstaller implements VSInstallerInterface
{
    private static $__instance = null;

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
        // These must be declared, the latest info of module
        $this->_setTitle("Cộng Tác Viên");
        $this->_setDescription("Module quản trị Cộng Tác Viên");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setDependencies('Promotion');
        $this->_setCMSVersion("7.3"); // Compatible version of CMS
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Cộng tác viên', 'user')->setIcon('user')
            ->addMenu("Danh sách", 'collaborator/index')->setIcon('bars');
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
        /**
         * Collaborator table
         */
            ->addTable('collaborators')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('name')->setVarchar(20)->notNull()->addComment('Tên')
            ->addColumn('email')->setVarchar(100)->notNull()->addComment('Email')
            ->addColumn('address')->setVarchar(128)->addComment('Địa chỉ')
            ->addColumn('phone')->setVarchar(30)->addComment('Số điện thoại')
            ->addColumn('api_id')->setVarchar(50)->addComment('API ID của bên thứ ba')
            ->addCreatedAt()->addUpdatedAt()
            ->addIndex(array('name'))->fullText()
            ->addIndex('email')->unique()
        ;

        parent::_init();
    }

    public function createData()
    {

    }
}
