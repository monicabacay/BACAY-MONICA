<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Portal</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #2d2d2d, #4b4b4b);
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
    padding: 20px;
    overflow: hidden;
}

/* Background glowing effects */
body::before, body::after {
    content: "";
    position: absolute;
    border-radius: 50%;
    filter: blur(120px);
    opacity: 0.55;
    z-index: 0;
}
body::before { width: 500px; height: 500px; background: #800020; top: -60px; left: -120px; }
body::after { width: 450px; height: 450px; background: #4b1c2f; bottom: -80px; right: -100px; }

/* Form container */
.form-wrapper {
    width: 100%;
    max-width: 420px;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.4);
    padding: 40px 35px;
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    overflow: hidden;
}

/* Form transition */
form {
    width: 100%;
    position: absolute;
    top: 0;
    left: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: all 0.5s ease;
}

form.hidden {
    opacity: 0;
    transform: scale(0.9);
    pointer-events: none;
}

form.active {
    opacity: 1;
    transform: scale(1);
    pointer-events: all;
    position: relative;
}

h2 {
    font-size: 26px;
    font-weight: 700;
    color: #800020;
    margin-bottom: 25px;
    text-align: center;
}

input {
    width: 100%;
    padding: 14px 16px;
    margin-bottom: 18px;
    font-size: 16px;
    border: 1px solid #9ca3af;
    border-radius: 8px;
    background: #f9fafb;
    outline: none;
    transition: all 0.3s;
}

input:focus {
    border-color: #800020;
    background: #fff;
    box-shadow: 0 0 8px rgba(128, 0, 32, 0.4);
}

button {
    width: 100%;
    padding: 14px;
    font-size: 16px;
    font-weight: 600;
    border-radius: 8px;
    border: none;
    background: #800020;
    color: #fff;
    cursor: pointer;
    transition: all 0.3s;
}

button:hover {
    background: #a83246;
    transform: scale(1.05);
}

.error {
    color: red;
    text-align: center;
    margin-bottom: 12px;
    font-size: 14px;
}

.toggle-link {
    margin-top: 15px;
    font-size: 14px;
    color: #800020;
    font-weight: 600;
    cursor: pointer;
}

.toggle-link:hover {
    text-decoration: underline;
}
</style>
</head>
<body>

<div class="form-wrapper">
    <!-- Admin Login -->
    <form id="adminForm" class="active" action="<?= site_url('/admin') ?>" method="POST">
        <h2>Admin Login</h2>
        <?php if (!empty($admin_error)) : ?>
            <p class="error"><?= $admin_error ?></p>
        <?php endif; ?>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login as Admin</button>
        <span class="toggle-link" onclick="toggleForm('student')">Switch to Student Login</span>
    </form>

    <!-- Student Login -->
    <form id="studentForm" class="hidden" action="<?= site_url('/user_login') ?>" method="POST">
        <h2>Student Login</h2>
        <?php if (!empty($user_error)) : ?>
            <p class="error"><?= $user_error ?></p>
        <?php endif; ?>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login as Student</button>
        <p style="font-size:14px;">Don't have an account? 
           <a href="register" style="color:#800020; text-decoration:underline;">Register here</a>
        </p>
        <span class="toggle-link" onclick="toggleForm('admin')">Switch to Admin Login</span>
    </form>
</div>

<script>
const adminForm = document.getElementById('adminForm');
const studentForm = document.getElementById('studentForm');

function toggleForm(target) {
    if (target === 'student') {
        adminForm.classList.remove('active');
        adminForm.classList.add('hidden');
        setTimeout(() => {
            studentForm.classList.remove('hidden');
            studentForm.classList.add('active');
        }, 300);
    } else {
        studentForm.classList.remove('active');
        studentForm.classList.add('hidden');
        setTimeout(() => {
            adminForm.classList.remove('hidden');
            adminForm.classList.add('active');
        }, 300);
    }
}
</script>

</body>
</html>
