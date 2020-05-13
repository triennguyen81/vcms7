<?php
/**
 * Class VSPathModel
 * @category Module
 * @package Path
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS GroupGroup
 * @version 1.1
 */

class VSPathModel extends VSPath
{
    private $__validate   = false;
    private $__slugFormat = '';
    private $__moduleName = '';

    public function removeByRealBeginWith($string = '')
    {
        $sql = 'DELETE FROM ' . $this->_tableName . '
            WHERE ' . $this->_fieldPrefix . 'real LIKE ?';

        $result = $this->query($sql, [$string . '%']);
    }

    public function search($keyword = '', $fields = [])
    {
        $sql = 'SELECT * FROM ' . $this->_tableName .
        ' WHERE ' . $this->_fieldPrefix . 'language_id=' . $this->lang->getContentLanguage()->getId();
        $condition = [];
        foreach ($fields as $field) {
            $condition[] = $this->_fieldPrefix . $field . ' LIKE ' . $this->doQuote('%' . $keyword . '%');
        }

        $sql .= ' AND (' . VSString::implode(' OR ', $condition) . ')';
        $limit = VSSetting::s('path_admin_pagezie', 15);
        if (empty($limit)) {
            $limit = 15;
        }

        $data = $this->getPagingByCustomSQL($sql, $limit, true);

        return $this->parseEntities($data);
    }

    public function setValidate()
    {
        $this->__validate = true;
    }

    public function removeByReal($real = '')
    {
        return $this->massDelete(array(
            $this->_fieldPrefix . 'real'        => $real,
            $this->_fieldPrefix . 'language_id' => $this->_language->getId(),
        ));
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
    public function editPath(VSEntity $oldItem, VSEntity $newItem)
    {
        // Get old slug, old item slug to compare and update later
        $oldSlug = $oldItem->getSlug();
        // Get path object with old item slug
        $oldItemSlug = $oldItem->getItemSlug(false);

        // If old item slug does not exist in path, just add it
        if (empty($oldItemSlug)) {
            $this->addPath($newItem);
            return;
        }

        // Start editing slug
        $currentSlug = $newItem->getSlug();

        // Just update when new input slug is different from old one
        if ($oldSlug == $currentSlug) {
            return;
        }

        // Get real path of item
        $itemRealPath = $newItem->getRealPath();

        // Update all the same real to old redirect
        $result = $this->update(
            [$this->_fieldPrefix . 'redirect' => self::REDIRECT],
            [$this->_fieldPrefix . 'real' => $itemRealPath]
        );

        if ($result === false) {
            throw new VSException(
                'Có lỗi xảy ra trong quá trình cập nhật đường dẫn cho đối tượng',
                'path_edit_error'
            );
        }
        // Build alias with new data
        $alias = $this->buildSlug($newItem);
        // Get if there is a real path of this alias
        $real = $this->getReal($alias);

        // If the real is same as item real path
        if ($real == $itemRealPath) {
            // Just switch its redirection type
            $result = $this->update(
                [$this->_fieldPrefix . 'redirect' => self::NON_REDIRECT],
                array(
                    $this->_fieldPrefix . 'real'  => $real,
                    $this->_fieldPrefix . 'alias' => $alias,
                )
            );
            if ($result == false) {
                throw new VSException(
                    'Có lỗi xảy ra trong quá trình cập nhật đường dẫn cho đối tượng',
                    'path edit_error'
                );
            }

            return;
        }

        // Check if alias is already exists
        $this->addPath($newItem);
    }

    /**
     * Get category slug
     * @param  VSEntity $entity - Entity to get category slug.
     * @return string          - Category slug of entity.
     */
    private function __getCategorySlug($entity)
    {
        $categoryId = $entity->lastParentId();
        if (empty($categoryId)) {
            return '';
        }

        $modelCategory = VSModel::load('Category');
        $path          = $modelCategory->getPath($categoryId);
        if (empty($path)) {
            return '';
        }

        $slug       = '';
        $moduleName = $this->__moduleName;
        if (empty($moduleName)) {
            $moduleName = VSRequest::vs(0);
        }

        if (VSSetting::s($moduleName . '_seo_slug_has_multi_category', 0)) {
            foreach ($path as $category) {
                $slug .= $category->getSlug() . '/';
            }
        } elseif (VSSetting::s($moduleName . '_seo_slug_use_last_category', 1)) {
            $lastCategory = VSArray::last($path);
            $slug         = $lastCategory->getSlug();
        } else {
            $firstCategory = VSArray::first($path);
            $slug          = empty($firstCategory) ? '' : $firstCategory->getSlug();
        }

        return trim($slug, '/');
    }

    /**
     * Check if a slug format has variable.
     * @param  string  $slugFormat - Slug format.
     * @param  string  $var        - Variable to check.
     * @return boolean
     */
    private function __hasVar($slugFormat = '', $var = '')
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
        $slugFormat  = $this->__slugFormat; //VSSetting::s(VSRequest::vs(0) . '_slug_format', '%detail%/%itemname%');
        $categoryVar = '%category%';
        $dateVar     = '%date%';
        $detailVar   = '%detail%';
        $itemVar     = '%itemname%';
        $moduleVar   = '%modulename%';

        // Checking this to save category query
        $replaceFormat = [];
        if ($this->__hasVar($slugFormat, $categoryVar)) {
            // Category name
            $categorySlug                = $this->__getCategorySlug($entity);
            $replaceFormat[$categoryVar] = $categorySlug;
        }

        if ($this->__hasVar($slugFormat, $dateVar)) {
            // Setting date, month, day, year
            $currentTime             = strtotime($entity->getCreatedAt());
            $replaceFormat[$dateVar] = date('Y/m/d', $currentTime);
        }

        $moduleName = $this->__moduleName;
        if ($this->__hasVar($slugFormat, $moduleVar)) {
            // Module name
            if (empty($moduleName)) {
                if (VSVirtual::getInstance()->isInVirtualApp()) {
                    $moduleName = VSVirtual::getInstance()->getModuleName();
                } else {
                    $moduleName = $entity->getModuleName();
                }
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
                $moduleName = '';
                if (VSVirtual::getInstance()->isInVirtualApp()) {
                    $moduleName = VSVirtual::getInstance()->getModuleName();
                } else {
                    $moduleName = $entity->getModuleName();
                }

            }

            $detailSlug                = strtolower($moduleName) . '/' . $this->_actionName;
            $replaceFormat[$detailVar] = $detailSlug;
        }
        if ($this->__hasVar($slugFormat, $itemVar)) {
            // Item name
            $replaceFormat[$itemVar] = $entity->getSlug();
        }

        $slug = strtr($slugFormat, $replaceFormat);
        $slug = str_replace('//', '/', $slug);

        return $slug;
    }

