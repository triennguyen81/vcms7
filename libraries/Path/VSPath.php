<<<<<<< HEAD
<?php
/**
 * Class VSPath
 */

class VSPath extends VSModelBackend
{
    const NON_REDIRECT = 1;
    const REDIRECT     = 2;

    private static $__instance = null;

    protected $_tableName   = TABLE_PREFIX . "paths";
    protected $_primaryKey  = "paths_id";
    protected $_fieldPrefix = "paths_";
    private $__aliasPaths   = array();

    protected $_actionName = "detail";

    public function getActionName()
    {
        return $this->_actionName;
    }

    public function setActionName($name)
    {
        $this->_actionName = $name;
    }

    /**
     * Public checking for redirection.
     * @return [type] [description]
     * @author BabyWolf (Tony Nguyen)
     */
    public function check()
    {
        // Check the setting
        $setting = VSSetting::s('path_redirect_real', 1);
        // If setting is not set or set to no need to redirect for real path.
        // Just do nothing and return.
        if (empty($setting)) {
            return;
        }

        $vs = trim(VSRequest::get('vs'), "/");
        // Check if this request path has alias
        if ($this->__hasAlias($vs) === true) {
            // Get path that redirection type in non redirect
            $requestPath = $this->getByReal($vs, self::NON_REDIRECT);
            // Redirect to alias
            if ($requestPath !== false) {
                VSRedirect::r301($requestPath->getAlias());
                return;
            }
        }

        if ($this->__has($vs) === true) {
            $requestPath = $this->getByAlias($vs);
            if ($requestPath === false) {
                return;
            }

            if ($requestPath->getRedirect() == self::NON_REDIRECT) {
                return;
            }

            // Get non redirect path that have same real of this
            $path = $this->getByReal($requestPath->getReal(), self::NON_REDIRECT);
            if ($path === false) {
                return;
            }

            // Redirect to non redirect destination
            VSRedirect::r301($path->getAlias());
        }
    }

    /**
     * Save path to array cache if there is other process need it.
     * @param  VSPathEntity $path - Path to save.
     */
    protected function _savePath($path)
    {
        if (!$path instanceof VSPathEntity) {
            return;
        }

        $this->_items[$path->getId()]          = $path;
        $this->__aliasPaths[$path->getAlias()] = $path;
    }

    /**
     * Check if there is path with alias path.
     * @param  string  $real - Real path to check.
     * @return boolean
     */
    private function __has($alias = "")
    {
        $result = $this->count($this->_fieldPrefix . "alias=" . $this->doQuote($alias));

        if ($result > 0) {
            return true;
        }

        return false;
    }

    /**
     * Check if a real path has alias
     * @param  string  $real - Real path to check.
     * @return boolean
     */
    private function __hasAlias($real = "")
    {
        $result = $this->count($this->_fieldPrefix . "real=" . $this->doQuote($real));

        if ($result > 0) {
            return true;
        }

        return false;
    }

    public function getByAlias($alias = "")
    {
        if (empty($alias)) {
            return false;
        }

        if (isset($this->__aliasPaths[$alias])) {
            return $this->__aliasPaths[$alias];
        }

        $data = $this->first(array(), array($this->_fieldPrefix . "alias" => $alias));

        if (empty($data)) {
            return false;
        }

        $path = clone $this->_entity->init($data);
        $this->_savePath($path);

        return $path;
    }

    /**
     * Get path object by real path.
     * @param  string $realPath - Real path to get object.
     * @param  integer $type     - Type of path want to get: 1 => non-redirect, 2 => redirect. Class constant should be used for this.
     * @return VSPathEntity or boolean false.
     */
    public function getByReal($realPath = "", $type = null)
    {
        if (empty($realPath)) {
            return false;
        }

        $where = array(
            $this->_fieldPrefix . 'real' => $realPath,
        );
        if (!empty($type)) {
            $where[$this->_fieldPrefix . 'redirect'] = $type;
        }

        $data = $this->first(array(), $where);

        if (empty($data)) {
            return false;
        }

        $this->_entity->init($data);

        return clone $this->_entity;
    }

