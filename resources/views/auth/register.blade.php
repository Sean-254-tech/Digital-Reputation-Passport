@extends('layouts.app')
@section('title', 'Register — Digital Reputation Passport')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h3 class="card-title mb-1 fw-bold">
                    Create your Passport
                </h3>
                <p class="text-muted mb-4">
                    Join Kenya's trusted reputation network
                </p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    {{-- Full Name --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name</label>
                        <input type="text" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="e.g. Jane Wanjiku"
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               placeholder="jane@example.com"
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Phone Number
                            <small class="text-muted fw-normal">(Kenyan number)</small>
                        </label>
                        <input type="text" name="phone"
                               class="form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone') }}"
                               placeholder="+254700000000"
                               required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Role --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">I am a...</label>
                        <select name="role"
                                class="form-select @error('role') is-invalid @enderror"
                                id="roleSelect" required>
                            <option value="">Select your role</option>
                            <option value="worker"
                                {{ old('role') === 'worker' ? 'selected' : '' }}>
                                Worker (looking for work)
                            </option>
                            <option value="employer"
                                {{ old('role') === 'employer' ? 'selected' : '' }}>
                                Employer (hiring workers)
                            </option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Work Category -- only shown if Worker is selected --}}
                    <div class="mb-3" id="categoryDiv" style="display:none">
                        <label class="form-label fw-semibold">Work Category</label>
                        <select name="work_category"
                                class="form-select @error('work_category') is-invalid @enderror">
                            <option value="">Select your trade</option>
                            <option value="artisan">
                                Artisan (plumber, electrician, carpenter)
                            </option>
                            <option value="domestic">
                                Domestic Worker (Mama Fua, househelp)
                            </option>
                            <option value="boda_boda">
                                Boda Boda Rider
                            </option>
                            <option value="retail">
                                Retail / Hawker
                            </option>
                            <option value="construction">
                                Construction Worker
                            </option>
                            <option value="food_vendor">
                                Food Vendor
                            </option>
                            <option value="other">
                                Other
                            </option>
                        </select>
                        @error('work_category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Minimum 8 characters"
                               required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Confirm Password --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Confirm Password</label>
                        <input type="password" name="password_confirmation"
                               class="form-control"
                               placeholder="Repeat your password"
                               required>
                    </div>

                    <button type="submit"
                            class="btn btn-success w-100 py-2 fw-semibold">
                        Create My Passport
                    </button>
                </form>

                <hr>
                <p class="text-center text-muted mb-0">
                    Already have an account?
                    <a href="{{ route('login') }}">Log in here</a>
                </p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Show work category dropdown when Worker role is selected
    document.getElementById('roleSelect').addEventListener('change', function() {
        const categoryDiv = document.getElementById('categoryDiv');
        categoryDiv.style.display = this.value === 'worker' ? 'block' : 'none';
    });

    // Show on page load if worker was previously selected after a validation error
    window.addEventListener('load', function() {
        const role = document.getElementById('roleSelect').value;
        if (role === 'worker') {
            document.getElementById('categoryDiv').style.display = 'block';
        }
    });
</script>
@endpush
@endsection