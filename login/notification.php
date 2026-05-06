<?php
session_start();
if (!isset($_SESSION['user_id']) && !isset($_SESSION['reg_number'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Notifications | Eagle's Peak Global Academy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2686e6;
            --navy: #1a2a6c;
            --bg: #f4f8ff;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); }
        
        .container { max-width: 800px; margin: 40px auto; padding: 0 20px; }
        
        .page-header {
            background: linear-gradient(135deg, var(--navy), var(--primary));
            color: white;
            padding: 35px;
            border-radius: 20px;
            margin-bottom: 30px;
        }
        .page-header h1 { font-size: 1.8em; margin-bottom: 5px; }
        
        .notif-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            display: flex;
            gap: 18px;
            transition: all 0.3s;
        }
        .notif-card:hover { transform: translateX(5px); box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .notif-card.unread {
            border-left: 4px solid var(--primary);
            background: #f0f7ff;
        }
        
        .notif-icon-lg {
            width: 50px; height: 50px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3em;
            flex-shrink: 0;
        }
        
        .notif-details h3 { color: var(--navy); margin-bottom: 6px; }
        .notif-details p { color: #4a5568; line-height: 1.6; margin-bottom: 10px; }
        .notif-meta { color: #a0aec0; font-size: 0.85em; display: flex; gap: 15px; }
        
        .mark-read-btn {
            margin-left: auto;
            background: none;
            border: 2px solid #e2e8f0;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            color: #718096;
            transition: all 0.3s;
        }
        .mark-read-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }
        
        .empty-state { text-align: center; padding: 80px 20px; color: #a0aec0; }
        .empty-state i { font-size: 4em; margin-bottom: 20px; display: block; }
    </style>
</head>
<body>

<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-bell"></i> All Notifications</h1>
        <p>Stay updated with important announcements</p>
    </div>
    
    <div id="allNotifications">
        <div class="empty-state">
            <i class="fas fa-spinner fa-spin"></i>
            <p>Loading notifications...</p>
        </div>
    </div>
</div>

<script>
async function loadAllNotifications() {
    try {
        const response = await fetch('api/get_notifications.php');
        const data = await response.json();
        
        const container = document.getElementById('allNotifications');
        
        if (!data.success || data.notifications.length === 0) {
            container.innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-bell-slash"></i>
                    <h3>No notifications yet</h3>
                    <p>Check back later for updates</p>
                </div>`;
            return;
        }
        
        container.innerHTML = data.notifications.map(n => `
            <div class="notif-card ${n.is_read ? '' : 'unread'}" id="notif-${n.id}">
                <div class="notif-icon-lg ${n.type}" style="background: ${getTypeColor(n.type)}20; color: ${getTypeColor(n.type)}">
                    <i class="fas fa-${getIcon(n.type)}"></i>
                </div>
                <div class="notif-details">
                    <h3>${escapeHtml(n.title)}</h3>
                    <p>${escapeHtml(n.message)}</p>
                    <div class="notif-meta">
                        <span><i class="fas fa-clock"></i> ${n.time_ago}</span>
                        <span><i class="fas fa-user-shield"></i> ${n.sender_role}</span>
                    </div>
                </div>
                ${!n.is_read ? `<button class="mark-read-btn" onclick="markRead(${n.id})">Mark as Read</button>` : ''}
            </div>
        `).join('');
        
    } catch (err) {
        console.error(err);
    }
}

function getTypeColor(type) {
    const colors = {
        urgent: '#ef4444', exam: '#c9a227', payment: '#22c55e',
        academic: '#9b59b6', general: '#2686e6'
    };
    return colors[type] || '#2686e6';
}

function getIcon(type) {
    const icons = {
        urgent: 'exclamation-triangle', exam: 'edit',
        payment: 'credit-card', academic: 'graduation-cap', general: 'bell'
    };
    return icons[type] || 'bell';
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

async function markRead(id) {
    await fetch('api/mark_read.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ notification_id: id })
    });
    document.getElementById(`notif-${id}`).classList.remove('unread');
    document.querySelector(`#notif-${id} .mark-read-btn`)?.remove();
}

loadAllNotifications();
</script>

</body>
</html>