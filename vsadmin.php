<?php
/**
 * @Project VCMS
 * @CreatedDate 2015-11
 */

//Define Admin
define('VS_ADMIN', true);
//Load file main
require 'main.php';
//Backend
$vsBackend = new VSControllerBackend();
$vsBackend->start();
