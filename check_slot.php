<?php
// check_slot.php
// Returns how many appointments already exist for a given date + hour,
// so the front-end calendar can show REAL remaining capacity (reads the
// same appointments table the guard dashboard reads from — not a
// client-side localStorage guess).
require __DIR__ . '/db.php';
header('Content-Type: application/json');

$date = $_POST['date'] ?? '';
$hour = isset($_POST['hour']) ? (int)$_POST['hour'] : null;

if ($date === '' || $hour === null) {
    echo json_encode(['status' => 'error', 'message' => 'Missing date or hour']);
    exit;
}

try {
    $stmt = $conn->prepare("
        SELECT COUNT(*) AS total
        FROM appointments
        WHERE appointment_date = ?
          AND HOUR(STR_TO_DATE(appointment_time, '%h:%i %p')) = ?
          AND status != 'Cancelled'
    ");

    $stmt->bind_param("si", $date, $hour);
    $stmt->execute();

    $result = $stmt->get_result()->fetch_assoc();

    echo json_encode(['status' => 'success', 'total' => (int)$result['total']]);
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Query failed: ' . $e->getMessage()]);
}
?>