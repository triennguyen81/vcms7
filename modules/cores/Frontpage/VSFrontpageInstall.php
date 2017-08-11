<?php
/**
 * Class Dashboard in Admin Panel
 * @category Dashboar
 * @package Admin
 * @author  <phu.lv@vietsol.net>
 * @version 1.0
 * @since VCMS 7.4.1, Admin 1.0
 */

class VSFrontpageInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Trang chủ VCMS");
        $this->_setDescription("Module vận hành trang chủ VCMS");
        $this->_setClass($this);
        $this->_setVersion("1.1");
        $this->_setCMSVersion("7.4.1");
        parent::__construct();
    }

    public function init()
    {
       
        // Table schema
<<<<<<< HEAD
        $this->_installerData->addVersion("1.0");
=======
        $this->_installerData->setVersion("1.1");
>>>>>>> 6e0507c23555d6a6f5e810b7288ac5e839755d82

    }

    public function initData() {

    }
}
