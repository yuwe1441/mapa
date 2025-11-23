<!DOCTYPE html>
<html lang="en" x-data="{ openNav: false }">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title')</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet" />


  <style>
    body {
      font-family: 'Montserrat', sans-serif;
      background-color: #f5f7fb;
      color: #333;
      padding-top: 70px;
    }
    .swal2-popup {
      border-radius: 12px !important;
      font-family: 'Montserrat', sans-serif;
    }
  </style>

  @stack('styles')
</head>
<body class="overflow-x-hidden">

  <!-- Navbar -->
  <nav class="fixed top-0 left-0 right-0 z-50 bg-purple-900 shadow-md">
    <div class="max-w-screen-2xl mx-auto flex items-center justify-between px-4 py-3">
      <!-- Brand -->
      <a href="{{ route('desk-officer.dashboard') }}" class="text-white font-semibold text-xl">
        Desk Officer
      </a>

      <!-- Toggler -->
      <button @click="openNav = !openNav" class="text-white w-10 h-10 flex flex-col justify-center items-center focus:outline-none lg:hidden">
        <span :class="{'rotate-45 translate-y-[7px]': openNav}" class="w-6 h-0.5 bg-white transition-all duration-300"></span>
        <span :class="{'opacity-0': openNav}" class="w-6 h-0.5 bg-white my-1 transition-all duration-300"></span>
        <span :class="{'-rotate-45 -translate-y-[7px]': openNav}" class="w-6 h-0.5 bg-white transition-all duration-300"></span>
      </button>

      <!-- Nav Links -->
      <ul class="hidden lg:flex items-center space-x-6">
        <li>
          <a href="{{ route('desk-officer.dashboard') }}"
             class="flex items-center gap-2 px-3 py-2 rounded-md transition 
             {{ request()->routeIs('desk-officer.dashboard') 
                ? 'text-orange-400 font-semibold' 
                : 'text-white/90 hover:text-orange-400' }}">
            <i class="fas fa-tachometer-alt"></i> Dashboard
          </a>
        </li>
        <li>
          <a href="{{ route('desk-officer.cases.index') }}"
             class="flex items-center gap-2 px-3 py-2 rounded-md transition 
             {{ request()->routeIs('desk-officer.cases.*') && !request()->routeIs('desk-officer.cases.create') 
                ? 'text-orange-400 font-semibold' 
                : 'text-white/90 hover:text-orange-400' }}">
            <i class="fas fa-folder-open"></i> My Cases
          </a>
        </li>
        <li>
          <a href="{{ route('desk-officer.cases.create') }}"
             class="flex items-center gap-2 px-3 py-2 rounded-md transition 
             {{ request()->routeIs('desk-officer.cases.create') 
                ? 'text-orange-400 font-semibold' 
                : 'text-white/90 hover:text-orange-400' }}">
            <i class="fas fa-plus-circle"></i> New Case
          </a>
        </li>
        <li>
          <a href="{{ route('desk-officer.referrals') }}"
             class="flex items-center gap-2 px-3 py-2 rounded-md transition 
             {{ request()->routeIs('desk-officer.referrals*') 
                ? 'text-orange-400 font-semibold' 
                : 'text-white/90 hover:text-orange-400' }}">
            <i class="fas fa-share-square"></i> Referrals
          </a>
        </li>
        <li>
          <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
          <a href="#" id="logout-button"
             class="flex items-center gap-2 text-white/90 hover:text-orange-400 px-3 py-2 rounded-md transition">
            <i class="fas fa-sign-out-alt"></i> Logout
          </a>
        </li>
      </ul>
    </div>

    <!-- Mobile Menu -->
    <div x-show="openNav" x-transition class="lg:hidden bg-purple-700 px-6 pb-4 space-y-2">
      <a href="{{ route('desk-officer.dashboard') }}"
         class="flex items-center gap-2 px-4 py-2 rounded-md transition 
         {{ request()->routeIs('desk-officer.dashboard') 
            ? 'text-orange-400 font-semibold' 
            : 'text-white/90 hover:text-orange-400' }}">
        <i class="fas fa-tachometer-alt"></i> Dashboard
      </a>
      <a href="{{ route('desk-officer.cases.index') }}"
         class="flex items-center gap-2 px-4 py-2 rounded-md transition 
         {{ request()->routeIs('desk-officer.cases.*') && !request()->routeIs('desk-officer.cases.create') 
            ? 'text-orange-400 font-semibold' 
            : 'text-white/90 hover:text-orange-400' }}">
        <i class="fas fa-folder-open"></i> My Cases
      </a>
      <a href="{{ route('desk-officer.cases.create') }}"
         class="flex items-center gap-2 px-4 py-2 rounded-md transition 
         {{ request()->routeIs('desk-officer.cases.create') 
            ? 'text-orange-400 font-semibold' 
            : 'text-white/90 hover:text-orange-400' }}">
        <i class="fas fa-plus-circle"></i> New Case
      </a>
      <a href="{{ route('desk-officer.referrals') }}"
         class="flex items-center gap-2 px-4 py-2 rounded-md transition 
         {{ request()->routeIs('desk-officer.referrals*') 
            ? 'text-orange-400 font-semibold' 
            : 'text-white/90 hover:text-orange-400' }}">
        <i class="fas fa-share-square"></i> Referrals
      </a>
      <a href="#" id="logout-button-mobile"
         class="flex items-center gap-2 text-white/90 hover:text-orange-400 px-4 py-2 rounded-md transition">
        <i class="fas fa-sign-out-alt"></i> Logout
      </a>
    </div>
  </nav>

  <!-- Main Content -->
  <main class="main-content px-4 py-6 max-w-screen-2xl mx-auto">
    @yield('content')
  </main>

  <!-- Modals -->
  @stack('modals')

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Logout Script -->
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const logoutForm = document.getElementById('logout-form');
      const logoutButtons = [document.getElementById('logout-button'), document.getElementById('logout-button-mobile')];

      logoutButtons.forEach(btn => {
        if (btn) {
          btn.addEventListener('click', e => {
            e.preventDefault();
            Swal.fire({
              title: 'Logout',
              html: '<div class="text-center"><i class="fas fa-sign-out-alt text-4xl text-purple-500 mb-3"></i><p class="text-gray-700">Are you sure you want to log out?</p></div>',
              showCancelButton: true,
              confirmButtonText: 'Yes, log me out',
              cancelButtonText: 'Cancel',
              customClass: {
                confirmButton: 'bg-purple-700 hover:bg-purple-800 text-white px-6 py-2 rounded-md font-medium',
                cancelButton: 'bg-white text-gray-700 border border-gray-300 px-6 py-2 rounded-md font-medium'
              }
            }).then(result => {
              if (result.isConfirmed) {
                Swal.fire({
                  title: 'Logging out...',
                  html: '<i class="fas fa-check-circle text-4xl text-green-500"></i><p class="text-gray-700 mt-3">You have been successfully logged out.</p>',
                  showConfirmButton: false,
                  timer: 1500,
                  willClose: () => logoutForm.submit()
                });
              }
            });
          });
        }
      });
    });
  </script>

  @stack('scripts')
</body>
</html>
