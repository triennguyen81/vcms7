<?php

class VSUpgradeConverter {
    private $__version = "1.1";

    public function run(VSInstaller $installer) {
        $installer->createTable('file_folders', $this->__version);
    }
}
