<?php
/**
 * Class VSRatePublicController
 * @category Module
 * @package Rate
 * @author Asmking (Dinh Nguyen) <nguyen.dn@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSRatePublicController extends VSControllerPublic
{
    private static $__instance = null;
    public $model;

    /**
     * GetInstance
     * @return $__instance
     */

    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();

        $this->model = VSModel::load($this);
    }

    /**
     * Check login.
     */
    public function checkLogin()
    {
        $modelUser = VSModel::load('User');
        if (!($user = $modelUser->getLoggedIn())) {
            throw new VSException($this->lang->t('global_require_login', 'Bạn cần phải đăng nhập để thực hiện chức năng yêu cầu'));
        }

        return $user;
    }

    public function postLike()
    {
        VSJson::process(function () {
            $user     = $this->checkLogin();
            $object   = $this->request->post('object');
            $objectId = $this->request->post('object_id');

            // If user has liked, then unlike
            if (($rateId = $this->model->checkUserLiked($user->getId(), $object, $objectId)) !== false) {
                $this->model->start();
                $this->model->delete($rateId);
                $this->model->end();
            } else {
                $data = [
                    'user_id'     => $user->getId(),
                    'type'        => VSRateType::LIKE,
                    'object_type' => $object,
                    'object_id'   => $objectId,
                ];

                $this->model->start();
                $this->model->add($data);
                $this->model->end();
            }

            return ['like' => $this->model->countLikeByObject($object, $objectId)];
        });
    }

    public function postWishList()
    {
        VSJson::process(function () {
            $user     = $this->checkLogin();
            $object   = $this->request->post('object');
            $objectId = $this->request->post('object_id');

            // If object has belong in wishlish, then remove it
            if (($rateId = $this->model->inWishLish($user->getId(), $object, $objectId)) !== false) {
                $this->model->start();
                $this->model->delete($rateId);
                $this->model->end();

                return ['wishlish' => false];
            } else {
                $data = array(
                    'user_id'     => $user->getId(),
                    'type'        => VSRateType::WISHLIST,
                    'object_type' => $object,
                    'object_id'   => $objectId,
                );

                $this->model->start();
                $this->model->add($data);
                $this->model->end();

                return ['wishlish' => true];
            }
        });
    }

    public function postPoint()
    {
        VSJson::process(function () {
            $user     = $this->checkLogin();
            $object   = $this->request->post('object');
            $objectId = $this->request->post('object_id');
            $point    = $this->request->post('point');
            $rate     = $this->model->getPoint($user, $object, $objectId);
            // If user has rated point, then update new point
            if (($rate = $this->model->getPoint($user, $object, $objectId)) !== false) {
                if (VSSetting::s($object . '_allow_update_rate_point', 1)) {
                    $this->model->start();
                    $this->model->updatePoint($rate->getId(), $point);
                    $this->model->end();
                } else {
                    return array(
                        'status'  => false,
                        'message' => $this->lang->t('rate_error_point_duplicate', 'Bạn đã đánh giá đối tượng này rồi'),
                    );
                }
            } else {
                $data = array(
                    'user_id'     => $user->getId(),
                    'type'        => VSRateType::POINT,
                    'object_type' => $object,
                    'object_id'   => $objectId,
                );

                $this->model->start();
                $rateId = $this->model->add($data);
                $this->model->addPoint($rateId, $point);
                $this->model->end();
            }

            $average = $this->model->getPointAverage($object, $objectId);
            $total   = $this->model->countRatedPoint($object, $objectId);

            return array(
                'message' => sprintf($this->lang->t('rate_point', '%s điểm/%d người đánh giá'), $average, $total),
                'average' => $average,
                'total'   => $total,
            );
        });
    }

    /*public function point()
{
VSJson::process(function () {
$user     = $this->checkLogin();
$object   = $this->request->get('object');
$objectId = $this->request->get('object_id');
$point    = $this->request->get('point');
$rate     = $this->model->getPoint($user, $object, $objectId);
// If user has rated point, then update new point
if (($rate = $this->model->getPoint($user, $object, $objectId)) !== false) {
$this->model->start();
$this->model->updatePoint($rate->getId(), $point);
$this->model->end();
} else {
$data = array(
'user_id'     => $user->getId(),
'type'        => VSRateType::POINT,
'object_type' => $object,
'object_id'   => $objectId,
);

$this->model->start();
$rateId = $this->model->add($data);
$this->model->addPoint($rateId, $point);
$this->model->end();
}

return array(
'message' => $this->lang->t('rate_point',
vsprintf('%s điểm/%d người đánh giá', array(
$this->model->getPointAverage($object, $objectId),
$this->model->countRatedPoint($object, $objectId),
))
),
);
});
}*/
}
