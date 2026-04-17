<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User | Sari-Store Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fc; }
        #wrapper { display: flex; width: 100%; }
        #sidebar { min-width: 250px; max-width: 250px; background: linear-gradient(180deg, #667eea 0%, #764ba2 100%); color: #fff; min-height: 100vh; }
        #content { width: 100%; }
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .form-control { border-radius: 10px; padding: 12px; }
        .btn-success { background: #1cc88a; border: none; padding: 12px; border-radius: 10px; font-weight: 600; }
    </style>
</head>
<body>

<div id="wrapper">
    <!-- Reusable Sidebar -->
    <?= view('theme/sidebar') ?>

    <div id="content">
        <div class="container-fluid p-4">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    
                    <!-- Alert Messages -->
                    <?php if(session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger shadow-sm border-0 rounded-3">
                            <i class="fas fa-exclamation-circle me-2"></i> <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>

                    <div class="card p-4 mt-4">
                        <div class="text-center mb-4">
                            <div class="bg-light d-inline-block p-3 rounded-circle mb-3">
                                <i class="fas fa-user-edit fa-2x text-success"></i>
                            </div>
                            <h4 class="fw-bold">Update User Profile</h4>
                            <p class="text-muted small">Modifying details for: <b><?= $user['name'] ?></b></p>
                        </div>
                        
                        <!-- Form Action uses the ID -->
                        <form action="<?= base_url('admin/users/update/'.$user['id']) ?>" method="post">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Full Name</label>
                                <input type="text" name="name" class="form-control" value="<?= $user['name'] ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Email Address</label>
                                <input type="email" name="email" class="form-control" value="<?= $user['email'] ?>" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-muted">New Password <span class="fw-normal text-danger">(Leave blank to keep current)</span></label>
                                <input type="password" name="password" class="form-control" placeholder="••••••••">
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success shadow-sm text-uppercase">Apply Changes</button>
                                <a href="<?= base_url('admin/users') ?>" class="btn btn-light rounded-3">Go Back</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>