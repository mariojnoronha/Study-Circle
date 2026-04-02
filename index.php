<?php
session_start();
$error = $_SESSION['error'] ?? null;
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyCircle — Find Your Study Group</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <a href="index.php" class="nav-brand">●&nbsp;<span>Study</span>Circle</a>
    <div class="nav-links">
        <a href="#how-it-works">How it works</a>
        <a href="register.php" class="btn btn-outline btn-sm">Register</a>
    </div>
</nav>

<section class="hero">
    <div class="hero-badge">🎓 XIM University — Peer Learning Platform</div>
    <h1>Find your<br><em>Study Circle</em></h1>
    <p>Connect with classmates, join subject-matched study groups, and ace your courses together.</p>
    <div class="hero-btns">
        <a href="register.php" class="btn btn-primary">Get Started Free</a>
        <a href="#login" class="btn btn-outline">Sign In</a>
    </div>
</section>

<section id="how-it-works" style="padding:3rem 2rem; max-width:900px; margin:0 auto;">
    <h2 style="text-align:center; margin-bottom:2rem;">How it works</h2>
    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:1.25rem;">
        <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:1.8rem;text-align:center;">
            <div style="font-size:2rem;margin-bottom:0.75rem;">📝</div>
            <h3 style="font-size:1rem;margin-bottom:0.4rem;">Pick Your Subjects</h3>
            <p style="color:var(--muted);font-size:0.85rem;">Choose from all XIM CSE subjects when you register — at least 3.</p>
        </div>
        <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:1.8rem;text-align:center;">
            <div style="font-size:2rem;margin-bottom:0.75rem;">✨</div>
            <h3 style="font-size:1rem;margin-bottom:0.4rem;">Get Matched</h3>
            <p style="color:var(--muted);font-size:0.85rem;">Groups sharing 3+ of your subjects appear in your "For You" tab automatically.</p>
        </div>
        <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:1.8rem;text-align:center;">
            <div style="font-size:2rem;margin-bottom:0.75rem;">💬</div>
            <h3 style="font-size:1rem;margin-bottom:0.4rem;">Study Together</h3>
            <p style="color:var(--muted);font-size:0.85rem;">Join groups (max 35 students) and chat with your peers inside.</p>
        </div>
    </div>
</section>

<section id="login" style="padding:1rem 2rem 6rem;">
    <div class="auth-wrap" style="min-height:auto;padding:0;">
        <div class="auth-card">
            <h2>Welcome back</h2>
            <p class="subtitle">Sign in to your account</p>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="php/login.php" method="POST">
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="you@xim.edu.in" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;margin-top:0.5rem;">Sign In</button>
            </form>

            <p style="text-align:center;margin-top:1.2rem;font-size:0.88rem;color:var(--muted);">
                No account? <a href="register.php">Register here</a>
            </p>
        </div>
    </div>
</section>

<script src="js/main.js"></script>
</body>
</html>
