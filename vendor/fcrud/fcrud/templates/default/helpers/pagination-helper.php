<?php
class Pagination_Fcrud_Helper extends Fcrud_Helper {
    public function execute($fcrud_id ,$url, $page_index, $num_per_page, $total_rows, $key = 'page') {
        $pagination = '';
        if ($num_per_page <= 0) {
            return $pagination;
        }
        
        $adjacents = 2;
        $prev = $page_index - 1;
        $next = $page_index + 1;
        $lastpage = ceil ( $total_rows / $num_per_page );
        
        if (stripos ( $url, '?' ) === false) {
            $url .= '?' . $key . '=';
        } else {
            $url .= '&' . $key . '=';
        }
        
        if ($lastpage >= 1) {
            $pagination .= "<ul class='paginate'>";
            if ($page_index > 1)
                $pagination .= "<li><a onclick='pagination".$fcrud_id."(this);return false;' href='" . $this->fcrud->url ( $url . $prev ) . "'><i class='fa fa-angle-double-left'></i> ".$this->fcrud->h($this->fcrud->apply_lang('Previous'))." </a></li>";
            else
                $pagination .= "<li class='disabled'><span><i class='fa fa-angle-double-left'></i> ".$this->fcrud->h($this->fcrud->apply_lang('Previous'))." </span></li>";
            
            if ($lastpage < 7 + ($adjacents * 2)) {
                for($counter = 1; $counter <= $lastpage; $counter ++) {
                    if ($counter == $page_index)
                        $pagination .= "<li class='active'><span>$counter</span></li>";
                    else
                        $pagination .= "<li><a onclick='pagination".$fcrud_id."(this);return false;' href='" . $this->fcrud->url ( $url . $counter ) . "'>$counter</a></li>";
                }
            } elseif ($lastpage > 5 + ($adjacents * 2)) {
                if ($page_index < 1 + ($adjacents * 2)) {
                    for($counter = 1; $counter < 4 + ($adjacents * 2); $counter ++) {
                        if ($counter == $page_index)
                            $pagination .= "<li class='active'><span>$counter</span></li>";
                        else
                            $pagination .= "<li><a onclick='pagination".$fcrud_id."(this);return false;' href='" . $this->fcrud->url ( $url . $counter ) . "'>$counter</a></li>";
                    }
                    $pagination .= "<li class='disabled'><span>...</span></li>";
                    $pagination .= "<li><a onclick='pagination".$fcrud_id."(this);return false;' href='" . $this->fcrud->url ( $url . ($lastpage - 1) ) . "'>".($lastpage - 1)."</a></li>";
                    $pagination .= "<li><a onclick='pagination".$fcrud_id."(this);return false;' href='" . $this->fcrud->url ( $url . $lastpage ) . "'>$lastpage</a></li>";
                } elseif ($lastpage - ($adjacents * 2) > $page_index && $page_index > ($adjacents * 2)) {
                    $pagination .= "<li><a onclick='pagination".$fcrud_id."(this);return false;' href='" . $this->fcrud->url ( $url . "1" ) . "'>1</a></li>";
                    $pagination .= "<li><a onclick='pagination".$fcrud_id."(this);return false;' href='" . $this->fcrud->url ( $url . "2" ) . "'>2</a></li>";
                    $pagination .= "<li class='disabled'><span>...</span></li>";
                    for($counter = $page_index - $adjacents; $counter <= $page_index + $adjacents; $counter ++) {
                        if ($counter == $page_index)
                            $pagination .= "<li class='active'><span>$counter</span></li>";
                        else
                            $pagination .= "<li><a onclick='pagination".$fcrud_id."(this);return false;' href='" . $this->fcrud->url ( $url . $counter ) . "'>$counter</a></li>";
                    }
                    $pagination .= "<li class='disabled'><span>...</span></li>";
                    $pagination .= "<li><a onclick='pagination".$fcrud_id."(this);return false;' href='" . $this->fcrud->url ( $url . ($lastpage - 1) ) . "'>".($lastpage - 1)."</a></li>";
                    $pagination .= "<li><a onclick='pagination".$fcrud_id."(this);return false;' href='" . $this->fcrud->url ( $url . $lastpage ) . "'>$lastpage</a></li>";
                } else {
                    $pagination .= "<li><a onclick='pagination".$fcrud_id."(this);return false;' href='" . $this->fcrud->url ( $url . "1" ) . "'>1</a></li>";
                    $pagination .= "<li><a onclick='pagination".$fcrud_id."(this);return false;' href='" . $this->fcrud->url ( $url . "2" ) . "'>2</a></li>";
                    $pagination .= "<li class='disabled'><span>...</span></li>";
                    for($counter = $lastpage - (2 + ($adjacents * 2)); $counter <= $lastpage; $counter ++) {
                        if ($counter == $page_index)
                            $pagination .= "<li class='active'><span>$counter</span></li>";
                        else
                            $pagination .= "<li><a onclick='pagination".$fcrud_id."(this);return false;' href='" . $this->fcrud->url ( $url . $counter ) . "'>$counter</a></li>";
                    }
                }
            }
            
            if ($page_index < $counter - 1)
                $pagination .= "<li><a onclick='pagination".$fcrud_id."(this);return false;' href='" . $this->fcrud->url ( $url . $next ) . "'> ".$this->fcrud->h($this->fcrud->apply_lang('Next'))." <i class='fa fa-angle-double-right'></i></a></li>";
            else
                $pagination .= "<li class='disabled'><span> ".$this->fcrud->h($this->fcrud->apply_lang('Next'))." <i class='fa fa-angle-double-right'></i></span></li>";
            $pagination .= "</ul>\n";
        }
        
        return $pagination;
    }
}