<?php
/**
 * Class VSPageConverter
 * @category Module
 * @package Converter
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Converter 1.0
 */

class VSPageConverter extends VSModelBackend
{
    const TABLE_PREFIX          = 'vsf_';
    protected $_sourceTableName = self::TABLE_PREFIX . 'page';
    protected $_sourcePrefix    = 'page';

    protected $_tableFile  = self::TABLE_PREFIX . 'file';
    protected $_prefixFile = 'file';

    protected $_tableCategory  = self::TABLE_PREFIX . 'menu';
    protected $_prefixCateogry = 'menu';

    protected $_tableName   = TABLE_PREFIX . 'articles';
    protected $_fieldPrefix = 'articles_';

    public function __construct()
    {
        parent::__construct();
        $this->run();
    }

    public function convert()
    {
        $page = intval(VSRequest::get('page'));

        $pageSize = 50;
        $startRow = $pageSize * ($page - 1);
    }

    private function __mapCategories()
    {
        $DB          = new VSConverterDB();
        $categorySql = 'SELECT * FROM ' . $this->_tableCategory . '
            WHERE ' . $this->_prefixCateogry . 'Status = 0
            AND ' . $this->_prefixCateogry . 'Position = \'@00000\'';
        $dataCategory = $DB->query($categorySql);
        $DB           = null;

        $sources = array();
        foreach ($dataCategory as $row) {
            $sources[] = new VSConverterMapObject($row[$this->_prefixCateogry . 'Id'], $row[$this->_prefixCateogry . 'Title']);
        }

        $modelCategory = VSModel::load('Category');
        $modelLanguage = VSLanguageBackend::getInstance();
        $languages     = $modelLanguage->getAll(true);

        $categories  = array();
        $languageMap = array();
        foreach ($languages as $language) {
            $modelCategory->setCurrentLanguage($language->getCode());
            $rootCategory = $modelCategory->getRoot();
            $children     = $modelCategory->getChildren($rootCategory->getId());
            foreach ($children as $child) {
                if ($child->getKey() == 'article') {
                    $languageCategories = $modelCategory->getLevels($child->getId());
                    VSArray::shift($languageCategories);
                    foreach ($languageCategories as $languageCategory) {
                        $languageMap[$languageCategory->getId()] = $language->getCode();
                    }

                    $categories = VSArray::merge($categories, $languageCategories);
                    break;
                }
            }
        }

        VSSession::set('converter_page_language_data', $languageMap);

        $view = VSView::getInstance();
        $view->render('Converter/map', array(
            'sources'      => $sources,
            'destinations' => $categories,
        ));
    }

