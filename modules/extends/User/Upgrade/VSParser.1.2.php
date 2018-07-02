<?php
/**
 * Class VSParser
 * @category Module
 * @package User
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, User 1.3
 */

class VSParser
{
    const PAGE_SIZE = 50;

    /**
     * This function splitting address string to indentify province, district, ward.
     */
    public function parseAreas()
    {
        $modelUser = VSModel::load('User');

        $filters = [
            'paging' => true,
            'limit'  => self::PAGE_SIZE,
        ];

        $users = $modelUser->getAll($filters);

        $areaConvertStrings = [
            'HN' => 'Hà Nội',
            'tỉnh ' => '', 'thành phố ' => '', 'Q. ' => '' , 'P. ' => ''
        ];
        $modelLocation     = VSModel::load('Location');
        $modelLocationArea = VSModel::load($modelLocation, 'Area');
        $rootArea          = $modelLocationArea->getRoot();
        foreach ($users as $user) {
            if (empty($user->getAddress())) {
                continue;
            }

            $address        = $user->getAddress();
            $partialAddress = VSArray::reverse(VSString::explode($address, ', '));

            $count        = 1;
            $suggestAreas = [];
            foreach ($partialAddress as $area) {
                if ($count > 3) {
                    break;
                }

                $area = strtr($area, $areaConvertStrings);
                $suggestArea = VSArray::first($modelLocationArea->suggest($area, $rootArea));
                if (false !== $$address) {
                    $address        = VSString::replace($address, ', ' . $area);
                    $suggestAreas[] = $suggestArea;
                    $count++;
                }
            }

            $dataUpdate = ['address' => $address];
            $areaFields = ['province', 'district', 'ward'];
            foreach ($areaFields as $key => $areaField) {
                if (empty($areaFields[$key]) || empty($suggestAreas[$key])) {
                    continue;
                }

                $dataUpdate[$areaField] = $suggestAreas[$key]->getId();
            }

            $modelUser->edit($user->getId(), $dataUpdate);
            VSAlert::setSuccess('Địa chỉ người dùng <b>' . $user->name() . '</b> đã cập nhật thành công!');
        }

        if (count($users) < self::PAGE_SIZE) {
            return true;
        }
        
        return false;
    }
}
