<?php
/**
 * @Project VCMS
 * @CreatedDate 2015-11
 */
//Define CMS
define('VS_VCMS', true);
//Load main file
require 'main.php';
//Public
VSControllerPublic::getInstance()->home();
