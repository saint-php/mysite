
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="icon" type="image/x-icon" href="favicon.ico">


<?php
include "connctx.php"; 

// Function to generate a random uppercase hex PIN of given length
function generatePin($length = 12) {
    return strtoupper(bin2hex(random_bytes($length / 2)));
}

// Handle form submission
$pinsGenerated = [];
if (isset($_POST['replace_used'])) {

    // 1️⃣ Replace used pins
    $usedPins = [];
    $result = $conn->query("SELECT id FROM scratch_cards WHERE used = 1");
    while ($row = $result->fetch_assoc()) {
        $usedPins[] = $row['id'];
    }

    foreach ($usedPins as $pinId) {
        do {
            $pin = generatePin(12);
            $stmt = $conn->prepare("SELECT id FROM scratch_cards WHERE pin = ?");
            $stmt->bind_param("s", $pin);
            $stmt->execute();
            $stmt->store_result();
            $exists = $stmt->num_rows > 0;
            $stmt->close();
        } while ($exists);

        $stmt = $conn->prepare("UPDATE scratch_cards SET pin = ?, used = 0 WHERE id = ?");
        $stmt->bind_param("si", $pin, $pinId);
        if ($stmt->execute()) {
            $pinsGenerated[] = $pin;
        }
        $stmt->close();
    }
}

// Optional: generate new pins if requested
if (isset($_POST['generate_new'])) {
    $numberOfPins = intval($_POST['num_pins']);
    for ($i = 0; $i < $numberOfPins; $i++) {
        do {
            $pin = generatePin(12);
            $stmt = $conn->prepare("SELECT id FROM scratch_cards WHERE pin = ?");
            $stmt->bind_param("s", $pin);
            $stmt->execute();
            $stmt->store_result();
            $exists = $stmt->num_rows > 0;
            $stmt->close();
        } while ($exists);

        $stmt = $conn->prepare("INSERT INTO scratch_cards (pin, used) VALUES (?, 0)");
        $stmt->bind_param("s", $pin);
        if ($stmt->execute()) {
            $pinsGenerated[] = $pin;
        }
        $stmt->close();
    }
}

// Fetch all pins for display
$allPins = [];
$result = $conn->query("SELECT pin, used FROM scratch_cards ORDER BY id ASC");
while ($row = $result->fetch_assoc()) {
    $allPins[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Scratch Card PINs</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .pin-list { max-width: 400px; margin-top: 20px; }
        .pin-item { border: 1px solid #ddd; margin-bottom: 5px; padding: 8px; font-weight: bold; text-align: center; letter-spacing: 2px; }
        .used { background: #f8d7da; color: #721c24; }
        .unused { background: #d4edda; color: #155724; }
        form { margin-bottom: 20px; }
        input[type="number"] { width: 80px; display: inline-block; margin-right: 10px; }
        button { padding: 8px 15px; margin-right: 10px; cursor: pointer; }
    </style>
</head>
<body>

<h2>Scratch Card PINs</h2>

<form method="post">
    <button type="submit" name="replace_used">Replace Used PINs</button>
    <input type="number" name="num_pins" value="10" min="1" max="1000">
    <button type="submit" name="generate_new">Generate New PINs</button>
</form>

<p>Newly generated/replaced pins: <strong><?= count($pinsGenerated) ?></strong></p>
<p>Total pins in database: <strong><?= count($allPins) ?></strong></p>

<div class="pin-list">
<?php foreach ($allPins as $p): ?>
    <div class="pin-item <?= $p['used'] ? 'used' : 'unused' ?>">
        <?= htmlspecialchars($p['pin']) ?> <?= $p['used'] ? '(Used)' : '' ?>
    </div>
<?php endforeach; ?>
</div>

</body>
</html>
