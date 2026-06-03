<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Protected Area</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #f9f9f9; }
        .container { background: white; padding: 4px 30px 30px 30px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); max-width: 600px; margin: 50px auto; border-top: 4px solid green; }
        h1 { color: #2c3e50; }
        .welcome-msg { font-size: 18px; color: #555; }
        .btn-logout { display: inline-block; margin-top: 20px; padding: 10px 15px; background-color: #333; color: white; text-decoration: none; border-radius: 4px; }
        .btn-logout:hover { background-color: #555; }
    </style>
</head>
<body>

<div class="container">
    <h1>Welcome to the Dashboard!</h1>
    <p class="welcome-msg">You have unlocked the system. This page is protected from unauthorized eyes.</p>
    <p>Logged in user session email: <strong><?= session()->get('email') ?></strong></p>
    <a href="<?= base_url('logout') ?>" class="btn-logout">Logout / Lock System</a>
</div>

</body>
</html>