    /**
     * Get slug of an item with its alias.
     * @param $entity (VSEntity) - Entity to get slug.
     * @param $returmModuleSlug (boolean) - If false, return false if path of item does not exist
     * @return string or false
     */
    public function getItemSlug($entity, $returnModuleSlug)
    {
        $uniqueIndex = $entity->getModuleName() . $entity->getId();
        if (isset($this->__itemSlugs[$uniqueIndex])) {
            return $this->__itemSlugs[$uniqueIndex];
        }

        // Custom link special case
        if ($entity instanceof VSMenuCustomLinkEntity) {
            $path = $this->getByReal($entity->getUrl());
            if ($path !== false) {
                $itemSlug = $path->getAlias();
            } else {
                $itemSlug = $entity->getUrl();
            }

            $this->__itemSlugs[$uniqueIndex] = $itemSlug;
            return $itemSlug;
        }

        // If this item have no slug, return detail slug
        if ($entity instanceof VSCategoryEntity) {
            if ($entity->isRoot()) {
                $realPath = strtolower(trim($entity->getKey(), "@"));
            } else {
                $realPath = $entity->getRealPath();
            }

        } else {
            $realPath = $entity->getRealPath();
        }

        try {
            $path = $this->getByReal($realPath);

            if ($path === false) {
                if ($returnModuleSlug) {
                    return $realPath;
                }

                return false;
            }
        } catch (VSException $e) {
            if ($returnModuleSlug) {
                return $realPath;
            }

            return false;
        }

        $itemSlug                        = $path->getAlias();
        $this->__itemSlugs[$uniqueIndex] = $itemSlug;
        return $itemSlug;
    }

    /**
     * Get the duplicated number of same slug. Usually used to auto build unique slug.
     * @param  string $slug - Slug to check duplicate.
     * @return integer       - Duplicated number.
     */
    protected function _getDuplicatedCount($slug = "")
    {
        return $this->max(
            $this->_fieldPrefix . 'duplicated_count',
            array($this->_fieldPrefix . 'item_slug' => $slug)
        );
    }

    /**
     * Get original slug by a built slug. Usually used for saving to check duplicate.
     * @param  string $slug - Built slug to check.
     * @return string       - Original slug.
     */
    protected function _getOriginalSlug($slug = "")
    {
        if (empty($slug)) {
            return;
        }
        $lastValue = VSString::getLast($slug, "-");
        if ($lastValue == $slug) {
            return $slug;
        }

        if (is_numeric($lastValue)) {
            $slug = substr($slug, 0, strrpos($slug, "-"));
        }

        return $slug;
    }

    /**
     * Same as slugify but will auto build unique slug if there is duplicated.
     * @param  string $text - Text to make slug.
     * @return string       - Slugified string.
     */
    public function doSlug($text = "")
    {
        if (empty($text)) {
            return '';
        }

        $itemSlug         = VSString::slugify($text)->__toString();
        $itemSlug         = $this->_getOriginalSlug($itemSlug);
        $duplicatedNumber = $this->_getDuplicatedCount($itemSlug);
        if ($duplicatedNumber > 0) {
            $itemSlug .= "-" . $duplicatedNumber;
        }

        return $itemSlug;
    }

    public function getAlias($real = "")
    {
        if (empty($real)) {
            return;
        }

        try {
            $path = $this->getByReal($real);
            if ($path === false) {
                return $real;
            }

        } catch (VSException $e) {
            return $real;
        }

        return $path->getAlias();
    }

    /**
     * Get real path from alias path.
     * @param  string $alias - Alias to get real path.
     * @return string        - Real path, if there is no real path, return argument.
     */
    public function getReal($alias = "")
    {
        if (empty($alias)) {
            return;
        }

        try {
            $path = $this->getByAlias($alias);
            if ($path === false) {
                if (substr_count(trim($alias, "/"), "/") < 1) {
                    return $alias;
                }

                $noLast = VSString::removeLast($alias, "/");
                $path   = $this->getByAlias($noLast);
                if ($path === false) {
                    return $alias;
                }

                return str_replace($noLast, $path->getReal(), $alias);
            }
        } catch (VSException $e) {
            return $alias;
        }

        return $path->getReal();
    }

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

        $this->_entity     = VSEntity::getInstance()->load($this);
        $this->_actionName = VSSetting::s('path_detail_action', 'detail');
    }
}
=======
<?php
/**
 * Class VSPath
 */

