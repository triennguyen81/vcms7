<?php
/**
 * Class VSPaging
 * @category Library
 * @package Paging
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since 7.0
 */

class VSPaging
{
    private static $__instance        = null;
    private static $__defaultPageSize = 20;
    private static $__pagingStyle     = "number";
    private static $__pagingElements  = array();
    private static $__maxDisplayPage  = 5;
    private static $__checkPage       = true;

    public function getPagingElements() {
        return self::$__pagingElements;
    }

    public function setCheckPage($checkPage = true)
    {
        self::$__checkPage = $checkPage;
    }

    public function setPagingStyle($style = 'number')
    {
        $this->__pagingStyle = $style;
    }

    private static function __buildDropdown()
    {

    }

    public static function buildNumber($currentPage, $totalPage)
    {
        if ($totalPage < self::$__maxDisplayPage) {
            for ($i = 1; $i <= $totalPage; $i++) {
                self::$__pagingElements[$i] = $i;
            }

            return self::getInstance();
        }

        $halfDisplayPage = floor(self::$__maxDisplayPage / 2);
        if ($currentPage <= ($halfDisplayPage + 1)) {
            for ($i = 1; $i <= self::$__maxDisplayPage; $i++) {
                self::$__pagingElements[$i] = $i;
            }
            self::$__pagingElements['dot']  = '...';
            self::$__pagingElements['last'] = $totalPage;
            return self::getInstance();;
        }

        self::$__pagingElements['first'] = 1;
        self::$__pagingElements['dot0']  = "...";

        $pageAfter  = $totalPage - $currentPage;
        $pageBefore = 0;
        if ($pageAfter < $halfDisplayPage) {
            $pageBefore = self::$__maxDisplayPage - $pageAfter - 1;
        } else {
            $pageBefore = $halfDisplayPage;
        }

        for ($i = $pageBefore; $i >= 0; $i--) {
            $page = $currentPage - $i;
            if ($page == 0) {
                echo $currentPage . " - " . $i;
            }

            self::$__pagingElements[$page] = $page;
        }

        if (($currentPage + $halfDisplayPage) < $totalPage) {
            for ($i = 1; $i <= $halfDisplayPage; $i++) {
                $page                          = $currentPage + $i;
                self::$__pagingElements[$page] = $page;
            }
            self::$__pagingElements['dot1'] = "...";
            self::$__pagingElements['last'] = $totalPage;
            return self::getInstance();;
        }

        for ($i = $currentPage + 1; $i <= $totalPage; $i++) {
            self::$__pagingElements[$i] = $i;
        }

        return self::getInstance();
    }

    /**
     * Build with text style. Out put array with followings elements:
     * Total, First, Previous, Next, Last
     */
    private static function __buildText($currentPage, $totalPage)
    {
        if ($currentPage != 1) {
            self::$__pagingElements['first']    = 1;
            self::$__pagingElements['previous'] = $currentPage - 1;
        }

        if ($currentPage != $totalPage) {
            self::$__pagingElements['next'] = $currentPage + 1;
            self::$__pagingElements['last'] = $totalPage;
        }

        self::$__pagingElements['current'] = $currentPage;
        self::$__pagingElements['total']   = $totalPage;
    }

    public static function build($totalRow = 0, $pageSize = 0)
    {
        self::$__pagingElements = array();

        // Make sure value is int value or implicit action
        $totalRow = intval($totalRow);
        $pageSize = intval($pageSize);
        if ($totalRow < 1) {
            return;
        }
        // No item or pass wrong value to build
        // Using default pagesize if no pagesize passed or wrong value
        if ($pageSize < 1) {
            $pageSize = self::$__defaultPageSize;
        }

        // Make sure value is int value or implicit action
        $currentPage = intval(VSRequest::get('page'));
        // Reset current page if it's implicit passing through url with wrong value
        if (self::$__checkPage && isset($_GET['page']) && $currentPage < 2) {
            VSRedirect::r301(ltrim($_GET['vs'],'/'));
        }

        if ($currentPage < 1) {
            $currentPage = 1;
        }

        $currentURL = VSRequest::vs();
        $totalPage  = floor(($totalRow - 1) / $pageSize) + 1;
        // 301 Redirect to last page if input page larger than total page
        if (self::$__checkPage && $totalPage < $currentPage) {
            VSRedirect::r301(ltrim($_GET['vs'] . "?page=" . $totalPage,'/'));
        }

        if ($totalPage < 2) {
            return;
        }
        // No need to build paging as well

        switch (strtolower(self::$__pagingStyle)) {
            case 'dropdown':
                self::__buildDropDown();
                break;
            case 'text':
                self::__buildText($currentPage, $totalPage);
                break;
            default:
                self::buildNumber($currentPage, $totalPage);
                break;
        }

        return self::$__pagingElements;
    }

    /**
     * GetInstance
     * @return $instance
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
