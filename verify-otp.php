<?php

/* ================== PHPMailer MUST BE AT TOP ================== */
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . "/PHPMailer/PHPMailer.php";
require __DIR__ . "/PHPMailer/SMTP.php";
require __DIR__ . "/PHPMailer/Exception.php";

/* ================== SESSION & DB ================== */
session_start();

$conn = new mysqli("localhost", "root", "", "users");
if ($conn->connect_error) {
    die("Database connection failed");
}

$email = $_SESSION['verify_email'] ?? null;
if (!$email) {
    header("Location: register.php");
    exit();
}

$message = "";

/* ================== FUNCTIONS ================== */

function generateOTP(): int {
    return rand(100000, 999999);
}

function formatPhone(string $phone): string {
    $phone = preg_replace('/\D/', '', $phone);
    if (strlen($phone) === 11 && str_starts_with($phone, '0')) {
        return '234' . substr($phone, 1);
    }
    return $phone;
}

function sendSMS(string $phone, string $message, string $channel = "generic"): void {
    $api_key = "PUT_YOUR_TERMII_API_KEY_HERE";
    $sender  = "EPGA";

    $data = [
        "to" => $phone,
        "from" => $sender,
        "sms" => $message,
        "type" => "plain",
        "api_key" => $api_key,
        "channel" => $channel
    ];

    $ch = curl_init("https://api.ng.termii.com/api/sms/send");
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
        CURLOPT_RETURNTRANSFER => true
    ]);
    curl_exec($ch);
    curl_close($ch);
}

/* ================== VERIFY OTP ================== */

if (isset($_POST['verify'])) {

    $otp = trim($_POST['otp']);

    $stmt = $conn->prepare(
        "SELECT otp_expiry, otp_attempts 
         FROM info_user 
         WHERE email = ? AND otp_code = ?"
    );
    $stmt->bind_param("ss", $email, $otp);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows !== 1) {

        $conn->prepare(
            "UPDATE info_user 
             SET otp_attempts = otp_attempts + 1 
             WHERE email = ?"
        )->bind_param("s", $email)->execute();

        $message = "❌ Invalid OTP.";

    } else {

        $row = $res->fetch_assoc();

        if ($row['otp_attempts'] >= 5) {
            $message = "❌ Too many attempts. Please resend OTP.";
        }
        elseif (strtotime($row['otp_expiry']) < time()) {
            $message = "❌ OTP expired. Please resend.";
        }
        else {
            $stmt = $conn->prepare(
                "UPDATE info_user 
                 SET email_verified = 1, otp_code = NULL, otp_expiry = NULL 
                 WHERE email = ?"
            );
            $stmt->bind_param("s", $email);
            $stmt->execute();

            unset($_SESSION['verify_email']);
            header("Location: index.php?verified=1");
            exit();
        }
    }
}

/* ================== RESEND OTP ================== */

if (isset($_POST['resend'])) {

    $otp = generateOTP();
    $expiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));

    $stmt = $conn->prepare(
        "UPDATE info_user 
         SET otp_code = ?, otp_expiry = ?, otp_attempts = 0 
         WHERE email = ?"
    );
    $stmt->bind_param("sss", $otp, $expiry, $email);
    $stmt->execute();

    $user = $conn->prepare(
        "SELECT fname, phone FROM info_user WHERE email = ?"
    );
    $user->bind_param("s", $email);
    $user->execute();
    $data = $user->get_result()->fetch_assoc();

    $phone = formatPhone($data['phone']);

    /* ===== EMAIL OTP ===== */
    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'eaglespeakglobalacademy7@gmail.com';
        $mail->Password = 'APP_PASSWORD_HERE';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('eaglespeakglobalacademy7@gmail.com', 'EPGA');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'Your OTP Code';
        $mail->Body = "<p>Your OTP is <b>$otp</b>. It expires in 10 minutes.</p>";

        $mail->send();
    } catch (Exception $e) {
        error_log("Mail Error: " . $mail->ErrorInfo);
    }

    /* ===== SMS + WHATSAPP ===== */
    sendSMS($phone, "Your EPGA OTP is $otp", "generic");
    sendSMS($phone, "Your EPGA WhatsApp OTP is $otp", "whatsapp");

    $message = "✅ New OTP sent via Email, SMS & WhatsApp.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify OTP</title>
</head>
<body>

<h2>Verify OTP</h2>
<p style="color:red"><?= htmlspecialchars($message) ?></p>

<form method="post">
    <input type="text" name="otp" placeholder="Enter OTP" required>
    <br><br>
    <button type="submit" name="verify">Verify OTP</button>
</form>

<br>

<form method="post">
    <button type="submit" name="resend">Resend OTP</button>
</form>

</body>
</html>
