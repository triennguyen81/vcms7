<?php
/**
 * Class VSFileFolderEntity
 * @category Module
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, File 1.1
 */

class VSFileFolderEntity extends VSBinaryTreeEntity {
    protected $_numberOfFiles = 0;

    /**
     * Check if folder is empty.
     * @return boolean
     */
    public function isEmpty() {
        return $this->isLeaf() && $this->_numberOfFiles < 1;
    }

    /**
     * Get number of children include files & sub-folders.
     * @return integer
     */
    public function numberOfChildren() {
        return $this->size()+$this->_numberOfFiles-1;
    }

    public function setNumberOfFiles($numberOfFiles = 0) {
        $this->_numberOfFiles = $numberOfFiles;
    }

    public function title() {
        if($this->isRoot()) {
            $language = VSLanguage::loadLanguage();
            return $language->t('file_folder_root','Thư mục gốc');
        }

        return $this->getTitle();
    }
}
