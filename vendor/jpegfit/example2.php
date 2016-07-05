<?php
/**
 * JpegFit Example 2
 *
 * IMPORTANT NOTE
 * there is no warranty, implied or otherwise with this software.
 *
 * LICENCE
 * This code has been placed in the Public Domain for all to enjoy.
 *
 * @author    <ultrasine@gmail.com>
 * @package   JpegFit
 */

// Load class file
require_once 'class-jpegfit.php';

// Create jpegfit object
$obj = new JpegFit();

// Set filename of image - you MUST change this!
$obj->setImageFilePath('banner1.png');

// Set target size in bytes
$obj->setTargetSize(1000000);

// Run function
$obj->fit();

// Send image to client with HTTP headers
var_dump(base64_encode(file_get_contents($obj->clientOutput())));