    /**
     * Run method to convert data for Page module.
     */
    public function run()
    {
        $page = intval(VSRequest::get('page'));
        // If page is empty, first render mapping category page
        if (empty($page)) {
            $this->__mapCategories();
            return;
        }

        $dataMap     = VSSession::get('converter_map_data');
        $languageMap = VSSession::get('converter_article_language_data');
        $pageSize    = 30;
        $startRow    = $pageSize * ($page - 1);

        $DB        = new VSConverterDB();
        $sourceSql = 'SELECT f.*, n.* FROM ' . $this->_sourceTableName . ' n
            LEFT JOIN ' . $this->_tableFile . ' f
                ON f.' . $this->_prefixFile . 'Id = n.' . $this->_sourcePrefix . 'Image
            ORDER BY ' . $this->_sourcePrefix . 'Id LIMIT ' . $startRow . ',' . $pageSize;
        $data = $DB->query($sourceSql);
        $DB   = null; // Close connection

        if (empty($data)) {
            VSAlert::setSuccess(VSString::format(
                'Quá trình chuyển đổi dữ liệu hoàn tất cho module %s (%s)',
                'Page', 'Article'
            ));

            VSSession::forget('converter_map_data');
            VSSession::forget('converter_page_language_data');
            VSRedirect::to('converter/convert');
        }
        // ddd($data);

        $modelFile           = VSModel::load('File');
        $modelCategory       = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');
        $modelArticle        = VSModel::load('Article');
        $modelPath = VSModel::load('Path');

        foreach ($data as $row) {
            // Begining transaction
            $modelArticle->start();

            $fileName = $row[$this->_prefixFile . 'Name'];
            // Process moving file
            $fileId      = null;
            $hasFileName = $modelFile->hasName($fileName);
            if (!empty($row[$this->_prefixFile . 'Id']) && !$hasFileName) {
                $fileExtension = $row[$this->_prefixFile . 'Type'];
                $fileSource    = VS_UPLOAD_PATH . 'import'.DS.$row[$this->_prefixFile . 'Path'] . $fileName . '_'
                    . $row[$this->_prefixFile . 'UploadTime'] . '.' . $fileExtension;

                $time      = VSDateTime::createFromFormat('U', $row[$this->_prefixFile . 'UploadTime']);
                $directory = VS_UPLOAD_FILE_PATH . VSString::replace($time->format('Y-m-d'), '-', DS) . DS;
                VSDir::make($directory);

                $fileExtension = ltrim($fileExtension,'.');
                $fileDestination = $directory . $fileName . '.'.$fileExtension;

                if (VSFile::isValid($fileSource)) {
                    $resultMove = VSFile::move($fileSource, $fileDestination);

                    if (false !== $resultMove) {
                        $fileType = VSFileType::getByExtension($fileExtension);

                        $dataFile = array(
                            'name'        => $fileName,
                            'title'       => ltrim($row[$this->_prefixFile . 'Title'], '~'),
                            'extension'   => $fileExtension,
                            'folder_id'   => 1,
                            'type_id'     => false === $fileType ? 0 : $fileType->getId(),
                            'size'        => $row[$this->_prefixFile . 'Size'],
                            'owner_id'    => 1,
                            'is_deleted'  => 0,
                            'description' => $row[$this->_prefixFile . 'Intro'],
                            'created_at'  => $time->format(VSDateTime::DB_DATETIME),
                        );

                        if(empty($dataFile['type_id'])) $dataFile['type_id'] = 1;

                        $fileId = $modelFile->add($dataFile);
                    }
                }
            } elseif ($hasFileName) {
                $file   = $modelFile->getByName($fileName);
                $fileId = $file->getId();
            }

            $categoryId = 0;
            if (isset($dataMap[$row[$this->_sourcePrefix . 'CatId']])) {
                $categoryId = $dataMap[$row[$this->_sourcePrefix . 'CatId']];
            }

            $langCode = 'vi';
            if (isset($languageMap[$categoryId])) {
                $langCode = $languageMap[$categoryId];
            }

            $content = VSHTML::decode($row[$this->_sourcePrefix.'Content']);
            $title = $row[$this->_sourcePrefix . 'Title'];
            $slug = $modelPath->doSlug($title);
            if(empty($slug) && !empty(trim($title))) $slug = $title;

            $publishedAt = VSDateTime::createFromFormat('U', $row[$this->_sourcePrefix . 'PostDate']);
            $dataArticle = array(
                'virtual'    => 'Article',
                'title'      => $row[$this->_sourcePrefix . 'Title'],
                'slug'       => $slug,
                'intro'      => $row[$this->_sourcePrefix . 'Intro'],
                'content'    => $content,
                'status'     => 1,
                'author_id'  => 1,
                'publish'    => true,
                'start_date' => $publishedAt->format('d/m/Y'),
                'hour'       => $publishedAt->format('H'),
                'minute'   => $publishedAt->format('i'),
                'lang'       => $langCode,
            );

            try {
                $articleId = $modelArticle->add($dataArticle);
                // Add article path
                if (VSSetting::s('path_auto_add', 1)) {
                    $article = $modelArticle->getItem($articleId);

                    $modelPath = VSModel::load('Path');
                    $modelPath->addPath($article);
                }
            } catch (VSException $e) {
                VSAlert::setError($e->message());
                // Back transaction
                $modelArticle->back();
                continue;
            }

            $article = $modelArticle->getItem($articleId);
            if (null !== $fileId) {
                $modelFile->addData($article, array(
                    'object'   => array(
                        'Article' => array(
                            'image' => array(
                                array(
                                    'file_id' => $fileId,
                                    'link'    => $row[$this->_prefixFile . 'Url'],
                                )
                            ),
                        ),
                    ),
                    'featured' => array(
                        'Article' => array(
                            'image' => $fileId,
                        ),
                    ),
                ));
            }

            if (!empty($categoryId)) {
                $modelCategoryObject->addToItem(array($categoryId), $article);
            }
            // Commit transaction
            $modelArticle->end();
        }

        $totalRows = count($data);
        VSAlert::setSuccess(VSString::format(
            'Chuyển đổi dữ liệu cho %d records thành công!',
            $totalRows
        ));

        if($totalRows < $pageSize) {
            VSAlert::setSuccess(VSString::format(
                'Quá trình chuyển đổi dữ liệu hoàn tất cho module %s (%s)',
                'Page','Article'
            ));

            VSSession::forget('converter_is_first_time');
            VSRedirect::to('converter/convert');
        }

        $view = VSView::getInstance();
        $view->render('Converter/result', array(
            'page' => $page,
        ));
    }
}
