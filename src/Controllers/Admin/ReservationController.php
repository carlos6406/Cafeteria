<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Auth;
use App\Database;

final class ReservationController
{
    public function index(): void
    {
        Auth::require();
        Database::ensureSchema();

        $status = trim((string) ($_GET['status'] ?? ''));
        $date = trim((string) ($_GET['date'] ?? ''));

        $where = ['1=1'];
        $params = [];

        if ($status !== '' && array_key_exists($status, reservation_statuses())) {
            $where[] = 'status = :status';
            $params['status'] = $status;
        }
        if ($date !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $where[] = 'reservation_date = :date';
            $params['date'] = $date;
        }

        $whereSql = implode(' AND ', $where);
        $reservations = Database::all(
            "SELECT * FROM reservations WHERE $whereSql ORDER BY reservation_date DESC, reservation_time ASC, id DESC",
            $params
        );

        view('admin/reservations/index', [
            'pageTitle' => 'Reservas de mesa',
            'reservations' => $reservations,
            'status' => $status,
            'date' => $date,
        ], 'admin');
    }

    public function store(): void
    {
        Auth::require();
        csrf_verify();
        Database::ensureSchema();

        $name = trim((string) ($_POST['customer_name'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $date = trim((string) ($_POST['reservation_date'] ?? ''));
        $time = trim((string) ($_POST['reservation_time'] ?? ''));
        $guests = max(1, min(30, (int) ($_POST['guests'] ?? 2)));
        $notes = trim((string) ($_POST['notes'] ?? ''));
        $status = array_key_exists($_POST['status'] ?? '', reservation_statuses()) ? (string) $_POST['status'] : 'confirmed';

        if ($name === '' || $phone === '' || $date === '' || $time === '') {
            flash('error', 'Completa nombre, teléfono, fecha y hora para registrar la reserva.');
            redirect('/admin/reservations');
        }

        Database::execute(
            'INSERT INTO reservations (customer_name, phone, email, reservation_date, reservation_time, guests, notes, status)
             VALUES (:name, :phone, :email, :date, :time, :guests, :notes, :status)',
            [
                'name' => $name,
                'phone' => $phone,
                'email' => trim((string) ($_POST['email'] ?? '')),
                'date' => $date,
                'time' => $time,
                'guests' => $guests,
                'notes' => $notes,
                'status' => $status,
            ]
        );

        flash('success', 'Reserva registrada correctamente.');
        redirect('/admin/reservations');
    }

    public function updateStatus(string $id): void
    {
        Auth::require();
        csrf_verify();
        $status = trim((string) ($_POST['status'] ?? ''));
        if (!array_key_exists($status, reservation_statuses())) {
            flash('error', 'Estado de reserva inválido.');
            redirect('/admin/reservations');
        }

        Database::execute(
            'UPDATE reservations SET status = :status, updated_at = datetime("now", "localtime") WHERE id = :id',
            ['status' => $status, 'id' => (int) $id]
        );
        flash('success', 'Reserva actualizada a: ' . reservation_status_label($status) . '.');
        redirect('/admin/reservations');
    }

    public function destroy(string $id): void
    {
        Auth::require();
        csrf_verify();
        Database::execute('DELETE FROM reservations WHERE id = :id', ['id' => (int) $id]);
        flash('success', 'Reserva eliminada.');
        redirect('/admin/reservations');
    }
}
