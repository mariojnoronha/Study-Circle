<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

require 'php/db.php';
require 'php/subjects.php';

$user_id = $_SESSION['user_id'];

// Fetch user
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'"));

// Fetch current subjects
$us_res = mysqli_query($conn, "SELECT subject FROM user_subjects WHERE user_id='$user_id'");
$current_subjects = [];
while ($r = mysqli_fetch_assoc($us_res)) $current_subjects[] = $r['subject'];

// Stats
$group_count = (int)mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS cnt FROM group_members WHERE user_id='$user_id'"))['cnt'];

$error   = $_SESSION['error']   ?? null; unset($_SESSION['error']);
$success = $_SESSION['success'] ?? null; unset($_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile — StudyCircle</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <a href="dashboard.php" class="nav-brand">●&nbsp;<span>Study</span>Circle</a>
    <div class="nav-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="php/logout.php" class="btn btn-outline btn-sm">Logout</a>
    </div>
</nav>

<div class="container" style="max-width:680px;">

    <?php if ($error):   ?><div class="alert alert-error"><?=   htmlspecialchars($error)   ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

    <!-- Profile card -->
    <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:2rem;text-align:center;margin-bottom:1.5rem;">
        <div class="avatar" style="width:72px;height:72px;font-size:1.6rem;margin:0 auto 1rem;">
            <?= strtoupper(substr($user['name'],0,1)) ?>
        </div>
        <h2><?= htmlspecialchars($user['name']) ?></h2>
        <p style="color:var(--muted);font-size:0.85rem;margin-top:0.25rem;"><?= htmlspecialchars($user['email']) ?></p>
        <?php if ($user['bio']): ?>
            <p style="color:var(--muted);font-size:0.9rem;margin-top:0.75rem;max-width:420px;margin-left:auto;margin-right:auto;">
                <?= htmlspecialchars($user['bio']) ?>
            </p>
        <?php endif; ?>
        <div class="stat-pills" style="justify-content:center;margin-top:1rem;">
            <div class="stat-pill">📚 <strong><?= $group_count ?></strong> group<?= $group_count!=1?'s':'' ?></div>
            <div class="stat-pill">🎯 <strong><?= count($current_subjects) ?></strong> subject<?= count($current_subjects)!=1?'s':'' ?> selected</div>
            <div class="stat-pill">🗓 Joined <?= date('M Y', strtotime($user['created_at'])) ?></div>
        </div>
        <!-- Current subject tags -->
        <?php if (!empty($current_subjects)): ?>
        <div style="margin-top:1rem;display:flex;flex-wrap:wrap;justify-content:center;gap:0.3rem;">
            <?php foreach ($current_subjects as $s): ?>
                <span class="subject-tag"><?= htmlspecialchars($s) ?></span>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Edit form -->
    <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:2rem;">
        <h3 style="margin-bottom:1.5rem;">Edit Profile</h3>

        <form action="php/update_profile.php" method="POST" id="profileForm">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
            </div>
            <div class="form-group">
                <label>Bio</label>
                <textarea name="bio" placeholder="Tell others about yourself..."><?= htmlspecialchars($user['bio']) ?></textarea>
            </div>

            <!-- Subject picker pre-filled with current selections -->
            <div class="form-group" style="margin-top:1.25rem;">
                <label style="font-size:0.95rem;font-weight:600;">
                    Your Subjects
                    <span style="color:var(--muted);font-size:0.8rem;font-weight:400;"> — select at least 3</span>
                </label>
                <p style="color:var(--muted);font-size:0.8rem;margin:0.3rem 0 1rem;">
                    Update the subjects you study. Your recommendations are based on these.
                </p>

                <div class="subject-picker">
                    <?php foreach ($ALL_SUBJECTS as $groupName => $subjects): ?>
                    <div>
                        <div class="subject-group-label"><?= htmlspecialchars($groupName) ?></div>
                        <div class="subject-chips"
                             data-picker="profile"
                             data-min="3"
                             data-max="99"
                             data-counter="profileCounter"
                             data-form="profileForm"
                             data-input-name="subjects[]">
                            <?php foreach ($subjects as $subj): ?>
                                <span class="subject-chip <?= in_array($subj, $current_subjects) ? 'selected' : '' ?>"
                                      data-value="<?= htmlspecialchars($subj) ?>">
                                    <?= htmlspecialchars($subj) ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div id="profileCounter" class="picker-counter" style="margin-top:0.75rem;">Loading...</div>
            </div>

            <button type="submit" class="btn btn-primary" style="margin-top:1.25rem;"
                    onclick="return validateProfilePicker()">
                Save Changes
            </button>
        </form>
    </div>
</div>

<script src="js/main.js"></script>
<script>
function validateProfilePicker() {
    const selected = document.querySelectorAll('#profileForm input[data-picker="profile"]');
    if (selected.length < 3) {
        const counter = document.getElementById('profileCounter');
        counter.className = 'picker-counter warning';
        counter.textContent = 'Please select at least 3 subjects!';
        counter.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return false;
    }
    return true;
}
</script>
</body>
</html>
<?php mysqli_close($conn); ?>
