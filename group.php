<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

require 'php/db.php';

$user_id   = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$group_id  = (int)($_GET['id'] ?? 0);

if (!$group_id) { header("Location: dashboard.php"); exit(); }

// Group info
$gr = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT g.*, u.name AS creator_name
     FROM study_groups g JOIN users u ON g.creator_id = u.id
     WHERE g.id='$group_id'"
));
if (!$gr) { header("Location: dashboard.php"); exit(); }

// Group subjects
$gs_res = mysqli_query($conn, "SELECT subject FROM group_subjects WHERE group_id='$group_id'");
$group_subjects = [];
while ($r = mysqli_fetch_assoc($gs_res)) $group_subjects[] = $r['subject'];

// Membership
$is_member  = mysqli_num_rows(mysqli_query($conn,
    "SELECT id FROM group_members WHERE group_id='$group_id' AND user_id='$user_id'")) > 0;
$is_creator = ($gr['creator_id'] == $user_id);

// Member count
$member_count = (int)mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS cnt FROM group_members WHERE group_id='$group_id'"))['cnt'];
$full = $member_count >= 35;
$pct  = round(($member_count / 35) * 100);

// Members list
$members_res = mysqli_query($conn,
    "SELECT u.id, u.name, gm.joined_at
     FROM group_members gm JOIN users u ON gm.user_id = u.id
     WHERE gm.group_id='$group_id' ORDER BY gm.joined_at ASC"
);

// Messages
$msg_res = mysqli_query($conn,
    "SELECT m.*, u.name AS sender_name
     FROM messages m JOIN users u ON m.user_id = u.id
     WHERE m.group_id='$group_id' ORDER BY m.sent_at ASC"
);

