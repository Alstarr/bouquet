<nav class="bg-primary text-white shadow">
  <div class="container mx-auto px-4 py-3 flex items-center justify-between">
    <a href="{{ url('/') }}" class="flex items-center gap-3">
      <img src="{{ asset('img/logo.png') }}" alt="Logo" class="h-10 w-auto">
      <span class="font-semibold text-lg tracking-wide">Toko Bouquet</span>
    </a>

    <ul class="hidden md:flex items-center gap-6 text-sm font-medium">
      <li><a href="{{ url('/') }}" class="hover:text-accent transition">Home</a></li>
      <li><a href="#" class="hover:text-accent transition">Shop</a></li>
      <li><a href="#" class="hover:text-accent transition">Contact</a></li>
    </ul>

    <div class="flex items-center gap-4">
      <a href="#" class="relative" aria-label="Wishlist">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21s-7-4.435-9-7.243C-0.1 9.32 3.5 4 8 4c2.2 0 3.4 1.2 4 2 .6-.8 1.8-2 4-2 4.5 0 8.1 5.32 5 9.757C19 16.565 12 21 12 21z"/></svg>
        <span class="absolute -top-2 -right-3 bg-accent text-black text-[10px] px-1 rounded-full">1</span>
      </a>

      <a href="#" class="relative" aria-label="Cart">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M7 4h-2l-1 2h2l3.6 7.59L9.25 16c-.33.65.11 1.41.86 1.41H19v-2H10.42l.83-1.67L17 6H7z"/><circle cx="10.5" cy="20.5" r="1.5"/><circle cx="17.5" cy="20.5" r="1.5"/></svg>
        <span class="absolute -top-2 -right-3 bg-accent text-black text-[10px] px-1 rounded-full">3</span>
      </a>

      {{-- mobile button --}}
      <button id="menu-btn" class="md:hidden p-2 rounded hover:bg-white/10" aria-label="menu">
        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M3 6h18v2H3V6zm0 5h18v2H3v-2zm0 5h18v2H3v-2z"/></svg>
      </button>
    </div>
  </div>

  {{-- mobile menu --}}
  <div id="mobile-menu" class="hidden md:hidden bg-primary/95">
    <div class="container mx-auto px-4 py-4">
      <ul class="space-y-3">
        <li><a href="{{ url('/') }}" class="block text-white hover:text-accent">Home</a></li>
        <li><a href="#" class="block text-white hover:text-accent">Shop</a></li>
        <li><a href="#" class="block text-white hover:text-accent">Contact</a></li>
      </ul>
    </div>
  </div>
