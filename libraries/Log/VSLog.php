<?php
/**
 * Class VSLog
 */
require_once VS_VENDOR_PATH . 'Crawler-Detect' . DS . 'src' . DS . 'Fixtures' . DS . 'AbstractProvider' . PHP_EXT;
require_once VS_VENDOR_PATH . 'Crawler-Detect' . DS . 'src' . DS . 'Fixtures' . DS . 'Crawlers' . PHP_EXT;
require_once VS_VENDOR_PATH . 'Crawler-Detect' . DS . 'src' . DS . 'Fixtures' . DS . 'Exclusions' . PHP_EXT;
require_once VS_VENDOR_PATH . 'Crawler-Detect' . DS . 'src' . DS . 'Fixtures' . DS . 'Headers' . PHP_EXT;
require_once VS_VENDOR_PATH . 'Crawler-Detect' . DS . 'src' . DS . 'CrawlerDetect' . PHP_EXT;

use Jaybizzle\CrawlerDetect\CrawlerDetect;

class VSLog extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'visitors';
    protected $_primaryKey     = 'visitors_id';
    protected $_fieldPrefix    = 'visitors_';

    const ONLINE_TIME = 1800;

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

    public function logAccess()
    {
        // if visitor access is not crawler
        if (!$this->__isCrawler()) {
            $data = array(
                $this->_fieldPrefix . 'real_uri'   => VSRequest::server('REQUEST_URI'),
                $this->_fieldPrefix . 'vs_uri'     => VSRequest::vs(),
                $this->_fieldPrefix . 'user_agent' => VSRequest::server('HTTP_USER_AGENT'),
                $this->_fieldPrefix . 'ip'         => VSRequest::ip(),
            );

            try {
                $this->add($data);
            } catch (VSException $e) {
                VSDebug::logError($e->message());
            }
        }
    }

    public function countTotalVisitors()
    {
        $sql = 'SELECT `' . $this->_fieldPrefix . 'ip` FROM ' .
        '`' . $this->_tableName . '` GROUP BY `' . $this->_fieldPrefix . 'ip`';

        $list = $this->query($sql);

        return count($list);
    }

    public function countVisitorsOnline()
    {
        $sql = 'SELECT `' . $this->_fieldPrefix . 'ip` FROM ' .
        '`' . $this->_tableName . '` WHERE UNIX_TIMESTAMP(`' . $this->_fieldPrefix . 'created_at`) > UNIX_TIMESTAMP() - ' . self::ONLINE_TIME .
        ' GROUP BY `' . $this->_fieldPrefix . 'ip`';

        $list = $this->query($sql);

        return count($list);
    }
}
