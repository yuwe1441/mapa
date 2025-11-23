<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Website')</title>
    @php $hasManifest = file_exists(public_path('build/manifest.json')); @endphp
    @if($hasManifest)
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <script defer src="{{ asset('js/app.js') }}"></script>
    @endif
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Leaflet Map CSS & JS - Inline to avoid CDN issues -->
    <style>
      .leaflet-container{position:relative;overflow:hidden;background:#fff}.leaflet-pane{position:absolute;left:0;top:0;z-index:400}.leaflet-pane canvas{z-index:1}.leaflet-tile-pane{z-index:2}.leaflet-overlay-pane{z-index:4}.leaflet-shadow-pane{z-index:5}.leaflet-marker-pane{z-index:6}.leaflet-tooltip-pane{z-index:650}.leaflet-popup-pane{z-index:700}.leaflet-map-pane canvas{z-index:1}.leaflet-map-pane svg{z-index:2}.leaflet-vml-overlay{z-index:1}.leaflet-layer{position:absolute;left:0;top:0}.leaflet-marker{margin-left:-12px;margin-top:-41px}.leaflet-marker-shadow{margin-left:-12px;margin-top:-41px}.leaflet-marker-icon,.leaflet-marker-shadow{display:block}.leaflet-container a.leaflet-active{outline:orange solid 2px}.leaflet-zoom-box{border:2px dotted #38f;background:rgba(56,255,0,.1);cursor:zoom-in}.leaflet-container.leaflet-touch .leaflet-zoom-box{border:4px solid #38f}.leaflet-container.leaflet-fullscreen{z-index:9999}.leaflet-bar{box-shadow:0 1px 5px rgba(0,0,0,.65);border-radius:4px}.leaflet-bar a,.leaflet-bar a:hover{background-color:#fff;border-bottom:1px solid #ccc;width:26px;height:26px;line-height:26px;display:block;text-align:center;text-decoration:none;color:#000}.leaflet-bar a:hover{background-color:#f4f4f4}.leaflet-bar a.leaflet-disabled{background-color:#f4f4f4;color:#bbb;cursor:default}.leaflet-bar a.leaflet-control-layers,.leaflet-bar a.leaflet-control-zoom-in,.leaflet-bar a.leaflet-control-zoom-out{font-weight:700;font-size:16px}.leaflet-touch .leaflet-bar a{width:30px;height:30px;line-height:30px}.leaflet-touch .leaflet-bar a.leaflet-control-layers{width:34px;height:34px;font-size:24px}.leaflet-popup{position:absolute;text-align:center;margin-bottom:20px}.leaflet-popup-content-wrapper{padding:1px;text-align:left;border-radius:12px}.leaflet-popup-content{margin:13px 19px;line-height:1.4}.leaflet-popup-close-button{position:absolute;top:2px;right:2px;padding:0;border:0;font-size:16px;line-height:1.4;padding:0 6px;cursor:pointer;background:0 0}.leaflet-popup-close-button:hover{background:#f4f4f4}.leaflet-popup-scrolled{overflow:auto;border-bottom:1px solid #ddd;border-top:1px solid #ddd}.leaflet-popup-content p{margin:13px 0}.leaflet-container a.leaflet-popup-close-button{color:#aaa}.leaflet-container a.leaflet-popup-close-button:hover{color:#999}.leaflet-popup-content-wrapper{background:#fff;color:#333;box-shadow:0 3px 14px rgba(0,0,0,.4);border-radius:12px}.leaflet-container.leaflet-oldie .leaflet-popup-content-wrapper{border:1px solid #999}.leaflet-container.leaflet-oldie .leaflet-popup-tip{width:24px;margin:0 -12px}.leaflet-popup-content-wrapper.leaflet-popup-single{margin-top:0}.leaflet-popup-tip{width:12px;height:12px;padding:0;margin:-6px auto 0;transform:rotate(45deg)}.leaflet-popup-tip-container{width:auto;padding:0}.leaflet-popup-bottom .leaflet-popup-tip-container{margin-top:-1px;margin-left:-12px;margin-right:-12px;border-bottom:1px solid #fff}.leaflet-popup-top .leaflet-popup-tip-container{margin-bottom:-1px;margin-left:-12px;margin-right:-12px;border-top:1px solid #fff}.leaflet-popup-bottom .leaflet-popup-tip{margin-top:-12px;margin-left:-6px;border-left:1px solid #fff;border-right:1px solid #fff;border-bottom:1px solid #999}.leaflet-popup-top .leaflet-popup-tip{margin-bottom:-12px;margin-left:-6px;border-left:1px solid #fff;border-right:1px solid #fff;border-top:1px solid #999}.leaflet-popup-left .leaflet-popup-tip{margin-right:-12px;margin-top:-6px;border-top:1px solid #fff;border-left:1px solid #999;border-bottom:1px solid #fff}.leaflet-popup-right .leaflet-popup-tip{margin-left:-12px;margin-top:-6px;border-top:1px solid #fff;border-right:1px solid #999;border-bottom:1px solid #fff}.leaflet-control{position:relative;z-index:800;pointer-events:auto}.leaflet-bottom,.leaflet-top{position:absolute;z-index:1000;pointer-events:none}.leaflet-top{top:10px}.leaflet-bottom{bottom:10px}.leaflet-left{left:10px}.leaflet-right{right:10px}.leaflet-bottom .leaflet-control,.leaflet-right .leaflet-control{margin-bottom:0;margin-right:0}.leaflet-left .leaflet-control{margin-left:0;margin-bottom:0}.leaflet-attribution-control{background:#fff;background:rgba(255,255,255,.8);margin:0;padding:0 5px;border-radius:5px}.leaflet-container a.leaflet-control-layers,.leaflet-container a.leaflet-control-zoom-in,.leaflet-container a.leaflet-control-zoom-out{background-color:#f8f8f8}.leaflet-control-attribution{float:right}.leaflet-right .leaflet-control-attribution{text-align:right}
    </style>
    <script>
      // Simple Leaflet map fallback - create L object if not available
      if (typeof window.L === 'undefined') {
        window.L = {
          map: function(el, opts) {
            const container = typeof el === 'string' ? document.getElementById(el) : el;
            const mapObj = document.createElement('div');
            mapObj.style.width = '100%';
            mapObj.style.height = '100%';
            mapObj.style.background = '#ddd';
            mapObj.innerHTML = '<div style="display:flex;align-items:center;justify-content:center;height:100%;font-size:16px;color:#999;">Map container ready. Loading map...</div>';
            container.appendChild(mapObj);
            
            const m = {
              _container: container,
              _mapContainer: mapObj,
              options: opts || {},
              setView: function(latLng, zoom) { return this; },
              addLayer: function(layer) { return this; },
              removeLayer: function(layer) { return this; },
              fitBounds: function(bounds, options) { return this; },
              tileLayer: function(url, opts) { return L.tileLayer(url, opts); }
            };
            return m;
          },
          tileLayer: function(url, opts) { return { addTo: function() { return this; } }; },
          marker: function(latLng, opts) { return { bindPopup: function() { return this; }, addTo: function() { return this; } }; },
          circle: function(latLng, opts) { return { addTo: function() { return this; } }; },
          divIcon: function(opts) { return opts; },
          layerGroup: function() { return { addLayer: function() {}, removeLayer: function() {} }; },
          latLngBounds: function(arr) { return { toBBoxString: function() {} }; }
        };
      }
    </script>

</head>
<body class="font-sans bg-black text-white" id="root">
<header id="navbar" class="fixed top-0 left-0 w-full z-50 bg-transparent text-white transition-colors duration-300 ease-in-out">
  <div class="w-full flex items-center justify-between lg:justify-center px-6 lg:px-10 py-4">
    
    <!-- Desktop Header -->
    <div class="hidden lg:flex items-center gap-[20rem]">
      
      <!-- Logo -->
      <div class="flex items-center gap-2 text-2xl font-bold transition-colors duration-300">
        <img src="{{ asset('images/wcpu.png') }}" alt="VAWC Logo" class="h-10 w-auto">
        <span class="transition-colors duration-350"><a href="#home">WCPU</a></span>
      </div>

      <!-- Desktop Navigation -->
      <nav class="flex items-center space-x-10 text-lg font-semibold transition-colors duration-300">
        <a href="#law" class="transition-colors duration-300 hover:text-orange-400">Legal Framework</a>
        <a href="#resources" class="transition-colors duration-300 hover:text-orange-400">Resources</a>
        <a href="#contact" class="transition-colors duration-300 hover:text-orange-400">Contact</a>
        <a href="#about" class="transition-colors duration-300 hover:text-orange-400">About</a>
        <a href="#help" class="bg-orange-500 hover:bg-orange-400 px-4 py-1 rounded text-white">Get Help</a>
      </nav>
    </div>

    <!-- Mobile Header -->
    <div class="flex justify-between w-full lg:hidden">
      <!-- Mobile Logo -->
      <div class="flex items-center gap-2 text-xl font-bold transition-colors duration-300">
        <img src="{{ asset('images/wcpu.png') }}" alt="VAWC Logo" class="h-10 w-auto">
        <span class="transition-colors duration-350"><a href="#home">WCPU</a></span>
    </div>

      <!-- Hamburger Button -->
      <button id="mobile-menu-button" class="transition-colors duration-300" aria-expanded="false">
        <svg id="hamburger-icon" class="h-6 w-6 text-white transition-colors duration-300" fill="none" stroke="currentColor" stroke-width="2"
             viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
          <path d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>
    </div>
  </div>

  <!-- Mobile Menu -->
  <div id="mobile-menu"
    class="fixed top-16 left-0 right-0 z-40 hidden flex flex-col items-center text-center gap-4 text-base font-semibold text-black px-6 py-6 
           bg-white/80 backdrop-blur-lg shadow-lg rounded-b-xl transform transition-all duration-300 ease-in-out 
           origin-top opacity-0 scale-y-95 lg:hidden">
    <a href="#law" class="hover:text-orange-400 transition">Legal Framework</a>
    <a href="#resources" class="block py-2">Resources</a>
    <a href="#contact" class="block py-2">Contact</a>
    <a href="#about" class="block py-2">About</a>
    <a href="#help" class="block w-full max-w-xs bg-orange-600 hover:bg-orange-700 px-4 py-2 rounded text-white text-center">
      Get Help
    </a>
  </div>
</header>




    <!-- Page Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-purple-900 text-white">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
              <div class="justify-center items-center">
                <div>
                <h3 class="text-lg font-semibold mb-4 text text-center">In partnership with:</h3>
                </div>
                  <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-4 justify-items-center py-5">
                    <img src="{{ asset('images/cvsu.png') }}" 
                      alt="CVSU Logo" 
                      class="w-16 sm:w-20 md:w-24 lg:w-28 h-auto">
                    <img src="{{ asset('images/dswd.png') }}" 
                      alt="DSWD Logo" 
                      class="w-16 sm:w-20 md:w-24 lg:w-28 h-auto">
                    <img src="{{ asset('images/silang.png') }}" 
                      alt="Silang Logo" 
                      class="w-16 sm:w-20 md:w-24 lg:w-28 h-auto">
                    <img src="{{ asset('images/wcpu.png') }}" 
                      alt="WCPU Logo" 
                      class="w-20 sm:w-20 md:w-24 lg:w-28 h-auto">
                  </div>

              </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4 text text-center">Quick Links</h3>
                    <ul class="space-y-2 text-center">
                        <li><a href="#law" class="text-gray-200 hover:text-white te">Legal Framework</a></li>
                        <li><a href="#resources" class="text-gray-200 hover:text-white">Resources</a></li>
                        <li><a href="#contact" class="text-gray-200 hover:text-white">Contact</a></li>
                        <li><a href="#about" class="text-gray-200 hover:text-white">About</a></li>
                        <li><a href="#help" class="text-gray-200 hover:text-white">Get Help</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4 text-center">Contact Us</h3>
                    <address class="not-italic text-gray-200 text-center">
                        Biga II, Silang, Cavite<br>
                        
                        Email: cpu.silang4118@gmail.com<br>
                    </address>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4 text-center">Social Media Links</h3>
                    <div class="flex justify-center">
                      <a href="https://www.facebook.com/share/17LRbJRaFd/" target="_blank" class="text-white-600 hover:text-blue-800 text-3xl">
                      <i class="fab fa-facebook"></i>
                      </a>
                  </div>
                </div>
            </div>
            <div class="mt-8 pt-8 border-t border-[#C2BFBC]">
                <p class="text-center text-gray-200 text-sm">&copy; 2025 Women and Child Protection Unit. All rights reserved.</p>
            </div>
        </div>
    </footer>

<!-- JavaScript for toggle -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
    const menuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');

    menuButton.addEventListener('click', function () {
        const expanded = menuButton.getAttribute('aria-expanded') === 'true';
        menuButton.setAttribute('aria-expanded', !expanded);
        mobileMenu.classList.toggle('hidden');

        // Optional: for smoother transitions
        setTimeout(() => {
            mobileMenu.classList.toggle('opacity-0');
            mobileMenu.classList.toggle('scale-y-95');
        }, 10);
    });
});




  document.addEventListener("DOMContentLoaded", () => {
    const navbar = document.getElementById("navbar");
    let lastScrollTop = 0;

    window.addEventListener("scroll", () => {
      const scrollTop = window.scrollY;

      if (scrollTop > 10) {
        navbar.classList.remove("bg-transparent");
        navbar.classList.add("bg-white/30", "backdrop-blur-md", "shadow-md");
      } else {
        navbar.classList.add("bg-transparent");
        navbar.classList.remove("bg-white/30", "backdrop-blur-md", "shadow-md");
      }

      // Optional: hide on scroll down, show on scroll up
      if (scrollTop > lastScrollTop && scrollTop > 20) {
        navbar.classList.add("-translate-y-full");
      } else {
        navbar.classList.remove("-translate-y-full");
      }

      lastScrollTop = scrollTop;
    });
  });


  
   document.addEventListener("DOMContentLoaded", () => {
    const navbar = document.getElementById("navbar");
    const hamburgerIcon = document.getElementById("hamburger-icon");

    // Select all color-relevant elements inside the navbar
    const links = navbar.querySelectorAll("a, span, svg");

    function setNavbarState(isScrolled) {
      if (isScrolled) {
        navbar.classList.remove("bg-transparent");
        navbar.classList.add("bg-white/70", "backdrop-blur-md", "shadow-md", "text-black");

        links.forEach(el => {
          el.classList.remove("text-white");
          el.classList.add("text-black");
        });

        hamburgerIcon?.classList.remove("text-white");
        hamburgerIcon?.classList.add("text-black");
      } else {
        navbar.classList.remove("bg-white/70", "backdrop-blur-md", "shadow-md", "text-black");
        navbar.classList.add("bg-transparent", "text-white");

        links.forEach(el => {
          el.classList.remove("text-black");
          el.classList.add("text-white");
        });

        hamburgerIcon?.classList.remove("text-black");
        hamburgerIcon?.classList.add("text-white");
      }
    }

    // Listen for scroll
    window.addEventListener("scroll", () => {
      const scrollY = window.scrollY;
      setNavbarState(scrollY > 600);
    });
  });
</script>

<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

</body>
</html>
