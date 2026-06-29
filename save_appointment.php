<?php
// save_appointment.php
// NOTE: confirm.php already saves appointments when the user clicks
// "Confirm Appointment" on the front end. This file is kept only in case
// something else still calls it directly — it now uses the same unified
// connection and the same column names as confirm.php / the schema.
header('Content-Type: application/json');
require __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if (!$data) {
        echo json_encode(['status' => 'error', 'message' => 'No data provided']);
        exit;
    }

    $required = ['trn', 'hash', 'name', 'email', 'mobile', 'purpose', 'date', 'time', 'outlet'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            echo json_encode(['status' => 'error', 'message' => "Missing field: $field"]);
            exit;
        }
    }

    $trn              = $data['trn'];
    $hash_code        = $data['hash'];
    $full_name        = $data['name'];
    $email            = $data['email'];
    $mobile_number    = $data['mobile'];
    $purpose          = $data['purpose'];
    $appointment_date = $data['date'];
    $appointment_time = $data['time'];
    $outlet_name      = $data['outlet'];
    $outlet_address   = $data['address'] ?? null;
    $status           = 'Pending';

    $maxSlotsPerHour = 50; // must match appointment-date-time.php / confirm.php

    try {
        // Same server-side capacity enforcement as confirm.php — kept in
        // sync so this endpoint can't be used to bypass the 50-per-hour cap.
        $stmt = $conn->prepare("
            SELECT COUNT(*) AS total
            FROM appointments
            WHERE appointment_date = ?
              AND HOUR(STR_TO_DATE(appointment_time, '%h:%i %p')) =
                  HOUR(STR_TO_DATE(?, '%h:%i %p'))
              AND status != 'Cancelled'
        ");
        $stmt->bind_param("ss", $appointment_date, $appointment_time);
        $stmt->execute();
        $countRow = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ((int)$countRow['total'] >= $maxSlotsPerHour) {
            echo json_encode(['status' => 'error', 'message' => 'This time slot is fully booked. Please choose another hour.']);
            exit;
        }

        $stmt = $conn->prepare("
            INSERT INTO appointments
                (trn, hash_code, full_name, email, mobile_number, purpose,
                 appointment_date, appointment_time, outlet_name, outlet_address, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "sssssssssss",
            $trn, $hash_code, $full_name, $email, $mobile_number, $purpose,
            $appointment_date, $appointment_time, $outlet_name, $outlet_address, $status
        );

        $stmt->execute();
        echo json_encode(['status' => 'success', 'message' => 'Appointment saved successfully', 'id' => $stmt->insert_id]);
        $stmt->close();

    } catch (mysqli_sql_exception $e) {
        if ($conn->errno === 1062) {
            echo json_encode(['status' => 'error', 'message' => 'Duplicate reference number — please try again.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
?>