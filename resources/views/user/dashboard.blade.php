<x-app-layout>
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Dashboard Admin</h1>
        <p>Role Anda adalah <strong>{{ Auth::user()->role }}</strong></p>
    </div>
</x-app-layout>