    /**
     * Build slug for category, this is special case and different from slug for item detail.
     * @param  VSCategoryEntity $entity - Category entity to build slug.
     * @return string  - Category slug.
     */
    private function __buildCategorySlug($entity)
    {
        $slugFormat = VSSetting::s('seo_' . VSRequest::vs(2) . '_category_slug_format', '%parent%/%category%');

        $moduleVar = '%modulename%';
        $parentVar = '%parent%';

        $replaceFormat['%category%'] = $entity->getSlug();

        if ($this->__hasVar($slugFormat, $moduleVar)) {
            // Module name
            $moduleName = VSRequest::vs(2);
            $path       = $this->getByReal($moduleName, self::NON_REDIRECT);
            if ($path !== false) {
                $moduleName = $path->getAlias();
            }

            $replaceFormat[$moduleVar] = $moduleName;
        }

        if ($this->__hasVar($slugFormat, $parentVar)) {
            // Getting parent item
            $modelCategory = VSModel::load('Category');

            $path = $modelCategory->getPath($entity->getParentId());

            $parentSlug = '';
            foreach ($path as $category) {
                if ($category->getId() == $entity->getId()) {
                    continue;
                }

                $parentSlug .= $category->getSlug() . '/';
            }

            $replaceFormat[$parentVar] = trim($parentSlug, '/');
        }

        $slug = strtr($slugFormat, $replaceFormat);
        $slug = str_replace('//', '/', $slug);

        return $slug;
    }