$error   = $_SESSION['error']   ?? null; unset($_SESSION['error']);
$success = $_SESSION['success'] ?? null; unset($_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($gr['name']) ?> — StudyCircle</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <a href="dashboard.php" class="nav-brand">●&nbsp;<span>Study</span>Circle</a>
    <div class="nav-links">
        <a href="dashboard.php">← Dashboard</a>
        <span class="nav-user">👋 <?= htmlspecialchars($user_name) ?></span>
        <a href="php/logout.php" class="btn btn-outline btn-sm">Logout</a>
    </div>
</nav>

<div class="container">

    <?php if ($error):   ?><div class="alert alert-error"><?=   htmlspecialchars($error)   ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

    <!-- Group Header -->
    <div class="group-header">
        <div class="group-header-top">
            <div>
                <!-- Subject tags -->
                <div style="display:flex;flex-wrap:wrap;gap:0.4rem;margin-bottom:0.75rem;">
                    <?php foreach ($group_subjects as $s): ?>
                        <span class="group-card-subject"><?= htmlspecialchars($s) ?></span>
                    <?php endforeach; ?>
                </div>
                <h2 style="font-size:1.6rem;"><?= htmlspecialchars($gr['name']) ?></h2>
                <p style="color:var(--muted);margin-top:0.3rem;font-size:0.9rem;">
                    Created by <?= htmlspecialchars($gr['creator_name']) ?> &mdash;
                    <?= date('d M Y', strtotime($gr['created_at'])) ?>
                </p>
            </div>
            <div style="display:flex;gap:0.75rem;flex-wrap:wrap;align-items:flex-start;">
                <?php if (!$is_member && !$full): ?>
                    <a href="php/join_group.php?id=<?= $group_id ?>" class="btn btn-green">Join Group</a>
                <?php elseif (!$is_member && $full): ?>
                    <span class="btn btn-danger" style="cursor:default;">Group Full</span>
                <?php elseif (!$is_creator): ?>
                    <a href="php/leave_group.php?id=<?= $group_id ?>" class="btn btn-danger btn-sm"
                       onclick="confirmLeave(event)">Leave Group</a>
                <?php endif; ?>
                <?php if ($is_creator): ?>
                    <button onclick="openModal('deleteModal')" class="btn btn-danger btn-sm">Delete Group</button>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($gr['description']): ?>
            <p style="color:var(--muted);font-size:0.9rem;max-width:680px;margin-top:0.5rem;">
                <?= htmlspecialchars($gr['description']) ?>
            </p>
        <?php endif; ?>

        <!-- Capacity -->
        <div style="margin-top:1rem;max-width:320px;">
            <div style="display:flex;justify-content:space-between;font-size:0.82rem;color:var(--muted);margin-bottom:0.3rem;">
                <span>👥 <?= $member_count ?> / 35 members</span>
                <?php if ($full): ?>
                    <span style="color:var(--danger);font-weight:600;">Full</span>
                <?php elseif ($member_count >= 30): ?>
                    <span style="color:#f59e0b;">Almost full</span>
                <?php endif; ?>
            </div>
            <div class="capacity-bar">
                <div class="capacity-bar-fill <?= $full ? 'full' : '' ?>" data-pct="<?= $pct ?>"></div>
            </div>
        </div>
    </div>

    <!-- Layout -->
    <div class="group-layout">

        <!-- Chat -->
        <div>
            <div class="chat-box">
                <h3>💬 Group Chat</h3>
                <div class="chat-messages" id="chatMessages">
                    <?php if (mysqli_num_rows($msg_res) === 0): ?>
                        <div class="empty-state" style="padding:2rem;">
                            <div class="icon">💬</div>
                            <p><?= $is_member ? "No messages yet — say hello!" : "Join the group to see messages." ?></p>
                        </div>
                    <?php else:
                        while ($msg = mysqli_fetch_assoc($msg_res)):
                            $own     = ($msg['user_id'] == $user_id);
                    ?>
                        <div class="message-bubble <?= $own ? 'own' : '' ?>">
                            <div class="meta">
                                <strong><?= htmlspecialchars($msg['sender_name']) ?></strong>
                                <span><?= date('d M, g:i A', strtotime($msg['sent_at'])) ?></span>
                            </div>
                            <div class="text"><?= htmlspecialchars($msg['message']) ?></div>
                        </div>
                    <?php endwhile; endif; ?>
                </div>

                <?php if ($is_member): ?>
                <form class="chat-form" action="php/send_message.php" method="POST">
                    <input type="hidden" name="group_id" value="<?= $group_id ?>">
                    <input type="text" name="message" placeholder="Type a message..." required autocomplete="off">
                    <button type="submit" class="btn btn-primary">Send</button>
                </form>
                <?php else: ?>
                <div style="padding:1rem 1.5rem;text-align:center;border-top:1px solid var(--border);color:var(--muted);font-size:0.88rem;">
                    <?php if (!$full): ?>
                        <a href="php/join_group.php?id=<?= $group_id ?>" class="btn btn-green btn-sm">Join to chat</a>
                    <?php else: ?>
                        This group is full.
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Sidebar -->
        <div>
            <div class="sidebar-card">
                <h3>Members (<?= $member_count ?>/35)</h3>
                <div class="member-list">
                    <?php while ($m = mysqli_fetch_assoc($members_res)): ?>
                    <div class="member-item">
                        <div class="avatar"><?= strtoupper(substr($m['name'],0,1)) ?></div>
                        <div class="member-info">
                            <?= htmlspecialchars($m['name']) ?>
                            <?php if ($m['id'] == $gr['creator_id']): ?>
                                <span style="color:var(--accent);font-size:0.72rem;"> ⭐</span>
                            <?php endif; ?>
                            <small>Joined <?= date('d M', strtotime($m['joined_at'])) ?></small>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <div class="sidebar-card">
                <h3>Subjects Covered</h3>
                <div style="display:flex;flex-wrap:wrap;gap:0.4rem;">
                    <?php foreach ($group_subjects as $s): ?>
                        <span class="subject-tag"><?= htmlspecialchars($s) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="sidebar-card">
                <a href="dashboard.php" class="btn btn-outline btn-sm" style="width:100%;text-align:center;">← Back</a>
            </div>
        </div>
    </div>
</div>

<?php if ($is_creator): ?>
<div class="modal-overlay" id="deleteModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Delete Group?</h3>
            <button class="modal-close" onclick="closeModal('deleteModal')">✕</button>
        </div>
        <p style="color:var(--muted);margin-bottom:1.5rem;">
            Permanently delete "<strong><?= htmlspecialchars($gr['name']) ?></strong>" and all its messages? This cannot be undone.
        </p>
        <div style="display:flex;gap:0.75rem;">
            <button onclick="closeModal('deleteModal')" class="btn btn-outline" style="flex:1;">Cancel</button>
            <a href="php/delete_group.php?id=<?= $group_id ?>" class="btn btn-danger" style="flex:1;text-align:center;">Delete</a>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="js/main.js"></script>
</body>
</html>
<?php mysqli_close($conn); ?>
