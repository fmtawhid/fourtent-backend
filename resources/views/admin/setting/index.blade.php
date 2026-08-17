@extends('layouts.admin-master')

@section('content')

<section class="px-5 lg:px-4 xl:px-4 pb-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-[24px] font-bold text-slate-900">Settings</h1>
            <p class="text-[15px] text-slate-500 mt-1">Manage your website configuration and global settings.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-5 flex items-center gap-3 px-4 py-3 bg-green-50 border border-green-200 rounded-lg">
            <i data-lucide="circle-check" class="w-5 h-5 text-green-500"></i>
            <p class="text-[13px] text-green-700">{{ session('success') }}</p>
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- ======================================== -->
        <!-- SITE INFORMATION -->
        <!-- ======================================== -->
        <div class="bg-white border border-slate-200 rounded-lg p-5 sm:p-6 mb-6">
            <div class="pb-4 border-b border-slate-100 mb-6">
                <h3 class="text-[16px] font-semibold text-slate-900 flex items-center gap-2">
                    <i data-lucide="globe" class="w-5 h-5"></i>
                    Site Information
                </h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="site_name" class="block text-[12px] font-medium text-slate-700 mb-2">Site Name</label>
                    <input id="site_name" name="site_name" type="text" value="{{ old('site_name', $setting->site_name) }}" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="Your website name">
                    @error('site_name')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="site_tagline" class="block text-[12px] font-medium text-slate-700 mb-2">Tagline</label>
                    <input id="site_tagline" name="site_tagline" type="text" value="{{ old('site_tagline', $setting->site_tagline) }}" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="Your website tagline">
                    @error('site_tagline')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="site_logo" class="block text-[12px] font-medium text-slate-700 mb-2">Site Logo</label>
                    <div class="relative border-2 border-dashed border-slate-300 rounded-lg p-4 text-center hover:border-slate-400 transition cursor-pointer">
                        <input id="site_logo" name="site_logo" type="file" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" onchange="previewLogo(event)">
                        <div id="logoPreview" class="{{ $setting->site_logo ? '' : 'hidden' }}">
                            <img id="logoImg" src="{{ $setting->site_logo ? asset($setting->site_logo) : '' }}" alt="Logo" class="max-h-20 mx-auto rounded">
                        </div>
                        <div id="logoEmpty" class="{{ $setting->site_logo ? 'hidden' : '' }}">
                            <i data-lucide="image" class="w-6 h-6 text-slate-400 mx-auto mb-1"></i>
                            <p class="text-[11px] text-slate-600">Upload Logo</p>
                        </div>
                    </div>
                    @error('site_logo')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="site_favicon" class="block text-[12px] font-medium text-slate-700 mb-2">Favicon</label>
                    <div class="relative border-2 border-dashed border-slate-300 rounded-lg p-4 text-center hover:border-slate-400 transition cursor-pointer">
                        <input id="site_favicon" name="site_favicon" type="file" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" onchange="previewFavicon(event)">
                        <div id="faviconPreview" class="{{ $setting->site_favicon ? '' : 'hidden' }}">
                            <img id="faviconImg" src="{{ $setting->site_favicon ? asset($setting->site_favicon) : '' }}" alt="Favicon" class="max-h-10 mx-auto rounded">
                        </div>
                        <div id="faviconEmpty" class="{{ $setting->site_favicon ? 'hidden' : '' }}">
                            <i data-lucide="image" class="w-6 h-6 text-slate-400 mx-auto mb-1"></i>
                            <p class="text-[11px] text-slate-600">Upload Favicon</p>
                        </div>
                    </div>
                    @error('site_favicon')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- ======================================== -->
        <!-- CONTACT INFORMATION -->
        <!-- ======================================== -->
        <div class="bg-white border border-slate-200 rounded-lg p-5 sm:p-6 mb-6">
            <div class="pb-4 border-b border-slate-100 mb-6">
                <h3 class="text-[16px] font-semibold text-slate-900 flex items-center gap-2">
                    <i data-lucide="phone" class="w-5 h-5"></i>
                    Contact Information
                </h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="email" class="block text-[12px] font-medium text-slate-700 mb-2">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $setting->email) }}" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="contact@example.com">
                    @error('email')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="block text-[12px] font-medium text-slate-700 mb-2">Phone</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone', $setting->phone) }}" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="+1 (555) 000-0000">
                    @error('phone')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone_2" class="block text-[12px] font-medium text-slate-700 mb-2">Phone 2</label>
                    <input id="phone_2" name="phone_2" type="text" value="{{ old('phone_2', $setting->phone_2) }}" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="+1 (555) 000-0000">
                    @error('phone_2')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="address" class="block text-[12px] font-medium text-slate-700 mb-2">Address</label>
                    <textarea id="address" name="address" rows="2" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="Your address">{{ old('address', $setting->address) }}</textarea>
                    @error('address')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- ======================================== -->
        <!-- SOCIAL MEDIA -->
        <!-- ======================================== -->
        <div class="bg-white border border-slate-200 rounded-lg p-5 sm:p-6 mb-6">
            <div class="pb-4 border-b border-slate-100 mb-6">
                <h3 class="text-[16px] font-semibold text-slate-900 flex items-center gap-2">
                    <i data-lucide="share-2" class="w-5 h-5"></i>
                    Social Media
                </h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="facebook" class="block text-[12px] font-medium text-slate-700 mb-2">Facebook</label>
                    <input id="facebook" name="facebook" type="url" value="{{ old('facebook', $setting->facebook) }}" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="https://facebook.com/yourpage">
                    @error('facebook')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="instagram" class="block text-[12px] font-medium text-slate-700 mb-2">Instagram</label>
                    <input id="instagram" name="instagram" type="url" value="{{ old('instagram', $setting->instagram) }}" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="https://instagram.com/yourpage">
                    @error('instagram')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="twitter" class="block text-[12px] font-medium text-slate-700 mb-2">Twitter</label>
                    <input id="twitter" name="twitter" type="url" value="{{ old('twitter', $setting->twitter) }}" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="https://twitter.com/yourpage">
                    @error('twitter')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="linkedin" class="block text-[12px] font-medium text-slate-700 mb-2">LinkedIn</label>
                    <input id="linkedin" name="linkedin" type="url" value="{{ old('linkedin', $setting->linkedin) }}" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="https://linkedin.com/company/yourpage">
                    @error('linkedin')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="youtube" class="block text-[12px] font-medium text-slate-700 mb-2">YouTube</label>
                    <input id="youtube" name="youtube" type="url" value="{{ old('youtube', $setting->youtube) }}" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="https://youtube.com/c/yourchannel">
                    @error('youtube')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tiktok" class="block text-[12px] font-medium text-slate-700 mb-2">TikTok</label>
                    <input id="tiktok" name="tiktok" type="url" value="{{ old('tiktok', $setting->tiktok) }}" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="https://tiktok.com/@yourpage">
                    @error('tiktok')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="whatsapp" class="block text-[12px] font-medium text-slate-700 mb-2">WhatsApp</label>
                    <input id="whatsapp" name="whatsapp" type="text" value="{{ old('whatsapp', $setting->whatsapp) }}" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="+1234567890">
                    @error('whatsapp')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="telegram" class="block text-[12px] font-medium text-slate-700 mb-2">Telegram</label>
                    <input id="telegram" name="telegram" type="text" value="{{ old('telegram', $setting->telegram) }}" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="@yourhandle">
                    @error('telegram')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- ======================================== -->
        <!-- FOOTER & COPYRIGHT -->
        <!-- ======================================== -->
        <div class="bg-white border border-slate-200 rounded-lg p-5 sm:p-6 mb-6">
            <div class="pb-4 border-b border-slate-100 mb-6">
                <h3 class="text-[16px] font-semibold text-slate-900 flex items-center gap-2">
                    <i data-lucide="layers" class="w-5 h-5"></i>
                    Footer & Copyright
                </h3>
            </div>

            <div class="space-y-5">
                <div>
                    <label for="footer_text" class="block text-[12px] font-medium text-slate-700 mb-2">Footer Text</label>
                    <textarea id="footer_text" name="footer_text" rows="4" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="Enter footer text">{{ old('footer_text', $setting->footer_text) }}</textarea>
                    @error('footer_text')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="copyright_text" class="block text-[12px] font-medium text-slate-700 mb-2">Copyright Text</label>
                    <input id="copyright_text" name="copyright_text" type="text" value="{{ old('copyright_text', $setting->copyright_text) }}" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="© 2026 Your Company. All rights reserved.">
                    @error('copyright_text')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- ======================================== -->
        <!-- SEO META INFORMATION -->
        <!-- ======================================== -->
        <div class="bg-white border border-slate-200 rounded-lg p-5 sm:p-6 mb-6">
            <div class="pb-4 border-b border-slate-100 mb-6">
                <h3 class="text-[16px] font-semibold text-slate-900 flex items-center gap-2">
                    <i data-lucide="search" class="w-5 h-5"></i>
                    SEO Meta Information
                </h3>
            </div>

            <div class="space-y-5">
                <div>
                    <label for="meta_title" class="block text-[12px] font-medium text-slate-700 mb-2">Meta Title</label>
                    <input id="meta_title" name="meta_title" type="text" value="{{ old('meta_title', $setting->meta_title) }}" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="Your website title for search engines">
                    @error('meta_title')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="meta_description" class="block text-[12px] font-medium text-slate-700 mb-2">Meta Description</label>
                    <textarea id="meta_description" name="meta_description" rows="3" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="Your website description for search engines">{{ old('meta_description', $setting->meta_description) }}</textarea>
                    @error('meta_description')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="meta_keywords" class="block text-[12px] font-medium text-slate-700 mb-2">Meta Keywords</label>
                    <input id="meta_keywords" name="meta_keywords" type="text" value="{{ old('meta_keywords', $setting->meta_keywords) }}" class="w-full h-11 px-3 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="keyword1, keyword2, keyword3">
                    @error('meta_keywords')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- ======================================== -->
        <!-- GOOGLE ANALYTICS & MAP -->
        <!-- ======================================== -->
        <div class="bg-white border border-slate-200 rounded-lg p-5 sm:p-6 mb-6">
            <div class="pb-4 border-b border-slate-100 mb-6">
                <h3 class="text-[16px] font-semibold text-slate-900 flex items-center gap-2">
                    <i data-lucide="activity" class="w-5 h-5"></i>
                    Analytics & Maps
                </h3>
            </div>

            <div class="grid grid-cols-1 gap-5">
                <div>
                    <label for="google_analytics" class="block text-[12px] font-medium text-slate-700 mb-2">Google Analytics Code</label>
                    <textarea id="google_analytics" name="google_analytics" rows="3" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200 font-mono text-[11px]" placeholder="Paste your Google Analytics tracking code">{{ old('google_analytics', $setting->google_analytics) }}</textarea>
                    @error('google_analytics')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="google_map" class="block text-[12px] font-medium text-slate-700 mb-2">Google Map Embed Code</label>
                    <textarea id="google_map" name="google_map" rows="3" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-[13px] text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-200 font-mono text-[11px]" placeholder="Paste your Google Map embed code">{{ old('google_map', $setting->google_map) }}</textarea>
                    @error('google_map')
                        <p class="mt-2 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- ======================================== -->
        <!-- SUBMIT BUTTON -->
        <!-- ======================================== -->
        <div class="bg-white border border-slate-200 rounded-lg p-5 sm:p-6">
            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center h-10 px-4 border border-slate-300 rounded-lg text-[12px] font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="inline-flex items-center justify-center gap-2 h-10 px-6 bg-[#303035] hover:bg-[#222226] text-white rounded-lg text-[12px] font-medium">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    Save Settings
                </button>
            </div>
        </div>
    </form>
</section>

<script>
    function previewLogo(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('logoImg').src = e.target.result;
                document.getElementById('logoPreview').classList.remove('hidden');
                document.getElementById('logoEmpty').classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    }

    function previewFavicon(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('faviconImg').src = e.target.result;
                document.getElementById('faviconPreview').classList.remove('hidden');
                document.getElementById('faviconEmpty').classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    }
</script>

@endsection
