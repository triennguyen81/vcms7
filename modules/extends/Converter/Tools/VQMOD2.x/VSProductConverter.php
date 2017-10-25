<?php
/**
 * Class VSProductConverter
 * @category Module
 * @package Converter
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Converter 1.0
 */

class VSProductConverter extends VSModelBackend
{
    const TABLE_PREFIX          = 'vsf_';
    protected $_sourceTableName = self::TABLE_PREFIX . 'product';
    protected $_sourcePrefix    = 'product';

    protected $_tableFile  = self::TABLE_PREFIX . 'file';
    protected $_prefixFile = 'file';

    protected $_tableNameA   = TABLE_PREFIX . 'articles';
    protected $_fieldPrefixA = 'articles_';

    protected $_tableNameP   = TABLE_PREFIX . 'products';
    protected $_fieldPrefixP = 'products_';

    protected $_tableCategory  = self::TABLE_PREFIX . 'menu';
    protected $_prefixCateogry = 'menu';

    public function __construct()
    {
        parent::__construct();
        $this->run();
    }

    public function run()
    {
        $page = intval(VSRequest::get('page'));

        $pageSize = 50;
        $startRow = $pageSize * ($page - 1);

        $destinationModule = VSSession::get('converter_destination_module');

        $DB        = new VSConverterDB();
        $sourceSql = 'SELECT f.*, n.* FROM ' . $this->_sourceTableName . ' n
            LEFT JOIN ' . $this->_tableFile . ' f
                ON f.' . $this->_prefixFile . 'Id = n.' . $this->_sourcePrefix . 'Image
            ORDER BY ' . $this->_sourcePrefix . 'Id LIMIT ' . $startRow . ',' . $pageSize;
        $data = $DB->query($sourceSql);
        $DB   = null; // Close connection
        ddd($data);
        if (empty($data)) {
            VSAlert::setSuccess('Quá trình chuyển đổi dữ liệu hoàn tất cho module Product');

            VSSession::forget('converter_destination_module');
            VSRedirect::to('converter/convert');
        }

        $modelFile           = VSModel::load('File');
        $modelCategory       = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');
        $modelArticle        = VSModel::load('Article');

        $time      = VSDateTime::create();
        $directory = VS_UPLOAD_FILE_PATH . VSString::replace($time->format('Y-m-d'), '-', DS) . DS;
        VSDir::make($directory);

        foreach ($data as $row) {
            $modelArticle->start();
            $fileName = ltrim($row[$this->_prefixFile . 'Name'], '~');
            // Process moving file
            $fileId      = null;
            $hasFileName = $modelFile->hasName($fileName);
            if (!empty($row[$this->_prefixFile . 'Id']) && !$hasFileName) {
                $fileExtension = $row[$this->_prefixFile . 'Type'];
                $fileSource    = VS_UPLOAD_PATH . $row[$this->_prefixFile . 'Path'] . $fileName . '_'
                    . $row[$this->_prefixFile . 'UploadTime'] . '.' . $fileExtension;
                $fileDestination = $directory . $fileName . '.' . $fileExtension;

                if (VSFile::isValid($fileSource)) {
                    $resultMove = VSFile::move($fileSource, $fileDestination);

                    if (false !== $resultMove) {
                        $fileType = VSFileType::getByExtension($fileExtension);

                        $fileId = $modelFile->add(array(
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
                        ));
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

            $content = VSHTML::decode($row[$this->_sourcePrefix . 'Content']);
            $title   = $row[$this->_sourcePrefix . 'Title'];
            $slug    = VSString::slugify($title);
            if (empty($slug) && !empty(trim($title))) {
                $slug = $title;
            }

            $publishedAt = VSDateTime::createFromFormat('U', $row[$this->_sourcePrefix . 'PostDate']);
            $dataArticle = array(
                'virtual'    => 'Products',
                'title'      => $row[$this->_sourcePrefix . 'Title'],
                'slug'       => $slug,
                'intro'      => $row[$this->_sourcePrefix . 'Intro'],
                'content'    => $content,
                'status'     => 1,
                'author_id'  => 1,
                'publish'    => true,
                'start_date' => $publishedAt->format('d/m/Y'),
                'hour'       => $publishedAt->format('H'),
                'minute'     => $publishedAt->format('i'),
                'lang'       => $langCode,
            );

            try {
                $articleId = $modelArticle->add($dataArticle);
            } catch (VSException $e) {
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
                                ),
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

            $modelArticle->end();
        }

        $totalRows = count($data);
        VSAlert::setSuccess(VSString::format(
            'Chuyển đổi dữ liệu cho %d records thành công!',
            $totalRows
        ));

        if ($totalRows < $pageSize) {
            VSAlert::setSuccess(VSString::format(
                'Quá trình chuyển đổi dữ liệu hoàn tất cho module %s (%s)',
                'Product', 'Article'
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
