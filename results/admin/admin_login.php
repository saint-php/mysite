<?php
/* ================= MINI PROTECTION BLOCK ================= */

ini_set('session.use_strict_mode', 1);

// 1. Basic Auth Check
include "../../login/admin_auth.php";

// 2. Session Fingerprinting (IP & Browser)
$fingerprint = md5($_SERVER['HTTP_USER_AGENT'] . $_SERVER['REMOTE_ADDR']);
if (!isset($_SESSION['fingerprint'])) {
    $_SESSION['fingerprint'] = $fingerprint;
} elseif ($_SESSION['fingerprint'] !== $fingerprint) {
    session_unset();
    session_destroy();
    header("Location: admin_login.php?error=unauthorized_device");
    exit;
}

// 3. Referrer Validation
if (isset($_SERVER['HTTP_REFERER'])) {
    $ref = parse_url($_SERVER['HTTP_REFERER'], PHP_URL_HOST);
    if ($ref !== $_SERVER['SERVER_NAME']) {
        die("❌ Security Violation: Cross-site request blocked.");
    }
}

include "connctx.php";

// Connect to registration database for passport photos
$conn_reg = new mysqli("localhost", "root", "", "registration_form");

/* ================= DATA FETCHING LOGIC ================= */
$results = [];
if (isset($_GET['class'], $_GET['term'], $_GET['year'])) {
    $class = mysqli_real_escape_string($conn, $_GET['class']);
    $term  = mysqli_real_escape_string($conn, $_GET['term']);
    $year  = mysqli_real_escape_string($conn, $_GET['year']);

    $stmt = $conn->prepare("SELECT * FROM admin_user WHERE class = ? AND term = ? AND exam_year = ? ORDER BY fname ASC");
    $stmt->bind_param("sss", $class, $term, $year);
    $stmt->execute();
    $results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

function getRemark($grade) {
    $grade = strtoupper($grade);
    $remarks = ['A'=>'Excellent','B'=>'Very Good','C'=>'Good','D'=>'Fair','E'=>'Poor','F'=>'Fail'];
    return $remarks[$grade] ?? 'N/A';
}

// Function to get passport path - AUTO DETECTS COLUMN NAME
function getPassportPath($conn_reg, $reg_no) {
    // First try 'passport' column
    $passport = null;
    $stmt = $conn_reg->prepare("SELECT passport FROM info_user WHERE reg_no = ? LIMIT 1");
    $stmt->bind_param("s", $reg_no);
    $stmt->execute();
    $stmt->bind_result($passport);
    $stmt->fetch();
    $stmt->close();
    
    if (!empty($passport)) {
        return "../../uploads/passport/" . basename($passport);
    }
    
    // If empty, try 'photo' column
    $photo = null;
    $stmt = $conn_reg->prepare("SELECT photo FROM info_user WHERE reg_no = ? LIMIT 1");
    $stmt->bind_param("s", $reg_no);
    $stmt->execute();
    $stmt->bind_result($photo);
    $stmt->fetch();
    $stmt->close();
    
    if (!empty($photo)) {
        return "../../uploads/passport/" . basename($photo);
    }
    
    return null;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="robots" content="noindex, nofollow">
    <title>Bulk Print - EPGA Security Active</title>
    <style>
        @media print {
            .page-break { display: block; page-break-before: always; }
            .no-print { display: none !important; }
            body { background: #fff; }
        }
        
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; margin: 0; }
        .no-print { 
            background: #174736; color: white; padding: 15px; 
            text-align: center; position: sticky; top: 0; z-index: 100;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        .container { 
            width: 190mm; margin: 30px auto; background: #fff; padding: 15mm; 
            position: relative; min-height: 270mm; border: 1px solid #ddd;
        }
        .watermark {
            position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 80px; color: rgba(0,0,0,0.03); font-weight: bold; pointer-events: none; text-transform: uppercase;
        }
        .student-passport { width: 80px; height: 80px; border: 1px solid #000; object-fit: cover; }
        .no-photo { width: 80px; height: 80px; border: 1px solid #ccc; display: flex; align-items: center; justify-content: center; background: #f0f0f0; color: #666; font-size: 9px; }
    </style>
</head>
<body>

<div class="no-print">
    <div style="margin-bottom:10px; font-size:12px; opacity:0.8;">
        Logged in as: <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?> 
        (IP: <?= $_SERVER['REMOTE_ADDR'] ?>)
    </div>
    <form method="get" style="display: inline-block;">
        <select name="class" required>
            <option value="">-- Select Class --</option>
            <?php foreach (['JSS1','JSS2','JSS3','SS1A','SS1B','SS2A','SS2B','SS2C','SS3A','SS3B','SS3C'] as $c) 
                  echo "<option value='$c' ".((isset($_GET['class']) && $_GET['class']==$c)?'selected':'').">$c</option>"; ?>
        </select>
        <select name="term" required>
            <option value="First Term" <?= (isset($_GET['term']) && $_GET['term']=='First Term')?'selected':'' ?>>First Term</option>
            <option value="Second Term" <?= (isset($_GET['term']) && $_GET['term']=='Second Term')?'selected':'' ?>>Second Term</option>
            <option value="Third Term" <?= (isset($_GET['term']) && $_GET['term']=='Third Term')?'selected':'' ?>>Third Term</option>
        </select>
        <select name="year" required>
            <?php foreach (['2024','2025','2026'] as $y) 
                  echo "<option value='$y' ".((isset($_GET['year']) && $_GET['year']==$y)?'selected':'').">$y</option>"; ?>
        </select>
        <button type="submit" style="padding:5px 15px; cursor:pointer; background:#fff; border:none; border-radius:3px; font-weight:bold; color:#174736;">🔍 Load Slips</button>
    </form>
    
    <?php if ($results): ?>
        <button onclick="window.print()" style="margin-left:20px; background:#fbbf24; color:#174736; border:none; padding:5px 15px; border-radius:3px; font-weight:bold; cursor:pointer;">🖨 Print All Slips</button>
    <?php endif; ?>
</div>

<?php foreach ($results as $index => $row): 
    $passportPath = getPassportPath($conn_reg, $row['reg_no']);
?>
    <div class="container <?= $index > 0 ? 'page-break' : '' ?>">
        <div class="watermark">EPGA OFFICIAL</div>
        
        <table width="100%" style="border:none;">
            <tr>
                <td style="border:none; text-align:left;"><img src="/navs/nav/results/photos/logo.jpg" width="60"></td>
                <td style="border:none; text-align:center;">
                    <h2 style="color:#174736; margin:0;">EAGLE'S PEAK GLOBAL ACADEMY</h2>
                    <p style="font-size:11px; margin:2px;">OFFICIAL STUDENT PROGRESS REPORT</p>
                </td>
                <td style="border:none; text-align:right;">
                    <?php if ($passportPath && file_exists($passportPath)): ?>
                        <img src="<?= htmlspecialchars($passportPath) ?>" class="student-passport" alt="Passport">
                    <?php else: ?>
                        <div class="no-photo">No Photo</div>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
        
        <div style="background:#174736; color:white; padding:5px; margin-top:15px; font-weight:bold;">
            NAME: <?= htmlspecialchars($row['fname']) ?> | REG: <?= htmlspecialchars($row['reg_no']) ?> | 
            CLASS: <?= htmlspecialchars($row['class']) ?> | POSITION: <?= htmlspecialchars($row['student_position'] ?? 'N/A') ?> of <?= htmlspecialchars($row['total_students'] ?? 'N/A') ?>
        </div>
        
        <table width="100%" style="margin-top:10px; border-collapse:collapse;">
            <thead>
                <tr style="background:#eee;">
                    <th width="5%">S/N</th>
                    <th style="text-align:left;">SUBJECT</th>
                    <th width="10%">SCORE</th>
                    <th width="10%">GRADE</th>
                    <th width="20%">REMARK</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $sn = 1;
                for ($i = 1; $i <= 20; $i++): 
                    if (empty($row["subject$i"])) continue; 
                ?>
                    <tr>
                        <td><?= $sn++ ?></td>
                        <td style="text-align:left;"><?= htmlspecialchars($row["subject$i"]) ?></td>
                        <td><?= htmlspecialchars($row["score$i"] ?? 'N/A') ?></td>
                        <td><b><?= htmlspecialchars($row["grade$i"]) ?></b></td>
                        <td><?= getRemark($row["grade$i"]) ?></td>
                    </tr>
                <?php endfor; ?>
                <tr style="background:#f9f9f9; font-weight:bold;">
                    <td colspan="2">AVERAGE SCORE:</td>
                    <td colspan="3"><?= htmlspecialchars($row['average_score'] ?? '0') ?>%</td>
                </tr>
            </tbody>
        </table>

        <div style="margin-top:15px; display:flex; gap:15px;">
            <div style="flex:1; border:1px solid #ccc; padding:10px;">
                <p style="margin:0 0 5px 0; font-weight:bold; color:#174736;">PSYCHOMOTOR SKILLS</p>
                <p style="margin:2px 0; font-size:11px;">Neatness: <?= htmlspecialchars($row['neatness'] ?? 'N/A') ?></p>
                <p style="margin:2px 0; font-size:11px;">Obedience: <?= htmlspecialchars($row['politeness'] ?? 'N/A') ?></p>
                <p style="margin:2px 0; font-size:11px;">Handwriting: <?= htmlspecialchars($row['handwriting'] ?? 'N/A') ?></p>
                <p style="margin:2px 0; font-size:11px;">Communication: <?= htmlspecialchars($row['communication'] ?? 'N/A') ?></p>
            </div>
            <div style="flex:2; border:1px solid #ccc; padding:10px;">
                <p style="margin:0 0 5px 0; font-weight:bold; color:#174736;">REMARKS & COMMENTS</p>
                <p style="margin:2px 0; font-size:11px;"><b>Teacher:</b> <?= htmlspecialchars($row['teacher_comment'] ?? 'N/A') ?></p>
                <p style="margin:2px 0; font-size:11px;"><b>Principal:</b> <?= htmlspecialchars($row['principal_comment'] ?? 'N/A') ?></p>
            </div>
        </div>

        <div style="margin-top:20px; font-size:10px; text-align:right; border-top:1px solid #ddd; padding-top:5px;">
            Auth ID: <?= md5($row['reg_no'] . $row['id']) ?> | Printed: <?= date('Y-m-d H:i:s') ?>
        </div>
    </div>
<?php endforeach; ?>

</body>
</html>