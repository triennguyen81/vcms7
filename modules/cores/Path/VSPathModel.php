<?php
/**
 * Class VSPathModel
 * @category Module
 * @package Path
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS GroupGroup
 * @version 1.1
 */

class VSPathModel extends VSPath
{
    /**
     * Overwrite getItem method of parent.
     * @param  integer $itemId - Id to get item.
     * @param  boolean  $reload - Reload item from database.
     * @return VSPathEntity
     */
    public function getItem($itemId = 0,$reload=false)
    {
        $item = parent::getItem($itemId,$reload);
        $this->__savePath($item);
        return $item;
    }

    /**
     * Edit path for an entity.
     * @param  VSEntity $oldItem - Entity with old data to compare.
     * @param  VSEntity $newItem - Entity with new data.
     */
    public function editPath($oldItem, $newItem)
    {
        // Just make sure this function called with entity has slug field
        if (!$oldItem->hasField('slug')) {
            return;
        }

        if((!$oldItem instanceof VSEntity)
        || (!$newItem instanceof VSEntity)) {
            $this->back();
            throw new VSException("Old & new item must be instance of VSEntity");
        }

        // Get old slug, old item slug to compare and update later
        $oldSlug     = $oldItem->getSlug();
        // Get path object with old item slug
        $oldItemSlug = $oldItem->getItemSlug(false);
        // If old item slug does not exist in path, just add it
        if($oldItemSlug === false) {
            $this->addPath($newItem);
            return;
        }

        // Start editing slug
        $currentSlug = $newItem->getSlug();
        // Just update when new input slug is different from old one
        if($oldSlug == $currentSlug)  return;

        try {
            // Get real path of item
            $itemRealPath = $newItem->getRealPath();
            // Update all the same real to old redirect
            $result = $this->update(
                array($this->_fieldPrefix.'redirect' => self::REDIRECT),
                array($this->_fieldPrefix.'real' => $itemRealPath)
            );

            if($result === false) {
                throw new VSException(
                    "Có lỗi xảy ra trong quá trình cập nhật đường dẫn cho đối tượng",
                    'path_edit_error'
                );
            }
            // Build alias with new data
            $alias = $this->__buildSlug($newItem);
            // Get if there is a real path of this alias
            $real = $this->getReal($alias);
            // If the real is same as item real path
            if($real == $itemRealPath) {
                // Just switch its redirection type
                $result = $this->update(
                    array($this->_fieldPrefix.'redirect' => self::NON_REDIRECT),
                    array(
                        $this->_fieldPrefix.'real' => $real,
                        $this->_fieldPrefix.'alias'=> $alias
                    )
                );
                if($result == false) {
                    throw new VSException(
                        "Có lỗi xảy ra trong quá trình cập nhật đường dẫn cho đối tượng",
                        'path edit_error'
                    );
                }

                return;
            }

            // Check if alias is already exists
            $this->addPath($newItem);
        }
        catch(VSException $e) {
            $this->back();
            throw $e;
        }
    }

    /**
     * Get category slug
     * @param  VSEntity $entity - Entity to get category slug.
     * @return string          - Category slug of entity.
     */
    private function __getCategorySlug($entity)
    {
        if($entity->hasMultipleCategories()) {
            $categoryId = $entity->getFirstCategoryId();
        }
        else {
            if (!$entity->hasField('categories_id')) {
                return;
            }
            $categoryId = $entity->getCategoriesId();
        }

        if (empty($categoryId)) {
            return;
        }

        $categoryModel = VSModel::getInstance()->load("Category");
        $path = $categoryModel->getPath($categoryId);
        if(empty($path)) return '';

        $slug = "";
        foreach($path as $category) {
            $slug .= $category->getSlug()."/";
        }

        return trim($slug,"/");
    }

