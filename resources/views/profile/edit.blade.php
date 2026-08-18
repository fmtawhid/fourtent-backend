@extends('layouts.admin-master')

@section('content')
    <div class="p-5 lg:p-8">
        <!-- Page Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-800">Edit Profile</h1>
            <p class="text-sm text-slate-500 mt-1">Update your account information and security settings</p>
        </div>

        <!-- Profile Information Card -->
        <div class="bg-white rounded-lg border border-slate-200 shadow-sm p-6 max-w-2xl mb-6">
            <h2 class="text-lg font-semibold text-slate-800 mb-1">Profile Information</h2>
            <p class="text-sm text-slate-600 mb-6">Update your account's profile information and email address</p>

            <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
                @csrf
                @method('patch')

                <!-- Name Field -->
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-2">
                        Name
                    </label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        required
                        autofocus
                        autocomplete="name"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-transparent @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-2">
                        Email Address
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        required
                        autocomplete="username"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-transparent @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror

                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                        <p class="text-sm text-yellow-600 mt-2">
                            Your email is unverified.
                            <form id="send-verification" method="post" action="{{ route('verification.send') }}" style="display: inline;">
                                @csrf
                            </form>
                            <button type="submit" form="send-verification" class="text-blue-600 hover:text-blue-800 font-medium">
                                Verify now
                            </button>
                        </p>

                        @if (session('status') === 'verification-link-sent')
                            <p class="text-sm text-green-600 mt-2 font-medium">Verification link sent to your email.</p>
                        @endif
                    @endif
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center gap-4 pt-4">
                    <button
                        type="submit"
                        class="px-6 py-2 bg-gradient-to-r from-[#29282c] to-[#353439] text-white text-sm font-semibold rounded-lg hover:shadow-md transition">
                        Save Changes
                    </button>

                    @if (session('status') === 'profile-updated')
                        <p class="text-sm text-green-600 font-medium">
                            ✓ Profile updated successfully
                        </p>
                    @endif
                </div>
            </form>
        </div>

        <!-- Update Password Card -->
        <div class="bg-white rounded-lg border border-slate-200 shadow-sm p-6 max-w-2xl mb-6">
            <h2 class="text-lg font-semibold text-slate-800 mb-1">Update Password</h2>
            <p class="text-sm text-slate-600 mb-6">Ensure your account is using a long, random password to stay secure</p>

            <form method="post" action="{{ route('password.update') }}" class="space-y-6">
                @csrf
                @method('put')

                <!-- Current Password -->
                <div>
                    <label for="update_password_current_password" class="block text-sm font-medium text-slate-700 mb-2">
                        Current Password
                    </label>
                    <input
                        type="password"
                        id="update_password_current_password"
                        name="current_password"
                        autocomplete="current-password"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-transparent @error('current_password', 'updatePassword') border-red-500 @enderror">
                    @error('current_password', 'updatePassword')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- New Password -->
                <div>
                    <label for="update_password_password" class="block text-sm font-medium text-slate-700 mb-2">
                        New Password
                    </label>
                    <input
                        type="password"
                        id="update_password_password"
                        name="password"
                        autocomplete="new-password"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-transparent @error('password', 'updatePassword') border-red-500 @enderror">
                    @error('password', 'updatePassword')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="update_password_password_confirmation" class="block text-sm font-medium text-slate-700 mb-2">
                        Confirm Password
                    </label>
                    <input
                        type="password"
                        id="update_password_password_confirmation"
                        name="password_confirmation"
                        autocomplete="new-password"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-transparent @error('password_confirmation', 'updatePassword') border-red-500 @enderror">
                    @error('password_confirmation', 'updatePassword')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center gap-4 pt-4">
                    <button
                        type="submit"
                        class="px-6 py-2 bg-gradient-to-r from-[#29282c] to-[#353439] text-white text-sm font-semibold rounded-lg hover:shadow-md transition">
                        Update Password
                    </button>

                    @if (session('status') === 'password-updated')
                        <p class="text-sm text-green-600 font-medium">
                            ✓ Password updated successfully
                        </p>
                    @endif
                </div>
            </form>
        </div>

        <!-- Delete Account Card -->
        <div class="bg-white rounded-lg border border-red-200 shadow-sm p-6 max-w-2xl">
            <h2 class="text-lg font-semibold text-red-700 mb-1">Delete Account</h2>
            <p class="text-sm text-slate-600 mb-6">
                Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.
            </p>

            <button
                type="button"
                onclick="document.getElementById('delete-modal').classList.remove('hidden')"
                class="px-6 py-2 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-700 transition">
                Delete Account
            </button>
        </div>

        <!-- Delete Confirmation Modal -->
        <div id="delete-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-lg max-w-md w-full mx-4">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-slate-800 mb-2">Are you sure?</h3>
                    <p class="text-sm text-slate-600 mb-6">
                        Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.
                    </p>

                    <form method="post" action="{{ route('profile.destroy') }}" class="space-y-4">
                        @csrf
                        @method('delete')

                        <div>
                            <label for="delete-password" class="block text-sm font-medium text-slate-700 mb-2">
                                Password
                            </label>
                            <input
                                type="password"
                                id="delete-password"
                                name="password"
                                class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-red-600 focus:border-transparent @error('password', 'userDeletion') border-red-500 @enderror">
                            @error('password', 'userDeletion')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex gap-3 justify-end">
                            <button
                                type="button"
                                onclick="document.getElementById('delete-modal').classList.add('hidden')"
                                class="px-4 py-2 border border-slate-300 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-50 transition">
                                Cancel
                            </button>
                            <button
                                type="submit"
                                class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition">
                                Delete Account
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