class VSPath extends VSModelBackend
{
    const NON_REDIRECT = 1;
    const REDIRECT     = 2;

    private static $__instance = null;

    protected $_tableName   = TABLE_PREFIX . "paths";
    protected $_primaryKey  = "paths_id";
    protected $_fieldPrefix = "paths_";
    private $__aliasPaths   = array();

    protected $_actionName = "detail";

    public function getActionName()
    {
        return $this->_actionName;
    }

    public function setActionName($name)
    {
        $this->_actionName = $name;
    }

    /**
     * Public checking for redirection.
     * @return [type] [description]
     * @author BabyWolf (Tony Nguyen)
     */
    public function check()
    {
        // Check the setting
        $setting = VSSetting::s('path_redirect_real', 1);
        // If setting is not set or set to no need to redirect for real path.
        // Just do nothing and return.
        if (empty($setting)) {
            return;
        }

        $vs = trim(VSRequest::get('vs'), "/");

        // Check if this request path has real
        if ($this->__hasReal($vs) === true) {
            // Get path that redirection type in non redirect
            $requestPath = $this->getByReal($vs, self::NON_REDIRECT);
            // Redirect to alias
            if ($requestPath !== false) {
                VSRedirect::r301($requestPath->getAlias());
                return;
            }
        }

        // Check if this request path has alias
        if ($this->__hasAlias($vs) === true) {
            $requestPath = $this->getByAlias($vs);

            if ($requestPath === false) {
                return;
            }

            if ($requestPath->getRedirect() == self::NON_REDIRECT) {
                return;
            }
            // ddd($requestPath);
            // Get non redirect path that have same real of this
            $path = $this->getByReal($requestPath->getReal(), self::NON_REDIRECT);
            if ($path === false) {
                return;
            }

            // Redirect to non redirect destination
            VSRedirect::r301($path->getAlias());
        }
    }

    /**
     * Save path to array cache if there is other process need it.
     * @param  VSPathEntity $path - Path to save.
     */
    protected function _savePath($path)
    {
        if (!$path instanceof VSPathEntity) {
            return;
        }

        $this->_items[$path->getId()]          = $path;
        $this->__aliasPaths[$path->getAlias()] = $path;
    }

    /**
     * Check if there is path with alias path.
     * @param  string  $alias - Alias path to check.
     * @return boolean
     */
    private function __hasAlias($alias = "")
    {
        $result = $this->count($this->_fieldPrefix . "alias=" . $this->doQuote($alias));

        if ($result > 0) {
            return true;
        }

        return false;
    }

    /**
     * Check if a request path has alias
     * @param  string  $real - Real path to check.
     * @return boolean
     */
    private function __hasReal($real = "")
    {
        $result = $this->count($this->_fieldPrefix . "real=" . $this->doQuote($real));

        if ($result > 0) {
            return true;
        }

        return false;
    }

    public function getByAlias($alias = "")
    {
        if (empty($alias)) {
            return false;
        }

        if (isset($this->__aliasPaths[$alias])) {
            return $this->__aliasPaths[$alias];
        }

        $data = $this->first(array(), array($this->_fieldPrefix . "alias" => $alias));

        if (empty($data)) {
            return false;
        }

        $path = clone $this->_entity->init($data);
        $this->_savePath($path);

        return $path;
    }

    /**
     * Get path object by real path.
     * @param  string $realPath - Real path to get object.
     * @param  integer $type     - Type of path want to get: 1 => non-redirect, 2 => redirect. Class constant should be used for this.
     * @return VSPathEntity or boolean false.
     */
    public function getByReal($realPath = "", $type = null)
    {
        if (empty($realPath)) {
            return false;
        }

        $where = array(
            $this->_fieldPrefix . 'real' => $realPath,
        );
        if (!empty($type)) {
            $where[$this->_fieldPrefix . 'redirect'] = $type;
        }

        $data = $this->first(array(), $where);

        if (empty($data)) {
            return false;
        }

        $this->_entity->init($data);

        return clone $this->_entity;
    }