    /**
     * Check if a slug format has variable.
     * @param  string  $slugFormat - Slug format.
     * @param  string  $var        - Variable to check.
     * @return boolean
     */
    private function __hasVar($slugFormat = "", $var = "")
    {
        if (empty($slugFormat) || empty($var)) {
            return true;
        }

        if (strpos($slugFormat, $var) === false) {
            return false;
        }

        return true;
    }

    /**
     * Build item slug by slug format.
     * @param  VSEntity $entity - Entity to build its slug.
     * @return string         - The built slug.
     */
    private function __buildItemSlug($entity) {
        $slugFormat  = VSSetting::s('seo_slug_format', "%detail%/%itemname%");
        $categoryVar = "%category%";
        $dateVar = "%date%";
        $detailVar = "%detail%";
        $itemVar = "%itemname%";

        // Checking this to save category query
        $replaceFormat = array();
        if ($this->__hasVar($slugFormat, $categoryVar)) {
            // Category name
            $categorySlug                = $this->__getCategorySlug($entity);
            $replaceFormat[$categoryVar] = $categorySlug;
        }
        if($this->__hasVar($slugFormat,$dateVar)) {
            // Setting date, month, day, year
            $currentTime = strtotime($entity->getCreatedAt());
            $replaceFormat[$dateVar] = date("Y/m/d", $currentTime);
        }
        if($this->__hasVar($slugFormat,$detailVar)) {
            // Module name
            $moduleName = "";
            if(VSVirtual::getInstance()->isInVirtualApp()) {
                $moduleName = VSVirtual::getInstance()->getModuleName();
            }
            else $moduleName = $entity->getModuleName();

            $detailSlug = strtolower($moduleName) . "/" . $this->_actionName;
            $replaceFormat[$detailVar] = $detailSlug;
        }
        if($this->__hasVar($slugFormat,$itemVar)) {
            // Item name
            $replaceFormat[$itemVar] = $entity->getSlug();
        }

        $slug = strtr($slugFormat, $replaceFormat);

        return $slug;
    }

    /**
     * Build slug for category, this is special case and different from slug for item detail.
     * @param  VSCategoryEntity $entity - Category entity to build slug.
     * @return string  - Category slug.
     */
    private function __buildCategorySlug($entity) {
        $slugFormat  = VSSetting::s('seo_category_slug_format', "%parent%/%category%");

        if(!$this->__hasVar($slugFormat,'%parent%')) {
            return $entity->getSlug();
        }

        $currentCategory = clone $entity;
        // Getting parent item
        $categoryModel = VSModel::getInstance()->load('Category');
        $path = $categoryModel->getPath($entity->getParentId());

        $slug = "";
        foreach($path as $category) {
            $slug .= $category->getSlug()."/";
        }

        $slug .= $currentCategory->getSlug();

        return trim($slug,"/");
    }

    private function __buildSlug($entity)
    {
        if (!$entity instanceof VSEntity) {
            throw new VSException(__METHOD__ . " - Argument must be an instance of VSEntity to build slug");
        }

        if($entity instanceof VSCategoryEntity) {
            return $this->__buildCategorySlug($entity);
        }

        return $this->__buildItemSlug($entity);
    }

    /**
     * Add path for an public entity.
     * @param  VSEntity $entity - Entity to add path, entity must be instance of VSEntity.
     */
    public function addPath($entity) {
        if (!$entity->hasField('slug')) {
            return;
        }

        try {
            // Make sure slug won't be duplicate even when user type it on slug field
            $languageId      = VSLanguageBackend::getInstance()->getContentLanguage()->getId();
            $realPath        = $entity->getRealPath();
            $aliasPath       = $this->__buildSlug($entity);
            $itemSlug        = $this->_getOriginalSlug($entity->getSlug());
            $duplicatedCount = $this->_getDuplicatedCount($itemSlug);

            $pathData = array(
                $this->_fieldPrefix.'languages_id'     => $languageId,
                $this->_fieldPrefix.'real'             => $realPath,
                $this->_fieldPrefix.'alias'            => $aliasPath,
                $this->_fieldPrefix.'item_slug'        => $itemSlug,
                $this->_fieldPrefix.'duplicated_count' => ($duplicatedCount + 1),
                $this->_fieldPrefix.'redirect'         => self::NON_REDIRECT
            );

            parent::setNoCommit();
            parent::add($pathData);
        } catch (VSException $e) {
            $this->back();
            throw $e;
        }
    }

