<?php
// get_booked_counts.php
// Returns real booked counts grouped by date + hour, e.g.:
//   { "2026-07-01|09": 12, "2026-07-01|10": 50, ... }
// so appointment-date-time.php can show ACTUAL remaining capacity
// instead of guessing from an empty/irrelevant localStorage cache.
// Called once on page load and again whenever the visible month changes.
require __DIR__ . '/db.php';
header('Content-Type: application/json');

try {
    $stmt = $conn->prepare("
        SELECT
            appointment_date,
            HOUR(STR_TO_DATE(appointment_time, '%h:%i %p')) AS hour24,
            COUNT(*) AS total
        FROM appointments
        WHERE status != 'Cancelled'
          AND appointment_date >= CURDATE()
        GROUP BY appointment_date, hour24
    ");
    $stmt->execute();
    $result = $stmt->get_result();

    $counts = [];
    while ($row = $result->fetch_assoc()) {
        $dateStr = $row['appointment_date'];
        $hourKey = str_pad((string)$row['hour24'], 2, '0', STR_PAD_LEFT);
        $counts["{$dateStr}|{$hourKey}"] = (int)$row['total'];
    }

    echo json_encode(['status' => 'success', 'counts' => $counts]);
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Query failed: ' . $e->getMessage()]);
}
?>