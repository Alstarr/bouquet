<footer class="bg-darkBG text-gray-200 mt-16">
  <div class="container mx-auto px-4 py-12 grid md:grid-cols-3 gap-8">
    <div>
      <img src="{{ asset('img/logo.png') }}" class="h-12 mb-4" alt="logo">
      <ul class="text-sm space-y-1">
        <li>📍 Address: 60-49 Road 11378 New York</li>
        <li>📞 Phone: +65 11.188.888</li>
        <li>✉️ Email: hello@colorlib.com</li>
      </ul>
    </div>

    <div>
      <h4 class="font-semibold mb-3 text-lg">Useful Links</h4>
      <ul class="text-sm space-y-2">
        <li><a href="#" class="hover:text-accent">About Us</a></li>
        <li><a href="#" class="hover:text-accent">Delivery Info</a></li>
        <li><a href="#" class="hover:text-accent">Privacy Policy</a></li>
        <li><a href="#" class="hover:text-accent">Sitemap</a></li>
      </ul>
    </div>

    <div>
      <h4 class="font-semibold mb-3 text-lg">Join Our Newsletter</h4>
      <p class="text-sm mb-3">Get updates about our latest products & offers.</p>
      <form action="#" class="flex">
        <input type="email" placeholder="Enter your email" class="w-full px-3 py-2 rounded-l-md text-black focus:outline-none" />
        <button class="bg-accent px-4 rounded-r-md text-black font-semibold">Subscribe</button>
      </form>

      <div class="flex gap-4 mt-4 text-accent text-xl">
        <a href="#" aria-label="facebook">F</a>
        <a href="#" aria-label="instagram">I</a>
        <a href="#" aria-label="twitter">T</a>
        <a href="#" aria-label="pinterest">P</a>
      </div>
    </div>
  </div>

  <div class="border-t border-gray-700/40">
    <p class="text-center text-xs text-gray-500 py-4">&copy; {{ date('Y') }} Toko Bouquet. All Rights Reserved.</p>
  </div>
</footer>
