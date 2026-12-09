<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - MentalUX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="icon" href="{{ asset('/logo.png') }}" type="image/x-icon">
</head>
<body class="bg-light">

    @include('navbar')

    <div class="container" style="margin-top: 120px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-dark">Admin Dashboard</h2>
                <p class="text-muted">Manage users, psychologists, and platform content.</p>
            </div>
            <div class="text-end">
                <span class="badge bg-primary p-2">Admin Mode</span>
                
                <h5 class="mt-2 mb-0">{{ auth()->user()->name ?? auth()->user()->username }}</h5>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3 border-start border-4 border-primary">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3 text-primary">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0">Total Users</h6>
                            <h3 class="fw-bold mb-0">{{ $totalUsers }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3 border-start border-4 border-success">
                    <div class="d-flex align-items-center">
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle me-3 text-success">
                            <i class="fas fa-user-md fa-2x"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0">Psychologists</h6>
                            <h3 class="fw-bold mb-0">{{ $totalPsychologists }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3 border-start border-4 border-warning">
                    <div class="d-flex align-items-center">
                        <div class="bg-warning bg-opacity-10 p-3 rounded-circle me-3 text-warning">
                            <i class="fas fa-calendar-check fa-2x"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-0">Total Sessions</h6>
                            <h3 class="fw-bold mb-0">{{ $totalSessions }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <h4 class="fw-bold mb-3">Management Tools</h4>
        <div class="row g-3">
            <div class="col-md-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title fw-bold"><i class="fas fa-user-check me-2 text-primary"></i> Verify Psychologists</h5>
                        <p class="card-text text-muted small">Check new applications and approve licenses.</p>
                        <a href="{{ route('admin.verifications') }}">
                            <button class="btn btn-outline-primary btn-sm">Manage Applications</button>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title fw-bold"><i class="fas fa-users-cog me-2 text-info"></i> Manage Accounts</h5>
                        <p class="card-text text-muted small">Manage psychologist, customer, and admin accounts with filters.</p>
                        <a href="{{ route('admin.accounts') }}">
                            <button class="btn btn-outline-info btn-sm">Manage Accounts</button>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title fw-bold"><i class="fas fa-file-alt me-2 text-success"></i> Content & Articles</h5>
                        <p class="card-text text-muted small">Add new education articles or manage videos.</p>
                        <a href="{{ route('admin.articles') }}">
                            <button class="btn btn-outline-success btn-sm">Manage Articles</button>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <h5 class="card-title fw-bold mb-0"><i class="fas fa-calendar-times me-2 text-danger"></i> Cancel Requests</h5>
                            @if(!empty($pendingCancellations) && $pendingCancellations > 0)
                                <span class="badge bg-danger rounded-pill">{{ $pendingCancellations }}</span>
                            @endif
                        </div>
                        <p class="card-text text-muted small mt-2">Review customer booking cancellation reasons and approve or reject.</p>
                        <a href="{{ route('admin.cancellations') }}">
                            <button class="btn btn-outline-danger btn-sm">Review Requests</button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-5 text-center">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-danger text-decoration-none fw-bold bg-transparent border-0">
                    <i class="fas fa-sign-out-alt"></i> Logout from Admin
                </button>
            </form>
        </div>
    </div>

    @include('footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="public/js/script.js"></script>
</body>
</html>