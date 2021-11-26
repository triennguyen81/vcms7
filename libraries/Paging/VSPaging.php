<?php
/**
 * Class VSPaging
 * @category Library
 * @package Paging
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.1
 * @since VCMS 7.0
 */

class VSPaging
{
    private static $__instance        = null;
    private static $__defaultPageSize = 20;
    private static $__pagingStyle     = 'number';
    private static $__elements  = [];
    private static $__maxDisplayPage  = 5;
    private static $__checkPage       = true;
    private static $__hasBuilt = false;
    private static $__parameterString = '';

    private static $__currentPage = 1;
    private static $__totalPage = 1;
    private static $__totalRows = 0;
    private static $__pageSize = 0;

    public function getEnd() {
        $end = self::$__currentPage*self::$__pageSize;

        return self::$__totalRows < $end?self::$__totalRows:$end;
    }

    public function getStart() {
        return self::$__totalRows > 0?(((self::$__currentPage-1)*self::$__pageSize)+1):0;
    }

    /**
     * Get number of rows in current page
     * @return integer
     */
    public function getRows() {
        if(!$this->isLastPage()) {
            return self::$__pageSize;
        }

        return self::$__totalRows - ((self::$__totalPage-1)*self::$__pageSize);
    }

    public function getParameterString() {
        return self::$__parameterString;
    }

    public function setParameterString($string = '') {
        self::$__parameterString = $string;

        return $this;
    }

    public function setHasBuilt() {
        self::$__hasBuilt = true;
        
        return self::getInstance();        
    }

    public function hasBuilt() {
        return self::$__hasBuilt;
    }

    public function getTotalPage() {
        return self::$__totalPage;
    }

    public function isLastPage() {
        return self::$__currentPage == self::$__totalPage;
    }

    public function getPageSize() {
        return self::$__pageSize;
    }

    public function setCurrentPage($currentPage = 1) {
        $currentPage = intval($currentPage);
        if($currentPage < 1) $currentPage = 1;
        self::$__currentPage = $currentPage;

        return self::getInstance();
    }

    public function getCurrentPage() {
        return self::$__currentPage;
    }

    public function getTotalRows() {
        return self::$__totalRows;
    }

    public function getElements() {
        return self::$__elements;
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
                self::$__elements[$i] = $i;
            }

            return self::getInstance();
        }

        $halfDisplayPage = floor(self::$__maxDisplayPage / 2);
        if ($currentPage <= ($halfDisplayPage + 1)) {
            for ($i = 1; $i <= self::$__maxDisplayPage; $i++) {
                self::$__elements[$i] = $i;
            }
            self::$__elements['dot']  = '...';
            self::$__elements['last'] = $totalPage;
            return self::getInstance();;
        }

        self::$__elements['first'] = 1;
        self::$__elements['dot0']  = '...';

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
                echo $currentPage . ' - ' . $i;
            }

            self::$__elements[$page] = $page;
        }

        if (($currentPage + $halfDisplayPage) < $totalPage) {
            for ($i = 1; $i <= $halfDisplayPage; $i++) {
                $page                          = $currentPage + $i;
                self::$__elements[$page] = $page;
            }
            self::$__elements['dot1'] = '...';
            self::$__elements['last'] = $totalPage;
            return self::getInstance();;
        }

        for ($i = $currentPage + 1; $i <= $totalPage; $i++) {
            self::$__elements[$i] = $i;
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
            self::$__elements['first']    = 1;
            self::$__elements['previous'] = $currentPage - 1;
        }

        if ($currentPage != $totalPage) {
            self::$__elements['next'] = $currentPage + 1;
            self::$__elements['last'] = $totalPage;
        }

        self::$__elements['current'] = $currentPage;
        self::$__elements['total']   = $totalPage;
    }

    public static function build($totalRow = 0, $pageSize = 0)
    {
        self::$__elements = [];
        self::$__totalRows = $totalRow;
        self::$__hasBuilt = true;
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
        self::$__pageSize = $pageSize;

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
        self::$__currentPage = $currentPage;
        self::$__totalPage = $totalPage  = intval(floor(($totalRow - 1) / $pageSize) + 1);
        // 301 Redirect to last page if input page larger than total page
        if (self::$__checkPage && $totalPage < $currentPage) {
            VSRedirect::r301(ltrim($_GET['vs'] . '?page=' . $totalPage,'/'));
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

        return self::getInstance();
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
