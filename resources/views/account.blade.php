{{-- filepath: c:\admin test\ssp2_assignment_new\resources\views\account.blade.php --}}
<x-app-layout>
    <x-slot name="title">
        {{ __('Account') }}
    </x-slot>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="w-full px-2 sm:px-6 lg:px-8 space-y-8">
            <div class="flex">
                <div class="w-1/4 pr-6">
                    <div class="bg-white rounded-xl shadow p-4 mb-6 flex items-center gap-4">
                        <img src="{{ Auth::user()->profile_photo_url ?? asset('icons/profile.webp') }}" class="h-16 w-16 rounded-full object-cover" alt="Profile">
                        <div>
                            <div class="text-xl font-bold text-gray-800">{{ Auth::user()->name }}</div>
                            <div class="text-sm text-gray-500">{{ Auth::user()->email }}</div>
                        </div>
                    </div>
                    <nav class="bg-white rounded-xl shadow p-4 mb-6 space-y-2">
                        <a href="{{ route('userdashboard.show') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('userdashboard.show') ? 'bg-red-50 text-red-600 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6m-6 0H7v6m6 0v6" />
                            </svg>
                            Dashboard
                        </a>
                        <a href="{{ route('orderpage') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('orderpage') ? 'bg-red-50 text-red-600 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V5a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0v6a2 2 0 01-2 2H6a2 2 0 01-2-2v-6m16 0H4" />
                            </svg>
                            Orders
                        </a>
                        <a href="{{ route('account') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('account') ? 'bg-red-50 text-red-600 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 15c2.485 0 4.847.457 7.121 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Profile
                        </a>
                    </nav>
                </div>
                <div class="w-3/4">
                    <div class="bg-white rounded-xl shadow p-8">
                        <h2 class="text-xl font-bold mb-6 text-gray-800">Profile Information</h2>
                        @livewire('profile.update-profile-information-form')
                    </div>
                    <div class="bg-white rounded-xl shadow p-8">
                        <h2 class="text-xl font-bold mb-6 text-gray-800">Update Password</h2>
                        @livewire('profile.update-password-form')
                    </div>
                    <div class="bg-white rounded-xl shadow p-8">
                        <h2 class="text-xl font-bold mb-6 text-gray-800">Two Factor Authentication</h2>
                        @livewire('profile.two-factor-authentication-form')
                    </div>
                    <div class="bg-white rounded-xl shadow p-8">
                        <h2 class="text-xl font-bold mb-6 text-gray-800">Logout Other Browser Sessions</h2>
                        @livewire('profile.logout-other-browser-sessions-form')
                    </div>
                    @if (Laravel\Jetstream\Jetstream::hasAccountDeletionFeatures())
                    <div class="bg-white rounded-xl shadow p-8">
                        <h2 class="text-xl font-bold mb-6 text-gray-800">Delete Account</h2>
                        @livewire('profile.delete-user-form')
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>