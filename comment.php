<?php
/* =====================
   INDEPENDENT USER OPINIONS MODULE
===================== */

session_start();

/* ADMIN CHECK */
$isAdmin = isset($_SESSION['admin']) && $_SESSION['admin'] === true;

/* STORAGE FILE */
$opinionsFile = __DIR__ . "/opinions.json";
if (!file_exists($opinionsFile)) {
    file_put_contents($opinionsFile, "[]");
}

$opinions = json_decode(file_get_contents($opinionsFile), true) ?? [];

/* SAVE USER COMMENT */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['opinion_name'], $_POST['opinion_text'])) {
    $name = trim($_POST['opinion_name']);
    $text = trim($_POST['opinion_text']);

    if ($name !== "" && $text !== "") {
        $opinions[] = [
            "name"  => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
            "text"  => htmlspecialchars($text, ENT_QUOTES, 'UTF-8'),
            "time"  => date("Y-m-d H:i"),
            "reply" => null
        ];
        file_put_contents($opinionsFile, json_encode($opinions, JSON_PRETTY_PRINT));
    }

    header("Location: ".$_SERVER['REQUEST_URI']);
    exit;
}

/* SAVE ADMIN REPLY */
if ($isAdmin && isset($_POST['reply_text'], $_POST['reply_idx'])) {
    $idx   = (int)$_POST['reply_idx'];
    $reply = trim($_POST['reply_text']);

    if ($reply !== "" && isset($opinions[$idx])) {
        $opinions[$idx]['reply'] = [
            "text" => htmlspecialchars($reply, ENT_QUOTES, 'UTF-8'),
            "time" => date("Y-m-d H:i")
        ];
        file_put_contents($opinionsFile, json_encode($opinions, JSON_PRETTY_PRINT));
    }

    header("Location: ".$_SERVER['REQUEST_URI']);
    exit;
}

/* ADMIN DELETE COMMENT */
if ($isAdmin && isset($_GET['del_opinion'])) {
    $idx = (int)$_GET['del_opinion'];

    if (isset($opinions[$idx])) {
        array_splice($opinions, $idx, 1);
        file_put_contents($opinionsFile, json_encode($opinions, JSON_PRETTY_PRINT));
    }

    header("Location: ". strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}
?>
<?php include 'header.php';?>
<hr style="margin:40px 0">

<h2>User Opinions & Comments</h2>

<!-- USER COMMENT FORM -->
<form method="POST" style="margin-bottom:25px">
    <input
        type="text"
        name="opinion_name"
        placeholder="Your name"
        required
        style="width:100%;padding:8px;margin-bottom:8px"
    >

    <textarea
        name="opinion_text"
        placeholder="Write your opinion..."
        required
        style="width:100%;height:80px;margin-bottom:8px"
    ></textarea>

    <button type="submit">Post Comment</button>
</form>

<!-- COMMENTS LIST -->
<div>
<?php if (empty($opinions)): ?>
    <p>No comments yet.</p>
<?php else: ?>
    <?php foreach ($opinions as $i => $op): ?>
        <div class="opinion-box">

            <strong><?= $op['name']; ?></strong>
            <small style="float:right"><?= $op['time']; ?></small>

            <p style="margin-top:6px"><?= $op['text']; ?></p>

            <!-- ADMIN REPLY DISPLAY -->
            <?php if (!empty($op['reply'])): ?>
                <div class="admin-reply">
                    <strong>Admin Reply</strong>
                    <small style="float:right"><?= $op['reply']['time']; ?></small>
                    <p><?= $op['reply']['text']; ?></p>
                </div>
            <?php endif; ?>

            <!-- ADMIN CONTROLS -->
            <?php if ($isAdmin): ?>
                <form method="POST" class="reply-form">
                    <input type="hidden" name="reply_idx" value="<?= $i ?>">
                    <textarea name="reply_text" placeholder="Write admin reply..." required></textarea>
                    <button type="submit">Reply</button>
                </form>

                <a href="?del_opinion=<?= $i ?>"
                   class="del-opinion"
                   onclick="return confirm('Delete this comment?')">
                   Delete
                </a>
            <?php endif; ?>

        </div>
    <?php endforeach; ?>
<?php endif; ?>
</div>

<style>
.opinion-box {
    background:#fff;
    padding:14px;
    border-radius:8px;
    box-shadow:0 2px 6px rgba(0,0,0,.06);
    margin-bottom:16px;
}

.opinion-box small {
    color:#777;
}

.admin-reply {
    background:#f0f6ff;
    border-left:4px solid #3f94e9;
    padding:10px;
    margin-top:10px;
    border-radius:6px;
}

.reply-form textarea {
    width:100%;
    height:60px;
    margin-top:8px;
}

.reply-form button {
    margin-top:6px;
}

.del-opinion {
    color:red;
    text-decoration:none;
    font-weight:bold;
    display:inline-block;
    margin-top:8px;
}
</style>
