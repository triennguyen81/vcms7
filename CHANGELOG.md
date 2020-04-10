## 7.5.4
1.  Move Profile module to core modules.
1.  Fix issues to compatiable to PHP version 7.3. Need to run `composer update` to update new vendor.
1.  Entity init and parsing now can specify ID to insert fixed ID. Some code on module need to use `VSModel::parseEntity()` instead of cloneing from `VSEntity::init()` method.
1.  Add `VSModule::blockVersion` method so that some process just can run on inside function if version requirement met. Some global process when module hasn't been upgraded will cause error and died.

## 7.5.3
1.  Add Schema default theme for easier to include.
1.  Fix security issues like downloading error logs, SQL Injection. Check `.htaccess` file for content of this fixing.
1.  Contact notify admin with multiple email.
1.  Move upload config from `constants.php` to `site.constants.php` for easier to custom.

## 7.5.2
1.  Change VSPaging style for more flexible use especially ajax and JSON call.
1.  Enhance HTML/CSS/Javascript Minifying.
1.  Add Twig custom tags for JS, CSS and critical css display.

## 7.5.1
1.  Change admin layout for better look.
1.  Admin can personally choose admin skin.
1.  Many other libraries and modules added.

## 7.5
1.  Mainly just update the File management, File browser.
1.  File browser and render easier to integrate.
1.  File use its own database to store folder instead of using Category.
1.  Optimize file loading by using VSFileHandler.
1.  Add Cache core module (basic features). Control template cache, HTML cache.
1.  Add Event listener and trigger for easier to intergrate out of the box.
1.  ERP branch for Model & Controller.
1.  Binary tree drag and drop fix.
1.  Change way to use transaction.
1.  Optimize Attribute process and loading.
1.  Add VCMS Javascript libraries.
