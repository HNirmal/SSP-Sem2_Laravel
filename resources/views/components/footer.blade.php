@php
$user = Auth::user();
@endphp
@if(!$user || !in_array('admin', (array)($user->roles ?? [])))
<footer class="bg-black text-white py-8 mt-12">
    <div class="container mx-auto grid grid-cols-1 md:grid-cols-4 gap-8">
        <div class="md:ml-16">
            <h4 class="font-bold mb-2">Quick Links</h4>
            <ul class="text-sm space-y-1">
                <li><a href="/" class="hover:text-red-600">Home</a></li>
                <li><a href="{{ route('products') }}" class="hover:text-red-600">Products</a></li>
                <li><a href="{{ route('about') }}" class="hover:text-red-600">About Us</a></li>
            </ul>
        </div>
        <div class="md:ml-16">
            <h4 class="font-bold mb-2">Follow Us</h4>
            <div class="flex gap-4 mt-2">
                <a href="https://www.facebook.com/eyeteccomputers/" target="_blank" class="hover:opacity-80"><img src="{{ asset('icons/fb.webp') }}" alt="Facebook" class="h-6 w-6"></a>
                <a href="https://www.tiktok.com/@eyeteclk" target="_blank" class="hover:opacity-80"><img src="{{ asset('icons/twitter.webp') }}" alt="TikTok" class="h-6 w-6"></a>
                <a href="https://www.instagram.com/eyetec.lk" target="_blank" class="hover:opacity-80"><img src="{{ asset('icons/insta.webp') }}" alt="Instagram" class="h-6 w-6"></a>
                <a href="https://www.youtube.com/@eyetec" target="_blank" class="hover:opacity-80"><img src="{{ asset('icons/youtube.webp') }}" alt="YouTube" class="h-6 w-6"></a>
            </div>
        </div>
        <div class="md:ml-16">
            <h4 class="font-bold mb-2">Legal</h4>
            <ul class="text-sm space-y-1">
                <li><a href="https://eyetec.lk/privacy-policy/" class="hover:text-red-600" target="_blank">Privacy Policy</a></li>
                <li><a href="https://eyetec.lk/terms-and-conditions/" class="hover:text-red-600" target="_blank">Terms & Conditions</a></li>
                <li><a href="https://eyetec.lk/shipping-and-delivery-policy/" class="hover:text-red-600" target="_blank">Shipping Policy</a></li>
            </ul>
        </div>
        <div class="md:ml-16">
            <h4 class="font-bold mb-2">Contact Info</h4>
            <ul class="text-sm space-y-1">
                <li><img src="{{ asset('icons/call.webp') }}" alt="Phone" class="inline-block mr-2 h-5 w-5 align-middle"> 032 22 52 971</li>
                <li><img src="{{ asset('icons/email.webp') }}" alt="Email" class="inline-block mr-2 h-5 w-5 align-middle"> support@eyetec.com</li>
                <li><img src="{{ asset('icons/location.webp') }}" alt="Location" class="inline-block mr-2 h-5 w-5 align-middle"> Colombo Road , Marawila</li>
            </ul>
        </div>
    </div>
    <hr class="border-gray-800 my-8">
    <div class="text-center text-xs mt-4 text-gray-400">© 2025 Eyetec Computers. All rights reserved.</div>
</footer>
@endif