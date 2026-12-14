<?php
declare(strict_types=1);

namespace Bxmax\Booking\Api;

use Bitrix\Main\Engine\{ActionFilter, Controller};
use Bitrix\Main\Engine\ActionFilter\Attribute\Rule\{DisablePrefilters, HttpMethod};
use Bxmax\Booking\Service\Booking;

final class Bookings extends Controller
{
    #[DisablePrefilters([ActionFilter\Authentication::class])]
    #[HttpMethod([ActionFilter\HttpMethod::METHOD_POST])]
    public function createAction(): ?array
    {
        $result = (new Booking())->create($this->getRequest()->getPostList()->toArray());
        if (!$result->isSuccess()) {
            $this->addErrors($result->getErrors());
            return null;
        }
        return $result->getData();
    }
}
