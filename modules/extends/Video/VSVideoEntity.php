<?php
/**
 * Class VSVideoEntity
 * @category Module
 * @package Video
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.1
 * @since VCMS 7.0, Video 1.0
 */

class VSVideoEntity extends VSEntity
{
    public function getYoutubeId() {
        $url = $this->getUrl();
        if(VSString::has($url, 'v=')) {
            return VSString::removeLast(VSString::getLast($url, 'v='),'&');
        }

        return VSString::getLast($url);
    }
}
