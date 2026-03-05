<x-guest-layout>

<form method="POST" action="{{ route('login') }}">
@csrf

<!-- Email -->
<div>
    <x-input-label for="email" value="Email" />

    <x-text-input
        id="email"
        class="block mt-1 w-full"
        type="email"
        name="email"
        value="{{ old('email') }}"
        required
        autofocus
    />

    <x-input-error :messages="$errors->get('email')" class="mt-2" />
</div>

<!-- Password -->
<div class="mt-4">
    <x-input-label for="password" value="Password" />

    <x-text-input
        id="password"
        class="block mt-1 w-full"
        type="password"
        name="password"
        required
    />

    <x-input-error :messages="$errors->get('password')" class="mt-2" />
</div>

<!-- Remember Me -->
<div class="block mt-4">
<label class="flex items-center">

<input type="checkbox"
name="remember"
class="rounded border-gray-300 text-blue-600 shadow-sm">

<span class="ms-2 text-sm text-gray-600">
Remember me
</span>

</label>
</div>

<!-- Actions -->
<div class="flex items-center justify-between mt-6">

<!-- Create Account Link -->
<a class="underline text-sm text-blue-600 hover:text-blue-800"
href="{{ route('register') }}">
Create Account
</a>

<!-- Forgot Password -->
@if (Route::has('password.request'))
<a class="underline text-sm text-gray-600 hover:text-gray-900"
href="{{ route('password.request') }}">
Forgot password?
</a>
@endif

<!-- Login Button -->
<x-primary-button>
Login
</x-primary-button>

</div>

</form>

</x-guest-layout>