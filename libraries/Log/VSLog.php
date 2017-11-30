<?php
/**
 * Class VSLog
 * @category Library
 * @package Log
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since 7.0
 */
require_once VS_VENDOR_PATH . 'crawler_detect' . DS . 'src' . DS . 'Fixtures' . DS . 'AbstractProvider' . PHP_EXT;
require_once VS_VENDOR_PATH . 'crawler_detect' . DS . 'src' . DS . 'Fixtures' . DS . 'Crawlers' . PHP_EXT;
require_once VS_VENDOR_PATH . 'crawler_detect' . DS . 'src' . DS . 'Fixtures' . DS . 'Exclusions' . PHP_EXT;
require_once VS_VENDOR_PATH . 'crawler_detect' . DS . 'src' . DS . 'Fixtures' . DS . 'Headers' . PHP_EXT;
require_once VS_VENDOR_PATH . 'crawler_detect' . DS . 'src' . DS . 'CrawlerDetect' . PHP_EXT;

use Jaybizzle\CrawlerDetect\CrawlerDetect;

class VSLog extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'visitors';
    protected $_primaryKey     = 'visitors_id';
    protected $_fieldPrefix    = 'visitors_';
    /*protected $_logsTable      = TABLE_PREFIX . 'visitor_logs';
    protected $_logsPrefix     = 'visitor_logs_';*/

    const ONLINE_TIME = 300;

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
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    private function __isCrawler($userAgent = '')
    {
        $crawlerDetect = new CrawlerDetect;

        if (empty($userAgent)) {
            // Check the user agent of the current 'visitor'
            if ($crawlerDetect->isCrawler()) {
                return true;
            }
        } else {
            // Pass a user agent as a string
            if ($crawlerDetect->isCrawler($userAgent)) {
                return true;
            }
        }

        return false;
    }

    public function getByIp($ip = null)
    {
        if (empty($ip)) {
            return false;
        }

        $data = $this->get(array(), array($this->_fieldPrefix . 'ip' => $ip));

        if (empty($data)) {
            return false;
        }

        return $this->parseEntity($data[0]);
    }

    public function logAccess()
    {
        // if visitor access is not crawler
        if (!$this->__isCrawler()) {
            $ip = VSRequest::ip();

            // if visitor ip has exist in database
            if ($visitor = $this->getByIp($ip)) {
                $this->updateField($visitor->getId(), 'count', $visitor->getCount() + 1);
            } else {
                $data = array($this->_fieldPrefix . 'ip' => $ip);

                try {
                    $this->start();
                    $this->insert($data);
                    $this->end();
                } catch (VSException $e) {
                    $this->back();
                    VSDebug::logError($e->message());
                    return;
                }
            }

            /*$dataAccess = array(
        $this->_logsPrefix . 'real_uri'   => VSRequest::uri(),
        $this->_logsPrefix . 'vs_uri'     => VSRequest::vs(),
        $this->_logsPrefix . 'user_agent' => VSRequest::agent(),
        $this->_logsPrefix . 'ip'         => $ip,
        );

        try {
        $this->start();
        $this->insert($dataAccess, $this->_logsTable);
        $this->end();
        } catch (VSException $e) {
        $this->back();
        VSDebug::logError($e->message());
        }*/
        }
    }

    public function countTotalVisitors()
    {
        return $this->count();
    }

    public function countVisitorsOnline()
    {
        $countWhere = 'UNIX_TIMESTAMP(`' . $this->_fieldPrefix . 'updated_at`) > UNIX_TIMESTAMP() - ' . self::ONLINE_TIME;

        return $this->count($countWhere);
    }

    public function countVisitorsToday()
    {
        $countWhere = 'DATE(`' . $this->_fieldPrefix . 'updated_at`)="' . VSDateTime::create()->toDateString() . '"';

        return $this->count($countWhere);
    }

    public function countVisitorsThisWeek()
    {
        $countWhere = 'DATE(`' . $this->_fieldPrefix . 'updated_at`)>="' . VSDateTime::getStartWeek() .
        '" AND DATE(`' . $this->_fieldPrefix . 'updated_at`)<="' . VSDateTime::getEndWeek() . '"';

        return $this->count($countWhere);
    }
}
