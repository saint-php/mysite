<?php
session_start();
include "images/config.php";
include "header.php";

/* =====================
   CONFIGURATION
===================== */
$uploadDir   = "images/uploads/";
$allowed     = ["jpg", "jpeg", "png", "gif", "webp"];
$deletePass  = "132009saint"; // Change this to your preferred password
$message     = "";

/* =====================
   HANDLE DELETE
===================== */
if (isset($_POST['delete_image'], $_POST['delete_pass'])) {
    if ($_POST['delete_pass'] === $deletePass) {
        $file = basename($_POST['delete_image']);
        $path = $uploadDir . $file;
        
        if (file_exists($path) && unlink($path)) {
            $message = "<span class='msg-success'><i class='fas fa-check-circle'></i> Image deleted successfully</span>";
        } else {
            $message = "<span class='msg-error'><i class='fas fa-times-circle'></i> Could not delete image</span>";
        }
    } else {
        $message = "<span class='msg-error'><i class='fas fa-times-circle'></i> Incorrect password</span>";
    }
}

/* =====================
   HANDLE UPLOAD
===================== */
if (isset($_FILES['photo']) && $_FILES['photo']['error'][0] !== UPLOAD_ERR_NO_FILE) {
    $files   = $_FILES['photo'];
    $saved   = 0;
    $invalid = 0;

    for ($i = 0; $i < count($files['name']); $i++) {
        if ($files['error'][$i] !== UPLOAD_ERR_OK) continue;

        $ext = strtolower(pathinfo($files['name'][$i], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            $invalid++;
            continue;
        }

        $tmpPath = $files['tmp_name'][$i];
        $imgInfo = getimagesize($tmpPath);
        if ($imgInfo === false) {
            $invalid++;
            continue;
        }

        $newName = time() . '_' . mt_rand(1000, 9999) . '.' . $ext;
        if (move_uploaded_file($tmpPath, $uploadDir . $newName)) {
            $saved++;
        }
    }

    if ($saved > 0 && $invalid === 0) {
        $message = "<span class='msg-success'><i class='fas fa-check-circle'></i> $saved image(s) uploaded!</span>";
    } elseif ($saved > 0 && $invalid > 0) {
        $message = "<span class='msg-warning'><i class='fas fa-exclamation-circle'></i> $saved uploaded, $invalid skipped</span>";
    } elseif ($invalid > 0) {
        $message = "<span class='msg-error'><i class='fas fa-times-circle'></i> No valid images. Use: JPG, PNG, GIF, WebP</span>";
    }
}

/* =====================
   LOAD IMAGES
===================== */
$images = [];
if (is_dir($uploadDir)) {
    foreach (scandir($uploadDir) as $f) {
        if ($f === "." || $f === "..") continue;
        $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) continue;
        $images[] = [
            'file' => $f,
            'time' => filemtime($uploadDir . $f),
            'url'  => $uploadDir . $f
        ];
    }
}

