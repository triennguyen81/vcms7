<?php
/**
 * Class VSSpysParser
 * @category Module
 * @package Spys
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5
 */

class VSSpysParser implements VSProxyParserInterface {
    public function parse($html = '') {
        $dom = VSHTML::domLoad($html);
        $table = $dom->find('table')[1];
        //ddd($table->innerHtml());
        $dom = VSHTML::domLoad($table->innerHtml());
        $table = $dom->find('table');
        // print "<pre>";
        // var_dump($table->find('tr')); exit;
        $count = 0;
        foreach($table->find('tr') as $row) {
            $count++;
            if($count <= 3) continue;
            $ip = strip_tags($row->getChildren()[0]->find('font')[1]->innerHtml());ddd($ip);
            // $port$row->getChildren()[0]->find('font')[1]->innerHtml()ddd($address);
            foreach($row->getChildren() as $cell) ddd($cell->__toString());
            VSArray::shift($cells);
            foreach($cells as $cell) ddd($cell);
        }exit;
    }
}
