* USAGE:
In Controller, just call as following like view and model:
    $key = 'global_site_name';
    $defaultValue = 'VCMS';
    $this->lang->t($key,$defaultValue)
- Key must have prefix like global_ or modulename_.
- Default value must be set.
In View, can call:
    LANG.t($key,$defaultValue)

- Mã ngôn ngữ hiện tại:
    - Admin: VSLanguageBackend::getLanguage()->getContentLanguage()->getCode();
    - Public: VSLanguagePublic::getInstance()->getLanguage()->getCode()
- Replace chuỗi cũ:
    {{ LANG.t(' => {% lang
    ',' ', ' '," ', " => = '
    ') }} ") }} => ' %}
