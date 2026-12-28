<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Database;

final class ReservationController
{
    public function index(): void
    {
        Database::ensureSchema();
        $hours = business_hours_all();
        $success = flash('reservation_success');
        $error = flash('reservation_error');

        view('reservations/index', [
            'pageTitle' => 'Reservas de mesa — ' . setting('brand_name'),
            'hours' => $hours,
            'success' => $success,
            'error' => $error,
        ]);
    }

    public function store(): void
    {
        csrf_verify();
        Database::ensureSchema();

        $name = trim((string) ($_POST['customer_name'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $date = trim((string) ($_POST['reservation_date'] ?? ''));
        $time = trim((string) ($_POST['reservation_time'] ?? ''));
        $guests = (int) ($_POST['guests'] ?? 2);
        $notes = trim((string) ($_POST['notes'] ?? ''));

        $_SESSION['_old'] = [
            'customer_name' => $name,
            'phone' => $phone,
            'email' => $email,
            'reservation_date' => $date,
            'reservation_time' => $time,
            'guests' => (string) $guests,
            'notes' => $notes,
        ];

        $returnTo = (string) ($_POST['return_to'] ?? '/reservas');
        if (!in_array($returnTo, ['/reservas', '/#reservas'], true)) {
            $returnTo = '/reservas';
        }

        if ($name === '' || mb_strlen($name) < 2) {
            flash('reservation_error', 'Por favor ingresa tu nombre completo.');
            redirect($returnTo);
        }
        if (strlen(normalize_phone($phone)) < 6) {
            flash('reservation_error', 'Por favor ingresa un teléfono válido.');
            redirect($returnTo);
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('reservation_error', 'El correo electrónico no tiene un formato válido.');
            redirect($returnTo);
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || $date < date('Y-m-d')) {
            flash('reservation_error', 'Selecciona una fecha válida (hoy o posterior).');
            redirect($returnTo);
        }
        if (!preg_match('/^\d{2}:\d{2}$/', $time)) {
            flash('reservation_error', 'Selecciona una hora válida para tu reserva.');
            redirect($returnTo);
        }
        if ($guests < 1 || $guests > 30) {
            flash('reservation_error', 'El número de personas debe estar entre 1 y 30.');
            redirect($returnTo);
        }

        Database::execute(
            'INSERT INTO reservations (customer_name, phone, email, reservation_date, reservation_time, guests, notes, status)
             VALUES (:name, :phone, :email, :date, :time, :guests, :notes, "pending")',
            [
                'name' => $name,
                'phone' => $phone,
                'email' => $email,
                'date' => $date,
                'time' => $time,
                'guests' => $guests,
                'notes' => $notes,
            ]
        );

        clear_old();
        flash('reservation_success', '¡Gracias ' . $name . '! Recibimos tu solicitud de reserva para el ' . format_date_es($date, false) . ' a las ' . $time . ' (' . $guests . ' persona' . ($guests > 1 ? 's' : '') . '). Te confirmaremos pronto.');
        redirect('/reservas');
    }
}
