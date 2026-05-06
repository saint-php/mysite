<?php
function checkResult($pin, $exam_number) {
    global $conn;

    $card = $conn->query("SELECT * FROM scratch_cards WHERE pin_code='$pin'")->fetch_assoc();

    if (!$card || $card['used_count'] >= $card['max_usage']) {
        return "Invalid or exhausted PIN";
    }

    $conn->query("UPDATE scratch_cards SET used_count = used_count + 1 WHERE id='{$card['id']}'");

    $result = $conn->query("SELECT * FROM results WHERE student_id='$exam_number'");

    return $result->fetch_all(MYSQLI_ASSOC);
}
