<?php

declare(strict_types=1);

/** @var \CodeIgniter\Router\RouteCollection $routes */
$routes->group('api/v1', static function ($routes): void {
    $routes->post('tickets/sla/evaluate', 'TicketController::evaluateSla');
});
