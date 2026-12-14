<?php
declare(strict_types=1);

namespace Bxmax\Booking\Api;

use Bitrix\Main\Engine\{ActionFilter, Controller};
use Bitrix\Main\Engine\ActionFilter\Attribute\Rule\DisablePrefilters;
use Bxmax\Booking\Service\Booking;

final class Slots extends Controller
{
    #[DisablePrefilters([ActionFilter\Authentication::class, ActionFilter\Csrf::class])]
    public function listAction(): ?array
    {
        $request = $this->getRequest();
        $result = (new Booking())->week($request->get('masterId'), $request->get('weekStart'));
        if (!$result->isSuccess()) {
            $this->addErrors($result->getErrors());
            return null;
        }
        return $result->getData();
    }
}
