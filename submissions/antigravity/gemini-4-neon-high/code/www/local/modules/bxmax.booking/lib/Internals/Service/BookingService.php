<?php

declare(strict_types=1);

namespace Bxmax\Booking\Internals\Service;

use Bitrix\Main\Application;
use Bitrix\Main\Error;
use Bitrix\Main\Result;
use Bitrix\Main\Type\DateTime;
use Bxmax\Booking\Internals\Contract\Repository\CatalogRepositoryInterface;
use Bxmax\Booking\Internals\Contract\Repository\EntryRepositoryInterface;
use Bxmax\Booking\Internals\Contract\Repository\SlotRepositoryInterface;
use Bxmax\Booking\Internals\Exception\SlotAlreadyTakenException;

final class BookingService
{
    public function __construct(
        private readonly CatalogRepositoryInterface $catalogRepository,
        private readonly SlotRepositoryInterface $slotRepository,
        private readonly EntryRepositoryInterface $entryRepository,
        private readonly NotificationService $notificationService,
    ) {
    }

    public function createBooking(
        int $slotId,
        int $serviceId,
        string $name,
        string $phone,
        bool $consent,
        string $siteId = 's1',
    ): Result {
        $result = new Result();

        if (!$consent)
        {
            return $result->addError(new Error(
                'Необходимо согласие на обработку персональных данных',
                'CONSENT_REQUIRED'
            ));
        }

        $cleanName = trim(preg_replace('/\s+/u', ' ', $name) ?? '');
        $cleanPhone = trim($phone);
        $phoneDigits = preg_replace('/\D+/', '', $cleanPhone) ?? '';

        if (mb_strlen($cleanName) < 2 || mb_strlen($cleanName) > 255)
        {
            $result->addError(new Error('Укажите имя (от 2 до 255 символов)', 'VALIDATION'));
        }

        if (strlen($phoneDigits) < 10 || strlen($phoneDigits) > 15 || mb_strlen($cleanPhone) > 64)
        {
            $result->addError(new Error('Укажите корректный номер телефона', 'VALIDATION'));
        }

        $service = $this->catalogRepository->findActiveServiceById($serviceId);
        if ($service === null)
        {
            $result->addError(new Error('Выбранная услуга не найдена', 'VALIDATION'));
        }

        if (!$result->isSuccess())
        {
            return $result;
        }

        if ($slotId <= 0)
        {
            return $result->addError(new Error('Слот не найден', 'SLOT_NOT_FOUND'));
        }

        $consentAt = new DateTime();
        $connection = Application::getConnection();
        $connection->startTransaction();

        try
        {
            $slot = $this->slotRepository->lockByIdForUpdate($slotId);
            if ($slot === null)
            {
                $connection->rollbackTransaction();

                return $result->addError(new Error('Слот не найден', 'SLOT_NOT_FOUND'));
            }

            if ($slot['isClosed'])
            {
                $connection->rollbackTransaction();

                return $result->addError(new Error('Выбранный слот недоступен для записи', 'SLOT_TAKEN'));
            }

            $bookingId = $this->entryRepository->create(
                $slotId,
                $serviceId,
                $cleanName,
                $cleanPhone,
                $consentAt,
            );

            $connection->commitTransaction();
        }
        catch (SlotAlreadyTakenException)
        {
            $connection->rollbackTransaction();

            return $result->addError(new Error('Этот слот уже занят — выберите другое время', 'SLOT_TAKEN'));
        }
        catch (\Throwable $exception)
        {
            $connection->rollbackTransaction();

            throw $exception;
        }

        $master = $this->catalogRepository->findActiveMasterById($slot['masterId']);
        $masterName = $master !== null ? $master['name'] : ('Мастер #' . $slot['masterId']);

        $this->notificationService->notifyNewBooking(
            $bookingId,
            $masterName,
            $service['name'],
            $service['price'],
            $slot['startsAt'],
            $slot['endsAt'],
            $cleanName,
            $cleanPhone,
            $consentAt,
            $siteId,
        );

        return $result->setData([
            'bookingId' => $bookingId,
        ]);
    }

    public function deleteBooking(int $entryId): Result
    {
        $result = new Result();
        if (!$this->entryRepository->delete($entryId))
        {
            $result->addError(new Error('Не удалось удалить заявку', 'BOOKING_DELETE_FAILED'));
        }

        return $result;
    }
}
