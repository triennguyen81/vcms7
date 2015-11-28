<?php
class Url_Fcrud_Helper extends Fcrud_Helper {
    public function execute($url = null,$merger = true){
        if ($url == null) return $_SERVER['REQUEST_URI'];
        $uri = $_SERVER['PHP_SELF'];
        $query_string = array ();
        if (! empty ( $_SERVER ['QUERY_STRING'] ) && $merger == true) {
            parse_str ( $_SERVER ['QUERY_STRING'], $query_string );
        }
        
        $params = array ();
        if (is_string($url)){
            $url = ltrim($url, "?");
            parse_str ( $url, $params );
        }
        
        $params = (! empty ( $params )) ? array_merge ( $query_string,$params ) : $query_string;
        foreach ( $params as $k => $v ) {
            if (empty ( $v )) {
                unset ( $params [$k] );
            }
        }
        if (!empty($params)){
            $url = '?' . http_build_query ( $params, '', '&' );
            $url = str_replace (array ("'",'"'), array ("&#39;","&quot;"), $url );
        }
        
        return $uri.$url;
    }
}