    public function buildSlug($entity)
    {
        if (!$entity instanceof VSEntity) {
            throw new VSException(__METHOD__ . ' - Argument must be an instance of VSEntity to build slug');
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
    public function addPath(VSEntity $entity = null)
    {
        if (null === $entity) {
            throw new VSException(__METHOD__ . ' - Entity is null');
        }

        if (empty($entity->getSlug())) {
            throw new VSException(__METHOD__ . ' - Slug is empty');
        }

        // Make sure slug won't be duplicate even when user type it on slug field
        $languageId = $this->_language->getId();
        $realPath   = $entity->getRealPath();

        $aliasPath = trim($this->buildSlug($entity), '/');

        $itemSlug        = $this->_getOriginalSlug($entity->getSlug());
        $duplicatedCount = $this->_getDuplicatedCount($itemSlug);

        $pathData = [
            'language_id'      => $languageId,
            'real'             => $realPath,
            'alias'            => $aliasPath,
            'item_slug'        => $this->doInputSlug($itemSlug),
            'duplicated_count' => $duplicatedCount + 1,
            'redirect'         => self::NON_REDIRECT,
        ];

        parent::add($pathData);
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
                'Không xác địnhd được giá trị update',
                'path_edit_error'
            );
        }
        $itemId = intval($itemId);
        $this->doInputSlug($value);
        if ($this->__realExist($value, $itemId) || $this->__aliasExist($value, $itemId)) {
            throw new VSException(
                'Đường dẫn bạn nhập vào trùng lặp với đường dẫn khác. Vui lòng tìm kiếm và chỉnh sửa!',
                'path_edit_exist'
            );
        }

        $data = [$field => $value];
        $this->update($data, [$this->_primaryKey => intval($itemId)]);
        $item = $this->getItem($itemId, true);
        if ($field == $this->_fieldPrefix . 'alias') {
            return $item->getAlias();
        }

        return $item->getReal();
    }

    /**
     * Slugify partials of path separated by slash.
     * @param  string $slug - Path to slugify.
     * @return string       - Slugified path.
     */
    public function doInputSlug(&$slug = '')
    {
        $slug  = trim($slug, '/');
        $parts = explode('/', $slug);
        foreach ($parts as $k => $v) {
            $slugged = VSString::slugify($v);
            if (empty($slugged) && !empty($v)) {
                $parts[$k] = $v;
            } else {
                $parts[$k] = $slugged;
            }

        }

        $slug = implode('/', $parts);

        return $slug;
    }

