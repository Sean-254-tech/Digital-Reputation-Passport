@extends('layouts.app')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Digital Reputation Passport')</title>

    {{-- Bootstrap 5 CSS --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/css/bootstrap.min.css">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11/font/bootstrap-icons.min.css">

    {{-- Our custom stylesheet --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @stack('styles')
</head>
<body>

{{-- NAVBAR --}}
@auth
<nav class="navbar navbar-expand-lg navbar-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            Digital Reputation Passport
        </a>
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">

                @if(auth()->user()->isWorker())
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('worker.dashboard') }}">
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('worker.passport') }}">
                            My Passport
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('worker.profile.edit') }}">
                            Edit Profile
                        </a>
                    </li>

                @elseif(auth()->user()->isEmployer())
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('employer.dashboard') }}">
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('employer.search') }}">
                            Find Workers
                        </a>
                    </li>

                @elseif(auth()->user()->isAdmin())
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">
                            Admin
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.users.index') }}">
                            Users
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.reports') }}">
                            Reports
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.audit') }}">
                            Audit Log
                        </a>
                    </li>
                @endif

            </ul>

            {{-- Right side of navbar --}}
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <span class="nav-link text-light opacity-75">
                        {{ auth()->user()->name }}
                    </span>
                </li>
                <li class="nav-item">
                    <form action="{{ route('logout') }}"
                          method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-sm btn-outline-light ms-2">
                            Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>
@endauth

{{-- MAIN CONTENT AREA --}}
<main class="py-2">
    <div class="container">

        {{-- Success message --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show"
                 role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Error messages --}}
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show"
                 role="alert">
                <ul class="mb-0 mt-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Info message --}}
        @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show"
                 role="alert">
                {{ session('info') }}
                <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Each page's unique content goes here --}}
        @yield('content')

    </div>
</main>

{{-- Bootstrap 5 JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/js/bootstrap.bundle.min.js">
</script>

{{-- Alpine.js for small interactive elements --}}
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3/dist/cdn.min.js" defer></script>

@stack('scripts')
</body>
</html>