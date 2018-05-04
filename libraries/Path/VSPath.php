<?php
/**
 * Class VSPath
 * @category Library
 * @package Path
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 2.0
 * @since 7.0
 */
class VSPath extends VSModelBackend
{
    /**
     * Non redirect type, this record is for alias.
     */
    const NON_REDIRECT = 1;
    /**
     * Redirect type, this record is for indentifying redirection from Url1 => Url2.
     */
    const REDIRECT = 2;

    private static $__instance = null;

    protected $_tableName   = TABLE_PREFIX . 'paths';
    protected $_primaryKey  = 'paths_id';
    protected $_fieldPrefix = 'paths_';
    /**
     * Store loaded alias paths with values are real paths.
     * @var array
     */
    private $__aliasPaths = array();
    /**
     * Store loaded item slugs.
     * @var array
     */
    private $__itemSlugs = array();

    /**
     * Detail action name, for slug builder for item detail
     * @var string
     */
    protected $_detailActionName = 'detail';

    /**
     * Language to identify path when pull data from database
     * @var VSLanguageEntity
     */
    protected $_language = null;

    /**
     * Check if language is assgined.
     */
    public function checkLanguage()
    {
        // Check if language is empty
        if (empty($this->_language)) {
            throw new VSException(__METHOD__ . ' - Language does not set to acess function');
        }
        // Check if language is not correct instance
        if (!$this->_language instanceof VSLanguageEntity) {
            throw new VSException(__METHOD__ . ' - Language must be instance of VSLanguageEntity');
        }

        return $this;
    }

    /**
     * Setting language.
     * @param  VSLanguageEntity $language - Language want to set.
     */
    public function setLanguage($language)
    {
        if (!$language instanceof VSLanguageEntity) {
            throw new VSException(__METHOD__ . ' - Language must be instance of VSLanguageEntity');
        }

        $this->_language = $language;

        return $this;
    }

    /**
     * Get action name property.
     * @return string - Action name.
     */
    public function getDetailActionName()
    {
        return $this->_detailActionName;
    }

    /**
     * Set action name property.
     * @param  string $name - Action name to set.
     */
    public function setDetailActionName($name)
    {
        $this->_detailActionName = $name;

        return $this;
    }

    /**
     * Pure path, path without language code at the beginning.
     * @return string - Pure path.
     */
    public function pure()
    {
        // Make sure this function is just allow to access in public application
        if (defined('VS_ADMIN')) {
            throw new VSException(__METHOD__ . ' - Illegal access, this one just can access in public application');
        }

        // Remove the first element of URL if its the language code
        $vs = trim(VSRequest::get('vs'), '/');
        // Compare if current language different from default
        if (!$this->_language->isDefault()) {
            // Remove the first element
            $_GET['vs'] = VSString::removeFirst(VSRequest::get('vs'), '/');
            $vs         = $_GET['vs'];
        }

        return $vs;
    }

