<?php
/*
 * Class VSFileStorageType
 * Storage type constants.
 * @category Module
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2019 VCMS Team
 * @version 1.0
 * @since VCMS 7.5.3
 */

 class VSFileStorageType {
     /**
      * Locally store in same host with VCMS or upload configuration folder.
      */
     const LOCAL = 0;

     /**
      * File store in Google Cloud Bucket
      */
     const GOOGLE_CLOUD_BUCKET = 10;

     /**
      * File with fixed save whole URL to file in any external storage.
      */
     const EXTERNAL = 20;
 }