    /**
     * Get slug of an item with its alias.
     * @param $entity (VSEntity) - Entity to get slug.
     * @param $returmModuleSlug (boolean) - If false, return false if path of item does not exist
     * @return string or false
     */
    public function getItemSlug($entity, $returnModuleSlug)
    {
        $uniqueIndex = $entity->getModuleName() . $entity->getId();
        if (isset($this->__itemSlugs[$uniqueIndex])) {
            return $this->__itemSlugs[$uniqueIndex];
        }

        // Custom link special case
        if ($entity instanceof VSMenuCustomLinkEntity) {
            $path = $this->getByReal($entity->getUrl());
            if ($path !== false) {
                $itemSlug = $path->getAlias();
            } else {
                $itemSlug = $entity->getUrl();
            }

            $this->__itemSlugs[$uniqueIndex] = $itemSlug;
            return $itemSlug;
        }

        // If this item have no slug, return detail slug
        if ($entity instanceof VSCategoryEntity) {
            if ($entity->isRoot()) {
                $realPath = strtolower(trim($entity->getKey(), "@"));
            } else {
                $realPath = $entity->getRealPath();
            }

        } else {
            $realPath = $entity->getRealPath();
        }

        try {
            $path = $this->getByReal($realPath);

            if ($path === false) {
                if ($returnModuleSlug) {
                    return $realPath;
                }

                return false;
            }
        } catch (VSException $e) {
            if ($returnModuleSlug) {
                return $realPath;
            }

            return false;
        }

        $itemSlug                        = $path->getAlias();
        $this->__itemSlugs[$uniqueIndex] = $itemSlug;
        return $itemSlug;
    }

    /**
     * Get the duplicated number of same slug. Usually used to auto build unique slug.
     * @param  string $slug - Slug to check duplicate.
     * @return integer       - Duplicated number.
     */
    protected function _getDuplicatedCount($slug = "")
    {
        return $this->max(
            $this->_fieldPrefix . 'duplicated_count',
            array($this->_fieldPrefix . 'item_slug' => $slug)
        );
    }

    /**
     * Get original slug by a built slug. Usually used for saving to check duplicate.
     * @param  string $slug - Built slug to check.
     * @return string       - Original slug.
     */
    protected function _getOriginalSlug($slug = "")
    {
        if (empty($slug)) {
            return;
        }
        $lastValue = VSString::getLast($slug, "-");
        if ($lastValue == $slug) {
            return $slug;
        }

        if (is_numeric($lastValue)) {
            $slug = substr($slug, 0, strrpos($slug, "-"));
        }

        return $slug;
    }

    /**
     * Same as slugify but will auto build unique slug if there is duplicated.
     * @param  string $text - Text to make slug.
     * @return string       - Slugified string.
     */
    public function doSlug($text = "")
    {
        if (empty($text)) {
            return '';
        }

        $itemSlug         = VSString::slugify($text)->__toString();
        $itemSlug         = $this->_getOriginalSlug($itemSlug);
        $duplicatedNumber = $this->_getDuplicatedCount($itemSlug);
        if ($duplicatedNumber > 0) {
            $itemSlug .= "-" . $duplicatedNumber;
        }

        return $itemSlug;
    }

    public function getAlias($real = "")
    {
        if (empty($real)) {
            return;
        }

        try {
            $path = $this->getByReal($real);
            if ($path === false) {
                return $real;
            }

        } catch (VSException $e) {
            return $real;
        }

        return $path->getAlias();
    }

    /**
     * Get real path from alias path.
     * @param  string $alias - Alias to get real path.
     * @return string        - Real path, if there is no real path, return argument.
     */
    public function getReal($alias = "")
    {
        if (empty($alias)) {
            return;
        }

        try {
            $path = $this->getByAlias($alias);
            if ($path === false) {
                if (substr_count(trim($alias, "/"), "/") < 1) {
                    return $alias;
                }

                $noLast = VSString::removeLast($alias, "/");
                $path   = $this->getByAlias($noLast);
                if ($path === false) {
                    return $alias;
                }

                return str_replace($noLast, $path->getReal(), $alias);
            }
        } catch (VSException $e) {
            return $alias;
        }

        return $path->getReal();
    }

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

        $this->_entity     = VSEntity::getInstance()->load($this);
        $this->_actionName = VSSetting::s('path_detail_action', 'detail');
    }
}
>>>>>>> 64722b36a35888b47a721b046d85af430aa1a85f