    /**
     * Overwrite edit method of parent.
     * @param  integer $itemId - Id to edit.
     * @param  array   $data   - Data to update.
     */
    public function edit($itemId = 0, $data = [])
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
    private function __realExist($path = '', $ignoreId = 0)
    {
        $extraSql = '';
        if (!empty($ignoreId)) {
            $extraSql = ' AND ' . $this->_primaryKey . ' <> ' . intval($ignoreId);
        }

        $result = $this->count(
            $this->_fieldPrefix . 'real=' . $this->doQuote($path) . $extraSql
        );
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
    private function __aliasExist($path = '', $ignoreId = 0)
    {
        $extraSql = '';
        if (!empty($ignoreId)) {
            $extraSql = ' AND ' . $this->_primaryKey . ' <> ' . intval($ignoreId);
        }

        $result = $this->count(
            $this->_fieldPrefix . 'alias=' . $this->doQuote($path) . $extraSql .
            ' AND ' . $this->_fieldPrefix . 'language_id=' . $this->_language->getId()
        );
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
    public function getAllByReal($real = '')
    {
        $data = $this->get([], array(
            $this->_fieldPrefix . 'real'        => $real,
            $this->_fieldPrefix . 'language_id' => $this->_language->getId(),
        ));

        $paths = $this->parseEntities($data);
        return $paths;
    }

    /**
     * Validate the input real and alias path
     * @param  string $real - Real or source path.
     * @param  string $alias - Alias or destination path.
     * @return boolean
     */
    public function validate($real = '', $alias = '')
    {
        if (empty($real) || empty($alias)) {
            throw new VSException(
                'Đường dẫn nguồn và đích không được để trống',
                'path_real_alias_empty'
            );
        }
        // Remove base URL
        $real  = VSString::replace($real, BASE_URL);
        $alias = VSString::replace($alias, BASE_URL);

        // Slugify real & alias
        $alias = $this->doInputSlug($alias);
        if ($real == $alias) {
            throw new VSException(
                'Đường dẫn nguồn và đích trùng nhau',
                'path_add_real_alias_equal'
            );
        }

        VSSession::set('path_input_real', $real);
        VSSession::set('path_input_alias', $alias);

        // Check if row and alias duplicated together with others
        $result = $this->first([], array(
            $this->_fieldPrefix . 'real'        => $real,
            $this->_fieldPrefix . 'redirect'    => self::NON_REDIRECT,
            $this->_fieldPrefix . 'language_id' => $this->_language->getId(),
            // $this->_fieldPrefix . 'alias'       => $alias,
        ));

        if (!empty($result)) {
            $path = $this->parseEntity($result);
            // No need to do anything if duplicated path is non redirect type
            if ($path->getAlias() == $alias) {
                throw new VSException(
                    'Đường dẫn nguồn và đường dẫn đích đã tồn tại trong hệ thống',
                    'path_existed'
                );
            }

            VSSession::set('path_real', $real);
            VSSession::set('path_alias', $alias);
            VSRedirect::to('path/confirm/real');
        }

        // Checking real in alias column
        $result = $this->first([], array(
            $this->_fieldPrefix . 'alias'       => $real,
            // $this->_fieldPrefix.'redirect' => self::NON_REDIRECT,
            $this->_fieldPrefix . 'language_id' => $this->_language->getId(),
        ));

        if (!empty($result)) {
            $path = $this->parseEntity($result);
            // Check if alias also in alias column and in different row.
            $result = $this->first([], array(
                $this->_fieldPrefix . 'alias ='                => $alias,
                'AND ' . $this->_fieldPrefix . 'language_id =' => $this->_language->getId(),
                'AND ' . $this->_primaryKey . ' <>'            => $path->getId(),
            ));

            if (!empty($result)) {
                $path2 = $this->parseEntity($result);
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
        $result = $this->first([], array(
            $this->_fieldPrefix . 'real'        => $alias,
            $this->_fieldPrefix . 'redirect'    => self::NON_REDIRECT,
            $this->_fieldPrefix . 'language_id' => $this->_language->getId(),
        ));
        if (!empty($result)) {
            $path = $this->parseEntity($result);
            VSSession::set('path_real', $real);
            VSSession::set('path_alias', $alias);
            VSRedirect::to('path/confirm/alias');
        }
        // Checking alias in alias column
        $result = $this->first([], array(
            $this->_fieldPrefix . 'alias'       => $alias,
            // $this->_fieldPrefix.'redirect' => self::NON_REDIRECT,
            $this->_fieldPrefix . 'language_id' => $this->_language->getId(),
        ));

        if (!empty($result)) {
            $path = $this->parseEntity($result);
            VSSession::set('path_real', $real);
            VSSession::set('path_alias', $path->getReal());
            VSRedirect::to('path/confirm/alias');
        }

        $this->__validate = true;

        $data = array(
            'real'  => $real,
            'alias' => $alias,
        );

        return $data;
    }

    private function __disableObject($realPath = '')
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

                $virtualModel = VSModel::load('Virtual');
                $module       = $virtualModel->getModule($modulePath);
                $moduleName   = $module->getClass();
            }

            $objModel = VSModel::load($moduleName);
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
    public function addByAlias($real = '', $alias = '')
    {
        if ($this->__validate === false) {
            throw new VSException(__METHOD__ . ' - Cannot call this function validate process didn\'t go through');
        }

        if (empty($real) || empty($alias)) {
            throw new VSException(
                'Đường dẫn nguồn và đích không được để trống',
                'path_real_alias_empty'
            );
        }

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

        $sql = 'UPDATE ' . $this->_tableName . ' SET' .
        ' `' . $this->_fieldPrefix . 'real`=?' .
        ', `' . $this->_fieldPrefix . 'redirect`=?' .
        ' WHERE `' . $this->_fieldPrefix . 'real`=?';
        $result = $this->query($sql, [$updateTo, self::REDIRECT, $updateReal]);

        if ($result === false) {
            $this->back();
            throw new VSException(
                'Có lỗi xảy ra trong quá trình cập nhật đường dẫn chuyển hướng',
                'path_update_redirect_error'
            );
        }

        if ($path !== false) {
            $result = $this->update(
                [$this->_fieldPrefix . 'redirect' => self::NON_REDIRECT],
                [$this->_primaryKey => $path->getId()]
            );
            // Swith real & alias if input real is same as real of destination
            if ($path->getReal() == $real) {
                $alias        = VSSession::get('path_input_real');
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
            'language_id'      => $this->_language->getId(),
            'real'             => $real,
            'alias'            => $alias,
            'duplicated_count' => ($duplicatedCount + 1),
            'redirect'         => $redirectType,
        );

        parent::add($data);
    }

    /**
     * Add path after validated base on real.
     * @param  string $real  - Real path to add.
     * @param  string $alias - Alias path to add.
     */
    public function addByReal($real = '', $alias = '')
    {
        if ($this->__validate === false) {
            throw new VSException(__METHOD__ . ' - Cannot call this function validate process didn\'t go through');
        }

        if (empty($real) || empty($alias)) {
            throw new VSException(
                'Đường dẫn nguồn và đích không được để trống',
                'path_real_alias_empty'
            );
        }

        // Begining transaction
        $result = $this->update(
            [$this->_fieldPrefix . 'redirect' => self::REDIRECT],
            [$this->_fieldPrefix . 'real' => $real]
        );
        if ($result === false) {
            $this->back();
            throw new VSException(
                'Có lỗi xảy ra trong quá trình cập nhật đường dẫn chuyển hướng',
                'path_update_redirect_error'
            );
        }

        if ($this->__aliasExist($alias)) {
            $result = $this->update(
                [$this->_fieldPrefix . 'redirect' => self::NON_REDIRECT],
                array(
                    $this->_fieldPrefix . 'alias'       => $alias,
                    $this->_fieldPrefix . 'language_id' => $this->_language->getId(),
                )
            );
            if ($result === false) {
                $this->back();
                throw new VSException(
                    'Có lỗi xảy ra trong quá trình cập nhật đường dẫn đích',
                    'path_update_nonredirect_error'
                );
            }
            return;
        }

        // Identify item slug field if this field value not passed
        $itemSlug = VSString::getLast($alias);
        // Get duplicated count for item slug
        $duplicatedCount = $this->_getDuplicatedCount($itemSlug);

        $data = array(
            $this->_fieldPrefix . 'language_id'      => $this->_language->getId(),
            $this->_fieldPrefix . 'real'             => $real,
            $this->_fieldPrefix . 'alias'            => $alias,
            $this->_fieldPrefix . 'duplicated_count' => ($duplicatedCount + 1),
            $this->_fieldPrefix . 'redirect'         => self::NON_REDIRECT,
        );

        parent::add($data);
    }

    public function checkExistAlias($alias = '') {
        return $this->count(
            $this->_fieldPrefix.'language_id = '.VSLanguageBackend::getInstance()->getContentLanguage()->getId().'
            AND '.$this->_fieldPrefix.'alias = '.$this->doQuote($alias)
        ) > 0;
    }

    public function processConflict($data = [])
    {
        if (empty($data)) {
            throw new VSException(__METHOD__ . ' - Data is empty to process conflict paths');
        }

        if (empty($data['input_real']) || empty($data['input_alias']) || empty($data['process'])) {
            throw new VSException(__METHOD__ . ' - Input real or alias, view path, paths need to process is empty');
        }

        // Get all path in list need to process
        $processPaths = $this->getByIds($data['process']);
        // Get view path
        if (empty($data['view'])) {
            $dataPath = [
                'language_id'      => $this->_language->getId(),
                'real'             => $data['input_real'],
                'alias'            => $data['input_alias'],
                'item_slug'        => VSString::getLast($data['input_alias']),
                'duplicated_count' => 1,
                'redirect'         => self::NON_REDIRECT,
            ];

            $data['view'] = parent::add($dataPath);
        }

        $viewPath = $this->getItem($data['view']);
        foreach ($processPaths as $path) {
            if ($path->getReal() == $viewPath->getReal()) {
                unset($processPaths[$path->getId()]);
            }

        }

        $sqlUpdateReal = 'UPDATE ' . $this->_tableName . ' SET ' . $this->_fieldPrefix . 'real = ?,
            ' . $this->_fieldPrefix . 'redirect = ?
            WHERE ' . $this->_primaryKey . ' IN (' . VSString::implode(',', $data['process']) . ')';

        $result = $this->query($sqlUpdateReal, array(
            $viewPath->getReal(), self::REDIRECT,
        ));

        if (false === $result) {
            throw new VSException(
                'Có lỗi xảy ra trong quá trình cập nhật các đường dẫn cần xử lý',
                'path_update_process_error'
            );
        }
        // Update order path that their real path not equal to view path to redirect
        $duplicatedCount = $this->_getDuplicatedCount($data['input_alias']) + 1;
        $addPaths        = [];
        foreach ($processPaths as $path) {
            if ($path->getAlias() != $data['input_alias']) {
                $addPaths[] = $path->getAlias();
            }

            parent::edit($path->getId(), array(
                'real'             => $viewPath->getReal(),
                'alias'            => $path->getReal(),
                'item_slug'        => $data['input_alias'],
                'duplicated_count' => $duplicatedCount,
                'redirect'         => self::REDIRECT,
            ));

            $duplicatedCount++;
        }

        if (empty($addPaths) && $data['input_real'] != $viewPath->getReal()) {
            $addPaths[] = $data['input_real'];
        }

        // Add redirect for unsed aliases
        foreach ($addPaths as $addPath) {
            // Add destination path
            $dataPath = array(
                'language_id'      => $this->_language->getId(),
                'real'             => $viewPath->getReal(),
                'alias'            => $addPath,
                'item_slug'        => VSString::getLast($data['input_alias']),
                'duplicated_count' => $duplicatedCount,
                'redirect'         => self::REDIRECT,
            );

            if($this->checkExistAlias($dataPath['alias'])) continue;

            parent::add($dataPath);
            $duplicatedCount++;
        }

        $destinationPath = $this->getByAlias($data['input_alias']);
        if (false !== $destinationPath) {
            // ddd($destinationPath);
            $this->updateField($destinationPath->getId(), 'redirect', self::NON_REDIRECT);
            $this->replaceContent($data);
            return $destinationPath;
        }

        // Add destination path
        $dataPath = array(
            'language_id'      => $this->_language->getId(),
            'real'             => $viewPath->getReal(),
            'alias'            => $data['input_alias'],
            'item_slug'        => VSString::getLast($data['input_alias']),
            'duplicated_count' => $duplicatedCount,
            'redirect'         => self::NON_REDIRECT,
        );

        $pathId = parent::add($dataPath);
        $path   = $this->getItem($pathId);
        $this->replaceContent($data);

        return $path;
    }

    public function replaceContent($data = [])
    {
        if (empty($data['replace'])) {
            return;
        }

        try {
            // Replacing content
            $modelArticle = VSModel::load('Article');
            $rowNumber    = $modelArticle->replace($data['input_real'], $data['input_alias']);
            VSAlert::setSuccess(VSString::format(
                $this->lang->t('article_replace_success', 'Bạn đã thay thế toàn bộ <b>%s</b> sang <b>%s</b> cho <b>%d</b> bài viết thành công!'),
                $data['input_real'], $data['input_alias'], $rowNumber
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }
    }

    public function getConflictPaths($real = '', $alias = '')
    {
        if (empty($real) && empty($alias)) {
            return [];
        }

        $languageId = $this->lang->getContentLanguage()->getId();
        $sqlSelect  = 'SELECT * FROM ' . $this->_tableName;
        $conditions = [];
        if (!empty($real)) {
            $conditions[] = $this->_fieldPrefix . 'real = ' . $this->doQuote($real) . '
                OR ' . $this->_fieldPrefix . 'alias = ' . $this->doQuote($real);
        }

        if (!empty($alias)) {
            $conditions[] = $this->_fieldPrefix . 'real = ' . $this->doQuote($alias) . '
                OR ' . $this->_fieldPrefix . 'alias = ' . $this->doQuote($alias);
        }

        $sqlOrder = ' ORDER BY ' . $this->_fieldPrefix . 'real, ' . $this->_fieldPrefix . 'redirect';
        $sqlMain  = $sqlSelect . ' WHERE (' . VSString::implode(' OR ', $conditions) . ')
            AND ' . $this->_fieldPrefix . 'language_id = ' . $languageId . $sqlOrder;

        $data = $this->query($sqlMain);

        $sqls  = [];
        $paths = [];
        foreach ($data as $row) {
            $path                  = $this->parseEntity($row);
            $paths[$path->getId()] = $path;

            $sqls[] = $sqlSelect . ' WHERE ' . $this->_fieldPrefix . 'language_id = ' . $languageId . '
                AND (' . $this->_fieldPrefix . 'real = ' . $this->doQuote($row[$this->_fieldPrefix . 'real']) . '
                OR ' . $this->_fieldPrefix . 'alias = ' . $this->doQuote($row[$this->_fieldPrefix . 'real']) . '
                OR ' . $this->_fieldPrefix . 'real = ' . $this->doQuote($row[$this->_fieldPrefix . 'alias']) . '
                OR ' . $this->_fieldPrefix . 'alias = ' . $this->doQuote($row[$this->_fieldPrefix . 'real']) . ')';
        }

        if (empty($sqls)) {
            return $paths;
        }

        $sql  = VSString::implode(' UNION ', $sqls) . $sqlOrder;
        $data = $this->query($sql);

        foreach ($data as $row) {
            $path                  = $this->parseEntity($row);
            $paths[$path->getId()] = $path;
        }

        return $paths;
    }

    /**
     * Overite add method of parent.
     * @param  array $data - Data to add path.
     */
    public function add($data = [])
    {
        if (empty($data['real']) || empty($data['alias'])) {
            throw new VSException(
                'Đường dẫn nguồn và đích không được để trống',
                'path_real_alias_empty'
            );
        }

        if (empty($this->_language->getId())) {
            throw new VSException(
                'Không xác định được ngôn ngữ để thiết lập đường dẫn',
                'path_add_language_empty'
            );
        }

        // Remove base URL
        $data['real']  = VSString::replace($data['real'], BASE_URL);
        $data['alias'] = VSString::replace($data['alias'], BASE_URL);

        // Slugify real & alias
        if (!VSString::has($data['alias'], 'http://') && !VSString::has($data['alias'], 'https://')) {
            $data['alias'] = $this->doInputSlug($data['alias']);
        }

        if ($data['real'] == $data['alias']) {
            throw new VSException(
                'Đường dẫn nguồn và đích trùng nhau',
                'path_add_real_alias_equal'
            );
        }

        $data['language_id'] = $this->_language->getId();

        // Identify item slug field if this field value not passed
        $itemSlug          = VSString::getLast($data['alias']);
        $data['item_slug'] = $itemSlug;
        // Get duplicated count for item slug
        $duplicatedCount          = $this->_getDuplicatedCount($itemSlug);
        $data['duplicated_count'] = $duplicatedCount + 1;
        if(empty($data['redirect'])) $data['redirect']         = self::NON_REDIRECT;

        $pathId = parent::add($data);

        return $this->getItem($pathId);
    }

    /**
     * Getting all paths with paging dataset, language is current content language.
     * Ordered by desc alias.
     * @return array    - List of path entity.
     */
    public function getAll()
    {
        $elms                                               = [];
        $elms['where'][$this->_fieldPrefix . 'language_id'] = $this->_language->getId();
        $elms['order']                                      = $this->_fieldPrefix . 'alias';

        $data  = $this->getPagingData($elms);
        $items = [];
        $reals = [];
        foreach ($data as $row) {
            $item                  = $this->parseEntity($row);
            $items[$item->getId()] = $item;
            if ($item->getRedirect() == self::REDIRECT) {
                if (!isset($reals[$item->getReal()])) {
                    $path = $this->getByReal($item->getReal(), self::NON_REDIRECT);
                    if (!$path instanceof VSPathEntity) {
                        continue;
                    }

                    $clonePath = clone $path;
                    $clonePath->setId($path->getId());
                    $reals[$item->getReal()] = $clonePath;
                } else {
                    $path = $reals[$item->getReal()];
                }

                $item->setAltReal($item->getAlias());
                $item->setAltAlias($path->getAlias());
            }
        }

        return $items;
    }

    public function setModuleName($moduleName = '')
    {
        if (empty($moduleName)) {
            return false;
        }

        $this->__moduleName = $moduleName;
    }

    public function setSlugFormat($format = '')
    {
        if (empty($format)) {
            return false;
        }

        $this->__slugFormat = $format;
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
        $this->__slugFormat = VSSetting::s(VSRequest::vs(0) . '_slug_format', '%detail%/%itemname%');
    }
}
