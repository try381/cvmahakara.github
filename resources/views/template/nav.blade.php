<nav class="fixed top-0 left-0 right-0 bg-[#1c2b2d] z-30">
  <div class="max-w-7xl mx-auto flex items-center justify-between h-16 px-4 sm:px-6 lg:px-8">
    <!-- Branding -->
    <div>
      <h1 class="text-white text-lg font-semibold">Mahakara</h1>
    </div>
    <!-- Hamburger button (mobile only) -->
    <button id="nav-toggle" class="text-white focus:outline-none lg:hidden">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
</svg>

    </button>
    <!-- Menu items -->
    <div id="nav-menu" class="hidden lg:flex lg:space-x-4">
      <a href="{{ route('home') }}"
         class="text-white lg:text-[16px] lg:px-3 lg:py-2 {{ request()->routeIs('home') ? 'bg-slate-600 text-black rounded-full' : '' }}">
        Home
      </a>
      <a href="#blog" class="text-white lg:text-[16px] lg:px-3 lg:py-2">Blog</a>
      <a href="#manajerial" class="text-white lg:text-[16px] lg:px-3 lg:py-2">Manajerial</a>
    </div>
  </div>

  <!-- Mobile dropdown menu -->
  <div id="nav-mobile" class="lg:hidden hidden bg-[#1c2b2d]">
    <a href="{{ route('home') }}"
       class="block px-4 py-2 text-white {{ request()->routeIs('home') ? 'bg-slate-200 text-black rounded-full' : '' }}">
      Home
    </a>
    <a href="#blog" class="block px-4 py-2 text-white">Blog</a>
    <a href="#manajerial" class="block px-4 py-2 text-white">Manajerial</a>
  </div>
</nav>


