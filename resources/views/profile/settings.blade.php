@extends('layouts.app')

@section('title', 'Profile Settings')

@section('sidebar')
    @if (auth()->user()->isSuperAdmin())
        <a href="{{ route('super-admin.dashboard') }}" class="sidebar-item">Dashboard</a>
    @elseif (auth()->user()->hasRole('vet'))
        <a href="{{ route('vet.dashboard') }}" class="sidebar-item">Dashboard</a>
    @elseif (auth()->user()->hasRole('owner'))
        <a href="{{ route('pet-owner.dashboard') }}" class="sidebar-item">Dashboard</a>
    @elseif (auth()->user()->hasRole('staff'))
        <a href="{{ route('staff.dashboard') }}" class="sidebar-item">Dashboard</a>
    @elseif (auth()->user()->hasRole('admin'))
        <a href="{{ route('admin.dashboard') }}" class="sidebar-item">Dashboard</a>
    @endif

    <a href="{{ route('profile.settings') }}" class="sidebar-item active">Profile Settings</a>
@endsection

@section('content')
    <section class="hero-card">
        <div class="hero-row">
            <div>
                <h1 class="hero-title">Profile Settings</h1>
                <p class="hero-copy">
                    Update your account details and keep your clinic contact information current.
                </p>
            </div>
        </div>
    </section>

    @if (session('success'))
        <div class="alert alert-info">
            {{ session('success') }}
        </div>
    @endif

    <section class="card">
        <div class="surface-header">
            <div>
                <h2>Account Details</h2>
                <p class="section-copy">Save your basic profile information and optionally set a new password.</p>
            </div>
        </div>

        <form action="{{ route('profile.settings.update') }}" method="POST" class="stack">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="field">
                    <label class="field-label" for="full_name">Full Name</label>
                    <input id="full_name" name="full_name" type="text" class="field-control" value="{{ old('full_name', $user->full_name) }}" required>
                    @error('full_name')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="field-label" for="email">Email Address</label>
                    <input id="email" name="email" type="email" class="field-control" value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="field-label" for="contact_no">Phone Number</label>
                    <input id="contact_no" name="contact_no" type="text" class="field-control" value="{{ old('contact_no', $user->contact_no) }}">
                    @error('contact_no')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="field-label" for="address">Address</label>
                    <textarea id="address" name="address" class="field-control" rows="3">{{ old('address', $user->address) }}</textarea>
                    @error('address')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="form-grid">
                <div class="field">
                    <label class="field-label" for="password">New Password</label>
                    <div class="password-field">
                        <input id="password" name="password" type="password" class="field-control" autocomplete="new-password" placeholder="Leave blank to keep your current password">
                        <button type="button" class="password-toggle" data-password-toggle="password" aria-controls="password" aria-label="Show password" title="Show password"><svg class="eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"></path><circle cx="12" cy="12" r="2.5"></circle></svg><svg class="eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3l18 18"></path><path d="M10.6 6.2A9.8 9.8 0 0 1 12 6c6 0 9.5 6 9.5 6a16 16 0 0 1-2.1 2.8"></path><path d="M6.6 6.6C4 8.4 2.5 12 2.5 12s3.5 6 9.5 6c1.2 0 2.3-.2 3.3-.6"></path></svg></button>
                    </div>
                    @error('password')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="field-label" for="password_confirmation">Confirm New Password</label>
                    <div class="password-field">
                        <input id="password_confirmation" name="password_confirmation" type="password" class="field-control" autocomplete="new-password" placeholder="Repeat the new password">
                        <button type="button" class="password-toggle" data-password-toggle="password_confirmation" aria-controls="password_confirmation" aria-label="Show password" title="Show password"><svg class="eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"></path><circle cx="12" cy="12" r="2.5"></circle></svg><svg class="eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3l18 18"></path><path d="M10.6 6.2A9.8 9.8 0 0 1 12 6c6 0 9.5 6 9.5 6a16 16 0 0 1-2.1 2.8"></path><path d="M6.6 6.6C4 8.4 2.5 12 2.5 12s3.5 6 9.5 6c1.2 0 2.3-.2 3.3-.6"></path></svg></button>
                    </div>
                </div>
            </div>

            <div class="action-row">
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </section>
@endsection
