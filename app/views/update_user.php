<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure user data is passed
$student = $student ?? [];
$errors  = $errors ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Profile</title>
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

/* Background glow */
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

form {
    background-color: #ffffff;
    padding: 40px 35px;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.4);
    width: 420px;
    position: relative;
    z-index: 10;
    animation: popIn 0.8s ease;
}

@keyframes popIn {
    from { transform: scale(0.8); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}

h2 {
    text-align: center;
    color: #800020;
    margin-bottom: 25px;
    font-size: 26px;
    font-weight: 700;
}

label {
    display: block;
    margin-bottom: 5px;
    color: #800020;
    font-weight: 600;
}

input[type="text"],
input[type="email"],
input[type="file"],
input[type="password"] {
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

input[type="submit"] {
    width: 100%;
    padding: 14px;
    background-color: #800020;
    border: none;
    border-radius: 8px;
    color: white;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

input[type="submit"]:hover {
    background-color: #a83246;
    transform: scale(1.05);
}

.error-list {
    color: red;
    margin-bottom: 20px;
    font-size: 14px;
}

.actions {
    margin-top: 20px;
    text-align: center;
}

.back-link {
    display: inline-block;
    background-color: #f9fafb;
    color: #800020;
    font-weight: 600;
    text-decoration: none;
    padding: 10px 18px;
    border-radius: 8px;
    border: 1px solid #800020;
    transition: all 0.3s ease-in-out;
}

.back-link:hover {
    background-color: #800020;
    color: white;
    transform: scale(1.05);
}

.profile-preview {
    text-align: center;
    margin-bottom: 15px;
}

.profile-preview img {
    border-radius: 50%;
    border: 2px solid #800020;
    width: 90px;
    height: 90px;
    object-fit: cover;
}
.profile-preview p {
    color: #800020;
    font-size: 14px;
    margin-top: 5px;
}
</style>
</head>
<body>

<form action="<?= site_url('/user_update/' . $student['id']); ?>" method="POST" enctype="multipart/form-data">
    <h2>Update My Profile</h2>

    <?php if (!empty($errors)): ?>
    <div class="error-list">
        <ul>
        <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <label for="first_name">First Name</label>
    <input type="text" name="first_name" id="first_name" value="<?= htmlspecialchars($student['first_name']); ?>" placeholder="First Name">

    <label for="last_name">Last Name</label>
    <input type="text" name="last_name" id="last_name" value="<?= htmlspecialchars($student['last_name']); ?>" placeholder="Last Name">

    <label for="emails">Email</label>
    <input type="email" name="emails" id="emails" value="<?= htmlspecialchars($student['emails']); ?>" placeholder="Email">

    <label for="password">Password</label>
    <input type="password" name="password" id="password" placeholder="Enter new password (leave blank to keep current)">

    <?php if (!empty($student['profile_pic'])): ?>
    <div class="profile-preview">
        <img src="/upload/students/<?= htmlspecialchars($student['profile_pic']); ?>" alt="Profile Picture">
        <p>Current Profile Picture</p>
    </div>
    <?php endif; ?>

    <label for="profile_pic">Change Profile Picture</label>
    <input type="file" name="profile_pic" id="profile_pic" accept="image/*">

    <input type="submit" value="Update Profile">

    <div class="actions">
        <a class="back-link" href="<?= site_url('user_panel'); ?>">Back to My Profile</a>
    </div>
</form>

</body>
</html>
