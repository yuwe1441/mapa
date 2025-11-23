@extends('layouts.main')

@section('title', 'Register User - WCPU Admin')

@section('content')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin_register_user_optimized.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header-behavior.css') }}">
@endpush

        <header class="top-header">
            <div class="header-left">
                <h2>Register User</h2>
            </div>
            <div class="header-right">
                @include('components.admin-notifications')
                <div class="user-menu">
                    {{-- <img src="{{ asset('images/owes.jpg') }}" alt="Admin Avatar"> --}}
                    <div class="user-info" style="margin-top: -25px;">
                        <span class="user-name">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span>
                        <span class="user-role">{{ Auth::user()->position }}</span>
                    </div>
                </div>
            </div>
        </header>
        
        <!-- Mobile/Tablet Page Title -->
        <h2 class="page-title-mobile">Register User</h2>
        <h2 class="dashboard-title">User Registration</h2>
        
        <div class="card" style="background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); overflow: hidden; margin-top: 20px;">
            <div class="card-header" style="background: #6a1b9a; color: white; padding: 15px 25px; border-bottom: 1px solid rgba(255,255,255,0.1);">
                <h3 style="margin: 0; font-size: 1.1rem; font-weight: 600; display: flex; align-items: center;">
                    <i class="fas fa-user-plus" style="margin-right: 8px;"></i>
                    New User Information
                </h3>
            </div>
            <div class="card-body" style="padding: 25px;">
            
            <form id="registrationForm" action="{{ route('api.users.store') }}" method="POST" enctype="multipart/form-data" style="margin: 0;">
                @csrf
                    <!-- User Profile Section -->
                    <div class="form-section">
                        <h4 class="section-title">
                            <i class="fas fa-user-circle"></i>
                            User Profile
                        </h4>
                        
                        <div class="form-row" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 20px;">
                            <div class="form-group">
                                <label for="first-name" style="display: block; margin-bottom: 8px; font-weight: 500; color: #555; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">First Name</label>
                                <input type="text" id="first-name" name="first_name" class="form-control" required style="width: 100%; padding: 10px 12px; border: 1px solid #e0e0e0; border-radius: 6px; font-size: 0.9rem; transition: all 0.3s ease; background-color: #f9f9f9;" value="{{ old('first_name') }}">
                            </div>
                                                     
                            <div class="form-group">
                                <label for="last-name" style="display: block; margin-bottom: 8px; font-weight: 500; color: #555; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">Last Name</label>
                                <input type="text" id="last-name" name="last_name" class="form-control" required style="width: 100%; padding: 10px 12px; border: 1px solid #e0e0e0; border-radius: 6px; font-size: 0.9rem; transition: all 0.3s ease; background-color: #f9f9f9;" value="{{ old('last_name') }}">
                            </div>
                            
                            <div class="form-group">
                                <label for="username" style="display: block; margin-bottom: 8px; font-weight: 500; color: #555; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Username or Email
                                </label>
                                <input type="text" id="username" name="username" class="form-control" required
                                    style="width: 100%; padding: 10px 12px; border: 1px solid #e0e0e0; border-radius: 6px; font-size: 0.9rem; transition: all 0.3s ease; background-color: #f9f9f9;"
                                    value="{{ old('username') }}"
                                    placeholder="Enter username or email address">
                                <small class="form-text" style="font-size: 0.75rem; color: #6c757d; margin-top: 4px;">
                                    This will be used as the login username. You may enter an email address or a username.
                                </small>
                            </div>
                            
                        </div>
                        
                        
                    </div>
                    
                    <!-- Account Information Section -->
                    <div class="form-section">
                        <h4 class="section-title">
                            <i class="fas fa-shield-alt"></i>
                            Account Information
                        </h4>
                        
                        <div class="form-row" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 20px;">
                            <div class="form-group">
                                <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #555; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Position
                                </label>
                                <div style="display: flex; gap: 20px;">
                                    <label style="display: flex; align-items: center; gap: 8px;">
                                        <input type="radio" name="position" value="Administrator" {{ old('position') == 'Administrator' ? 'checked' : '' }} required>
                                        Administrator
                                    </label>
                                    <label style="display: flex; align-items: center; gap: 8px;">
                                        <input type="radio" name="position" value="Desk Officer" {{ old('position') == 'Desk Officer' ? 'checked' : '' }} required>
                                        Desk Officer
                                    </label>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="department" style="display: block; margin-bottom: 8px; font-weight: 500; color: #555; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">Department</label>
                                <input type="text" id="department" name="department" class="form-control" required 
                                    style="width: 100%; padding: 10px 12px; border: 1px solid #e0e0e0; border-radius: 6px; font-size: 0.9rem; transition: all 0.3s ease; background-color: #f9f9f9;"
                                    value="{{ old('department') }}">
                            </div>
                        </div>
                        
                        <div class="form-row" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 20px;">
                            
                            <div class="form-group">
                                <label for="barangay" style="display: block; margin-bottom: 8px; font-weight: 500; color: #555; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">Assigned Barangay</label>
                                <div class="custom-select-wrapper" style="position: relative; width: 100%;">
                                    <select id="barangay" name="barangay" class="form-control" required style="width: 100%; padding: 10px 40px 10px 12px; border: 1px solid #e0e0e0; border-radius: 6px; font-size: 0.9rem; background-color: #fff; cursor: pointer; -webkit-appearance: none; -moz-appearance: none; appearance: none; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                                        <option value="">Select Barangay</option>
                                        @foreach([
                                            'Acacia', 'Adlas', 'Anahaw I', 'Anahaw II', 'Balite I', 'Balite II',
                                            'Balubad', 'Banaba', 'Batas', 'Biga I', 'Biga II', 'Biluso', 'Bucal',
                                            'Buho', 'Bulihan', 'Cabangaan', 'Carmen', 'Hoyo', 'Hukay', 'Iba',
                                            'Inchican', 'Ipil I', 'Ipil II', 'Kalubkob', 'Kaong', 'Lalaan I',
                                            'Lalaan II', 'Litlit', 'Lucsuhin', 'Lumil', 'Maguyam', 'Malabag',
                                            'Malaking Tatia o', 'Mataas na Burol', 'Munting Ilog', 'Narra I',
                                            'Narra II', 'Narra III', 'Paligawan', 'Pasong Langka', 'Poblacion I',
                                            'Poblacion II', 'Poblacion III', 'Poblacion IV', 'Poblacion V',
                                            'Pooc I', 'Pooc II', 'Pulong Bunga', 'Pulong Saging',
                                            'Puting Kahoy', 'Sabutan', 'San Miguel I', 'San Miguel II',
                                            'San Vicente I', 'San Vicente II', 'Santol', 'Tartaria', 'Tibig',
                                            'Toledo', 'Tubuan I', 'Tubuan II', 'Tubuan III', 'Ulat', 'Yakal'
                                        ] as $barangay)
                                            <option value="{{ $barangay }}" {{ old('barangay') == $barangay ? 'selected' : '' }}>{{ $barangay }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-row" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 20px;">
                            <div class="form-group">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                    <label for="password" style="font-weight: 500; color: #555; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; margin: 0;">Password</label>
                                    <button type="button" class="toggle-password" data-target="#password" style="background: none; border: none; color: #6a1b9a; font-size: 0.8rem; cursor: pointer; display: flex; align-items: center; gap: 4px;">
                                        <i class="far fa-eye"></i> Show
                                    </button>
                                </div>
                                <div style="position: relative;">
                                    <input type="password" id="password" name="password" class="form-control" required style="padding-right: 40px;" autocomplete="new-password">
                                    <div id="password-requirements" style="margin-top: 8px; font-size: 0.8rem; color: #666; display: none;">
                                        <div id="req-length"><i class="fas fa-times"></i> At least 8 characters</div>
                                        <div id="req-lowercase"><i class="fas fa-times"></i> At least 1 lowercase letter</div>
                                        <div id="req-uppercase"><i class="fas fa-times"></i> At least 1 uppercase letter</div>
                                        <div id="req-number"><i class="fas fa-times"></i> At least 1 number</div>
                                        <div id="req-special"><i class="fas fa-times"></i> At least 1 special character</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                    <label for="password_confirmation" style="font-weight: 500; color: #555; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; margin: 0;">Confirm Password</label>
                                    <button type="button" class="toggle-password" data-target="#password_confirmation" style="background: none; border: none; color: #6a1b9a; font-size: 0.8rem; cursor: pointer; display: flex; align-items: center; gap: 4px;">
                                        <i class="far fa-eye"></i> Show
                                    </button>
                                </div>
                                <div style="position: relative;">
                                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required style="padding-right: 40px;" autocomplete="new-password">
                                    <div id="password-match-message" style="margin-top: 8px; font-size: 0.8rem; display: none;">
                                        <i class="fas fa-times"></i> Passwords do not match
                                    </div>
                                </div>
                            </div>
                    </div>
                    
                    

                    
                    <!-- Form Buttons -->
                    <div class="form-actions" style="margin-top: 30px; display: flex; justify-content: flex-end; gap: 12px; padding-top: 20px; border-top: 1px solid #f0f0f0;">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline" style="padding: 8px 18px; background-color: transparent; color: #6a1b9a; border: 1px solid #6a1b9a; border-radius: 6px; font-size: 0.85rem; font-weight: 500; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; transition: all 0.2s ease;">
                            <i class="fas fa-arrow-left" style="font-size: 0.8rem;"></i> Back to Users
                        </a>
                        <button type="submit" class="btn btn-primary" style="padding: 8px 20px; background-color: #6a1b9a; color: white; border: 1px solid #6a1b9a; border-radius: 6px; font-size: 0.85rem; font-weight: 500; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.2s ease;">
                            <i class="fas fa-save" style="font-size: 0.8rem;"></i> Register User
                        </button>
                    </div>
                </form>
                </div>
            </div>

    @push('styles')
    <style>
        /* Password Requirements */
        #password-requirements {
            margin-top: 10px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 6px;
            border: 1px solid #e9ecef;
        }
        
        #password-requirements div {
            margin: 4px 0;
            display: flex;
            align-items: center;
            gap: 8px;
            color: #6c757d;
            transition: all 0.2s ease;
        }
        
        #password-requirements .valid {
            color: #28a745;
        }
        
        #password-requirements .invalid {
            color: #6c757d;
        }
        
        #password-requirements i {
            width: 16px;
            text-align: center;
        }
        
        #password-match-message {
            padding: 6px 10px;
            border-radius: 4px;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        #password-match-message.valid {
            background: #e8f5e9;
            color: #28a745;
            border: 1px solid #c8e6c9;
        }
        
        #password-match-message.invalid {
            background: #ffebee;
            color: #dc3545;
            border: 1px solid #ffcdd2;
        }
        
        /* Alert Messages */
        .alert-message {
            padding: 12px 20px;
            margin-bottom: 20px;
            border-radius: 6px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            animation: fadeIn 0.3s ease-out forwards;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .alert-message .alert-content {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-message i {
            font-size: 1.1rem;
        }
        
        .alert-message.alert-success {
            background-color: #f0fdf4;
            border-left: 4px solid #10b981;
            color: #065f46;
        }
        
        .alert-message.alert-error {
            background-color: #fef2f2;
            border-left: 4px solid #ef4444;
            color: #991b1b;
        }
        
        .alert-close {
            background: none;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            padding: 0 0 0 15px;
            color: inherit;
            opacity: 0.7;
            transition: opacity 0.2s;
        }
        
        .alert-close:hover {
            opacity: 1;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes fadeOut {
            from { opacity: 1; transform: translateY(0); }
            to { opacity: 0; transform: translateY(-10px); }
        }
        .toggle-password {
            transition: color 0.2s ease;
        }
        .toggle-password:hover {
            color: #4a148c;
        }
        .toggle-password i {
            font-size: 0.9em;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translate3d(0, -5px, 0); }
            to { opacity: 1; transform: translate3d(0, 0, 0); }
        }
        
        @keyframes fadeOut {
            from { opacity: 1; transform: translate3d(0, 0, 0); }
            to { opacity: 0; transform: translate3d(0, -5px, 0); }
        }
        
        .custom-select-wrapper {
            position: relative;
        }
        
        .custom-select-wrapper::after {
            content: '';
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            width: 0;
            height: 0;
            border-left: 5px solid transparent;
            border-right: 5px solid transparent;
            border-top: 5px solid #666;
            pointer-events: none;
            transition: transform 0.2s ease, border-color 0.2s ease;
        }
        
        select {
            transition: opacity 0.2s ease, border-color 0.2s ease;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
            transform: translateZ(0);
            -webkit-transform: translateZ(0);
        }
        
        select:focus {
            border-color: #6a1b9a;
            outline: none;
            box-shadow: 0 0 0 2px rgba(106, 27, 154, 0.2);
        }
        
        select:hover {
            border-color: #999;
        }
        
        /* Style the dropdown options */
        select option {
            padding: 10px;
            background: white;
            transition: background-color 0.15s ease;
        }
        
        select option:hover {
            background-color: #f0e6ff;
        }
        
        /* Animate the dropdown list */
        select:focus ~ .custom-select-options {
            display: block;
            animation: fadeIn 0.2s ease-out forwards;
        }
    </style>
    @endpush
    
    @push('scripts')
    <script src="{{ asset('js/admin_register_user.js') }}"></script>
    @endpush
@endsection
