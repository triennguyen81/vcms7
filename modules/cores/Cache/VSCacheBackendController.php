<?php
/**
 * Class VSCacheBackendController
 * @category Module
 * @package Cache
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Cache 1.0
 */

class VSCacheBackendController extends VSControllerBackend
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
        parent::__construct();
        // $this->model = VSModel::load($this);
    }

    public function opCacheStatus() {
        ddd(
            // opcache_compile_file(),
            opcache_get_configuration(),
            opcache_get_status()
            // opcache_invalidate(),
            // opcache_is_script_cached(),
        );
    }
    public function opCacheReset() {
        if(!VSOpCache::isEnabled()) {
            VSAlert::setInfo($this->lang->t(
                'cache_opcache_disabled', 'Hệ thống chưa cài hoặc không kích hoạt Opcache'
            ));
            VSRedirect::to(VSRequest::referrer());
        }

        if(false === VSOpcache::reset()) {
            VSAlert::setError($this->lang-t(
                'cache_opcache_reset_fail', 'Reset Opcache thất bại! Vui lòng thử lại'
            ));
        } else {
            VSAlert::setSuccess($this->lang->t(
                'cache_opcache_reset_success', 'Opcache đã được reset thành công'
            ));
        }


        VSRedirect::to(VSRequest::referrer());
    }
}
