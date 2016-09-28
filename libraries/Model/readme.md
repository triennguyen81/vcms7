VCMS Model
=====

This is model library of MVC. In VCMS convention, Model interact with database and must return the instance of VSEntity, raw data does not allowed.

---------

Usage
--------
To load a model, you can use the following methods:

#### Load model by an object:
```php
VSModel::getInstance()->load($object);
```
`$object` in this case is the instance of an object. This will auto load a model instance by identified object. For example, if you want to load Article Model, the instance parameter can be any instance of Article module object.

#### Load by module model name
```php
VSModel::getInstance()->load('ModelName');
```
`ModelName` here is main model of a module or main model of a library.

#### Load a sub-model
```php
VSModel::getInstance()->load($object,'SubModelName');
```
`$object` is the instance of main model to get its sub-model. `SubModelName` is the name of sub-model.

*** Note:** ***From version 1.2***, you can put a sub-model in a sub-folder of main model. In this case, the method to call sub-model will be:
```php
VSModel::getInstance()->load($object,'Sub/');
```
The above command will load model in sub-folder & file name at `Sub/VSModulenameSubModel.php`. For example, assume the object is an Article instance and we call a model by following command:
```php
VSModel::getInstance()->load($object,'File/');
```
This will call the model name VSArticleFileModel in file at `/Article/File/VSArticleFileModel.php`.

Classes
----------------------------
#### Main class: VSModel
- **File**: `VSModel.php`
- **Description**:  This is main class of Model and contain methods that using in both **front-end** and **back-end**.

#### Back-end class: VSModelBackend
- **File**: `VSModelBackend.php`
- **Description**: This class inherited from `VSModel` and contain methods using only for *interacting with back-end database configurations*.

#### Front-end class: VSModelPublic
- **File**: `VSModelPublic.php`
- **Description**: This class inherited from `VSModel` and contain methods using only for *interacting with front-end database configurations*.

Change logs
-----------------
#### Version 1.2
- Load model in sub folder of modules. Help developers easier to organise files/folder structure.

#### Version 1.1

- Modify custom model on load function.
- Add features for virtual module.
