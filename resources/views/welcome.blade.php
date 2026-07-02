<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Reputation Passport — Kenya</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

{{-- Navbar --}}
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="/">
            Digital Reputation Passport
        </a>
        <div class="ms-auto d-flex gap-2">
            <a href="{{ route('login') }}"
               class="btn btn-outline-light btn-sm">
                Login
            </a>
            <a href="{{ route('register') }}"
               class="btn btn-success btn-sm">
                Get Started
            </a>
        </div>
    </div>
</nav>

{{-- Hero Section --}}
<div class="hero-section">
    <div class="container">
        <h1>Digital Reputation Passport</h1>
        <p class="lead mb-4">
            Kenya's trusted platform for informal workers to build,
            own and share their verified reputation.
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ route('register') }}"
               class="btn btn-light btn-lg fw-semibold px-4">
                Create My Passport
            </a>
            <a href="{{ route('login') }}"
               class="btn btn-outline-light btn-lg px-4">
                Login
            </a>
        </div>
    </div>
</div>

{{-- How it Works --}}
<div class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">How It Works</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <h5 class="fw-bold mt-3">Step 1 — Register</h5>
                    <p class="text-muted">
                        Create your free account as a worker or employer.
                        Verify your Kenyan phone number via OTP.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <h5 class="fw-bold mt-3">Step 2 — Build Reputation</h5>
                    <p class="text-muted">
                        Get reviewed by employers after each job.
                        Earn credentials and watch your Trust Score grow.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <h5 class="fw-bold mt-3">Step 3 — Share Your Passport</h5>
                    <p class="text-muted">
                        Share your unique passport link with any employer.
                        Let your verified reputation speak for itself.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Who it is for --}}
<div class="py-5 bg-white">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Who Is It For?</h2>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <h4 class="fw-bold">Informal Workers</h4>
                        <p class="text-muted">
                            Mama Fua, boda boda riders, artisans,
                            food vendors, domestic workers — anyone
                            in Kenya's informal economy who deserves
                            a trusted, portable reputation they own.
                        </p>
                        <a href="{{ route('register') }}"
                           class="btn btn-success">
                            Create My Passport
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <h4 class="fw-bold">Employers and Households</h4>
                        <p class="text-muted">
                            Find pre-vetted workers with verified
                            track records. Write honest reviews,
                            issue credentials, and build a reliable
                            workforce you can trust.
                        </p>
                        <a href="{{ route('register') }}"
                           class="btn btn-success">
                            Find Workers
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Footer --}}
<footer class="site-footer">
    Digital Reputation Passport &copy; {{ date('Y') }} &middot;
    Strathmore University BBIT Capstone
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/js/bootstrap.bundle.min.js">
</script>
</body>
</html>