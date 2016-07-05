throw new VSException(
                "Module %s cần được cài đặt trước khi install %s",
                'module_dependences_not_installed',
                implode(", ", $uninstalledDeps), $installer->getTitle()
            );

try {
        }
        catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('language');

            throw $e;
        }