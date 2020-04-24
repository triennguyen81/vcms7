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

        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();
    }

    private function __getRecentArticles() {
        if (!VSModule::checkInstall('Article')) return;

        // Get recent Article in admin
        $modelArticle       = VSModel::load('Article');
        $recentArticles = $modelArticle->getRecent();
        
        VSFileHandler::requestFeatured('Article', VSArray::keys($recentArticles));

        // Load authors
        $authorIds = [];
        foreach ($recentArticles as $article) {
            $authorIds[] = intval($article->getAuthorProfileId());
        }

        VSModule::blockVersion('Article', VSVersion::create('1.6.1'), 
        function() use(&$authorIds, $recentArticles) {
            $authorIds  = array_unique($authorIds);
            $modelProfile = VSModel::load('Profile');
            $authors    = $modelProfile->getByIds($authorIds);
            
            foreach ($recentArticles as $article) {
                $article->setAuthor($authors[$article->getAuthorProfileId()]);
            }            
        });

        return $recentArticles;
    }

    private function __getTotalArticles() {
        $modelArticle       = VSModel::load('Article');
        return $modelArticle->countByStatus();
    }

    public function index()
    {
        if (VSSetting::s('global_admin_dashboard', 1)) {
            $vars = [
                'VIRTUAL' => VSVirtual::getInstance(),
                'recentArticles' => $this->__getRecentArticles(),
                'totalArticles' => $this->__getTotalArticles()
            ];


            // if (VSModule::checkInstall('Product')) {
            //     // Get recent Product in admin
            //     $this->modelProduct = VSModel::load('Product');
            //     $recentProduct      = $this->modelProduct->getAll();
            //     $this->view->addGlobal('recentProduct', $recentProduct);
            // }
            // Get free ram
            // $freeRam = exec('free -m', $freeRam);
            // // Get info of Disk
            // $pathDisk     = getcwd();
            // $gettotalDisk = disk_total_space($pathDisk);
            // $getfreeDisk  = disk_free_space($pathDisk);
            // $size_prefix  = ['B', 'KB', 'MB', 'GB', 'TB', 'EB', 'ZB', 'YB'];
            // $base         = 1024;
            // $calTotalDisk = min((int) log($gettotalDisk, $base), count($size_prefix) - 1);
            // $calFreeDisk  = min((int) log($getfreeDisk, $base), count($size_prefix) - 1);
            // $freeDisk     = sprintf('%1.2f', $getfreeDisk / pow($base, $calFreeDisk)) . ' ' . $size_prefix[$calFreeDisk];
            // $totalDisk    = sprintf('%1.2f', $gettotalDisk / pow($base, $calTotalDisk)) . ' ' . $size_prefix[$calTotalDisk];
            // $usedDisk     = $totalDisk - $freeDisk . '' . $size_prefix[3];
            // $percentFree  = floor(($freeDisk / $totalDisk) * 100);
            // $percentUsed  = floor(($usedDisk / $totalDisk) * 100);

            $cpuload = floor(VSSystem::getServerLoad());
            // Get info admin member
            $admins      = VSModel::load('Admin');
            $vars['admins']     = $admins->getAll([
                'limit' => 8,
                'sort' => ['last_login' => 'DESC']
            ]);
            // ddd($vars['admins'][12]->lastLogin()->humanDiff());
            // $totalMember = count($members);

            try {
                // Get news of vietsol.net
                if (VSSetting::s('admin_dashboard_enable_news_feed', 1)) {
                    $response = VSRequest::doGet('https://www.vietsol.net/rss/tin-tuc-viet-solution',[],[
                        'transport' => VSRequest::TRANSPORT_SOCKET,
                        'timeout' => 0.03,
                        'connect_timeout' => 0.01
                    ]);
                    if (false !== $response) {
                        $rss = VSXML::parse($response->body);
                    }

                    if (false !== $rss) {
                        $vars['VSNews'] = $rss->channel->item;
                    }
                }

                // Get news of vietsol.net
                if (VSSetting::s('admin_dashboard_enable_blog_feed', 1)) {
                    $response = VSRequest::doGet('https://blog.vietsol.net/article/rss/article',[],[
                        'transport' => VSRequest::TRANSPORT_SOCKET,
                        'timeout' => 0.03,
                        'connect_timeout' => 0.01
                    ]);

                    if (false !== $response) {
                        $rss = VSXML::parse($response->body);
                    }

                    if (false !== $rss) {
                        $vars['VSTechNews'] = $rss->channel->item;
                    }

                }
            }
            catch(VSException $e) {}

            // $vsnew = $rss->channel->item;
            // End news
            if (VSModule::checkInstall('Contact')) {
                $modelContact = VSModel::load('Contact');
                $this->view->addGlobal('totalContactNew', $modelContact->countByStatus());
                $this->view->addGlobal('itemContact', $modelContact->getAll());
                // ddd($modelContact->getAll());
            }

            // $vars = array(
            //     'totalDisk'   => $totalDisk,
            //     'freeDisk'    => $freeDisk,
            //     'usedDisk'    => $usedDisk,
            //     'percentFree' => $percentFree,
            //     'percentUsed' => $percentUsed,
            //     'totalMember' => $totalMember,
            //     'members'     => $members,
            //     'cpuload'     => $cpuload,
            //     'VSNews'      => $VSNews,
            //     'VSTechNews'  => $VSTechNews,
            //     'freeRam'     => $freeRam,
            // );
            if (VSModule::checkInstall('Module')) {
                $modules         = VSModel::load('Module');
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
                $modelOrder            = VSModel::load('Order');
                $vars['totalOrder']    = $modelOrder->countByStatus();
                $vars['finishedOrder'] = $modelOrder->countByStatus(VSOrderStatus::FINISHED);
                $vars['cancelOrder']   = $modelOrder->countByStatus(VSOrderStatus::CANCELED);
                $vars['codOrder']      = $modelOrder->countByStatus(VSOrderStatus::PENDING_COD);
                $vars['atmOrder']      = $modelOrder->countByStatus(VSOrderStatus::PENDING_ATM);
                $vars['deliveOrder']   = $modelOrder->countByStatus(VSOrderStatus::DELIVERY);
                $vars['unpaidOrder']   = $modelOrder->countByStatus(VSOrderStatus::PENDING_UNPAID);
                $vars['itemOrders']    = $modelOrder->getAll([
                    'sort' => [ 'id' => 'DESC' ]
                ]);
            }

            // Render fronpage  template
            $this->view->render('Frontpage/index', $vars);
        } else {
            VSRedirect::to(VSSetting::s('admin_home_page_url', 'admin'));
        }
    }

    public function livechat()
    {
        $this->view->render('Frontpage/livechat');
    }
}
