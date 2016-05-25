<<<<<<< HEAD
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
    private $__lang;
    private $__langId   = 0;
    private $__validate = false;
    private $__jsonName = 'path';

    public function setValidate()
    {
        $this->__validate = true;
    }

    public function removeByReal($real = "")
    {
        return $this->massDelete(array($this->_fieldPrefix . 'real' => $real));
    }

    /**
     * Overwrite getItem method of parent.
     * @param  integer $itemId - Id to get item.
     * @param  boolean  $reload - Reload item from database.
     * @return VSPathEntity
     */
    public function getItem($itemId = 0, $reload = false)
    {
        $item = parent::getItem($itemId, $reload);
        $this->_savePath($item);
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

        // Begin transaction
        $this->start();

        if ((!$oldItem instanceof VSEntity)
            || (!$newItem instanceof VSEntity)) {
            $this->back();
            throw new VSException("Old & new item must be instance of VSEntity");
        }

        // Get old slug, old item slug to compare and update later
        $oldSlug = $oldItem->getSlug();
        // Get path object with old item slug
        $oldItemSlug = $oldItem->getItemSlug(false);

        // If old item slug does not exist in path, just add it
        if ($oldItemSlug === false) {
            $this->addPath($newItem);
            return;
        }

        // Start editing slug
        $currentSlug = $newItem->getSlug();
        // Just update when new input slug is different from old one
        if ($oldSlug == $currentSlug) {
            return;
        }

        try {
            // Get real path of item
            $itemRealPath = $newItem->getRealPath();
            // Update all the same real to old redirect
            $result = $this->update(
                array($this->_fieldPrefix . 'redirect' => self::REDIRECT),
                array($this->_fieldPrefix . 'real' => $itemRealPath)
            );

            if ($result === false) {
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
            if ($real == $itemRealPath) {
                // Just switch its redirection type
                $result = $this->update(
                    array($this->_fieldPrefix . 'redirect' => self::NON_REDIRECT),
                    array(
                        $this->_fieldPrefix . 'real'  => $real,
                        $this->_fieldPrefix . 'alias' => $alias,
                    )
                );
                if ($result == false) {
                    throw new VSException(
                        "Có lỗi xảy ra trong quá trình cập nhật đường dẫn cho đối tượng",
                        'path edit_error'
                    );
                }

                return;
            }

            // Check if alias is already exists
            $this->addPath($newItem);
        } catch (VSException $e) {
            $this->back();
            throw $e;
        }

        // Ignore commit if flag has been set to true
        if ($this->_noCommit === false) {
            $this->end();
        }
    }

    /**
     * Get category slug
     * @param  VSEntity $entity - Entity to get category slug.
     * @return string          - Category slug of entity.
     */
    private function __getCategorySlug($entity)
    {
        if ($entity->hasMultipleCategories()) {
            $categoryId = $entity->getFirstCategoryId();
        } else {
            if (!$entity->hasField('categories_id')) {
                return;
            }
            $categoryId = $entity->getCategoriesId();
        }

        if (empty($categoryId)) {
            return;
        }

        $categoryModel = VSModel::getInstance()->load("Category");
        $path          = $categoryModel->getPath($categoryId);
        if (empty($path)) {
            return '';
        }

        $slug = "";
        if (VSSetting::s(VSRequest::vs(0) . '_seo_slug_has_multi_category', 0)) {
            foreach ($path as $category) {
                $slug .= $category->getSlug() . "/";
            }
        } else {
            $lastCate = end($path);
            $slug     = $lastCate->getSlug();
        }

        return trim($slug, "/");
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
    private function __buildItemSlug($entity)
    {
        $slugFormat  = VSSetting::s(VSRequest::vs(0) . '_slug_format', "%detail%/%itemname%");
        $categoryVar = "%category%";
        $dateVar     = "%date%";
        $detailVar   = "%detail%";
        $itemVar     = "%itemname%";
        $moduleVar   = "%modulename%";

        // Checking this to save category query
        $replaceFormat = array();
        if ($this->__hasVar($slugFormat, $categoryVar)) {
            // Category name
            $categorySlug                = $this->__getCategorySlug($entity);
            $replaceFormat[$categoryVar] = $categorySlug;
        }
        if ($this->__hasVar($slugFormat, $dateVar)) {
            // Setting date, month, day, year
            $currentTime             = strtotime($entity->getCreatedAt());
            $replaceFormat[$dateVar] = date("Y/m/d", $currentTime);
        }

        $moduleName = "";
        if ($this->__hasVar($slugFormat, $moduleVar)) {
            // Module name
            if (VSVirtual::getInstance()->isInVirtualApp()) {
                $moduleName = VSVirtual::getInstance()->getModuleName();
            } else {
                $moduleName = $entity->getModuleName();
            }

            $path = $this->getByReal($moduleName, self::NON_REDIRECT);
            if ($path !== false) {
                $moduleName = $path->getAlias();
            }

            $replaceFormat[$moduleVar] = $moduleName;
        }

        if ($this->__hasVar($slugFormat, $detailVar)) {
            // Module name
            if (empty($moduleName)) {
                $moduleName = "";
                if (VSVirtual::getInstance()->isInVirtualApp()) {
                    $moduleName = VSVirtual::getInstance()->getModuleName();
                } else {
                    $moduleName = $entity->getModuleName();
                }

            }

            $detailSlug                = strtolower($moduleName) . "/" . $this->_actionName;
            $replaceFormat[$detailVar] = $detailSlug;
        }
        if ($this->__hasVar($slugFormat, $itemVar)) {
            // Item name
            $replaceFormat[$itemVar] = $entity->getSlug();
        }

        $slug = strtr($slugFormat, $replaceFormat);
        $slug = str_replace("//", "/", $slug);

        return $slug;
    }

    /**
     * Build slug for category, this is special case and different from slug for item detail.
     * @param  VSCategoryEntity $entity - Category entity to build slug.
     * @return string  - Category slug.
     */
    private function __buildCategorySlug($entity)
    {
        $slugFormat = VSSetting::s(VSRequest::vs(0) . '_category_slug_format', "%parent%/%category%");

        $moduleVar = "%modulename%";
        $parentVar = "%parent%";

        $replaceFormat['%category%'] = $entity->getSlug();

        if ($this->__hasVar($slugFormat, $moduleVar)) {
            // Module name
            // $moduleName = "";
            // if(VSVirtual::getInstance()->isInVirtualApp()) {
            //     $moduleName = VSVirtual::getInstance()->getModuleName();
            // }
            // else $moduleName = $entity->getModuleName();
            $moduleName = VSRequest::vs(2);
            $path       = $this->getByReal($moduleName, self::NON_REDIRECT);
            if ($path !== false) {
                $moduleName = $path->getAlias();
            }

            $replaceFormat[$moduleVar] = $moduleName;
        }

        if ($this->__hasVar($slugFormat, $parentVar)) {
            // Getting parent item
            $categoryModel = VSModel::getInstance()->load('Category');

            $path = $categoryModel->getPath($entity->getParentId());

            $parentSlug = "";
            foreach ($path as $category) {
                if ($category->getId() == $entity->getId()) {
                    continue;
                }

                $parentSlug .= $category->getSlug() . "/";
            }

            $replaceFormat[$parentVar] = trim($parentSlug, "/");
        }

        $slug = strtr($slugFormat, $replaceFormat);
        $slug = str_replace("//", "/", $slug);

        return $slug;
    }

    private function __buildSlug($entity)
    {
        if (!$entity instanceof VSEntity) {
            throw new VSException(__METHOD__ . " - Argument must be an instance of VSEntity to build slug");
        }

        if ($entity instanceof VSCategoryEntity) {
            return $this->__buildCategorySlug($entity);
        }

        return $this->__buildItemSlug($entity);
    }

    /**
     * Add path for an public entity.
     * @param  VSEntity $entity - Entity to add path, entity must be instance of VSEntity.
     */
    public function addPath($entity)
    {
        if (!$entity->hasField('slug') || !$entity instanceof VSEntity) {
            return;
        }
        // Begin transaction
        $this->start();

        $ignorePath = VSJson::decodeFile($this->__jsonName);
        $moduleName = $entity->getModuleName();
        if (in_array($moduleName, $ignorePath)) {
            return;
        }

        try {
            // Make sure slug won't be duplicate even when user type it on slug field
            $languageId = VSLanguageBackend::getInstance()->getContentLanguage()->getId();
            $realPath   = $entity->getRealPath();

            $aliasPath = $this->__buildSlug($entity);

            $this->validate($realPath, $aliasPath);

            $itemSlug        = $this->_getOriginalSlug($entity->getSlug());
            $duplicatedCount = $this->_getDuplicatedCount($itemSlug);

            $pathData = array(
                $this->_fieldPrefix . 'languages_id'     => $languageId,
                $this->_fieldPrefix . 'real'             => $realPath,
                $this->_fieldPrefix . 'alias'            => $aliasPath,
                $this->_fieldPrefix . 'item_slug'        => $itemSlug,
                $this->_fieldPrefix . 'duplicated_count' => ($duplicatedCount + 1),
                $this->_fieldPrefix . 'redirect'         => self::NON_REDIRECT,
            );

            parent::setNoCommit();
            parent::add($pathData);
        } catch (VSException $e) {
            $this->back();
            throw $e;
        }

        if ($this->_noCommit === false) {
            $this->end();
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
        if (empty($itemId) || empty($field) || empty($value)) {
            throw new VSException(
                "Không xác địnhd được giá trị update",
                'path_edit_error'
            );
        }
        $itemId = intval($itemId);
        $this->__doInputSlug($value);
        if ($this->__realExist($value, $itemId) || $this->__aliasExist($value, $itemId)) {
            throw new VSException(
                "Đường dẫn bạn nhập vào trùng lặp với đường dẫn khác. Vui lòng tìm kiếm và chỉnh sửa!",
                'path_edit_exist'
            );
        }

        $data = array($field => $value);
        $this->update($data, array($this->_primaryKey => intval($itemId)));
        $item = $this->getItem($itemId, true);
        if ($field == $this->_fieldPrefix . 'alias') {
            return $item->getAlias();
        }

        return $item->getReal();
    }

    /**
     * Slugify path partials separated by slash.
     * @param  string $slug - Path to slugify.
     * @return string       - Slugified path.
     */
    private function __doInputSlug(&$slug = "")
    {
        $slug  = trim($slug, "/");
        $parts = explode("/", $slug);
        foreach ($parts as $k => $v) {
            $parts[$k] = VSString::slugify($v);
        }

        $slug = implode("/", $parts);

        return $slug;
    }

    /**
     * Overwrite edit method of parent.
     * @param  integer $itemId - Id to edit.
     * @param  array   $data   - Data to update.
     */
    public function edit($itemId = 0, $data = array())
    {
        // Just prevent calling parent edit method.
        // So this function doing nothing.
    }

    /**
     * Check if path exist in real data.
     * @param  string  $real     - Path to check.
     * @param  integer $ignoreId - Id to ignore checking.
     * @return boolean
     */
    private function __realExist($path = "", $ignoreId = 0)
    {
        $extraSql = "";
        if (!empty($ignoreId)) {
            $extraSql = " AND " . $this->_primaryKey . " <> " . intval($ignoreId);
        }

        $result = $this->count($this->_fieldPrefix . "real=" . $this->doQuote($path) . $extraSql);
        if ($result > 0) {
            return true;
        }

        return false;
    }

    /**
     * Check if path exist in alias data.
     * @param  string  $alias    - path to check.
     * @param  integer $ignoreId - Id to ignore checking.
     * @return boolean
     */
    private function __aliasExist($path = "", $ignoreId = 0)
    {
        $extraSql = "";
        if (!empty($ignoreId)) {
            $extraSql = " AND " . $this->_primaryKey . " <> " . intval($ignoreId);
        }

        $result = $this->count($this->_fieldPrefix . "alias=" . $this->doQuote($path) . $extraSql);
        if ($result > 0) {
            return true;
        }

        return false;
    }

    /**
     * Get all paths by specified real path.
     * @param  string $real - Specified real path to get.
     * @return array       - Array of VSPathEntity.
     */
    public function getAllByReal($real = "")
    {
        $result = $this->get(array(), array(
            $this->_fieldPrefix . 'real'         => $real,
            $this->_fieldPrefix . 'languages_id' => $this->__langId,
        ));

        $paths = array();
        foreach ($result as $data) {
            $item                  = $this->getEntity($data);
            $paths[$item->getId()] = $item;
        }

        $this->_items = array_merge($paths, $this->_items);

        return $paths;
    }

    public function validate($real = "", $alias = "")
    {
        if (empty($real) || empty($alias)) {
            throw new VSException(
                "Đường dẫn nguồn và đích không được để trống",
                'path_real_alias_empty'
            );
        }

        // Slugify real & alias
        $alias = $this->__doInputSlug($alias);
        $real  = $this->__doInputSlug($real);

        if ($real == $alias) {
            throw new VSException(
                "Đường dẫn nguồn và đích trùng nhau",
                'path_add_real_alias_equal'
            );
        }

        VSSession::set('path_input_real', $real);
        VSSession::set('path_input_alias', $alias);

        // Check if row and alias duplicated together with others
        $result = $this->first(array(), array(
            $this->_fieldPrefix . 'real'         => $real,
            $this->_fieldPrefix . 'redirect'     => self::NON_REDIRECT,
            $this->_fieldPrefix . 'languages_id' => $this->__langId,
            // $this->_fieldPrefix.'alias' => $alias
        ));

        if (!empty($result)) {
            $path = $this->getEntity($result);
            // No need to do anything if duplicated path is non redirect type
            // if($path->getRedirect() == self::NON_REDIRECT) return;
            if ($path->getAlias() == $alias) {
                return true;
            }

            VSSession::set('path_real', $real);
            VSSession::set('path_alias', $alias);
            VSRedirect::to('path/confirm/real');
        }

        // Checking real in alias column
        $result = $this->first(array(), array(
            $this->_fieldPrefix . 'alias'        => $real,
            // $this->_fieldPrefix.'redirect' => self::NON_REDIRECT,
            $this->_fieldPrefix . 'languages_id' => $this->__langId,
        ));
        if (!empty($result)) {
            $path = $this->getEntity($result);
            // Check if alias also in alias column and in different row.
            $result = $this->first(array(), array(
                $this->_fieldPrefix . 'alias ='                 => $alias,
                'AND ' . $this->_fieldPrefix . 'languages_id =' => $this->__langId,
                'AND ' . $this->_primaryKey . ' <>'             => $path->getId(),
            ));
            if (!empty($result)) {
                $path2 = $this->getEntity($result);
                VSSession::set('path_real', $real);
                VSSession::set('path_alias', $path2->getReal());
                VSRedirect::to('path/confirm/alias');
                return;
            }

            VSSession::set('path_real', $path->getReal());
            VSSession::set('path_alias', $alias);
            VSRedirect::to('path/confirm/real');
        }

        // Checking alias in real column
        $result = $this->first(array(), array(
            $this->_fieldPrefix . 'real'         => $alias,
            $this->_fieldPrefix . 'redirect'     => self::NON_REDIRECT,
            $this->_fieldPrefix . 'languages_id' => $this->__langId,
        ));
        if (!empty($result)) {
            $path = $this->getEntity($result);
            VSSession::set('path_real', $real);
            VSSession::set('path_alias', $alias);
            VSRedirect::to('path/confirm/alias');
        }
        // Checking alias in alias column
        $result = $this->first(array(), array(
            $this->_fieldPrefix . 'alias'        => $alias,
            // $this->_fieldPrefix.'redirect' => self::NON_REDIRECT,
            $this->_fieldPrefix . 'languages_id' => $this->__langId,
        ));

        if (!empty($result)) {
            $path = $this->getEntity($result);
            VSSession::set('path_real', $real);
            VSSession::set('path_alias', $path->getReal());
            VSRedirect::to('path/confirm/alias');
        }

        $this->__validate = true;

        $data = array(
            $this->_fieldPrefix . 'real'  => $real,
            $this->_fieldPrefix . 'alias' => $alias,
        );
        return $data;
    }

    private function __disableObject($realPath = "")
    {
        if (empty($realPath)) {
            return;
        }

        $modulePath = VSString::getFirst($realPath);
        $id         = VSString::getLast($realPath);

        if ($modulePath == $id || !is_numeric($id)) {
            return;
        }

        try {
            $moduleName = ucfirst($modulePath);
            if (!VSModule::checkInstall($modulePath)) {
                if (!VSVirtual::getInstance()->hasModule($modulePath)) {
                    return;
                }

                $virtualModel = VSModel::getInstance()->load('Virtual');
                $module       = $virtualModel->getModule($modulePath);
                $moduleName   = $module->getClass();
            }

            $objModel = VSModel::getInstance()->load($moduleName);
            $item     = $objModel->getItem($id);

            if (!$item->hasField('status')) {
                return;
            }

            $item->setStatus(false);
            $objModel->edit($item->getId(), $item->getMappingData());
        } catch (VSException $e) {
            return;
        }
    }
    /**
     * Add path after validated base on alias.
     * @param  string $real  - Real path to add.
     * @param  string $alias - Alias path to add.
     */
    public function addByAlias($real = "", $alias = "")
    {
        if ($this->__validate === false) {
            throw new VSException(__METHOD__ . " - Cannot call this function validate process didn't go through");
        }

        if (empty($real) || empty($alias)) {
            throw new VSException(
                "Đường dẫn nguồn và đích không được để trống",
                'path_real_alias_empty'
            );
        }
        // Begin transaction
        $this->start();

        $path = false;
        // Variable for determine type of redirect for later insert.
        $redirectType = self::NON_REDIRECT;
        $inputReal    = VSSession::get('path_input_real');
        $inputAlias   = VSSession::get('path_input_alias');

        $updateTo   = $real;
        $updateReal = $alias;
        if ($this->__aliasExist($alias)) {
            $path = $this->getByAlias($alias);

            // If chosen real is equal to first input
            if ($real == $inputReal) {
                $updateTo   = $inputReal;
                $updateReal = $path->getReal();
                // Later insert should be redirect in this case
                $redirectType = self::REDIRECT;
                // Should set object related to old real to be inactive here
                $this->__disableObject($path->getReal());
            }
        } else {
            if ($alias != $inputAlias) {
                $updateReal = $inputAlias;
            }
        }

        $sql = "UPDATE " . $this->_tableName . " SET" .
        " `" . $this->_fieldPrefix . "real`=?" .
        ", `" . $this->_fieldPrefix . "redirect`=?" .
        " WHERE `" . $this->_fieldPrefix . "real`=?";
        $result = $this->query($sql, array($updateTo, self::REDIRECT, $updateReal));
        // This fucking code doesn't work
        // $result = $this->update(
        //     array(
        //         $this->_fieldPrefix.'real' => $real,
        //         $this->_fieldPrefix.'redirect' => self::REDIRECT
        //     ),
        //     array($this->_fieldPrefix.'real' => $alias)
        // );

        if ($result === false) {
            $this->back();
            throw new VSException(
                "Có lỗi xảy ra trong quá trình cập nhật đường dẫn chuyển hướng",
                'path_update_redirect_error'
            );
        }

        if ($path !== false) {
            $result = $this->update(
                array($this->_fieldPrefix . 'redirect' => self::NON_REDIRECT),
                array($this->_primaryKey => $path->getId())
            );
            // Swith real & alias if input real is same as real of destination
            if ($path->getReal() == $real) {
                $alias        = VSSession::get("path_input_real");
                $redirectType = self::REDIRECT;
            } else {
                $alias = $path->getReal();
            }
        }
        // Identify item slug field if this field value not passed
        $itemSlug = VSString::getLast($alias);
        // Get duplicated count for item slug
        $duplicatedCount = $this->_getDuplicatedCount($itemSlug);

        $data = array(
            $this->_fieldPrefix . 'languages_id'     => $this->__langId,
            $this->_fieldPrefix . 'real'             => $real,
            $this->_fieldPrefix . 'alias'            => $alias,
            $this->_fieldPrefix . 'duplicated_count' => ($duplicatedCount + 1),
            $this->_fieldPrefix . 'redirect'         => $redirectType,
        );

        parent::setNoCommit();
        parent::add($data);

        $this->end();
    }

    /**
     * Add path after validated base on real.
     * @param  string $real  - Real path to add.
     * @param  string $alias - Alias path to add.
     */
    public function addByReal($real = "", $alias = "")
    {
        if ($this->__validate === false) {
            throw new VSException(__METHOD__ . " - Cannot call this function validate process didn't go through");
        }

        if (empty($real) || empty($alias)) {
            throw new VSException(
                "Đường dẫn nguồn và đích không được để trống",
                'path_real_alias_empty'
            );
        }

        // Begining transaction
        $this->start();
        $result = $this->update(
            array($this->_fieldPrefix . 'redirect' => self::REDIRECT),
            array($this->_fieldPrefix . 'real' => $real)
        );
        if ($result === false) {
            $this->back();
            throw new VSException(
                "Có lỗi xảy ra trong quá trình cập nhật đường dẫn chuyển hướng",
                'path_update_redirect_error'
            );
        }

        if ($this->__aliasExist($alias)) {
            $result = $this->update(
                array($this->_fieldPrefix . 'redirect' => self::NON_REDIRECT),
                array($this->_fieldPrefix . 'alias' => $alias)
            );
            if ($result === false) {
                $this->back();
                throw new VSException(
                    "Có lỗi xảy ra trong quá trình cập nhật đường dẫn đích",
                    'path_update_nonredirect_error'
                );
            }
            $this->end();
            return;
        }

        // Identify item slug field if this field value not passed
        $itemSlug = VSString::getLast($alias);
        // Get duplicated count for item slug
        $duplicatedCount = $this->_getDuplicatedCount($itemSlug);

        $data = array(
            $this->_fieldPrefix . 'languages_id'     => $this->__langId,
            $this->_fieldPrefix . 'real'             => $real,
            $this->_fieldPrefix . 'alias'            => $alias,
            $this->_fieldPrefix . 'duplicated_count' => ($duplicatedCount + 1),
            $this->_fieldPrefix . 'redirect'         => self::NON_REDIRECT,
        );

        parent::setNoCommit();
        parent::add($data);

        $this->end();
    }

    /**
     * Overite add method of parent.
     * @param  array $data - Data to add path.
     */
    public function add($data = array())
    {
        if ($this->__validate === false) {
            throw new VSException(__METHOD__ . " - Cannot call this function validate process didn't go through");
        }

        if (empty($data)) {
            throw new VSException(
                "Dữ liệu đường dẫn bị trống",
                'path_add_data_empty'
            );
        }

        $data[$this->_fieldPrefix . 'languages_id'] = $this->__langId;

        // Identify item slug field if this field value not passed
        $itemSlug                                = VSString::getLast($data[$this->_fieldPrefix . 'alias']);
        $data[$this->_fieldPrefix . 'item_slug'] = $itemSlug;
        // Get duplicated count for item slug
        $duplicatedCount                                = $this->_getDuplicatedCount($itemSlug);
        $data[$this->_fieldPrefix . 'duplicated_count'] = $duplicatedCount + 1;
        $data[$this->_fieldPrefix . 'redirect']         = self::NON_REDIRECT;

        parent::add($data);
    }

    /**
     * Getting all paths with paging dataset, language is current content language.
     * Ordered by desc alias.
     * @return array    - List of path entity.
     */
    public function getAll()
    {
        $elms                                                = array();
        $elms['where'][$this->_fieldPrefix . 'languages_id'] = VSLanguageBackend::getInstance()->getContentLanguage()->getId();
        $elms['order']                                       = $this->_fieldPrefix . 'alias';

        $data  = $this->getPaging($elms);
        $items = array();
        $reals = array();
        foreach ($data as $k => $v) {
            $item = clone $this->_entity->init($v);
            if ($item->getRedirect() == self::REDIRECT) {
                if (!isset($reals[$item->getReal()])) {
                    $path                    = $this->getByReal($item->getReal(), self::NON_REDIRECT);
                    $reals[$item->getReal()] = clone $path;
                } else {
                    $path = $reals[$item->getReal()];
                }

                $item->setAltReal($item->getAlias());
                $item->setAltAlias($path->getAlias());
            }
            $items[$item->getId()] = $item;
        }

        $this->_items = array_merge($items, $this->_items);

        return $items;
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
        $this->__lang   = VSLanguageBackend::getInstance();
        $this->__langId = $this->__lang->getContentLanguage()->getId();
    }
}
=======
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
    private $__lang;
    private $__langId   = 0;
    private $__validate = false;
    private $__jsonName = 'path';

    public function setValidate()
    {
        $this->__validate = true;
    }

    public function removeByReal($real = "")
    {
        return $this->massDelete(array($this->_fieldPrefix . 'real' => $real));
    }

    /**
     * Overwrite getItem method of parent.
     * @param  integer $itemId - Id to get item.
     * @param  boolean  $reload - Reload item from database.
     * @return VSPathEntity
     */
    public function getItem($itemId = 0, $reload = false)
    {
        $item = parent::getItem($itemId, $reload);
        $this->_savePath($item);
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

        // Begin transaction
        $this->start();

        if ((!$oldItem instanceof VSEntity)
            || (!$newItem instanceof VSEntity)) {
            $this->back();
            throw new VSException("Old & new item must be instance of VSEntity");
        }

        // Get old slug, old item slug to compare and update later
        $oldSlug = $oldItem->getSlug();
        // Get path object with old item slug
        $oldItemSlug = $oldItem->getItemSlug(false);

        // If old item slug does not exist in path, just add it
        if ($oldItemSlug === false) {
            $this->addPath($newItem);
            return;
        }

        // Start editing slug
        $currentSlug = $newItem->getSlug();

        // Just update when new input slug is different from old one
        if ($oldSlug == $currentSlug) {
            return;
        }

        try {
            // Get real path of item
            $itemRealPath = $newItem->getRealPath();

            // Update all the same real to old redirect
            $result = $this->update(
                array($this->_fieldPrefix . 'redirect' => self::REDIRECT),
                array($this->_fieldPrefix . 'real' => $itemRealPath)
            );

            if ($result === false) {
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
            if ($real == $itemRealPath) {
                // Just switch its redirection type
                $result = $this->update(
                    array($this->_fieldPrefix . 'redirect' => self::NON_REDIRECT),
                    array(
                        $this->_fieldPrefix . 'real'  => $real,
                        $this->_fieldPrefix . 'alias' => $alias,
                    )
                );
                if ($result == false) {
                    throw new VSException(
                        "Có lỗi xảy ra trong quá trình cập nhật đường dẫn cho đối tượng",
                        'path edit_error'
                    );
                }

                return;
            }

            // Check if alias is already exists
            $this->addPath($newItem);
        } catch (VSException $e) {
            $this->back();
            throw $e;
        }

        // Ignore commit if flag has been set to true
        if ($this->_noCommit === false) {
            $this->end();
        }
    }

    /**
     * Get category slug
     * @param  VSEntity $entity - Entity to get category slug.
     * @return string          - Category slug of entity.
     */
    private function __getCategorySlug($entity)
    {
        if ($entity->hasMultipleCategories()) {
            $categoryId = $entity->getFirstCategoryId();
        } else {
            if (!$entity->hasField('categories_id')) {
                return;
            }
            $categoryId = $entity->getCategoriesId();
        }

        if (empty($categoryId)) {
            return;
        }

        $categoryModel = VSModel::getInstance()->load("Category");
        $path          = $categoryModel->getPath($categoryId);
        if (empty($path)) {
            return '';
        }

        $slug = "";
        if (VSSetting::s(VSRequest::vs(0) . '_seo_slug_has_multi_category', 0)) {
            foreach ($path as $category) {
                $slug .= $category->getSlug() . "/";
            }
        } else {
            $lastCate = end($path);
            $slug     = $lastCate->getSlug();
        }

        return trim($slug, "/");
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
    private function __buildItemSlug($entity)
    {
        $slugFormat  = VSSetting::s(VSRequest::vs(0) . '_slug_format', "%detail%/%itemname%");
        $categoryVar = "%category%";
        $dateVar     = "%date%";
        $detailVar   = "%detail%";
        $itemVar     = "%itemname%";
        $moduleVar   = "%modulename%";

        // Checking this to save category query
        $replaceFormat = array();
        if ($this->__hasVar($slugFormat, $categoryVar)) {
            // Category name
            $categorySlug                = $this->__getCategorySlug($entity);
            $replaceFormat[$categoryVar] = $categorySlug;
        }
        if ($this->__hasVar($slugFormat, $dateVar)) {
            // Setting date, month, day, year
            $currentTime             = strtotime($entity->getCreatedAt());
            $replaceFormat[$dateVar] = date("Y/m/d", $currentTime);
        }

        $moduleName = "";
        if ($this->__hasVar($slugFormat, $moduleVar)) {
            // Module name
            if (VSVirtual::getInstance()->isInVirtualApp()) {
                $moduleName = VSVirtual::getInstance()->getModuleName();
            } else {
                $moduleName = $entity->getModuleName();
            }

            $path = $this->getByReal($moduleName, self::NON_REDIRECT);
            if ($path !== false) {
                $moduleName = $path->getAlias();
            }

            $replaceFormat[$moduleVar] = $moduleName;
        }

        if ($this->__hasVar($slugFormat, $detailVar)) {
            // Module name
            if (empty($moduleName)) {
                $moduleName = "";
                if (VSVirtual::getInstance()->isInVirtualApp()) {
                    $moduleName = VSVirtual::getInstance()->getModuleName();
                } else {
                    $moduleName = $entity->getModuleName();
                }

            }

            $detailSlug                = strtolower($moduleName) . "/" . $this->_actionName;
            $replaceFormat[$detailVar] = $detailSlug;
        }
        if ($this->__hasVar($slugFormat, $itemVar)) {
            // Item name
            $replaceFormat[$itemVar] = $entity->getSlug();
        }

        $slug = strtr($slugFormat, $replaceFormat);
        $slug = str_replace("//", "/", $slug);

        return $slug;
    }

    /**
     * Build slug for category, this is special case and different from slug for item detail.
     * @param  VSCategoryEntity $entity - Category entity to build slug.
     * @return string  - Category slug.
     */
    private function __buildCategorySlug($entity)
    {
        $slugFormat = VSSetting::s(VSRequest::vs(0) . '_category_slug_format', "%parent%/%category%");

        $moduleVar = "%modulename%";
        $parentVar = "%parent%";

        $replaceFormat['%category%'] = $entity->getSlug();

        if ($this->__hasVar($slugFormat, $moduleVar)) {
            // Module name
            // $moduleName = "";
            // if(VSVirtual::getInstance()->isInVirtualApp()) {
            //     $moduleName = VSVirtual::getInstance()->getModuleName();
            // }
            // else $moduleName = $entity->getModuleName();
            $moduleName = VSRequest::vs(2);
            $path       = $this->getByReal($moduleName, self::NON_REDIRECT);
            if ($path !== false) {
                $moduleName = $path->getAlias();
            }

            $replaceFormat[$moduleVar] = $moduleName;
        }

        if ($this->__hasVar($slugFormat, $parentVar)) {
            // Getting parent item
            $categoryModel = VSModel::getInstance()->load('Category');

            $path = $categoryModel->getPath($entity->getParentId());

            $parentSlug = "";
            foreach ($path as $category) {
                if ($category->getId() == $entity->getId()) {
                    continue;
                }

                $parentSlug .= $category->getSlug() . "/";
            }

            $replaceFormat[$parentVar] = trim($parentSlug, "/");
        }

        $slug = strtr($slugFormat, $replaceFormat);
        $slug = str_replace("//", "/", $slug);

        return $slug;
    }

    private function __buildSlug($entity)
    {
        if (!$entity instanceof VSEntity) {
            throw new VSException(__METHOD__ . " - Argument must be an instance of VSEntity to build slug");
        }

        if ($entity instanceof VSCategoryEntity) {
            return $this->__buildCategorySlug($entity);
        }

        return $this->__buildItemSlug($entity);
    }

    /**
     * Add path for an public entity.
     * @param  VSEntity $entity - Entity to add path, entity must be instance of VSEntity.
     */
    public function addPath($entity)
    {
        if (!$entity->hasField('slug') || !$entity instanceof VSEntity) {
            return;
        }

        // Begin transaction
        $this->start();

        $ignorePath = VSJson::decodeFile($this->__jsonName);
        $moduleName = $entity->getModuleName();
        if (in_array($moduleName, $ignorePath)) {
            return;
        }

        try {
            // Make sure slug won't be duplicate even when user type it on slug field
            $languageId = VSLanguageBackend::getInstance()->getContentLanguage()->getId();
            $realPath   = $entity->getRealPath();

            $aliasPath = $this->__buildSlug($entity);

            $data = $this->validate($realPath, $aliasPath);

            $itemSlug        = $this->_getOriginalSlug($entity->getSlug());
            $duplicatedCount = $this->_getDuplicatedCount($itemSlug);

            $pathData = array(
                $this->_fieldPrefix . 'languages_id'     => $languageId,
                $this->_fieldPrefix . 'real'             => $realPath,
                $this->_fieldPrefix . 'alias'            => $data[$this->_fieldPrefix . 'alias'],
                $this->_fieldPrefix . 'item_slug'        => $this->__doInputSlug($itemSlug),
                $this->_fieldPrefix . 'duplicated_count' => ($duplicatedCount + 1),
                $this->_fieldPrefix . 'redirect'         => self::NON_REDIRECT,
            );

            parent::setNoCommit();
            parent::add($pathData);
        } catch (VSException $e) {
            $this->back();
            throw $e;
        }

        if ($this->_noCommit === false) {
            $this->end();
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
        if (empty($itemId) || empty($field) || empty($value)) {
            throw new VSException(
                "Không xác địnhd được giá trị update",
                'path_edit_error'
            );
        }
        $itemId = intval($itemId);
        $this->__doInputSlug($value);
        if ($this->__realExist($value, $itemId) || $this->__aliasExist($value, $itemId)) {
            throw new VSException(
                "Đường dẫn bạn nhập vào trùng lặp với đường dẫn khác. Vui lòng tìm kiếm và chỉnh sửa!",
                'path_edit_exist'
            );
        }

        $data = array($field => $value);
        $this->update($data, array($this->_primaryKey => intval($itemId)));
        $item = $this->getItem($itemId, true);
        if ($field == $this->_fieldPrefix . 'alias') {
            return $item->getAlias();
        }

        return $item->getReal();
    }

    /**
     * Slugify path partials separated by slash.
     * @param  string $slug - Path to slugify.
     * @return string       - Slugified path.
     */
    private function __doInputSlug(&$slug = "")
    {
        $slug  = trim($slug, "/");
        $parts = explode("/", $slug);
        foreach ($parts as $k => $v) {
            $parts[$k] = VSString::slugify($v);
        }

        $slug = implode("/", $parts);

        return $slug;
    }

    /**
     * Overwrite edit method of parent.
     * @param  integer $itemId - Id to edit.
     * @param  array   $data   - Data to update.
     */
    public function edit($itemId = 0, $data = array())
    {
        // Just prevent calling parent edit method.
        // So this function doing nothing.
    }

    /**
     * Check if path exist in real data.
     * @param  string  $real     - Path to check.
     * @param  integer $ignoreId - Id to ignore checking.
     * @return boolean
     */
    private function __realExist($path = "", $ignoreId = 0)
    {
        $extraSql = "";
        if (!empty($ignoreId)) {
            $extraSql = " AND " . $this->_primaryKey . " <> " . intval($ignoreId);
        }

        $result = $this->count($this->_fieldPrefix . "real=" . $this->doQuote($path) . $extraSql);
        if ($result > 0) {
            return true;
        }

        return false;
    }

    /**
     * Check if path exist in alias data.
     * @param  string  $alias    - path to check.
     * @param  integer $ignoreId - Id to ignore checking.
     * @return boolean
     */
    private function __aliasExist($path = "", $ignoreId = 0)
    {
        $extraSql = "";
        if (!empty($ignoreId)) {
            $extraSql = " AND " . $this->_primaryKey . " <> " . intval($ignoreId);
        }

        $result = $this->count($this->_fieldPrefix . "alias=" . $this->doQuote($path) . $extraSql);
        if ($result > 0) {
            return true;
        }

        return false;
    }

    /**
     * Get all paths by specified real path.
     * @param  string $real - Specified real path to get.
     * @return array       - Array of VSPathEntity.
     */
    public function getAllByReal($real = "")
    {
        $result = $this->get(array(), array(
            $this->_fieldPrefix . 'real'         => $real,
            $this->_fieldPrefix . 'languages_id' => $this->__langId,
        ));

        $paths = array();
        foreach ($result as $data) {
            $item                  = $this->getEntity($data);
            $paths[$item->getId()] = $item;
        }

        $this->_items = array_merge($paths, $this->_items);

        return $paths;
    }

    public function validate($real = "", $alias = "")
    {
        if (empty($real) || empty($alias)) {
            throw new VSException(
                "Đường dẫn nguồn và đích không được để trống",
                'path_real_alias_empty'
            );
        }

        // Slugify real & alias
        $alias = $this->__doInputSlug($alias);
        $real  = $this->__doInputSlug($real);

        if ($real == $alias) {
            throw new VSException(
                "Đường dẫn nguồn và đích trùng nhau",
                'path_add_real_alias_equal'
            );
        }

        VSSession::set('path_input_real', $real);
        VSSession::set('path_input_alias', $alias);

        // Check if row and alias duplicated together with others
        $result = $this->first(array(), array(
            $this->_fieldPrefix . 'real'         => $real,
            $this->_fieldPrefix . 'redirect'     => self::NON_REDIRECT,
            $this->_fieldPrefix . 'languages_id' => $this->__langId,
            // $this->_fieldPrefix.'alias' => $alias
        ));

        if (!empty($result)) {
            $path = $this->getEntity($result);
            // No need to do anything if duplicated path is non redirect type
            // if($path->getRedirect() == self::NON_REDIRECT) return;
            if ($path->getAlias() == $alias) {
                return true;
            }

            VSSession::set('path_real', $real);
            VSSession::set('path_alias', $alias);
            VSRedirect::to('path/confirm/real');
        }

        // Checking real in alias column
        $result = $this->first(array(), array(
            $this->_fieldPrefix . 'alias'        => $real,
            // $this->_fieldPrefix.'redirect' => self::NON_REDIRECT,
            $this->_fieldPrefix . 'languages_id' => $this->__langId,
        ));
        if (!empty($result)) {
            $path = $this->getEntity($result);
            // Check if alias also in alias column and in different row.
            $result = $this->first(array(), array(
                $this->_fieldPrefix . 'alias ='                 => $alias,
                'AND ' . $this->_fieldPrefix . 'languages_id =' => $this->__langId,
                'AND ' . $this->_primaryKey . ' <>'             => $path->getId(),
            ));
            if (!empty($result)) {
                $path2 = $this->getEntity($result);
                VSSession::set('path_real', $real);
                VSSession::set('path_alias', $path2->getReal());
                VSRedirect::to('path/confirm/alias');
                return;
            }

            VSSession::set('path_real', $path->getReal());
            VSSession::set('path_alias', $alias);
            VSRedirect::to('path/confirm/real');
        }

        // Checking alias in real column
        $result = $this->first(array(), array(
            $this->_fieldPrefix . 'real'         => $alias,
            $this->_fieldPrefix . 'redirect'     => self::NON_REDIRECT,
            $this->_fieldPrefix . 'languages_id' => $this->__langId,
        ));
        if (!empty($result)) {
            $path = $this->getEntity($result);
            VSSession::set('path_real', $real);
            VSSession::set('path_alias', $alias);
            VSRedirect::to('path/confirm/alias');
        }
        // Checking alias in alias column
        $result = $this->first(array(), array(
            $this->_fieldPrefix . 'alias'        => $alias,
            // $this->_fieldPrefix.'redirect' => self::NON_REDIRECT,
            $this->_fieldPrefix . 'languages_id' => $this->__langId,
        ));

        if (!empty($result)) {
            $path = $this->getEntity($result);
            VSSession::set('path_real', $real);
            VSSession::set('path_alias', $path->getReal());
            VSRedirect::to('path/confirm/alias');
        }

        $this->__validate = true;

        $data = array(
            $this->_fieldPrefix . 'real'  => $real,
            $this->_fieldPrefix . 'alias' => $alias,
        );
        return $data;
    }

    private function __disableObject($realPath = "")
    {
        if (empty($realPath)) {
            return;
        }

        $modulePath = VSString::getFirst($realPath);
        $id         = VSString::getLast($realPath);

        if ($modulePath == $id || !is_numeric($id)) {
            return;
        }

        try {
            $moduleName = ucfirst($modulePath);
            if (!VSModule::checkInstall($modulePath)) {
                if (!VSVirtual::getInstance()->hasModule($modulePath)) {
                    return;
                }

                $virtualModel = VSModel::getInstance()->load('Virtual');
                $module       = $virtualModel->getModule($modulePath);
                $moduleName   = $module->getClass();
            }

            $objModel = VSModel::getInstance()->load($moduleName);
            $item     = $objModel->getItem($id);

            if (!$item->hasField('status')) {
                return;
            }

            $item->setStatus(false);
            $objModel->edit($item->getId(), $item->getMappingData());
        } catch (VSException $e) {
            return;
        }
    }
    /**
     * Add path after validated base on alias.
     * @param  string $real  - Real path to add.
     * @param  string $alias - Alias path to add.
     */
    public function addByAlias($real = "", $alias = "")
    {
        if ($this->__validate === false) {
            throw new VSException(__METHOD__ . " - Cannot call this function validate process didn't go through");
        }

        if (empty($real) || empty($alias)) {
            throw new VSException(
                "Đường dẫn nguồn và đích không được để trống",
                'path_real_alias_empty'
            );
        }
        // Begin transaction
        $this->start();

        $path = false;
        // Variable for determine type of redirect for later insert.
        $redirectType = self::NON_REDIRECT;
        $inputReal    = VSSession::get('path_input_real');
        $inputAlias   = VSSession::get('path_input_alias');

        $updateTo   = $real;
        $updateReal = $alias;
        if ($this->__aliasExist($alias)) {
            $path = $this->getByAlias($alias);

            // If chosen real is equal to first input
            if ($real == $inputReal) {
                $updateTo   = $inputReal;
                $updateReal = $path->getReal();
                // Later insert should be redirect in this case
                $redirectType = self::REDIRECT;
                // Should set object related to old real to be inactive here
                $this->__disableObject($path->getReal());
            }
        } else {
            if ($alias != $inputAlias) {
                $updateReal = $inputAlias;
            }
        }

        $sql = "UPDATE " . $this->_tableName . " SET" .
        " `" . $this->_fieldPrefix . "real`=?" .
        ", `" . $this->_fieldPrefix . "redirect`=?" .
        " WHERE `" . $this->_fieldPrefix . "real`=?";
        $result = $this->query($sql, array($updateTo, self::REDIRECT, $updateReal));
        // This fucking code doesn't work
        // $result = $this->update(
        //     array(
        //         $this->_fieldPrefix.'real' => $real,
        //         $this->_fieldPrefix.'redirect' => self::REDIRECT
        //     ),
        //     array($this->_fieldPrefix.'real' => $alias)
        // );

        if ($result === false) {
            $this->back();
            throw new VSException(
                "Có lỗi xảy ra trong quá trình cập nhật đường dẫn chuyển hướng",
                'path_update_redirect_error'
            );
        }

        if ($path !== false) {
            $result = $this->update(
                array($this->_fieldPrefix . 'redirect' => self::NON_REDIRECT),
                array($this->_primaryKey => $path->getId())
            );
            // Swith real & alias if input real is same as real of destination
            if ($path->getReal() == $real) {
                $alias        = VSSession::get("path_input_real");
                $redirectType = self::REDIRECT;
            } else {
                $alias = $path->getReal();
            }
        }
        // Identify item slug field if this field value not passed
        $itemSlug = VSString::getLast($alias);
        // Get duplicated count for item slug
        $duplicatedCount = $this->_getDuplicatedCount($itemSlug);

        $data = array(
            $this->_fieldPrefix . 'languages_id'     => $this->__langId,
            $this->_fieldPrefix . 'real'             => $real,
            $this->_fieldPrefix . 'alias'            => $alias,
            $this->_fieldPrefix . 'duplicated_count' => ($duplicatedCount + 1),
            $this->_fieldPrefix . 'redirect'         => $redirectType,
        );

        parent::setNoCommit();
        parent::add($data);

        $this->end();
    }

    /**
     * Add path after validated base on real.
     * @param  string $real  - Real path to add.
     * @param  string $alias - Alias path to add.
     */
    public function addByReal($real = "", $alias = "")
    {
        if ($this->__validate === false) {
            throw new VSException(__METHOD__ . " - Cannot call this function validate process didn't go through");
        }

        if (empty($real) || empty($alias)) {
            throw new VSException(
                "Đường dẫn nguồn và đích không được để trống",
                'path_real_alias_empty'
            );
        }

        // Begining transaction
        $this->start();
        $result = $this->update(
            array($this->_fieldPrefix . 'redirect' => self::REDIRECT),
            array($this->_fieldPrefix . 'real' => $real)
        );
        if ($result === false) {
            $this->back();
            throw new VSException(
                "Có lỗi xảy ra trong quá trình cập nhật đường dẫn chuyển hướng",
                'path_update_redirect_error'
            );
        }

        if ($this->__aliasExist($alias)) {
            $result = $this->update(
                array($this->_fieldPrefix . 'redirect' => self::NON_REDIRECT),
                array($this->_fieldPrefix . 'alias' => $alias)
            );
            if ($result === false) {
                $this->back();
                throw new VSException(
                    "Có lỗi xảy ra trong quá trình cập nhật đường dẫn đích",
                    'path_update_nonredirect_error'
                );
            }
            $this->end();
            return;
        }

        // Identify item slug field if this field value not passed
        $itemSlug = VSString::getLast($alias);
        // Get duplicated count for item slug
        $duplicatedCount = $this->_getDuplicatedCount($itemSlug);

        $data = array(
            $this->_fieldPrefix . 'languages_id'     => $this->__langId,
            $this->_fieldPrefix . 'real'             => $real,
            $this->_fieldPrefix . 'alias'            => $alias,
            $this->_fieldPrefix . 'duplicated_count' => ($duplicatedCount + 1),
            $this->_fieldPrefix . 'redirect'         => self::NON_REDIRECT,
        );

        parent::setNoCommit();
        parent::add($data);

        $this->end();
    }

    /**
     * Overite add method of parent.
     * @param  array $data - Data to add path.
     */
    public function add($data = array())
    {
        if ($this->__validate === false) {
            throw new VSException(__METHOD__ . " - Cannot call this function validate process didn't go through");
        }

        if (empty($data)) {
            throw new VSException(
                "Dữ liệu đường dẫn bị trống",
                'path_add_data_empty'
            );
        }

        $data[$this->_fieldPrefix . 'languages_id'] = $this->__langId;

        // Identify item slug field if this field value not passed
        $itemSlug                                = VSString::getLast($data[$this->_fieldPrefix . 'alias']);
        $data[$this->_fieldPrefix . 'item_slug'] = $itemSlug;
        // Get duplicated count for item slug
        $duplicatedCount                                = $this->_getDuplicatedCount($itemSlug);
        $data[$this->_fieldPrefix . 'duplicated_count'] = $duplicatedCount + 1;
        $data[$this->_fieldPrefix . 'redirect']         = self::NON_REDIRECT;

        parent::add($data);
    }

    /**
     * Getting all paths with paging dataset, language is current content language.
     * Ordered by desc alias.
     * @return array    - List of path entity.
     */
    public function getAll()
    {
        $elms                                                = array();
        $elms['where'][$this->_fieldPrefix . 'languages_id'] = VSLanguageBackend::getInstance()->getContentLanguage()->getId();
        $elms['order']                                       = $this->_fieldPrefix . 'alias';

        $data  = $this->getPaging($elms);
        $items = array();
        $reals = array();
        foreach ($data as $k => $v) {
            $item = clone $this->_entity->init($v);
            if ($item->getRedirect() == self::REDIRECT) {
                if (!isset($reals[$item->getReal()])) {
                    $path                    = $this->getByReal($item->getReal(), self::NON_REDIRECT);
                    $reals[$item->getReal()] = clone $path;
                } else {
                    $path = $reals[$item->getReal()];
                }

                $item->setAltReal($item->getAlias());
                $item->setAltAlias($path->getAlias());
            }
            $items[$item->getId()] = $item;
        }

        $this->_items = array_merge($items, $this->_items);

        return $items;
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
        $this->__lang   = VSLanguageBackend::getInstance();
        $this->__langId = $this->__lang->getContentLanguage()->getId();
    }
}
>>>>>>> 64722b36a35888b47a721b046d85af430aa1a85f
