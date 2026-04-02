<?php
session_start();
require 'php/subjects.php';
$error = $_SESSION['error'] ?? null;
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — StudyCircle</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <a href="index.php" class="nav-brand">●&nbsp;<span>Study</span>Circle</a>
    <div class="nav-links">
        <a href="index.php#login">Sign In</a>
    </div>
</nav>

<div style="max-width:680px; margin:0 auto; padding:2rem;">
    <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:2.5rem;">
        <h2 style="margin-bottom:0.3rem;">Create your account</h2>
        <p class="subtitle">Join StudyCircle — pick your subjects and find your group.</p>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="php/register.php" method="POST" id="registerForm">

            <div class="form-row">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" placeholder="Arjun Sharma" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="you@xim.edu.in" required>
                </div>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Choose a strong password" required>
            </div>

            <div class="form-group">
                <label>Short Bio <span style="color:var(--muted)">(optional)</span></label>
                <textarea name="bio" placeholder="Tell others about yourself..."></textarea>
            </div>

            <!-- ── Subject Picker ── -->
            <div class="form-group" style="margin-top:1.5rem;">
                <label style="font-size:1rem;color:var(--text);font-weight:600;">
                    Your Subjects
                    <span style="color:var(--muted);font-size:0.82rem;font-weight:400;"> — select at least 3</span>
                </label>
                <p style="color:var(--muted);font-size:0.82rem;margin:0.3rem 0 1rem;">
                    Click to select the subjects you study or need help with. Groups matching 3+ of your subjects will be recommended to you.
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
                             data-form="registerForm"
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

                <div id="profileCounter" class="picker-counter" style="margin-top:1rem;">0 selected — pick at least 3</div>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;margin-top:1.5rem;"
                    onclick="return validateRegisterPicker()">
                Create Account
            </button>
        </form>

        <p style="text-align:center;margin-top:1.2rem;font-size:0.88rem;color:var(--muted);">
            Already have an account? <a href="index.php#login">Sign In</a>
        </p>
    </div>
</div>

<script src="js/main.js"></script>
<script>
function validateRegisterPicker() {
    const selected = document.querySelectorAll('#registerForm input[data-picker="profile"]');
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
