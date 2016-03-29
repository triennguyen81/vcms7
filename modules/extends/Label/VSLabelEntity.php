<?php
/**
 * Class VSCategoryEntity
 */
require_once VS_LIBS_PATH . "BinaryTree/VSBinaryTreeEntity.php";

class VSLabelEntity extends VSBinaryTreeEntity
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

    public function getLabelTitle($shiftLevel = 0, $levelShiftChar = "---")
    {
        if (empty($this->getTitle()) || $this->isRoot()) {
            return 'Root';
        }

        $level = $this->getLevel() - $shiftLevel;
        if ($level < 0) {
            $level = 0;
        }

        return str_repeat($levelShiftChar, $level) . ' ' . $this->getTitle();
    }
}
