<?php
/**
 * Function Dashboard in Admin Panel
 * @category Dashboard
 * @package Admin
 * @author  <phu.lv@vietsol.net>
 * @version 1.0
 * @since VCMS 7.4.1, Admin 1.0
 */

class VSFrontpageBackendController extends VSControllerBackend
{
    private static $__instance = null;
    private static $modeModule = null;
    public $model;

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }
        $modeModule = VSModule::getInstance();
        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();
    }

    public function getServerLoad()
    {
        $load = array();
        if (stristr(PHP_OS, 'win')) {
            $wmi        = new COM("Winmgmts://");
            $server     = $wmi->execquery("SELECT LoadPercentage FROM Win32_Processor");
            $cpu_num    = 0;
            $load_total = 0;
            foreach ($server as $cpu) {
                $cpu_num++;
                $load_total += $cpu->loadpercentage;
            }

            $load[] = round($load_total / $cpu_num);

        } else {
            $load = sys_getloadavg();
        }

        return $load[0];
    }

    public function index()
    {
<<<<<<< HEAD
        if (VSSetting::s('global_admin_dashboard', 1)) {
            // Get free ram
            $freeRam = exec("free -m", $freeRam);
=======
        if (VSSetting::s('global_admin_dashboard',1)) {
                // Get free ram
            $freeRam =  exec('free -m',$freeRam);
>>>>>>> 908d14e8fe7d0e8787da1668ec4876b8b7238f5e
            if (VSModule::checkInstall('Article')) {
                // Get recent Article in admin
                $article       = VSModel::getInstance()->load('Article');
                $recentArticle = $article->getRecent();
                $this->view->addGlobal('recentArticle', $recentArticle);
                $this->view->addGlobal('totalArticle', $article->countByStatus());
            }
            if (VSModule::checkInstall('Product')) {
                // Get recent Product in admin
<<<<<<< HEAD
                $this->modelProduct = VSModel::getInstance()->load("Product");
                $recentProduct      = $this->modelProduct->getAll();
=======
                $this->modelProduct = VSModel::getInstance()->load('Product');
                $recentProduct = $this->modelProduct->getAll();
>>>>>>> 908d14e8fe7d0e8787da1668ec4876b8b7238f5e
                $this->view->addGlobal('recentProduct', $recentProduct);
            }
            // Get info of Disk
            $pathDisk     = getcwd();
            $gettotalDisk = disk_total_space($pathDisk);
            $getfreeDisk  = disk_free_space($pathDisk);
            $size_prefix  = array('B', 'KB', 'MB', 'GB', 'TB', 'EB', 'ZB', 'YB');
            $base         = 1024;
            $calTotalDisk = min((int) log($gettotalDisk, $base), count($size_prefix) - 1);
            $calFreeDisk  = min((int) log($getfreeDisk, $base), count($size_prefix) - 1);
            $freeDisk     = sprintf('%1.2f', $getfreeDisk / pow($base, $calFreeDisk)) . ' ' . $size_prefix[$calFreeDisk];
            $totalDisk    = sprintf('%1.2f', $gettotalDisk / pow($base, $calTotalDisk)) . ' ' . $size_prefix[$calTotalDisk];
            $usedDisk     = $totalDisk - $freeDisk . '' . $size_prefix[3];
            $percentFree  = floor(($freeDisk / $totalDisk) * 100);
            $percentUsed  = floor(($usedDisk / $totalDisk) * 100);

            $cpuload = floor($this->getServerLoad());
            // Get info admin member
            $admins      = VSModel::getInstance()->load('Admin');
            $members     = $admins->getAll();
            $totalMember = count($members);
            // Get news of vietsol.net
            $rss   = simplexml_load_file('http://www.vietsol.net/tin-tuc/rss');
            $vsnew = $rss->channel->item;
            // End news
            if (VSModule::checkInstall('Contact')) {
                $contactModel = VSModel::getInstance()->load('Contact');
                $this->view->addGlobal('totalContactNew', $contactModel->countByStatus());
                $this->view->addGlobal('itemContact', $contactModel->getAll());
                // ddd($contactModel->getAll());
            }
            // TOTAL_VISITORS
            $this->view->addGlobal('TOTAL_VISITORS', VSLog::getInstance()->countTotalVisitors());
            $this->view->addGlobal('VISITORS_ONLINE', VSLog::getInstance()->countVisitorsOnline());

            $vars = array(
                'totalDisk'   => $totalDisk,
                'freeDisk'    => $freeDisk,
                'usedDisk'    => $usedDisk,
                'percentFree' => $percentFree,
                'percentUsed' => $percentUsed,
                'totalMember' => $totalMember,
                'members'     => $members,
                'cpuload'     => $cpuload,
                'vsnew'       => $vsnew,
                'freeRam'     => $freeRam,
            );
            if (VSModule::checkInstall('Module')) {
                $modules         = VSModel::getInstance()->load('Module');
                $vars['modules'] = $modules->getAll();

                foreach ($vars['modules'] as $key => $value) {
                    if ($value->isUpToDate() == true) {
                        unset($vars['modules'][$key]);
                    }
                }
                // ddd($count);
            }
            if (VSModule::checkInstall('Order')) {
                // Get total order on dashboard
                $modelOrder            = VSModel::getInstance()->load('Order');
                $vars['totalOrder']    = $modelOrder->countByStatus();
                $vars['finishedOrder'] = $modelOrder->countByStatus(VSOrderStatus::FINISHED);
                $vars['cancelOrder']   = $modelOrder->countByStatus(VSOrderStatus::CANCELED);
                $vars['codOrder']      = $modelOrder->countByStatus(VSOrderStatus::PENDING_COD);
                $vars['atmOrder']      = $modelOrder->countByStatus(VSOrderStatus::PENDING_ATM);
                $vars['deliveOrder']   = $modelOrder->countByStatus(VSOrderStatus::DELIVERY);
                $vars['unpaidOrder']   = $modelOrder->countByStatus(VSOrderStatus::PENDING_UNPAID);
                $vars['itemOrders']    = $modelOrder->getAll();
            }
            // Render fronpage  template
            $this->view->render('Dashboard/index', $vars);
        } else {
            VSRedirect::to(VSSetting::s('admin_home_page_url', 'admin'));
        }
    }
}
