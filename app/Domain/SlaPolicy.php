<?php

declare(strict_types=1);

namespace App\Domain;

use DateInterval;
use DateTimeImmutable;
use InvalidArgumentException;

final class SlaPolicy
{
    private const SLA_MINUTES = [
        'LOW' => ['response' => 240, 'resolution' => 2880],
        'MEDIUM' => ['response' => 120, 'resolution' => 1440],
        'HIGH' => ['response' => 30, 'resolution' => 240],
        'CRITICAL' => ['response' => 15, 'resolution' => 120],
    ];

    /**
     * @return array{priority: string, response_due_at: string, resolution_due_at: string, breached: bool, escalation_level: string}
     */
    public function evaluate(string $priority, DateTimeImmutable $openedAt, DateTimeImmutable $now): array
    {
        $normalized = strtoupper(trim($priority));
        if (!isset(self::SLA_MINUTES[$normalized])) {
            throw new InvalidArgumentException("Unsupported priority '{$priority}'.");
        }

        $rules = self::SLA_MINUTES[$normalized];
        $responseDue = $openedAt->add(new DateInterval('PT' . $rules['response'] . 'M'));
        $resolutionDue = $openedAt->add(new DateInterval('PT' . $rules['resolution'] . 'M'));
        $breached = $now > $resolutionDue || $now > $responseDue;

        $escalation = 'NONE';
        if ($now > $resolutionDue) {
            $escalation = 'L3_DIRECTOR';
        } elseif ($now > $responseDue) {
            $escalation = 'L2_MANAGER';
        } elseif ($now->getTimestamp() >= $openedAt->getTimestamp() + (int) ($rules['response'] * 45)) {
            $escalation = 'L1_WARNING';
        }

        return [
            'priority' => $normalized,
            'response_due_at' => $responseDue->format('c'),
            'resolution_due_at' => $resolutionDue->format('c'),
            'breached' => $breached,
            'escalation_level' => $escalation,
        ];
    }
}
