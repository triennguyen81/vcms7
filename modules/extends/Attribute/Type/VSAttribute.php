<?php
/**
 * Class VSAttributeType
 * @category Module
 * @package Attribute
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSAttributeType {
    private static $__instance = null;

    const TEXT = 1;
    const NUMBER = 2;
    const TEXTAREA = 5;
    const RTE = 10;
    const YESNO = 15; // Or boolean
    // const DATE = 16;
    const DATE_TIME = 17;
    // const TIME = 18;
    const DROPDOWN = 20;
    const TEXT_SWATCH = 21;
    const COLOR = 25;
    // const IMAGE_LABEL = 30;
    const IMAGE = 35;
    const DOC = 45;
    const VIDEO = 50;

    const TYPE = [
        self::TEXT => 'Văn bản',
        self::NUMBER => 'Số',
        self::TEXTAREA => 'Đoạn văn bản',
        self::RTE => 'Văn bản định dạng',
        self::YESNO => 'Có/Không',
        // self::DATE => 'Ngày',
        self::DATE_TIME => 'Ngày & Thời gian',
        // self::TIME => 'Thời gian',
        self::DROPDOWN => 'Danh sách',
        self::TEXT_SWATCH => 'Danh sách nhãn',
        self::COLOR => 'Màu sắc',
        self::IMAGE => 'Hình ảnh',
        // self::IMAGE_LABEL => 'Nhãn hình ảnh',
        self::DOC => 'Tài liệu',
        self::VIDEO => 'Video'
    ];

    const TITLE2VALUE = [self::TEXT_SWATCH, self::DROPDOWN];
    const HAS_ITEM = [self::DROPDOWN, self::COLOR, self::IMAGE, self::TEXT_SWATCH];

    /**
     * For parsing from key to value
     */
    const VALUE = [
        'text' => self::TEXT,
        'text_swatch' => self::TEXT_SWATCH,
        'swatch_text' => self::TEXT_SWATCH,
        'color_swatch' => self::COLOR,
        'swatch_color' => self::COLOR,
        'number' => self::NUMBER,
        'textarea' => self::TEXTAREA,
        'rte' => self::RTE,
        'yesno' => self::YESNO,
        'dropdown' => self::DROPDOWN,
        'color' => self::COLOR,
        'image' => self::IMAGE,
        'image_swatch' => self::IMAGE,
        'swatch_image' => self::IMAGE
    ];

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
    }
}
