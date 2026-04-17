<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users | Sari-Store</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Re-use the CSS from your dashboard here or put it in a global file -->
    <style>
        /* ... paste the CSS from the dashboard here ... */
        /* (Same sidebar/wrapper CSS as before) */
        #wrapper { display: flex; width: 100%; }
        #sidebar { min-width: 250px; background: linear-gradient(180deg, #667eea 0%, #764ba2 100%); color: #fff; min-height: 100vh; }
        #sidebar ul li a { padding: 12px 25px; display: block; color: rgba(255,255,255,0.8); text-decoration: none; }
        #sidebar ul li.active { background: rgba(0,0,0,0.1); }
        #content { width: 100%; }
    </style>
</head>
<body>

<div id="wrapper">
    <!-- REUSABLE SIDEBAR -->
    <?= view('theme/sidebar') ?>

    <div id="content">
        <div class="p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold">User Management</h2>
                <a href="<?= base_url('admin/users/create') ?>" class="btn btn-primary shadow-sm">
                    <i class="fas fa-plus me-1"></i> Add New User
                </a>
            </div>

            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Name</th>
                                <th>Email</th>
                                <th>Created At</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($users as $user): ?>
                            <tr>
                                <td class="ps-4 fw-medium"><?= $user['name'] ?></td>
                                <td><?= $user['email'] ?></td>
                                <td><?= date('M d, Y', strtotime($user['created_at'])) ?></td>
                                <td class="text-center">
                                    <a href="<?= base_url('admin/users/edit/'.$user['id']) ?>" class="btn btn-sm btn-info text-white me-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?= base_url('admin/users/delete/'.$user['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>