<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | Sari-Sari Store Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; }
        .login-card { background: rgba(255, 255, 255, 0.95); padding: 2.5rem; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.2); width: 100%; max-width: 400px; }
        .brand-logo { font-size: 1.8rem; font-weight: 600; color: #764ba2; text-align: center; margin-bottom: 1rem; }
        .form-control { border-radius: 10px; padding: 10px; border: 1px solid #ddd; }
        .btn-success { background: #28a745; border: none; padding: 12px; border-radius: 10px; font-weight: 600; width: 100%; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="brand-logo">Create Admin Account</div>
    <p class="text-center text-muted small mb-4">Start managing your Sari-Sari store inventory</p>

    <form action="<?= base_url('/store') ?>" method="post">
        <div class="mb-3">
            <input type="text" name="name" class="form-control" placeholder="Full Name" required>
        </div>
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
        </div>
        <div class="mb-4">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>

        <button type="submit" class="btn btn-success shadow">REGISTER NOW</button>
    </form>

    <div class="text-center mt-3 small">
        Already have an account? <a href="<?= base_url('/login') ?>" style="color:#764ba2; font-weight:600; text-decoration:none;">Login</a>
    </div>
</div>

</body>
</html>