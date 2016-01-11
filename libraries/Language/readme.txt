* USAGE:
In Controller, just call as following like view and model:
    $key = 'global_site_name';
    $defaultValue = 'VCMS';
    $this->lang->get($key,$defaultValue)
- Key must have prefix like global_ or modulename_.
- Default value must be set.
In View, can call:
    LANG.get($key,$defaultValue)