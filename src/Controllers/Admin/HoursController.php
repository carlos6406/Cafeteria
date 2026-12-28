<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Auth;
use App\Database;

final class HoursController
{
    public function index(): void
    {
        Auth::require();
        Database::ensureSchema();
        $hours = business_hours_all();

        view('admin/hours/index', [
            'pageTitle' => 'Gestión de horarios',
            'hours' => $hours,
        ], 'admin');
    }

    public function update(): void
    {
        Auth::require();
        csrf_verify();
        Database::ensureSchema();

        $days = $_POST['days'] ?? [];
        if (is_array($days)) {
            foreach ($days as $dow => $row) {
                if (!is_array($row)) {
                    continue;
                }
                $dayNum = (int) $dow;
                if ($dayNum < 1 || $dayNum > 7) {
                    continue;
                }
                $open = trim((string) ($row['open_time'] ?? '08:00'));
                $close = trim((string) ($row['close_time'] ?? '20:00'));
                $closed = isset($row['is_closed']) ? 1 : 0;

                Database::execute(
                    'UPDATE business_hours SET open_time = :open, close_time = :close, is_closed = :closed WHERE day_of_week = :dow',
                    ['open' => $open, 'close' => $close, 'closed' => $closed, 'dow' => $dayNum]
                );
            }
        }

        flash('success', 'Horarios de atención actualizados correctamente.');
        redirect('/admin/hours');
    }
}
