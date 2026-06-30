<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!-- বুটস্ট্র্যাপ এবং ফন্ট-অসাম লোড করা হলো -->
    <link href="https://jsdelivr.net" rel="stylesheet">
    <link rel="stylesheet" href="https://cloudflare.com">
</head>

<body class="bg-light">

    <div class="d-flex">
        <!-- ⬅️ সাইডবার / লেফটবার -->
        <div class="bg-dark text-white p-3 min-vh-100 shadow" style="width: 260px;">
            <div class="py-2 border-bottom border-secondary mb-3">
                <h4 class="text-center text-info mb-0"><i class="fas fa-user-shield me-2"></i>Admin Panel</h4>
            </div>
            <ul class="nav flex-column gap-2">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link text-white bg-primary rounded px-3 py-2">
                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item mt-4">
                    <!-- লগআউট ফর্ম -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="nav-link text-danger border-0 bg-transparent px-3 py-2 w-100 text-start">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>

        <!-- ডানদিকের মূল অংশ -->
        <div class="flex-grow-1 d-flex flex-column min-vh-100">

            <!-- ⬆️ টপবার -->
            <nav class="navbar navbar-expand navbar-light bg-white shadow-sm px-4 py-3 justify-content-between">
                <button class="btn btn-light d-md-none" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="ms-auto d-flex align-items-center gap-3">
                    <span class="text-secondary"><i class="fas fa-user-circle me-1"></i> Welcome,
                        <strong>{{ auth()->user()->name }}</strong></span>
                </div>
            </nav>

            <!-- 📥 মূল টেবিল বা কন্টেন্ট এখানে এসে বসবে -->
            <main class="p-4 flex-grow-1">
                @yield('content')
            </main>

            <!-- ⬇️ ফুটার -->
            <footer class="bg-white text-center py-3 border-top mt-auto text-secondary shadow-sm">
                <p class="mb-0">&copy; {{ date('Y') }} Visaway Consultancy. All rights reserved.</p>
            </footer>

        </div>
    </div>

    <!-- বুটস্ট্র্যাপ জেএস লোড করা হলো -->
    <script src="https://jsdelivr.net"></script>
</body>

</html>
