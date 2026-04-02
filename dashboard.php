<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

require 'php/db.php';
require 'php/subjects.php';

$user_id   = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Fetch subjects
$us_result = mysqli_query($conn, "SELECT subject FROM user_subjects WHERE user_id='$user_id'");
$user_subjects = [];
while ($r = mysqli_fetch_assoc($us_result)) $user_subjects[] = $r['subject'];

// Helper: fetch subjects for a group
function getGroupSubjects($conn, $gid) {
    $r = mysqli_query($conn, "SELECT subject FROM group_subjects WHERE group_id='$gid'");
    $out = [];
    while ($row = mysqli_fetch_assoc($r)) $out[] = $row['subject'];
    return $out;
}

// Helper: is user a member?
function isMember($conn, $gid, $uid) {
    $r = mysqli_query($conn, "SELECT id FROM group_members WHERE group_id='$gid' AND user_id='$uid'");
    return mysqli_num_rows($r) > 0;
}

// Fetch ALL groups
$all_groups_arr = [];
$all_g = mysqli_query($conn,
    "SELECT g.id, g.name, g.description, g.creator_id, g.created_at,
            u.name AS creator_name,
            (SELECT COUNT(*) FROM group_members gm WHERE gm.group_id = g.id) AS member_count
     FROM study_groups g JOIN users u ON g.creator_id = u.id
     ORDER BY g.created_at DESC"
);
while ($g = mysqli_fetch_assoc($all_g)) {
    $g['subjects'] = getGroupSubjects($conn, $g['id']);
    $all_groups_arr[] = $g;
}

// Recommended: 3+ subject overlap
$recommended_arr = [];
foreach ($all_groups_arr as $g) {
    $overlap = count(array_intersect($user_subjects, $g['subjects']));
    if ($overlap >= 3) {
        $g['overlap_count'] = $overlap;
        $recommended_arr[]  = $g;
    }
}
usort($recommended_arr, fn($a,$b) => $b['overlap_count'] - $a['overlap_count']);

// My groups
$my_groups_arr = [];
$my_g = mysqli_query($conn,
    "SELECT g.id, g.name, g.description, g.creator_id, g.created_at,
            u.name AS creator_name,
            (SELECT COUNT(*) FROM group_members gm WHERE gm.group_id = g.id) AS member_count
     FROM study_groups g
     JOIN group_members gm2 ON gm2.group_id = g.id
     JOIN users u ON g.creator_id = u.id
     WHERE gm2.user_id = '$user_id'
     ORDER BY g.created_at DESC"
);
while ($g = mysqli_fetch_assoc($my_g)) {
    $g['subjects'] = getGroupSubjects($conn, $g['id']);
    $my_groups_arr[] = $g;
}

