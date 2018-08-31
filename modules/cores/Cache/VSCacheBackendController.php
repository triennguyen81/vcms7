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

    public function reset() {
        $cacheType = VSRequest::vs(2);
        $methodName = $cacheType.'Reset';

        if(!VSSystem::hasMethod($this, $methodName)) {
            VSAlert::setError('Hệ thống không hỗ trợ loại cache mà bạn muốn reset');
            VSRedirect::to(VSRequest::referrer());
        }

        $this->$methodName();

        VSRedirect::to(VSRequest::referrer());
    }

    public function templateReset() {
        if(VSDir::remove(VS_CACHE_PATH.'themes')) {
            VSAlert::setSuccess('Template cache đã được reset thành công');
        } else {
            VSAlert::setError('Reset template cache thất bại');
        }
    }

    public function htmlReset() {
        if(VSDir::remove(VS_CACHE_PATH.'html')) {
            VSAlert::setSuccess('HTML cache đã được reset thành công');
        } else {
            VSAlert::setError('Reset HTML cache thất bại');exit;
        }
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
    }
}
