<?php
/**
 * Class VSPaging
 */

class VSPaging extends VSModelBackend {
	private static $__instance = null;
    private static $__defaultPageSize = 20;
    private static $__pagingStyle = "number";
    private static $__pagingElements = array();
    private static $__maxDisplayPage = 3;

    public function setPagingStyle($style='number') {
        $this->__pagingStyle = $style;
    }

    private static function __buildDropdown() {

    }

    private static function __buildNumber($currentPage,$totalPage) {
        if($totalPage < self::$__maxDisplayPage) {
            for($i = 1; $i <= $totalPage; $i++)
                self::$__pagingElements[$i] = $i;
            return;
        }

        $halfDisplayPage = floor(self::$__maxDisplayPage/2);
        if($currentPage <= ($halfDisplayPage+1)) {
            $count = 0;
            for($i = 1; $i <= self::$__maxDisplayPage; $i++) {
                self::$__pagingElements[$i] = $i;
                $count = $i;
            }
            self::$__pagingElements[++$count] = '...';
            self::$__pagingElements[$totalPage] = 'last';
            return;
        }

        $count = 1;
        self::$__pagingElements[$count] = "first";
        self::$__pagingElements[++$count] = "...";

        $pageAfter = $totalPage - $currentPage;
        $pageBefore = 0;
        if($pageAfter < $halfDisplayPage)
            $pageBefore = self::$__maxDisplayPage - $pageAfter;
        else $pageBefore = $halfDisplayPage;

        for($i=$pageBefore;$i>=0;$i--) {
            $count++;
            self::$__pagingElements[$count] = $currentPage-$i;
        }

        if(($currentPage+$halfDisplayPage) < $totalPage) {
            for($i=1; $i <= $halfDisplayPage; $i++) {
                $count++;
                self::$__pagingElements[$count] = $currentPage+$i;
            }
            self::$__pagingElements[++$count] = "...";
            self::$__pagingElements[$totalPage] = "last";
            return;
        }

        for($i = $currentPage+1; $i <= $totalPage; $i++) {
            $count++;
            self::$__pagingElements[$count] = $i;
        }
    }

    /**
     * Build with text style. Out put array with followings elements:
     * Total, First, Previous, Next, Last
     */
    private static function __buildText($currentPage,$totalPage) {
        if($currentPage != 1) {
            self::$__pagingElements['first'] = 1;
            self::$__pagingElements['previous'] = $currentPage - 1;
        }

        if($currentPage != $totalPage) {
            self::$__pagingElements['next'] = $currentPage+1;
            self::$__pagingElements['last'] = $totalPage;
        }

        self::$__pagingElements['current'] = $currentPage;
        self::$__pagingElements['total'] = $totalPage;
    }

    public static function build($totalRow=0, $pageSize=0) {
        // Make sure value is int value or implicit action
        $totalRow = intval($totalRow);
        $pageSize = intval($pageSize);
        if($totalRow < 1) return; // No item or pass wrong value to build
        // Using default pagesize if no pagesize passed or wrong value
        if($pageSize < 1) $pageSize = self::$__defaultPageSize;

        // Make sure value is int value or implicit action
        $currentPage = intval(VSRequest::get('page'));
        // Reset current page if it's implicit passing through url with wrong value
        if($currentPage < 1) $currentPage = 1;

        $currentURL = VSRequest::vs();
        $totalPage = floor(($totalRow-1)/$pageSize)+1;
        if($totalPage < 2) return; // No need to build paging as well

        switch(strtolower(self::$__pagingStyle)) {
            case 'dropdown':
                self::__buildDropDown();
                break;
            case 'text':
                self::__buildText($currentPage,$totalPage);
                break;
            default:
                self::__buildNumber($currentPage,$totalPage);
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

	public function __construct() {
	}
}
