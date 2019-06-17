$vsPaging = {
    elementPattern: '',
    maxDisplayPage: 10,
    currentPage: 1,
    buildLink: function($pageNumber, $content) {
        if(typeof $content == 'undefined') $content = $pageNumber;

        var $link = $(this.elementPattern.replace('{page}', $pageNumber).replace('{content}', $content));
        if($pageNumber == this.currentPage) $link.addClass('active');

        return $link;
    },
    buildNumber: function($elementPattern, $currentPage, $totalPage, $list) {
        var $halfDisplayPage = Math.floor(this.maxDisplayPage/2);
        if($totalPage < 1) return;

        this.elementPattern = $elementPattern;
        this.currentPage = $currentPage;

        if(typeof($list) == 'undefined') var $list = $('<ul class="pagination"></ul>');

        if($totalPage <= this.maxDisplayPage) {
            for ($i = 1; $i <= $totalPage; $i++) {
                $list.append(this.buildLink($i));
            }

            return $list;
        }

        if($currentPage > this.maxDisplayPage) {
            $list.append(
                this.buildLink(1, '<i class="fa fa-angle-double-left"></i></a></li>')
            );
            $list.append(
                this.buildLink($currentPage-1, '<i class="fa fa-angle-left"></i></li>')
            );
        }

        if($currentPage <= this.maxDisplayPage) {
            for($i = 1; $i <= this.maxDisplayPage; $i++) {
                $list.append(
                    this.buildLink($i)
                );
            }
        } else {
            for($i = ($currentPage - $halfDisplayPage);
                $i <= $totalPage && $i <= ($currentPage + $halfDisplayPage);
                $i++) {
                    $list.append(
                        this.buildLink($i)
                    );
                }
        }

        if($currentPage < $totalPage) {
            $list.append(
                this.buildLink($currentPage-1, '<i class="fa fa-angle-right"></i></li>')
            );
            $list.append(
                this.buildLink($totalPage, '<i class="fa fa-angle-double-right"></i></a></li>')
            );
        }

        return $list;
    }
}