    /**
     * UpdateField
     * @param  integer $itemId
     * @param  string  $field
     * @param  string  $value
     */
    public function editField($itemId = 0, $field = '', $value = '')
    {
        if(empty($itemId) || empty($field) || empty($value)) {
            throw new VSException(
                "Không xác địnhd được giá trị update",
                'path_edit_error'
            );
        }
        $itemId = intval();
        $this->__doInputSlug($value);
        if($this->__realExist($value,$itemId) || $this->__aliasExist($value,$itemId)) {
            throw new VSException(
                "Đường dẫn bạn nhập vào trùng lặp với đường dẫn khác. Vui lòng tìm kiếm và chỉnh sửa!",
                'path_edit_exist'
            );
        }

        $data = array($field => $value);
        $this->update($data,array($this->_primaryKey => intval($itemId)));
        $item = $this->getItem($itemId,true);
        if($field == $this->_fieldPrefix.'alias')
            return $item->getAlias();

        return $item->getReal();
    }

    /**
     * Slugify path partials separated by slash.
     * @param  string $slug - Path to slugify.
     * @return string       - Slugified path.
     */
    private function __doInputSlug(&$slug = "") {
        $slug = trim($slug,"/");
        $parts = explode("/",$slug);
        foreach($parts as $k => $v) {
            $parts[$k] = VSString::slugify($v);
        }

        $slug = implode("/",$parts);

        return $slug;
    }

    /**
     * Overwrite edit method of parent.
     * @param  integer $itemId - Id to edit.
     * @param  array   $data   - Data to update.
     */
    public function edit($itemId = 0, $data= array()) {
        // Just prevent calling parent edit method.
        // So this function doing nothing.
    }

    /**
     * Check if path exist in real data.
     * @param  string  $real     - Path to check.
     * @param  integer $ignoreId - Id to ignore checking.
     * @return boolean
     */
    private function __realExist($path="",$ignoreId=0) {
        $extraSql = "";
        if(!empty($ignoreId)) $extraSql = " AND ".$this->_primaryKey." <> ".intval($ignoreId);

        $result = $this->count($this->_fieldPrefix."real=".$this->doQuote($path).$extraSql);
        if($result > 0) return true;

        return false;
    }

    /**
     * Check if path exist in alias data.
     * @param  string  $alias    - path to check.
     * @param  integer $ignoreId - Id to ignore checking.
     * @return boolean
     */
    private function __aliasExist($path="",$ignoreId=0) {
        $extraSQL = "";
        if(!empty($ignoreId)) $extraSql = " AND ".$this->_primaryKey." <> ".intval($ignoreId);
        $result = $this->count($this->_fieldPrefix."alias=".$this->doQuote($path).$extraSql);
        if($result > 0) return true;

        return false;
    }

