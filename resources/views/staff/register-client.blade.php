@extends('layouts.app')

@section('title', 'Register New Client')

@section('sidebar')
    @include('staff.sidebar')
@endsection

@section('content')
<section class="hero-card">
    <div class="hero-row">
        <div>
            <h1 class="hero-title">Register New Client</h1>
            <p class="hero-copy">Add a new pet owner to the system.</p>
        </div>
    </div>
</section>

<section class="card" style="max-width: 600px; margin: 0 auto;">
    <div class="surface-header">
        <h2>Client Registration</h2>
    </div>

    @if($errors->any())
        <div style="padding: 1rem; background: #fee2e2; border-radius: 0.375rem; margin-bottom: 1rem; border-left: 4px solid #ef4444;">
            <p style="color: #991b1b; margin: 0; font-weight: 600;">Please fix the errors below:</p>
            <ul style="margin: 0.5rem 0 0 0; padding-left: 1.5rem; color: #991b1b;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('staff.store-client') }}" method="POST">
        @csrf

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Full Name *</label>
            <input type="text" name="full_name" value="{{ old('full_name') }}" required
                style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem;">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Email *</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem;">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Contact Number</label>
            <input type="text" name="contact_no" value="{{ old('contact_no') }}"
                style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem;">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label for="address" style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Address</label>
            <textarea id="address" name="address" rows="3"
                style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem;">{{ old('address') }}</textarea>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Password *</label>
            <div class="password-field">
                <input type="password" id="staff_password" name="password" autocomplete="new-password" required
                    style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem;">
                <button type="button" class="password-toggle" data-password-toggle="staff_password" aria-controls="staff_password" aria-label="Show password" title="Show password"><svg class="eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"></path><circle cx="12" cy="12" r="2.5"></circle></svg><svg class="eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3l18 18"></path><path d="M10.6 6.2A9.8 9.8 0 0 1 12 6c6 0 9.5 6 9.5 6a16 16 0 0 1-2.1 2.8"></path><path d="M6.6 6.6C4 8.4 2.5 12 2.5 12s3.5 6 9.5 6c1.2 0 2.3-.2 3.3-.6"></path></svg></button>
            </div>
            <small style="color: #6b7280;">Minimum 6 characters</small>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Confirm Password *</label>
            <div class="password-field">
                <input type="password" id="staff_password_confirmation" name="password_confirmation" autocomplete="new-password" required
                    style="width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem;">
                <button type="button" class="password-toggle" data-password-toggle="staff_password_confirmation" aria-controls="staff_password_confirmation" aria-label="Show password" title="Show password"><svg class="eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"></path><circle cx="12" cy="12" r="2.5"></circle></svg><svg class="eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3l18 18"></path><path d="M10.6 6.2A9.8 9.8 0 0 1 12 6c6 0 9.5 6 9.5 6a16 16 0 0 1-2.1 2.8"></path><path d="M6.6 6.6C4 8.4 2.5 12 2.5 12s3.5 6 9.5 6c1.2 0 2.3-.2 3.3-.6"></path></svg></button>
            </div>
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary">Register Client</button>
            <a href="{{ route('staff.clients') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</section>
@endsection
