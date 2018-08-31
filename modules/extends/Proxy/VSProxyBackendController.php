<?php
/**
 * Class VSProxyBackendController
 * @category Module
 * @package Proxy
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5
 */

require_once __DIR__.DS.'Parser'.DS.'autoload.php';

class VSProxyBackendController extends VSControllerBackend
{
    private $__instance = null;

    /**
     * getInstance
     * @return $instance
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

        // $this->model             = VSModel::load($this);
    }

    public function scan() {
        $data = VSRequest::doGet('http://spys.one/free-proxy-list/VN/');
        $parser = new VSSpysParser();
        $parser->parse($data->body);
    }
}