$error   = $_SESSION['error']   ?? null; unset($_SESSION['error']);
$success = $_SESSION['success'] ?? null; unset($_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — StudyCircle</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <a href="dashboard.php" class="nav-brand">●&nbsp;<span>Study</span>Circle</a>
    <div class="nav-links">
        <span class="nav-user">👋 <?= htmlspecialchars($user_name) ?></span>
        <a href="profile.php">My Profile</a>
        <a href="php/logout.php" class="btn btn-outline btn-sm">Logout</a>
    </div>
</nav>

<div class="container">

    <?php if ($error):   ?><div class="alert alert-error"><?=   htmlspecialchars($error)   ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

    <!-- Tabs -->
    <div class="tabs">
        <?php if (!empty($recommended_arr)): ?>
            <button class="tab-btn active" data-tab="tab-rec">✨ For You (<?= count($recommended_arr) ?>)</button>
            <button class="tab-btn" data-tab="tab-all">🔍 All Groups</button>
        <?php else: ?>
            <button class="tab-btn active" data-tab="tab-all">🔍 All Groups</button>
        <?php endif; ?>
        <button class="tab-btn" data-tab="tab-mine">📚 My Groups (<?= count($my_groups_arr) ?>)</button>
    </div>

    <?php
    // Reusable card renderer
    function renderCard($g, $conn, $user_id, $showOverlap = false) {
        $gid       = $g['id'];
        $is_member = isMember($conn, $gid, $user_id);
        $subjects  = $g['subjects'];
        $capacity  = (int)$g['member_count'];
        $pct       = round(($capacity / 35) * 100);
        $full      = $capacity >= 35;
        $border    = $showOverlap ? 'border-color:rgba(91,138,245,0.45);' : '';
        ?>
        <div class="group-card"
             data-name="<?= htmlspecialchars(strtolower($g['name'])) ?>"
             data-subjects="<?= htmlspecialchars(strtolower(implode(' ', $subjects))) ?>"
             data-desc="<?= htmlspecialchars(strtolower($g['description'])) ?>"
             style="<?= $border ?>">

            <!-- Subject tags -->
            <div style="display:flex;flex-wrap:wrap;gap:0.35rem;margin-bottom:0.75rem;align-items:center;">
                <?php foreach ($subjects as $s): ?>
                    <span class="group-card-subject" style="font-size:0.68rem;"><?= htmlspecialchars($s) ?></span>
                <?php endforeach; ?>
                <?php if ($showOverlap && isset($g['overlap_count'])): ?>
                    <span style="margin-left:auto;font-size:0.72rem;color:var(--accent);background:rgba(91,138,245,0.12);padding:0.2rem 0.55rem;border-radius:100px;font-weight:600;white-space:nowrap;">
                        ✨ <?= $g['overlap_count'] ?> subjects match
                    </span>
                <?php endif; ?>
            </div>

            <h3><?= htmlspecialchars($g['name']) ?></h3>
            <p><?= htmlspecialchars($g['description'] ?: 'No description provided.') ?></p>

            <!-- Capacity bar -->
            <div class="capacity-bar-wrap" style="margin-bottom:1rem;">
                <small>👥 <?= $capacity ?> / 35 members
                    <?php if ($full): ?><span style="color:var(--danger);"> — Full</span><?php endif; ?>
                </small>
                <div class="capacity-bar">
                    <div class="capacity-bar-fill <?= $full ? 'full' : '' ?>" data-pct="<?= $pct ?>"></div>
                </div>
            </div>

            <div class="group-card-meta">
                <span style="font-size:0.78rem;color:var(--muted);">by <?= htmlspecialchars($g['creator_name']) ?></span>
                <?php if ($is_member): ?>
                    <a href="group.php?id=<?= $gid ?>" class="btn btn-outline btn-sm">Open →</a>
                <?php elseif ($full): ?>
                    <span style="font-size:0.82rem;color:var(--danger);font-weight:600;">Full</span>
                <?php else: ?>
                    <a href="php/join_group.php?id=<?= $gid ?>" class="btn btn-green btn-sm">Join</a>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
    ?>

    <!-- For You Tab  -->
    <?php if (!empty($recommended_arr)): ?>
    <div class="tab-panel active" id="tab-rec">
        <div class="page-header">
            <div>
                <h2>Recommended for You</h2>
                <p style="color:var(--muted);font-size:0.88rem;margin-top:0.4rem;">
                    Groups covering <strong style="color:var(--accent);">3 or more</strong> of your subjects —
                    <?php foreach ($user_subjects as $s): ?>
                        <span class="subject-tag"><?= htmlspecialchars($s) ?></span>
                    <?php endforeach; ?>
                </p>
            </div>
            <button class="btn btn-primary" onclick="openModal('createGroupModal')">+ Create Group</button>
        </div>
        <div class="grid">
            <?php foreach ($recommended_arr as $g): renderCard($g, $conn, $user_id, true); endforeach; ?>
        </div>
        <p style="margin-top:1.5rem;font-size:0.85rem;color:var(--muted);">
            Want to see everything? <a href="#" onclick="document.querySelector('[data-tab=tab-all]').click();return false;">Browse all groups →</a>
        </p>
    </div>
    <?php endif; ?>

    <!-- All Groups Tab  -->
    <div class="tab-panel <?= empty($recommended_arr) ? 'active' : '' ?>" id="tab-all">
        <div class="page-header">
            <div>
                <h2>All Study Groups</h2>
                <p style="color:var(--muted);font-size:0.88rem;">Browse and join any open group</p>
            </div>
            <button class="btn btn-primary" onclick="openModal('createGroupModal')">+ Create Group</button>
        </div>
        <div class="search-wrap">
            <input type="text" id="searchInput" placeholder="🔍 Search by name or subject...">
        </div>
        <div class="grid" id="groupGrid">
            <?php if (empty($all_groups_arr)): ?>
                <div class="empty-state" style="grid-column:1/-1">
                    <div class="icon">📭</div><h3>No groups yet</h3><p>Be the first to create one!</p>
                </div>
            <?php else: ?>
                <?php foreach ($all_groups_arr as $g): renderCard($g, $conn, $user_id, false); endforeach; ?>
            <?php endif; ?>
        </div>
        <div id="emptyState" style="display:none;" class="empty-state">
            <div class="icon">🔍</div><p>No groups match your search.</p>
        </div>
    </div>

    <!-- My Groups Tab -->
    <div class="tab-panel" id="tab-mine">
        <div class="page-header">
            <div>
                <h2>My Groups</h2>
                <p style="color:var(--muted);font-size:0.88rem;">Groups you've joined or created</p>
            </div>
            <button class="btn btn-primary" onclick="openModal('createGroupModal')">+ Create Group</button>
        </div>
        <div class="grid">
            <?php if (empty($my_groups_arr)): ?>
                <div class="empty-state" style="grid-column:1/-1">
                    <div class="icon">📭</div>
                    <h3>You haven't joined any groups yet</h3>
                    <p>Browse the groups tab or create your own!</p>
                </div>
            <?php else: ?>
                <?php foreach ($my_groups_arr as $g): renderCard($g, $conn, $user_id, false); endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

</div>

<!-- Create Group Modal  -->
<div class="modal-overlay" id="createGroupModal">
    <div class="modal" style="max-width:600px;max-height:90vh;overflow-y:auto;">
        <div class="modal-header">
            <h3>Create a Study Group</h3>
            <button class="modal-close" onclick="closeModal('createGroupModal')">✕</button>
        </div>
        <form action="php/create_group.php" method="POST" id="createGroupForm">
            <div class="form-group">
                <label>Group Name</label>
                <input type="text" name="group_name" placeholder="e.g. DBMS Night Owls" required>
            </div>
            <div class="form-group">
                <label>Description <span style="color:var(--muted);font-size:0.8rem;">(optional)</span></label>
                <textarea name="description" placeholder="What will your group focus on?"></textarea>
            </div>

            <div class="form-group">
                <label style="font-size:0.95rem;font-weight:600;">
                    Group Subjects
                    <span style="color:var(--muted);font-size:0.8rem;font-weight:400;"> — pick 1 to 4</span>
                </label>
                <p style="color:var(--muted);font-size:0.8rem;margin:0.3rem 0 0.9rem;">
                    Students whose subjects overlap 3+ with your group's will see it in their "For You" tab.
                </p>
                <div class="subject-picker">
                    <?php foreach ($ALL_SUBJECTS as $groupName => $subjects): ?>
                    <div>
                        <div class="subject-group-label"><?= htmlspecialchars($groupName) ?></div>
                        <div class="subject-chips"
                             data-picker="group"
                             data-min="1"
                             data-max="4"
                             data-counter="groupCounter"
                             data-form="createGroupForm"
                             data-input-name="subjects[]">
                            <?php foreach ($subjects as $subj): ?>
                                <span class="subject-chip" data-value="<?= htmlspecialchars($subj) ?>">
                                    <?= htmlspecialchars($subj) ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div id="groupCounter" class="picker-counter" style="margin-top:0.75rem;">0 selected</div>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;margin-top:0.5rem;"
                    onclick="return validateGroupPicker()">
                Create Group
            </button>
        </form>
    </div>
</div>

<script src="js/main.js"></script>
<script>
function validateGroupPicker() {
    const sel = document.querySelectorAll('#createGroupForm input[data-picker="group"]');
    const counter = document.getElementById('groupCounter');
    if (sel.length < 1) {
        counter.className = 'picker-counter warning';
        counter.textContent = 'Please select at least 1 subject!';
        return false;
    }
    if (sel.length > 4) {
        counter.className = 'picker-counter warning';
        counter.textContent = 'Maximum 4 subjects allowed!';
        return false;
    }
    return true;
}
</script>
</body>
</html>
<?php mysqli_close($conn); ?>