    /**
     * Overwrite method of parent.
     * @param  array $data - Data for new path.
     */
    public function add($data=array()) {
        if($data[$this->_fieldPrefix.'real'] == $data[$this->_fieldPrefix.'alias']) {
            throw new VSException(
                "Đường dẫn nguồn và đích trùng nhau",
                'path_add_real_alias_equal'
            );
        }

        $data[$this->_fieldPrefix.'languages_id'] = VSLanguageBackend::getInstance()->getContentLanguage()->getId();
        $alias = $this->__doInputSlug($data[$this->_fieldPrefix.'alias']);
        $real = $this->__doInputSlug($data[$this->_fieldPrefix.'real']);

        // Check if there is alias has same value with other real
        if($this->__aliasExist($real)) {
            $path = $this->getByAlias($real);
            if($path->getRedirect() == self::NON_REDIRECT) {
                throw new VSException(
                    "Đường dẫn nguồn bạn nhập vào trùng với một đường dẫn đích khác",
                    'path_add_real_same_alias'
                );
            }
        }
        // Check if there is real has same value with other alias
        if($this->__realExist($alias)) {
            $path = $this->getByReal($alias);
            if($path->getRedirect() == self::NON_REDIRECT) {
                throw new VSException(
                    "Đường dẫn đích bạn nhập vào trùng với một đường dẫn nguồn khác",
                    'path_add_alias_same_real'
                );
            }
        }

        // Identify item slug field if this field value not passed
        if(empty($data[$this->_fieldPrefix.'item_slug'])) {
            $itemSlug = $data[$this->_fieldPrefix.'item_slug'] = VSString::getLastElement($alias);
        }

        // Get duplicated count for item slug
        // $itemSlug = $data[$this->_fieldPrefix.'item_slug'];
        $duplicatedCount = $this->_getDuplicatedCount($itemSlug);
        $data[$this->_fieldPrefix.'duplicated_count'] = $duplicatedCount+1;

        // Begining transaction
        $this->start();
        // Check if real path is already existed
        if($this->__realExist($real)) {
            // Update all other same real to redirect type
            $result = $this->update(
                array($this->_fieldPrefix.'redirect' => self::REDIRECT),
                array($this->_fieldPrefix.'real' => $real)
            );

            if($result === false) {
                $this->back();
                throw new VSException(
                    "Có lỗi xảy ra trong quá trình cập nhật đường dẫn nguồn",
                    'path_update_real_redirect_error'
                );
            }
        }

        // Check if alias path is already existed
        if($this->__aliasExist($alias)) {
            $path = $this->getByAlias($alias);
            // If this real and alias is existed together
            if($path->getReal() == $real) {
                // Just update the redirect type
                $result = $this->update(
                    array($this->_fieldPrefix.'redirect' => self::NON_REDIRECT),
                    array($this->_primaryKey => $path->getId())
                );
                if($result === false) {
                    $this->back();
                    throw new VSException(
                        "Có lỗi xảy ra trong quá trình cập nhật đường dẫn cũ",
                        'path_update_primary_error'
                    );
                }
                // Just return here, no need to add new path after updated
                return;
            }

            if(substr_count($alias,"/") < 1) {
                $alias = $itemSlug."-".($duplicatedCount);
            }
            else {
                $slashPos = intval(strrpos($alias,"/"));
                $alias = substr($alias,0,$slashPos+1);
                $alias .= $itemSlug."-".$duplicatedCount;
            }
            $data[$this->_fieldPrefix.'alias'] = $alias;
        }
        // New path should be the destination
        $data[$this->_fieldPrefix.'redirect'] = self::NON_REDIRECT;
        return parent::add($data);
    }

    /**
     * Getting all paths with paging dataset, language is current content language.
     * Ordered by desc alias.
     * @return array    - List of path entity.
     */
    public function getAll()
    {
        $elms = array();
        $elms['where'][$this->_fieldPrefix.'languages_id'] = VSLanguageBackend::getInstance()->getContentLanguage()->getId();
        $elms['order'] = $this->_fieldPrefix.'alias';

        $pathData = $this->getPaging($elms);
        $paths = array();
        foreach ($pathData as $k => $v) {
            $path = clone $this->_entity->init($v);
            if($path->getRedirect() == self::NON_REDIRECT) {
                $path->setDisallowEdit();
            }
            else {
                $path->setType(self::REDIRECT);
            }
            $paths[$path->getId()] = $path;
        }

        $this->_items = array_merge($paths,$this->_items);

        return $paths;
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
    }
}
