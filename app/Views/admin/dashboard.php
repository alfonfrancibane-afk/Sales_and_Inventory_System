<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Sari-Store Pro</title>
    <!-- Google Fonts & CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --sidebar-color: #2c3e50;
            --accent-color: #764ba2;
            --bg-light: #f8f9fc;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
            overflow-x: hidden;
        }
        /* Sidebar Styles (Shared with theme/sidebar.php) */
        #wrapper { display: flex; width: 100%; }
        #sidebar {
            min-width: 250px;
            max-width: 250px;
            min-height: 100vh;
            background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            transition: all 0.3s;
        }
        #sidebar .sidebar-header { padding: 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        #sidebar ul.components { padding: 20px 0; }
        #sidebar ul li a {
            padding: 12px 25px;
            display: block;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: 0.3s;
        }
        #sidebar ul li a:hover { background: rgba(255,255,255,0.1); color: #fff; }
        #sidebar ul li.active > a { background: rgba(0,0,0,0.1); color: #fff; font-weight: 600; }

        /* Content Styles */
        #content { width: 100%; padding: 0; }
        .top-navbar {
            background: #fff;
            padding: 15px 30px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .main-container { padding: 30px; }

        /* Card Styles */
        .stat-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: transform 0.3s;
            overflow: hidden;
        }
        .stat-card:hover { transform: translateY(-5px); }
        .card-icon {
            font-size: 2.5rem;
            opacity: 0.3;
            position: absolute;
            right: 20px;
            bottom: 10px;
        }
        .border-left-primary { border-left: 5px solid #4e73df; }
        .border-left-success { border-left: 5px solid #1cc88a; }
        .border-left-warning { border-left: 5px solid #f6c23e; }
    </style>
</head>
<body>

<div id="wrapper">
    <!-- NEW: Reusable Sidebar Component -->
    <?= view('theme/sidebar') ?>

    <!-- Page Content -->
    <div id="content">
        <!-- Top Navbar -->
        <nav class="top-navbar">
            <h5 class="m-0 text-muted">Admin Panel</h5>
            <div class="d-flex align-items-center">
                <span class="me-3 fw-medium text-capitalize">Welcome, <?= session()->get('user_name') ?></span>
                <a href="<?= base_url('/logout') ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                    <i class="fas fa-sign-out-alt me-1"></i> Logout
                </a>
            </div>
        </nav>

        <div class="main-container">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800 fw-bold">Store Overview</h1>
                <button class="btn btn-primary shadow-sm"><i class="fas fa-download me-2"></i>Generate Report</button>
            </div>

            <!-- Content Row -->
            <div class="row">
                <!-- Total Products Card -->
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card stat-card border-left-primary h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1 small">Total Products</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">124 Items</div>
                                </div>
                                <i class="fas fa-boxes card-icon text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Today's Sales Card -->
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card stat-card border-left-success h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1 small">Today's Sales</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">₱2,450.00</div>
                                </div>
                                <i class="fas fa-cash-register card-icon text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Low Stock Card -->
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card stat-card border-left-warning h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1 small">Low Stock Alert</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">8 Products</div>
                                </div>
                                <i class="fas fa-exclamation-triangle card-icon text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity Placeholder -->
            <div class="card stat-card mt-4">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Sales Transactions</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Item</th>
                                    <th>Qty</th>
                                    <th>Total</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#TRX-001</td>
                                    <td>Canned Goods (Sardines)</td>
                                    <td>2</td>
                                    <td>₱40.00</td>
                                    <td>10:30 AM</td>
                                </tr>
                                <tr>
                                    <td>#TRX-002</td>
                                    <td>Instant Noodles</td>
                                    <td>5</td>
                                    <td>₱75.00</td>
                                    <td>11:15 AM</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>