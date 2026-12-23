<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#101b3d">
    <title>Lachoo Memorial College | Examination Portal</title>
    <style>
        :root { color-scheme: light; --navy:#101b3d; --blue:#3657c8; --blue-dark:#2946ae; --ink:#17223d; --muted:#68738d; }
        * { box-sizing:border-box; }
        body { margin:0; min-height:100vh; font-family:Arial,Helvetica,sans-serif; color:var(--ink); background:radial-gradient(ellipse at 15% 10%,#fff 0,transparent 38%),linear-gradient(135deg,#eef2ff 0%,#f5f7fc 50%,#e4eaff 100%); }
        .page { min-height:100vh; display:flex; flex-direction:column; }
        .topbar { background:var(--navy); color:#fff; padding:16px 6vw; display:flex; align-items:center; gap:14px; box-shadow:0 8px 24px #101b3d22; }
        .crest { width:46px; height:46px; flex:0 0 46px; border-radius:14px; display:grid; place-items:center; background:#ffffff18; font-size:25px; }
        .college-name { margin:0; font-size:16px; line-height:1.35; letter-spacing:.06em; text-transform:uppercase; }
        .college-location { margin:4px 0 0; color:#cbd5f5; font-size:13px; }
        main { width:min(100% - 36px,980px); margin:auto; padding:56px 0 64px; text-align:center; }
        .eyebrow { display:inline-flex; align-items:center; gap:8px; padding:8px 13px; border-radius:999px; background:#e5eaff; color:var(--blue-dark); font-size:12px; font-weight:800; letter-spacing:.12em; text-transform:uppercase; }
        .eyebrow::before { content:""; width:7px; height:7px; border-radius:50%; background:#4e70e6; }
        h1 { margin:20px 0 12px; color:var(--navy); font-size:clamp(32px,5vw,50px); letter-spacing:-.04em; }
        .intro { max-width:590px; margin:0 auto; color:var(--muted); font-size:17px; line-height:1.65; }
        .login-container { display:flex; justify-content:center; align-items:stretch; gap:22px; flex-wrap:wrap; margin:38px auto 0; }
        .login-box { width:min(360px,100%); min-height:196px; padding:26px; background:#fff; border:1px solid #dce3f6; border-radius:22px; display:flex; flex-direction:column; justify-content:center; align-items:center; color:var(--ink); font:inherit; cursor:pointer; text-align:center; box-shadow:0 14px 34px #1e2e5c12; transition:transform .2s ease,box-shadow .2s ease,border-color .2s ease; }
        .login-box:hover { transform:translateY(-5px); border-color:#9eaff0; box-shadow:0 20px 42px #1e2e5c1c; }
        .login-box:focus-visible,.close:focus-visible,.submit:focus-visible { outline:3px solid #f2b84b; outline-offset:3px; }
        .icon { width:58px; height:58px; display:grid; place-items:center; border-radius:18px; background:#edf1ff; font-size:30px; }
        .login-box h2 { margin:16px 0 6px; font-size:21px; color:var(--navy); }
        .login-box p { margin:0; color:var(--muted); font-size:14px; }
        footer { padding:18px 20px; color:#67728d; text-align:center; font-size:13px; }
        .modal { display:none; position:fixed; inset:0; z-index:10; background:#0c1534b8; align-items:center; justify-content:center; padding:18px; backdrop-filter:blur(5px); }
        .modal.open { display:flex; }
        .modal-card { width:min(430px,100%); background:#fff; color:var(--ink); border:1px solid #e3e8f7; border-radius:22px; padding:30px; box-shadow:0 28px 80px #050b1f66; position:relative; animation:appear .18s ease-out; }
        @keyframes appear { from { opacity:0; transform:translateY(8px) scale(.98); } to { opacity:1; transform:translateY(0) scale(1); } }
        .modal-card h2 { margin:0 34px 7px 0; color:var(--navy); font-size:25px; }
        .modal-note { margin:0 0 18px; color:var(--muted); font-size:14px; }
        .modal-card label { display:block; margin:14px 0 7px; color:#39445f; font-size:13px; font-weight:700; }
        .modal-card input { display:block; width:100%; padding:12px 13px; border:1px solid #cbd3e5; border-radius:10px; background:#fbfcff; color:var(--ink); font-size:15px; }
        .modal-card input:focus { outline:3px solid #dce4ff; border-color:#627de0; }
        .submit { width:100%; margin-top:20px; padding:13px; border:0; border-radius:10px; background:var(--blue); color:white; font-size:15px; font-weight:700; cursor:pointer; transition:background .15s ease; }
        .submit:hover { background:var(--blue-dark); }
        .close { position:absolute; top:16px; right:16px; width:36px; height:36px; border:0; border-radius:10px; background:#f0f2f8; color:#35415f; font-size:23px; cursor:pointer; }
        .error { margin:0 0 13px; padding:11px 12px; border:1px solid #fecaca; border-radius:10px; background:#fff1f2; color:#a11b31; font-size:14px; }
        @media(max-width:600px) { .topbar { padding:14px 20px; } .college-name { font-size:13px; } main { padding:42px 0 50px; } .intro { font-size:15px; } .login-container { gap:14px; margin-top:28px; } .login-box { min-height:160px; } .modal-card { padding:25px 21px; } }
        @media(prefers-reduced-motion:reduce) { *,*::before,*::after { scroll-behavior:auto!important; animation-duration:.01ms!important; animation-iteration-count:1!important; transition-duration:.01ms!important; } }
    </style>
</head>
<body>
<div class="page">
    <header class="topbar">
        <div class="crest" aria-hidden="true">🎓</div>
        <div>
            <p class="college-name">Lachoo Memorial College of Science and Technology</p>
            <p class="college-location">Jodhpur · Examination Portal</p>
        </div>
    </header>

    <main>
        <span class="eyebrow">Online Examination Portal</span>
        <h1>Welcome to your exam portal</h1>
        <p class="intro">Choose your account type to continue. Students can access their exams and results, while administrators can manage subjects, questions, and reports.</p>

        <div class="login-container" aria-label="Choose a login type">
            <button type="button" class="login-box" data-role="student">
                <span class="icon" aria-hidden="true">📘</span>
                <h2>Student Login</h2>
                <p>Open your exams and personal results</p>
            </button>
            <button type="button" class="login-box" data-role="admin">
                <span class="icon" aria-hidden="true">🛡️</span>
                <h2>Admin Login</h2>
                <p>Manage subjects, questions, and results</p>
            </button>
        </div>
    </main>
    <footer>© <?= date('Y') ?> Lachoo Memorial College of Science and Technology</footer>
</div>

<div class="modal" id="loginModal" aria-hidden="true" onclick="if(event.target===this)closeLogin()">
    <section class="modal-card" role="dialog" aria-modal="true" aria-labelledby="modalTitle" aria-describedby="modalNote">
        <button class="close" type="button" aria-label="Close login dialog" onclick="closeLogin()">&times;</button>
        <h2 id="modalTitle">Student Login</h2>
        <p class="modal-note" id="modalNote">Enter your account details to continue.</p>
        <?php if (isset($_GET['error'])): ?><p class="error" role="alert"><?= htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
        <form method="post" action="login_process.php">
            <input type="hidden" name="role" id="loginRole" value="student">
            <label for="username">Username</label>
            <input id="username" name="username" placeholder="Enter your username" autocomplete="username" required>
            <label for="password">Password</label>
            <input id="password" type="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>
            <button class="submit" type="submit">Sign In</button>
        </form>
    </section>
</div>
<script>
const loginModal = document.getElementById('loginModal');
const loginButtons = document.querySelectorAll('[data-role]');
let previousFocus = null;
function openLogin(role) {
    previousFocus = document.activeElement;
    document.getElementById('loginRole').value = role;
    document.getElementById('modalTitle').textContent = role === 'admin' ? 'Admin Login' : 'Student Login';
    loginModal.classList.add('open');
    loginModal.setAttribute('aria-hidden', 'false');
    document.getElementById('username').focus();
}
function closeLogin() {
    loginModal.classList.remove('open');
    loginModal.setAttribute('aria-hidden', 'true');
    if (previousFocus) previousFocus.focus();
}
loginButtons.forEach(button => button.addEventListener('click', () => openLogin(button.dataset.role)));
document.addEventListener('keydown', event => {
    if (!loginModal.classList.contains('open')) return;
    if (event.key === 'Escape') closeLogin();
    if (event.key === 'Tab') {
        const focusable = [...loginModal.querySelectorAll('button,input')].filter(element => !element.disabled);
        const first = focusable[0]; const last = focusable[focusable.length - 1];
        if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
        else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
    }
});
<?php if (isset($_GET['error'])): ?>openLogin(<?= json_encode(($_GET['role'] ?? 'student') === 'admin' ? 'admin' : 'student') ?>);<?php endif; ?>
</script>
</body>
</html>
