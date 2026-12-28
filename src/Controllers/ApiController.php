<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Database;
use App\OrderService;

final class ApiController
{
    public function validateCart(): void
    {
        Database::ensureSchema();
        $body = json_decode((string) file_get_contents('php://input'), true);
        $rawItems = is_array($body['items'] ?? null) ? $body['items'] : [];

        $result = OrderService::validateCartItems($rawItems);
        json_response([
            'ok' => true,
            'items' => $result['items'],
            'subtotal' => $result['subtotal'],
            'warnings' => $result['warnings'],
            'currency' => currency_symbol(),
        ]);
    }

    public function checkPromo(): void
    {
        Database::ensureSchema();
        $body = json_decode((string) file_get_contents('php://input'), true);
        $code = (string) ($body['code'] ?? '');
        $rawItems = is_array($body['items'] ?? null) ? $body['items'] : [];

        $validated = OrderService::validateCartItems($rawItems);
        $eval = OrderService::evaluatePromoCode($code, $validated['subtotal']);

        json_response([
            'ok' => $eval['ok'],
            'message' => $eval['message'],
            'discount' => $eval['discount'],
            'subtotal' => $validated['subtotal'],
            'total' => max(0.0, round($validated['subtotal'] - $eval['discount'], 2)),
            'currency' => currency_symbol(),
        ]);
    }
}
