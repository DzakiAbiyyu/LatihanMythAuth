<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Sidebar</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet" />

    <link rel="stylesheet" href="<?= base_url('style/adminCss.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #f9fafb;
        display: flex;
    }

    .sidebar {
        width: 250px;
        background: white;
        border-right: 1px solid #ddd;
        height: 100vh;
        padding: 20px 0;
        position: fixed;
        box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
    }

    .sidebar h1 {
        text-align: center;
        font-size: 20px;
        margin-bottom: 30px;
        color: #333;
    }

    .sidebar button {
        display: flex;
        align-items: center;
        width: 100%;
        padding: 12px 20px;
        border: none;
        background: none;
        font-size: 14px;
        cursor: pointer;
        color: #555;
        transition: all 0.3s ease;
        text-align: left;
    }

    .sidebar .buttonAdmin:hover {
        background: #f1f5f9;
        color: #3b82f6;
    }

    .sidebar .buttonAdmin.active {
        background: #3b82f6;
        color: white;
        border-left: 4px solid #1d4ed8;
    }

    .sidebar i {
        margin-right: 12px;
        width: 16px;
    }

    .main-content {
        margin-left: 250px;
        padding: 20px;
        flex: 1;
        min-height: 100vh;
    }

    .mobile-toggle {
        display: none;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
            transition: transform 0.3s ease;
            z-index: 1000;
        }

        .sidebar.open {
            transform: translateX(0);
        }

        .main-content {
            margin-left: 0;
        }

        .mobile-toggle {
            display: block;
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1001;
            background: #3b82f6;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 6px;
            cursor: pointer;
        }
    }
    </style>
</head>

<body>
    <button class="mobile-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    <div class="sidebar" id="sidebar">
        <h1>Admin Panel</h1>
        <button class="buttonAdmin" onclick="window.location.href='<?= base_url('/admin'); ?>'">
            <i class="fas fa-chart-line"></i> Dashboard
        </button>
        <button class="buttonAdmin" onclick="window.location.href='<?= base_url('/konten'); ?>'">
            <i class="fas fa-file-alt"></i> Manajemen Konten
        </button>
        <button class="buttonAdmin">
            <i class="fas fa-users"></i> Pengguna
        </button>
        <button class="buttonAdmin">
            <i class="fas fa-box"></i> Produk
        </button>
        <button class="buttonAdmin">
            <i class="fas fa-shopping-cart"></i> Pesanan
        </button>
        <button class="buttonAdmin">
            <i class="fas fa-chart-pie"></i> Analitik
        </button>
        <button class="buttonAdmin">
            <i class="fas fa-credit-card"></i> Pembayaran
        </button>
        <button class="buttonAdmin">
            <i class="fas fa-cog"></i> Pengaturan
        </button>
    </div>

    <div class="main-content">
        <div id="dashboard" class="page active">
            <?= $this->renderSection('content') ?>
        </div>
    </div>

    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script> -->
    <!-- <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script> -->
    <!-- <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script> -->

    <script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('open');
    }

    const buttons = document.querySelectorAll('.buttonAdmin');

    buttons.forEach(button => {
        // ambil URL tujuan dari onclick
        const target = button.getAttribute('onclick');
        if (target && window.location.href.includes(target.match(/'([^']+)'/)[1])) {
            button.classList.add('active');
        }
    });

    // Tutup sidebar jika klik di luar sidebar pada mobile
    document.addEventListener('click', function(event) {
        const sidebar = document.getElementById('sidebar');
        const toggle = document.querySelector('.mobile-toggle');

        if (window.innerWidth <= 768 &&
            !sidebar.contains(event.target) &&
            !toggle.contains(event.target)) {
            sidebar.classList.remove('open');
        }
    });
    </script>
    <!-- <script src="https://code.jquery.com/jquery-3.7.1.min.js" -->
    <!-- integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script> -->
    <script src="/js/admin.js"></script>
</body>

</html>