usort($images, fn($a, $b) => $b['time'] <=> $a['time']);
$totalImages = count($images);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Photo Gallery | Eagle's Peak Global Academy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2686e6;
            --primary-dark: #1a5fb4;
            --secondary: #1f6fc2;
            --accent: #c9a227;
            --accent-light: #e6d27a;
            --navy: #1a2a6c;
            --text: #2d3748;
            --text-light: #718096;
            --bg: #f4f8ff;
            --white: #ffffff;
            --border: #e2e8f0;
            --success: #22c55e;
            --warning: #f59e0b;
            --error: #ef4444;
            --shadow-sm: 0 2px 8px rgba(0,0,0,0.04);
            --shadow-md: 0 4px 20px rgba(0,0,0,0.08);
            --shadow-lg: 0 8px 30px rgba(0,0,0,0.12);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
        }

        /* ─── HERO ─── */
        .gallery-hero {
            background: linear-gradient(135deg, var(--navy) 0%, var(--primary) 90%,  #1f6fc2 10%);
            padding: 100px 20px 60px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .gallery-hero::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="1.5" fill="rgba(255,255,255,0.04)"/></svg>');
            background-size: 40px 40px;
            animation: drift 25s linear infinite;
        }

        @keyframes drift {
            0% { transform: translate(0, 0); }
            100% { transform: translate(40px, 40px); }
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 700px;
            margin: 0 auto;
        }

        .hero-badge {
            display: inline-block;
            border: 1px solid rgba(255,255,255,0.25);
            padding: 6px 20px;
            border-radius: 50px;
            font-size: 0.75em;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 20px;
            color: var(--accent-light);
            font-weight: 500;
            backdrop-filter: blur(10px);
            background: rgba(255,255,255,0.05);
        }

        .gallery-hero h1 {
            font-family: 'Crimson Text', serif;
            font-size: 2.8em;
            color: var(--white);
            margin-bottom: 12px;
            font-weight: 700;
            letter-spacing: -1px;
        }

        .hero-divider {
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, var(--accent), var(--accent-light));
            margin: 0 auto 20px;
            border-radius: 2px;
        }

        .hero-subtitle {
            color: rgba(255,255,255,0.8);
            font-size: 1.05em;
            font-weight: 300;
        }

        .image-count {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 20px;
            background: rgba(255,255,255,0.1);
            padding: 8px 20px;
            border-radius: 50px;
            color: var(--accent-light);
            font-size: 0.9em;
            font-weight: 500;
            backdrop-filter: blur(10px);
        }

        /* ─── UPLOAD SECTION ─── */
        .upload-section {
            max-width: 800px;
            margin: -30px auto 50px;
            padding: 0 20px;
            position: relative;
            z-index: 10;
        }

        .upload-card {
            background: var(--white);
            border-radius: 20px;
            padding: 35px;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border);
            text-align: center;
        }

        .upload-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 8px 25px rgba(38, 134, 230, 0.3);
        }

        .upload-icon i { font-size: 1.8em; color: var(--white); }

        .upload-card h3 {
            font-family: 'Crimson Text', serif;
            font-size: 1.5em;
            color: var(--navy);
            margin-bottom: 8px;
        }

        .upload-card > p {
            color: var(--text-light);
            margin-bottom: 25px;
            font-size: 0.95em;
        }

        .drop-zone {
            border: 2px dashed var(--border);
            border-radius: 16px;
            padding: 40px 30px;
            transition: all 0.3s ease;
            cursor: pointer;
            background: var(--bg);
            position: relative;
        }

        .drop-zone:hover, .drop-zone.dragover {
            border-color: var(--primary);
            background: rgba(38, 134, 230, 0.03);
        }

        .drop-zone i {
            font-size: 2.5em;
            color: var(--primary);
            margin-bottom: 15px;
            display: block;
        }

        .drop-zone-text {
            color: var(--text-light);
            font-size: 1em;
            margin-bottom: 10px;
        }

        .drop-zone-text strong { color: var(--primary); }

        .file-types {
            font-size: 0.8em;
            color: var(--text-light);
        }

        #fileInput { display: none; }

        .file-preview {
            display: none;
            margin-top: 20px;
            text-align: left;
        }

        .file-preview.active { display: block; }

        .preview-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 15px;
        }

        .preview-item {
            width: 80px;
            height: 80px;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
            border: 2px solid var(--border);
        }

        .preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .preview-item .remove {
            position: absolute;
            top: 2px;
            right: 2px;
            width: 20px;
            height: 20px;
            background: var(--error);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7em;
            cursor: pointer;
            border: none;
        }

        .upload-btn {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: var(--white);
            border: none;
            padding: 14px 40px;
            border-radius: 50px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 15px rgba(38, 134, 230, 0.3);
        }

        .upload-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(38, 134, 230, 0.4);
        }

        /* ─── MESSAGES ─── */
        .message {
            margin-top: 15px;
            padding: 12px 20px;
            border-radius: 10px;
            font-size: 0.95em;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .msg-success {
            background: rgba(34, 197, 94, 0.1);
            color: var(--success);
        }

        .msg-warning {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }

        .msg-error {
            background: rgba(239, 68, 68, 0.1);
            color: var(--error);
        }

        /* ─── GALLERY ─── */
        .gallery-section {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px 80px;
        }

        .gallery-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .gallery-header h2 {
            font-family: 'Crimson Text', serif;
            font-size: 2em;
            color: var(--navy);
        }

        .gallery-header p { color: var(--text-light); }

        .view-toggle {
            display: flex;
            gap: 8px;
            background: var(--white);
            padding: 5px;
            border-radius: 10px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border);
        }

        .view-toggle button {
            background: none;
            border: none;
            padding: 8px 14px;
            border-radius: 8px;
            cursor: pointer;
            color: var(--text-light);
            transition: all 0.3s ease;
            font-size: 0.9em;
        }

        .view-toggle button.active {
            background: var(--primary);
            color: var(--white);
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }

        .gallery-masonry {
            column-count: 3;
            column-gap: 25px;
        }

        @media (max-width: 768px) {
            .gallery-masonry { column-count: 2; }
        }

        @media (max-width: 480px) {
            .gallery-masonry { column-count: 1; }
        }

        .gallery-masonry .photo-card {
            break-inside: avoid;
            margin-bottom: 25px;
        }

        .photo-card {
            background: var(--white);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid var(--border);
            opacity: 0;
            transform: translateY(30px);
            position: relative;
        }

        .photo-card.visible {
            animation: fadeInUp 0.6s ease forwards;
        }

        .photo-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
        }

        .photo-wrapper {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
        }

        .photo-wrapper img {
            width: 100%;
            display: block;
            transition: transform 0.5s ease;
        }

        .photo-card:hover .photo-wrapper img {
            transform: scale(1.05);
        }

        .photo-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to top, rgba(26,42,108,0.7) 0%, transparent 60%);
            opacity: 0;
            transition: opacity 0.3s ease;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            padding: 20px;
            gap: 10px;
        }

        .photo-card:hover .photo-overlay {
            opacity: 1;
        }

        .view-btn, .delete-trigger {
            background: rgba(255,255,255,0.95);
            color: var(--navy);
            border: none;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.85em;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s ease;
        }

        .view-btn:hover {
            background: var(--primary);
            color: var(--white);
        }

        .delete-trigger {
            background: rgba(239, 68, 68, 0.9);
            color: var(--white);
        }

        .delete-trigger:hover {
            background: var(--error);
        }

        .photo-info {
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .photo-date {
            font-size: 0.85em;
            color: var(--text-light);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .photo-date i {
            font-size: 0.9em;
            color: var(--accent);
        }

        /* ─── DELETE MODAL ─── */
        .delete-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.6);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            padding: 20px;
            backdrop-filter: blur(5px);
        }

        .delete-modal.active {
            display: flex;
        }

        .delete-modal-content {
            background: var(--white);
            border-radius: 20px;
            padding: 35px;
            max-width: 400px;
            width: 100%;
            text-align: center;
            box-shadow: var(--shadow-lg);
            animation: modalIn 0.3s ease;
        }

        @keyframes modalIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .delete-modal-content i {
            font-size: 3em;
            color: var(--error);
            margin-bottom: 15px;
        }

        .delete-modal-content h3 {
            font-family: 'Crimson Text', serif;
            font-size: 1.5em;
            color: var(--navy);
            margin-bottom: 10px;
        }

        .delete-modal-content p {
            color: var(--text-light);
            margin-bottom: 20px;
            font-size: 0.95em;
        }

        .delete-modal-content input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid var(--border);
            border-radius: 12px;
            font-size: 1em;
            margin-bottom: 20px;
            text-align: center;
            letter-spacing: 2px;
        }

        .delete-modal-content input:focus {
            outline: none;
            border-color: var(--primary);
        }

        .modal-actions {
            display: flex;
            gap: 10px;
        }

        .modal-actions button {
            flex: 1;
            padding: 12px;
            border-radius: 12px;
            border: none;
            font-size: 0.95em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-cancel {
            background: var(--bg);
            color: var(--text);
        }

        .btn-cancel:hover {
            background: var(--border);
        }

        .btn-confirm {
            background: var(--error);
            color: var(--white);
        }

        .btn-confirm:hover {
            background: #dc2626;
        }

        /* ─── LIGHTBOX ─── */
        .lightbox {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.95);
            z-index: 9998;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .lightbox.active {
            display: flex;
        }

        .lightbox img {
            max-width: 90%;
            max-height: 85vh;
            object-fit: contain;
            border-radius: 8px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
        }

        .lightbox-close {
            position: absolute;
            top: 20px;
            right: 30px;
            background: none;
            border: none;
            color: var(--white);
            font-size: 2em;
            cursor: pointer;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: background 0.3s ease;
        }

        .lightbox-close:hover {
            background: rgba(255,255,255,0.1);
        }

        .lightbox-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255,255,255,0.1);
            border: none;
            color: var(--white);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 1.2em;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .lightbox-nav:hover {
            background: rgba(255,255,255,0.2);
        }

        .lightbox-prev { left: 20px; }
        .lightbox-next { right: 20px; }

        .lightbox-counter {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            color: rgba(255,255,255,0.7);
            font-size: 0.9em;
        }

        /* ─── EMPTY STATE ─── */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            color: var(--text-light);
        }

        .empty-state i {
            font-size: 4em;
            color: var(--border);
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-family: 'Crimson Text', serif;
            font-size: 1.8em;
            color: var(--navy);
            margin-bottom: 10px;
        }

        /* ─── ANIMATIONS ─── */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 768px) {
            .gallery-hero {
                padding: 80px 20px 50px;
            }

            .gallery-hero h1 {
                font-size: 2.2em;
            }

            .upload-card {
                padding: 25px;
            }

            .gallery-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                gap: 15px;
            }

            .gallery-header {
                flex-direction: column;
                text-align: center;
            }

            .photo-overlay {
                opacity: 1;
                background: linear-gradient(to top, rgba(26,42,108,0.8) 0%, transparent 40%);
            }
        }

        @media (max-width: 480px) {
            .gallery-hero h1 {
                font-size: 1.8em;
            }

            .gallery-grid {
                grid-template-columns: 1fr;
            }

            .drop-zone {
                padding: 30px 20px;
            }

            .delete-modal-content {
                padding: 25px;
            }
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg);
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(to bottom, var(--primary), var(--secondary));
            border-radius: 5px;
        }
    </style>
