<?php

class VSProduct {
    public static function generateSKU($title = '') {
        $words = VSString::explode($title, ' ');
        $sku = '';
        foreach($words as $word) {
            $word = trim($word);

            if(is_numeric($word)) { $sku .= $word; continue; }

            $sku .= $word[0];
        }

        $sku .= '-'.strtoupper(VSString::randomText(6));

        return $sku;
    }
}