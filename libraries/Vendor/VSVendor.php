<?php
/**
 * Class VSVendor
 * A class contain method that manage vendor project in VCMS.
 * @category Library
 * @package Vendor
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
use Composer\Installer\PackageEvent;

if (!defined('DS')) {
    // Define DIRECTORY_SEPARATOR constant
    define('DS', DIRECTORY_SEPARATOR);
}

class VSVendor
{
    public function __construct()
    {
    }

    public static function gitIgnore(PackageEvent $event)
    {
        // Get vendor directory
        $vendorDir          = $event->getComposer()->getConfig()->get('vendor-dir');
        $gitIgnoreFilePath = $vendorDir . DS . '.gitignore';

        $ignoredPackages = ['composer'];
        if(file_exists($gitIgnoreFilePath)) {
            $gitIgnoreContent   = file_get_contents($vendorDir . DS . '.gitignore');
            $ignoredPackages    = explode(PHP_EOL, $gitIgnoreContent);
            $lastIgnoredPackage = end($ignoredPackages);
            if (empty($lastIgnoredPackage)) {
                array_pop($ignoredPackages);
            }
        }


        $installedPackage = $event->getOperation()->getPackage();
        $packageNames     = explode('/', $installedPackage);

        $ignoredPackages[] = current($packageNames);
        $ignoredPackages   = array_unique($ignoredPackages);
        file_put_contents($gitIgnoreFilePath, implode(PHP_EOL, $ignoredPackages));

        echo "\n";
    }
}
