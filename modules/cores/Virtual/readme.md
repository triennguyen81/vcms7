Virtual module
==============
This module is for virtual module management and running virtual module from its parent (real module). In VCMS, a **virtual module** will be run same as **real module** (*as its parent*), but can be rendered with custom layout.

---------

Module information
----------------------------
- Category: [Module](http://gitlab.vietsol.net/tuananh/vcms/tree/master/modules) / [Core](http://gitlab.vietsol.net/tuananh/vcms/tree/master/modules/cores).
- Package: [Virtual](http://gitlab.vietsol.net/tuananh/vcms/tree/master/modules/cores/Virtual)
- Author: [BabyWolf (Tony Nguyen)](http://www.babywolfvn.com) <tuananh@vietsol.net>
- Copyright: 2004 - 2016 VCMS Group
- Version: 1.0

Instruction
---------------
#### Creat a virtual module
Creating a virtual module by go to virtual module screen with following URL:
http://yourdomain.com/path/to/vsadmin.php?vs=virtual

 - **Name**: Name of module (required), just for easier reading or type in your native language.
 - **Class**: The virtual class to call this module through VS Path (required).
 - **Description**: Just like a note for easier to remember its functionalities.
 - **Parent class**: Main module that this virtual module using.
 - **Status**: Active or Inactive.

After creating a virtual module, you can access it with the following path:
http://yourdomain.com/path/to/vsadmin.php?vs=class

### Custom layout
If you want to custom the layout, just do the following steps:

 1. Create new folder name same as virtual module class (uppercase first) under directory:
`./themes/[using themes name]`.
 2. Creat new file name same as template file you want to custom from main module. E.g. If you want to custom the `detail.tpl`. Create the file name `detail.tpl` in folder created in step 1.

Enjoy your work! ;)
