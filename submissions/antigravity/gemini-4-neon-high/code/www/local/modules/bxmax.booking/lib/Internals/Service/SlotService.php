<?php

declare(strict_types=1);

namespace Bxmax\Booking\Internals\Service;

use Bitrix\Main\Error;
use Bitrix\Main\Result;
use Bitrix\Main\Type\DateTime;
use Bxmax\Booking\Internals\Contract\Repository\CatalogRepositoryInterface;
use Bxmax\Booking\Internals\Contract\Repository\SlotRepositoryInterface;

final class SlotService
{
    public function __construct(
        private readonly CatalogRepositoryInterface $catalogRepository,
        private readonly SlotRepositoryInterface $slotRepository,
    ) {
    }

    public function getWeekSlots(int $masterId, string $weekStart = ''): Result
    {
        $result = new Result();

        $master = $this->catalogRepository->findActiveMasterById($masterId);
        if ($master === null)
        {
            return $result->addError(new Error('Мастер не найден', 'MASTER_NOT_FOUND'));
        }

        $tz = new \DateTimeZone(date_default_timezone_get() ?: 'Europe/Moscow');
        $monday = $this->resolveWeekStart($weekStart, $tz);
        if ($monday === null)
        {
            return $result->addError(new Error('Некорректный формат даты начала недели (ожидается YYYY-MM-DD)', 'VALIDATION'));
        }

        $sundayEnd = $monday->modify('+7 days');
        $from = DateTime::createFromPhp(\DateTime::createFromImmutable($monday));
        $to = DateTime::createFromPhp(\DateTime::createFromImmutable($sundayEnd));

        $rawSlots = $this->slotRepository->findByMasterAndPeriod($masterId, $from, $to);

        $slots = [];
        foreach ($rawSlots as $slot)
        {
            $isTaken = $slot['isClosed'] || $slot['entryId'] !== null;
            $slots[] = [
                'id' => $slot['id'],
                'startsAt' => $this->toIso8601($slot['startsAt'], $tz),
                'endsAt' => $this->toIso8601($slot['endsAt'], $tz),
                'status' => $isTaken ? 'taken' : 'free',
            ];
        }

        return $result->setData([
            'slots' => $slots,
        ]);
    }

    public function closeSlot(int $slotId): Result
    {
        $result = new Result();
        if (!$this->slotRepository->setClosed($slotId, true))
        {
            $result->addError(new Error('Не удалось закрыть слот', 'SLOT_UPDATE_FAILED'));
        }

        return $result;
    }

    public function openSlot(int $slotId): Result
    {
        $result = new Result();
        if (!$this->slotRepository->setClosed($slotId, false))
        {
            $result->addError(new Error('Не удалось открыть слот', 'SLOT_UPDATE_FAILED'));
        }

        return $result;
    }

    private function resolveWeekStart(string $weekStart, \DateTimeZone $tz): ?\DateTimeImmutable
    {
        $trimmed = trim($weekStart);
        if ($trimmed === '')
        {
            $today = new \DateTimeImmutable('today', $tz);
            $isoDay = (int)$today->format('N');

            return $isoDay === 1 ? $today : $today->modify(sprintf('-%d days', $isoDay - 1));
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $trimmed))
        {
            return null;
        }

        $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $trimmed, $tz);
        if ($parsed === false || $parsed->format('Y-m-d') !== $trimmed)
        {
            return null;
        }

        return $parsed;
    }

    private function toIso8601(DateTime $dateTime, \DateTimeZone $tz): string
    {
        $phpDate = \DateTimeImmutable::createFromFormat(
            'Y-m-d H:i:s',
            $dateTime->format('Y-m-d H:i:s'),
            $tz
        );

        return $phpDate !== false ? $phpDate->format(\DateTimeInterface::ATOM) : $dateTime->format('c');
    }
}