    /**
     * Public checking for redirection.
     * If requested path have alias, redirect to its alias.
     * If requested path is redrection type, redirect to destination.
     */
    public function check()
    {
        // Make sure this function is just allow to access in public application
        if (defined('VS_ADMIN')) {
            throw new VSException(__METHOD__ . ' - Illegal access, this one just can access in public application');
        }

        // Check the setting
        $setting = VSSetting::s('path_redirect_real', 1);
        // If setting is not set or set to no need to redirect for real path.
        // Just do nothing and return.
        if (empty($setting)) {
            return;
        }

        // Getting pure url without language code element
        $vs = $this->pure();
        // Get page parameter
        $page = intval(VSRequest::get('page'));

        // Redirect from real url to alias
        // Check if this request path has real
        if (true === $this->__hasReal($vs)) {
            // Get path that redirection type in non redirect
            $requestPath = $this->getByReal($vs, self::NON_REDIRECT);
            // Redirect to alias
            if (false !== $requestPath) {
                $redirectPath = $requestPath->getAlias();
                if (!empty($page)) {
                    $redirectPath .= '?page=' . $page;
                }

                VSRedirect::r301($redirectPath);
                return;
            }
        }

        // Check if this request path has alias
        if ($this->__hasAlias($vs) === true) {
            $requestPath = $this->getByAlias($vs);

            // If this path is non redirect, just return, no need to do anything else
            if ($requestPath->getRedirect() == self::NON_REDIRECT) {
                return;
            }

            // Request path is redirection type
            // Get non redirect path that have same real of this
            $path = $this->getByReal($requestPath->getReal(), self::NON_REDIRECT);
            if (false === $path) {
                // No destination, just return
                return;
            }

            $redirectPath = $path->getAlias();
            // Avoid redirect loop
            if ($redirectPath == $vs) {
                return;
            }

            if (!empty($page)) {
                $redirectPath .= '?page=' . $page;
            }

            // Redirect to non redirect destination
            VSRedirect::r301($redirectPath);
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
     * Check if specified path exist in alias column.
     * @param  string  $alias - Alias path to check.
     * @return boolean
     */
    private function __hasAlias($path = '')
    {
        $this->checkLanguage();

        if (empty($path)) {
            return false;
        }

        return $this->count(
            $this->_fieldPrefix . 'alias = ' . $this->doQuote($path) .
            ' AND ' . $this->_fieldPrefix . 'language_id = ' . $this->_language->getId()
        ) > 0;
    }

    /**
     * Check if a specified path exist in real column.
     * @param  string  $real - Real path to check.
     * @return boolean
     */
    private function __hasReal($path = '')
    {
        $this->checkLanguage();

        return $this->count(
            $this->_fieldPrefix . 'real = ' . $this->doQuote($path) .
            ' AND ' . $this->_fieldPrefix . 'language_id = ' . $this->_language->getId()
        ) > 0;
    }

    public function getByAlias($alias = '')
    {
        if (empty($alias)) {
            return false;
        }

        if (isset($this->__aliasPaths[$alias])) {
            return $this->__aliasPaths[$alias];
        }

        $this->checkLanguage();

        $data = $this->first(array(), array(
            $this->_fieldPrefix . 'alias'       => $alias,
            $this->_fieldPrefix . 'language_id' => $this->_language->getId(),
        ));

        if (empty($data)) {
            return false;
        }

        $path = $this->parseEntity($data);
        $this->_savePath($path);

        return $path;
    }

    /**
     * Get path object by specified real path.
     * @param  string   $realPath       - Real path to get object.
     * @param  integer  $type           - Type of path want to get: 1 => non-redirect, 2 => redirect. Class constant should be used for this.
     * @param  string   $languageCode   - Language code.
     * @return VSPathEntity or boolean false.
     */
    public function getByReal($realPath = '', $type = null, $languageCode = '')
    {
        if (empty($realPath)) {
            return false;
        }

        $this->checkLanguage();

        $languageId = $this->_language->getId();
        // Overwrite language id if language code is specified
        if (!empty($languageCode)) {
            $language   = VSLanguage::getInstance()->getByCode($languageCode);
            $languageId = $language->getId();
        }

        $conditions = array(
            $this->_fieldPrefix . 'language_id' => $languageId,
            $this->_fieldPrefix . 'real'        => $realPath,
        );

        if (!empty($type)) {
            $conditions[$this->_fieldPrefix . 'redirect'] = $type;
        }

        $data = $this->first(array(), $conditions);

        if (empty($data)) {
            return false;
        }

        $path = $this->parseEntity($data);

        return $path;
    }

    /**
     * Get slug of an item with its alias.
     * @param object $entity Object Entity to get slug.
     * @param boolean $returnModuleSlug If false, return false if path of item does not exist
     * @return string/false return string of slug, false if failed
     */
    public function getItemSlug($entity, $returnModuleSlug)
    {
        $uniqueIndex = $entity->getModuleName() . $entity->getId();
        if (isset($this->__itemSlugs[$uniqueIndex])) {
            return $this->__itemSlugs[$uniqueIndex];
        }

        // Custom link special case
        if ($entity instanceof VSMenuCustomLinkEntity) {
            $path = $this->getByReal($entity->getUrl(), self::NON_REDIRECT);
            if (false === $path) {
                $itemSlug = $entity->getUrl();
            } else {
                $itemSlug = $path->getAlias();
            }

            $this->__itemSlugs[$uniqueIndex] = $itemSlug;
            return $itemSlug;
        }

        // If this item have no slug, return detail slug
        if ($entity instanceof VSCategoryEntity) {
            if ($entity->isRoot()) {
                $realPath = strtolower(trim($entity->getKey(), '@'));
            } else {
                $realPath = $entity->getRealPath();
            }

        } else {
            $realPath = $entity->getRealPath();
        }

        try {
            $path = $this->getByReal($realPath, self::NON_REDIRECT);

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
    protected function _getDuplicatedCount($slug = '')
    {
        return $this->max(
            $this->_fieldPrefix . 'duplicated_count',
            array(
                $this->_fieldPrefix . 'item_slug'   => $slug,
                $this->_fieldPrefix . 'language_id' => $this->_language->getId(),
            )
        );
    }

    /**
     * Get original slug by a built slug. Usually used for saving to check duplicate.
     * @param  string $slug - Built slug to check.
     * @return string       - Original slug.
     */
    protected function _getOriginalSlug($slug = '')
    {
        if (empty($slug)) {
            return;
        }

        $lastValue = VSString::getLast($slug, '-');
        // Slug have no hyphen
        if ($lastValue == $slug) {
            return $slug;
        }

        // if (is_numeric($lastValue)) {
        //     $slug = substr($slug, 0, strrpos($slug, '-'));
        // }

        return $slug;
    }

    /**
     * Same as slugify but will auto build unique slug if there is duplicated.
     * @param  string $text - Text to make slug.
     * @return string       - Slugified string.
     */
    public function doSlug($text = '')
    {
        if (empty($text)) {
            return '';
        }

        $itemSlug = VSString::slugify($text);
        $itemSlug = $this->_getOriginalSlug($itemSlug);
        if (empty($itemSlug)) {
            $itemSlug = $text;
        }

        $duplicatedNumber = $this->_getDuplicatedCount($itemSlug);
        if ($duplicatedNumber > 0) {
            $itemSlug .= '-' . $duplicatedNumber;
        }

        return $itemSlug;
    }

    /**
     * Get alias of specified path.
     * @param  string $path - Path to get its alias.
     * @return string - Alias URL or real path if there is no alias.
     */
    public static function getAlias($real = '', $type = null, $languageCode = '')
    {
        if (empty($real)) {
            return;
        }

        $VSPath = self::getInstance();
        try {
            $path = $VSPath->getByReal($real, $type, $languageCode);
            if (false === $path) {
                // The requested path might be redirected
                $requestPath = $VSPath->getByAlias($real);
                if (false === $requestPath) {
                    return $real;
                }
                // Get destination
                $path = $VSPath->getByReal($requestPath->getReal(), self::NON_REDIRECT, $languageCode);
                if (false === $path) {
                    return $real;
                }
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
    public function getReal($alias = '')
    {
        if (empty($alias)) {
            return;
        }

        try {
            $path = $this->getByAlias($alias);

            if ($path === false) {
                if (substr_count(trim($alias, '/'), '/') < 1) {
                    return $alias;
                }

                $noLast = VSString::removeLast($alias, '/');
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

        $this->_entity           = VSEntity::getInstance()->load($this);
        $this->_detailActionName = VSSetting::s('path_detail_action', 'detail');
        if (!defined("VS_ADMIN")) {
            $this->_language = VSLanguagePublic::getInstance()->getLanguage();
        } else {
            $this->_language = VSLanguageBackend::getInstance()->getContentLanguage();
        }
    }
}
