<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Domain\SlaPolicy;
use CodeIgniter\RESTful\ResourceController;
use DateTimeImmutable;
use InvalidArgumentException;

final class TicketController extends ResourceController
{
    private SlaPolicy $slaPolicy;

    public function __construct()
    {
        $this->slaPolicy = new SlaPolicy();
    }

    public function evaluateSla()
    {
        $payload = $this->request->getJSON(true);
        $priority = (string) ($payload['priority'] ?? '');
        $openedRaw = (string) ($payload['opened_at'] ?? 'now');

        try {
            $result = $this->slaPolicy->evaluate(
                priority: $priority,
                openedAt: new DateTimeImmutable($openedRaw),
                now: new DateTimeImmutable('now'),
            );
            return $this->respond($result, 200);
        } catch (InvalidArgumentException $e) {
            return $this->failValidationErrors($e->getMessage());
        }
    }
}
