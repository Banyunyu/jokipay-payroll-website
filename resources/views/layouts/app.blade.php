<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'JokiPay - Payroll Joki Game')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root { --primary-color: #1a2a4f; }
        body { font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f5; }
        .navbar { background: var(--primary-color) !important; }
        .btn-primary { background: var(--primary-color); border: none; }
        .btn-primary:hover { background: #0f1a33; }
        .card-header { background: var(--primary-color); color: white; }
        .table thead th { background: var(--primary-color); color: white; }
        .stat-card { background: white; border-radius: 10px; padding: 20px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .stat-card i { font-size: 2.5rem; color: var(--primary-color); }
        .footer { background: var(--primary-color); color: white; padding: 20px 0; margin-top: 50px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="fas fa-gamepad me-2"></i> JokiPay
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('jokis.index') }}"><i class="fas fa-users"></i> Jokis</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('orders.index') }}"><i class="fas fa-shopping-cart"></i> Orders</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('leaderboard') }}"><i class="fas fa-trophy"></i> Leaderboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('payouts.index') }}"><i class="fas fa-money-bill-wave"></i> Payouts</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('workers.index') }}"><i class="fas fa-hard-hat me-1"></i> Workers
    </a>
</li>
                </ul>
            </div>
        </div>
    </nav>
    
    <main class="py-4">
        <div class="container">
            @yield('content')
        </div>
    </main>
    
    <footer class="footer">
        <div class="container text-center">
            <p>&copy; 2024 JokiPay - Payroll System for Game Boosters</p>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