</head>
<body>

    <!-- ─── HERO ─── -->
    <section class="gallery-hero">
        <div class="hero-content">
            <span class="hero-badge">Community Gallery</span>
            <h1>Photo Gallery</h1>
            <div class="hero-divider"></div>
            <p class="hero-subtitle">Share and explore moments from Eagle's Peak Global Academy</p>
            <?php if ($totalImages > 0): ?>
            <div class="image-count">
                <i class="fas fa-images"></i>
                <?= $totalImages ?> photo<?= $totalImages !== 1 ? 's' : '' ?> shared
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- ─── UPLOAD SECTION ─── -->
    <section class="upload-section">
        <div class="upload-card">
            <div class="upload-icon">
                <i class="fas fa-cloud-upload-alt"></i>
            </div>
            <h3>Share Your Photos</h3>
            <p>Upload images from school events, activities, and memorable moments</p>
            
            <form method="POST" enctype="multipart/form-data" id="uploadForm">
                <div class="drop-zone" id="dropZone">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <p class="drop-zone-text">
                        <strong>Click to browse</strong> or drag & drop photos here
                    </p>
                    <p class="file-types">Supports: JPG, PNG, GIF, WebP</p>
                    <input type="file" name="photo[]" id="fileInput" multiple accept="image/*">
                </div>
                
                <div class="file-preview" id="filePreview">
                    <div class="preview-list" id="previewList"></div>
                    <button type="submit" class="upload-btn" id="uploadBtn">
                        <i class="fas fa-upload"></i> Upload Photos
                    </button>
                </div>
            </form>
            
            <?php if ($message): ?>
                <div class="message"><?= $message ?></div>
            <?php endif; ?>
        </div>
    </section>

    <!-- ─── GALLERY ─── -->
    <section class="gallery-section">
        <?php if ($totalImages > 0): ?>
            <div class="gallery-header">
                <div>
                    <h2>Gallery</h2>
                    <p><?= $totalImages ?> photo<?= $totalImages !== 1 ? 's' : '' ?></p>
                </div>
                <div class="view-toggle">
                    <button class="active" onclick="setView('grid')" title="Grid View">
                        <i class="fas fa-th-large"></i>
                    </button>
                    <button onclick="setView('masonry')" title="Masonry View">
                        <i class="fas fa-th"></i>
                    </button>
                </div>
            </div>

            <div class="gallery-grid" id="galleryContainer">
                <?php foreach ($images as $index => $img): ?>
                    <div class="photo-card" data-index="<?= $index ?>">
                        <div class="photo-wrapper">
                            <img src="<?= htmlspecialchars($img['url']) ?>" 
                                 alt="<?= htmlspecialchars($img['file']) ?>"
                                 loading="lazy">
                            <div class="photo-overlay">
                                <button class="view-btn" onclick="event.stopPropagation(); openLightbox(<?= $index ?>)">
                                    <i class="fas fa-expand"></i> View
                                </button>
                                <button class="delete-trigger" onclick="event.stopPropagation(); openDeleteModal('<?= htmlspecialchars($img['file']) ?>')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        <div class="photo-info">
                            <span class="photo-date">
                                <i class="fas fa-clock"></i>
                                <?= date('M j, Y', $img['time']) ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-images"></i>
                <h3>No Photos Yet</h3>
                <p>Be the first to share a photo from Eagle's Peak!</p>
            </div>
        <?php endif; ?>
    </section>

    <!-- ─── DELETE MODAL ─── -->
    <div class="delete-modal" id="deleteModal">
        <div class="delete-modal-content">
            <i class="fas fa-trash-alt"></i>
            <h3>Delete Photo</h3>
            <p>Enter the delete password to remove this image</p>
            <form method="POST" id="deleteForm">
                <input type="hidden" name="delete_image" id="deleteImageInput">
                <input type="password" name="delete_pass" placeholder="Enter password" required autocomplete="off">
                <div class="modal-actions">
                    <button type="button" class="btn-cancel" onclick="closeDeleteModal()">Cancel</button>
                    <button type="submit" class="btn-confirm">Delete</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ─── LIGHTBOX ─── -->
    <div class="lightbox" id="lightbox">
        <button class="lightbox-close" onclick="closeLightbox()">
            <i class="fas fa-times"></i>
        </button>
        <button class="lightbox-nav lightbox-prev" onclick="changeImage(-1)">
            <i class="fas fa-chevron-left"></i>
        </button>
        <img src="" alt="" id="lightboxImg">
        <button class="lightbox-nav lightbox-next" onclick="changeImage(1)">
            <i class="fas fa-chevron-right"></i>
        </button>
        <div class="lightbox-counter" id="lightboxCounter"></div>
    </div>

    <script>
        // ─── DRAG & DROP UPLOAD ───
        const dropZone = document.getElementById('dropZone');
        const fileInput = document.getElementById('fileInput');
        const filePreview = document.getElementById('filePreview');
        const previewList = document.getElementById('previewList');

        dropZone.addEventListener('click', () => fileInput.click());

        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('dragover');
        });

        dropZone.addEventListener('dragleave', () => {
            dropZone.classList.remove('dragover');
        });

        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('dragover');
            fileInput.files = e.dataTransfer.files;
            handleFiles(e.dataTransfer.files);
        });

        fileInput.addEventListener('change', (e) => {
            handleFiles(e.target.files);
        });

        function handleFiles(files) {
            previewList.innerHTML = '';
            if (files.length > 0) {
                filePreview.classList.add('active');
                Array.from(files).forEach((file, index) => {
                    if (!file.type.startsWith('image/')) return;
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        const div = document.createElement('div');
                        div.className = 'preview-item';
                        div.innerHTML = `
                            <img src="${e.target.result}" alt="">
                            <button type="button" class="remove" onclick="this.parentElement.remove()">×</button>
                        `;
                        previewList.appendChild(div);
                    };
                    reader.readAsDataURL(file);
                });
            } else {
                filePreview.classList.remove('active');
            }
        }

        // ─── VIEW TOGGLE ───
        function setView(view) {
            const container = document.getElementById('galleryContainer');
            const buttons = document.querySelectorAll('.view-toggle button');
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.closest('button').classList.add('active');
            
            if (view === 'masonry') {
                container.className = 'gallery-masonry';
            } else {
                container.className = 'gallery-grid';
            }
        }

        // ─── DELETE MODAL ───
        function openDeleteModal(filename) {
            document.getElementById('deleteImageInput').value = filename;
            document.getElementById('deleteModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.remove('active');
            document.body.style.overflow = '';
        }

        // Close modal on backdrop click
        document.getElementById('deleteModal').addEventListener('click', (e) => {
            if (e.target === e.currentTarget) closeDeleteModal();
        });

        // ─── LIGHTBOX ───
        const images = <?= json_encode(array_column($images, 'url')) ?>;
        let currentIndex = 0;

        function openLightbox(index) {
            currentIndex = index;
            updateLightbox();
            document.getElementById('lightbox').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            document.getElementById('lightbox').classList.remove('active');
            document.body.style.overflow = '';
        }

        function changeImage(dir) {
            currentIndex += dir;
            if (currentIndex < 0) currentIndex = images.length - 1;
            if (currentIndex >= images.length) currentIndex = 0;
            updateLightbox();
        }

        function updateLightbox() {
            document.getElementById('lightboxImg').src = images[currentIndex];
            document.getElementById('lightboxCounter').textContent = 
                `${currentIndex + 1} / ${images.length}`;
        }

        document.addEventListener('keydown', (e) => {
            if (document.getElementById('deleteModal').classList.contains('active')) {
                if (e.key === 'Escape') closeDeleteModal();
                return;
            }
            if (!document.getElementById('lightbox').classList.contains('active')) return;
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') changeImage(-1);
            if (e.key === 'ArrowRight') changeImage(1);
        });

        // ─── SCROLL ANIMATIONS ───
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

        document.querySelectorAll('.photo-card').forEach(card => {
            observer.observe(card);
        });
    </script>

</body>
</html>