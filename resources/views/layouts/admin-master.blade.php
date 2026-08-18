<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- CKEditor -->
    <script src="https://cdn.ckeditor.com/ckeditor5/40.0.0/classic/ckeditor.js"></script>

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f5f5f5;
        }

        .sidebar-scroll::-webkit-scrollbar {
            width: 0;
        }

        .main-scroll::-webkit-scrollbar {
            height: 8px;
            width: 6px;
        }

        .main-scroll::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 20px;
        }
    </style>
</head>

<body class="text-slate-800">

<div class="min-h-screen flex">


    <!-- ================================================= -->
    <!-- SIDEBAR -->
    <!-- ================================================= -->

    <aside
        class="hidden lg:flex fixed left-2 top-2 bottom-2 w-[225px] bg-white rounded-lg border border-slate-200 flex-col z-50">

        <!-- Logo -->
        <div class="px-5 pt-5 pb-6">

            <div class="flex items-center gap-3">

                <div class="w-8 h-8 flex items-center justify-center">

                    <svg
                        width="30"
                        height="30"
                        viewBox="0 0 30 30"
                        fill="none">

                        <rect
                            x="4"
                            y="4"
                            width="22"
                            height="22"
                            rx="3"
                            stroke="#333"
                            stroke-width="1.5"/>

                        <path
                            d="M8 11L12 7L15 11L18 7L22 11"
                            stroke="#333"
                            stroke-width="1.5"/>

                        <circle
                            cx="11"
                            cy="16"
                            r="2"
                            stroke="#333"/>

                        <circle
                            cx="19"
                            cy="16"
                            r="2"
                            stroke="#333"/>

                        <path
                            d="M11 22H19"
                            stroke="#333"
                            stroke-width="1.5"/>

                    </svg>

                </div>

                <span class="text-[14px] font-medium">
                    Creative Tim
                </span>

            </div>

        </div>


        <!-- Navigation -->
        <div class="flex-1 overflow-y-auto sidebar-scroll px-3">

            <nav class="space-y-1">

                <a
                    href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-3 py-3 rounded-md {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-[#29282c] to-[#353439] text-white shadow-sm' : 'hover:bg-slate-50 text-slate-700' }}">

                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i>

                    <span class="text-[12px] font-semibold">
                        Dashboard
                    </span>

                </a>


            

                <div class="rounded-md {{ request()->routeIs('admin.blogs.*') || request()->routeIs('admin.categories.*') ? 'bg-slate-100' : '' }} overflow-hidden">
                    <button type="button" class="sidebar-blog-toggle w-full flex items-center justify-between px-3 py-3 rounded-md {{ request()->routeIs('admin.blogs.*') || request()->routeIs('admin.categories.*') ? 'bg-gradient-to-r from-[#29282c] to-[#353439] text-white shadow-sm' : 'hover:bg-slate-50 text-slate-700' }}" aria-expanded="true">
                        <span class="flex items-center gap-3 flex-1">
                            <i data-lucide="table-2" class="w-4 h-4 {{ request()->routeIs('admin.blogs.*') || request()->routeIs('admin.categories.*') ? 'text-white' : 'text-slate-500' }}"></i>
                            <span class="text-[12px] {{ request()->routeIs('admin.blogs.*') || request()->routeIs('admin.categories.*') ? 'font-semibold' : '' }}">
                                Blogs
                            </span>
                        </span>
                        <i data-lucide="chevron-down" class="w-4 h-4 transition-transform sidebar-blog-icon {{ request()->routeIs('admin.blogs.*') || request()->routeIs('admin.categories.*') ? 'text-white' : 'text-slate-500' }}"></i>
                    </button>

                    <div class="sidebar-blog-menu px-3 pb-2 pt-1 space-y-1 {{ request()->routeIs('admin.blogs.*') || request()->routeIs('admin.categories.*') ? '' : 'hidden' }}">
                        <a href="{{ route('admin.blogs.index') }}" class="flex items-center gap-2 px-2 py-2 rounded-md text-[11px] {{ request()->routeIs('admin.blogs.*') ? 'bg-[#e7e7ea] text-slate-900 font-medium' : 'text-slate-600 hover:bg-slate-50' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.blogs.*') ? 'bg-[#303035]' : 'bg-slate-300' }}"></span>
                            Blog List
                        </a>
                        <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-2 px-2 py-2 rounded-md text-[11px] {{ request()->routeIs('admin.categories.*') ? 'bg-[#e7e7ea] text-slate-900 font-medium' : 'text-slate-600 hover:bg-slate-50' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.categories.*') ? 'bg-[#303035]' : 'bg-slate-300' }}"></span>
                            Categories
                        </a>
                    </div>
                </div>


                <a
                    href="{{ route('admin.brands.index') }}"
                    class="flex items-center gap-3 px-3 py-3 rounded-md {{ request()->routeIs('admin.brands.*') ? 'bg-gradient-to-r from-[#29282c] to-[#353439] text-white shadow-sm' : 'hover:bg-slate-50 text-slate-700' }}">

                    <i data-lucide="receipt"
                       class="w-4 h-4 {{ request()->routeIs('admin.brands.*') ? 'text-white' : 'text-slate-500' }}"></i>

                    <span class="text-[12px] {{ request()->routeIs('admin.brands.*') ? 'font-semibold' : '' }}">
                        Brands
                    </span>

                </a>

                <a
                    href="{{ route('admin.services.index') }}"
                    class="flex items-center gap-3 px-3 py-3 rounded-md {{ request()->routeIs('admin.services.*') ? 'bg-gradient-to-r from-[#29282c] to-[#353439] text-white shadow-sm' : 'hover:bg-slate-50 text-slate-700' }}">

                    <i data-lucide="receipt"
                       class="w-4 h-4 {{ request()->routeIs('admin.services.*') ? 'text-white' : 'text-slate-500' }}"></i>

                    <span class="text-[12px] {{ request()->routeIs('admin.services.*') ? 'font-semibold' : '' }}">
                        Services
                    </span>

                </a>



                 <div class="rounded-md {{ request()->routeIs('admin.portfolios.*') || request()->routeIs('admin.types.*') ? 'bg-slate-100' : '' }} overflow-hidden">
                    <button type="button" class="sidebar-portfolio-toggle w-full flex items-center justify-between px-3 py-3 rounded-md {{ request()->routeIs('admin.portfolios.*') || request()->routeIs('admin.types.*') ? 'bg-gradient-to-r from-[#29282c] to-[#353439] text-white shadow-sm' : 'hover:bg-slate-50 text-slate-700' }}" aria-expanded="true">
                        <span class="flex items-center gap-3 flex-1">
                            <i data-lucide="table-2" class="w-4 h-4 {{ request()->routeIs('admin.portfolios.*') || request()->routeIs('admin.types.*') ? 'text-white' : 'text-slate-500' }}"></i>
                            <span class="text-[12px] {{ request()->routeIs('admin.portfolios.*') || request()->routeIs('admin.types.*') ? 'font-semibold' : '' }}">
                                Portfolio
                            </span>
                        </span>
                        <i data-lucide="chevron-down" class="w-4 h-4 transition-transform sidebar-portfolio-icon {{ request()->routeIs('admin.portfolios.*') || request()->routeIs('admin.types.*') ? 'text-white' : 'text-slate-500' }}"></i>
                    </button>

                    <div class="sidebar-portfolio-menu px-3 pb-2 pt-1 space-y-1 {{ request()->routeIs('admin.portfolios.*') || request()->routeIs('admin.types.*') ? '' : 'hidden' }}">
                        <a href="{{ route('admin.portfolios.index') }}" class="flex items-center gap-2 px-2 py-2 rounded-md text-[11px] {{ request()->routeIs('admin.portfolios.*') ? 'bg-[#e7e7ea] text-slate-900 font-medium' : 'text-slate-600 hover:bg-slate-50' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.portfolios.*') ? 'bg-[#303035]' : 'bg-slate-300' }}"></span>
                            Portfolio List
                        </a>
                        <a href="{{ route('admin.types.index') }}" class="flex items-center gap-2 px-2 py-2 rounded-md text-[11px] {{ request()->routeIs('admin.types.*') ? 'bg-[#e7e7ea] text-slate-900 font-medium' : 'text-slate-600 hover:bg-slate-50' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.types.*') ? 'bg-[#303035]' : 'bg-slate-300' }}"></span>
                            Portfolio Types
                        </a>
                    </div>
                </div>


                <a
                    href="{{ route('admin.testimonials.index') }}"
                    class="flex items-center gap-3 px-3 py-3 rounded-md {{ request()->routeIs('admin.testimonials.*') ? 'bg-gradient-to-r from-[#29282c] to-[#353439] text-white shadow-sm' : 'hover:bg-slate-50 text-slate-700' }}">

                    <i data-lucide="message-square"
                       class="w-4 h-4 {{ request()->routeIs('admin.testimonials.*') ? 'text-white' : 'text-slate-500' }}"></i>

                    <span class="text-[12px] {{ request()->routeIs('admin.testimonials.*') ? 'font-semibold' : '' }}">
                        Testimonials
                    </span>

                </a>


                <a
                    href="{{ route('admin.contact-messages.index') }}"
                    class="flex items-center gap-3 px-3 py-3 rounded-md {{ request()->routeIs('admin.contact-messages.*') ? 'bg-gradient-to-r from-[#29282c] to-[#353439] text-white shadow-sm' : 'hover:bg-slate-50 text-slate-700' }}">

                    <i data-lucide="mail"
                       class="w-4 h-4 {{ request()->routeIs('admin.contact-messages.*') ? 'text-white' : 'text-slate-500' }}"></i>

                    <span class="text-[12px] {{ request()->routeIs('admin.contact-messages.*') ? 'font-semibold' : '' }}">
                        Contact Messages
                    </span>

                </a>

                <a
                    href="{{ route('admin.newsletter-subscribers.index') }}"
                    class="flex items-center gap-3 px-3 py-3 rounded-md {{ request()->routeIs('admin.newsletter-subscribers.*') ? 'bg-gradient-to-r from-[#29282c] to-[#353439] text-white shadow-sm' : 'hover:bg-slate-50 text-slate-700' }}">

                    <i data-lucide="mail-check"
                       class="w-4 h-4 {{ request()->routeIs('admin.newsletter-subscribers.*') ? 'text-white' : 'text-slate-500' }}"></i>

                    <span class="text-[12px] {{ request()->routeIs('admin.newsletter-subscribers.*') ? 'font-semibold' : '' }}">
                        Newsletter
                    </span>

                </a>

                <a
                    href="{{ route('admin.settings.index') }}"
                    class="flex items-center gap-3 px-3 py-3 rounded-md {{ request()->routeIs('admin.settings.*') ? 'bg-gradient-to-r from-[#29282c] to-[#353439] text-white shadow-sm' : 'hover:bg-slate-50 text-slate-700' }}">

                    <i data-lucide="settings"
                       class="w-4 h-4 {{ request()->routeIs('admin.settings.*') ? 'text-white' : 'text-slate-500' }}"></i>

                    <span class="text-[12px] {{ request()->routeIs('admin.settings.*') ? 'font-semibold' : '' }}">
                        Settings
                    </span>

                </a>




                <!-- Account -->
                <div class="pt-6 pb-2 px-3">

                    <p class="text-[11px] font-bold text-slate-400">
                         PAGES
                    </p>

                </div>


                <a
                    href="{{ route('admin.abouts.index') }}"
                    class="flex items-center gap-3 px-3 py-3 rounded-md hover:bg-slate-50">

                    <i data-lucide="user"
                       class="w-4 h-4 text-slate-500"></i>

                    <span class="text-[12px]">
                        About Page
                    </span>

                </a>


               

            </nav>

        </div>


        <!-- Bottom -->
        <div class="px-4 pb-4 space-y-3">

            <a
                href="{{ route('index') }}"
                target="_blank"
                class="block w-full h-9 rounded-md border border-slate-800 text-[12px] font-medium hover:bg-slate-50 flex items-center justify-center">

                Visit Website

            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="w-full h-9 rounded-md bg-gradient-to-r from-[#27272a] to-[#36363b] text-white text-[12px] font-semibold shadow-md">

                    Logout

                </button>
            </form>

        </div>

    </aside>
    <!-- ================================================= -->
    <!-- MAIN -->
    <!-- ================================================= -->

    <main class="flex-1 lg:ml-[235px] min-w-0">


        <!-- ================================================= -->
        <!-- TOP NAVBAR -->
        <!-- ================================================= -->

        <header
            class="h-[70px] px-5 lg:px-8 flex items-center justify-between">

            <!-- Breadcrumb -->

            <div>

                <div class="flex items-center gap-3 text-[13px]">

                    <span class="text-slate-400">
                        Admin
                    </span>

                    <span class="text-slate-400">
                        /
                    </span>

                    <span class="font-medium text-slate-800">
                        @php
                            $routeName = request()->route()->getName();
                            $breadcrumbMap = [
                                'admin.dashboard' => 'Dashboard',
                                'admin.blogs.index' => 'Blog List',
                                'admin.blogs.create' => 'Create Blog',
                                'admin.blogs.edit' => 'Edit Blog',
                                'admin.categories.index' => 'Categories',
                                'admin.categories.create' => 'Create Category',
                                'admin.categories.edit' => 'Edit Category',
                                'admin.brands.index' => 'Brands',
                                'admin.brands.create' => 'Create Brand',
                                'admin.brands.edit' => 'Edit Brand',
                                'admin.services.index' => 'Services',
                                'admin.services.create' => 'Create Service',
                                'admin.services.edit' => 'Edit Service',
                                'admin.portfolios.index' => 'Portfolio',
                                'admin.portfolios.create' => 'Create Portfolio',
                                'admin.portfolios.edit' => 'Edit Portfolio',
                                'admin.types.index' => 'Portfolio Types',
                                'admin.types.create' => 'Create Type',
                                'admin.types.edit' => 'Edit Type',
                                'admin.testimonials.index' => 'Testimonials',
                                'admin.testimonials.create' => 'Create Testimonial',
                                'admin.testimonials.edit' => 'Edit Testimonial',
                                'admin.contact-messages.index' => 'Contact Messages',
                                'admin.contact-messages.show' => 'View Message',
                                'admin.newsletter-subscribers.index' => 'Newsletter',
                                'admin.settings.index' => 'Settings',
                                'admin.abouts.index' => 'About Page',
                                'admin.abouts.create' => 'Create About',
                                'admin.abouts.edit' => 'Edit About',
                                'profile.edit' => 'Edit Profile',
                            ];
                            echo $breadcrumbMap[$routeName] ?? ucfirst(str_replace(['admin.', '.'], [' ', ' '], $routeName));
                        @endphp
                    </span>

                </div>

            </div>


            <!-- Right -->

            <div class="hidden md:flex items-center gap-4">

                <!-- Search -->

                <div
                    class="w-[218px] h-10 bg-white border border-slate-300 rounded-lg flex items-center px-3">

                    <input
                        type="text"
                        placeholder="Type here..."
                        class="w-full text-[12px] outline-none bg-transparent placeholder:text-slate-400">

                </div>


                <!-- Builder -->

                <button
                    class="h-9 px-4 border border-pink-500 text-pink-500 rounded-lg text-[11px] font-medium hover:bg-pink-50">

                    Online Builder

                </button>


                <!-- Star -->

                <button
                    class="h-7 px-2 bg-white border border-slate-300 rounded-md flex items-center gap-1">

                    <i
                        data-lucide="star"
                        class="w-3.5 h-3.5">
                    </i>

                    <span class="text-[10px]">
                        Star
                    </span>

                </button>


                <span
                    class="text-[10px] text-slate-600 border border-slate-300 px-2 py-1 rounded-md -ml-4">

                    11,996

                </span>


                <!-- Icons -->

                <div class="relative">
                    <button class="user-dropdown-toggle">
                        <i
                            data-lucide="circle-user-round"
                            class="w-5 h-5 text-slate-500">
                        </i>
                    </button>
                    
                    <div class="user-dropdown-menu hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-slate-200 z-40">
                        <a href="{{ route('profile.edit') }}" class="block w-full text-left px-4 py-3 text-[12px] text-slate-700 hover:bg-slate-50 rounded-t-lg">
                            Edit Profile
                        </a>
                    </div>
                </div>

            </div>

        </header>


@yield('content')
    </main>
  <!-- ================================================= -->
    <!-- FLOATING SETTINGS -->
    <!-- ================================================= -->

    <a href="{{ route('admin.settings.index') }}"
        class="fixed right-5 bottom-5 w-12 h-12 bg-white rounded-full shadow-lg border border-slate-100 flex items-center justify-center z-50">

        <i
            data-lucide="settings"
            class="w-5 h-5 text-slate-700">
        </i>

</a>

</div>


<!-- ================================================= -->
<!-- JAVASCRIPT -->
<!-- ================================================= -->

<script>

    // Lucide
    lucide.createIcons();

    const blogToggle = document.querySelector('.sidebar-blog-toggle');
    const blogMenu = document.querySelector('.sidebar-blog-menu');
    const blogIcon = document.querySelector('.sidebar-blog-icon');

    if (blogToggle && blogMenu && blogIcon) {
        blogToggle.addEventListener('click', function () {
            const isHidden = blogMenu.classList.toggle('hidden');
            blogIcon.classList.toggle('rotate-180', !isHidden);
            blogToggle.setAttribute('aria-expanded', String(!isHidden));
        });
    }

    const portfolioToggle = document.querySelector('.sidebar-portfolio-toggle');
    const portfolioMenu = document.querySelector('.sidebar-portfolio-menu');
    const portfolioIcon = document.querySelector('.sidebar-portfolio-icon');

    if (portfolioToggle && portfolioMenu && portfolioIcon) {
        portfolioToggle.addEventListener('click', function () {
            const isHidden = portfolioMenu.classList.toggle('hidden');
            portfolioIcon.classList.toggle('rotate-180', !isHidden);
            portfolioToggle.setAttribute('aria-expanded', String(!isHidden));
        });
    }

    // User Dropdown
    const userDropdownToggle = document.querySelector('.user-dropdown-toggle');
    const userDropdownMenu = document.querySelector('.user-dropdown-menu');

    if (userDropdownToggle && userDropdownMenu) {
        userDropdownToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            userDropdownMenu.classList.toggle('hidden');
        });

        document.addEventListener('click', function () {
            userDropdownMenu.classList.add('hidden');
        });
    }

    // Common chart settings

    const commonOptions = {

        responsive: true,

        maintainAspectRatio: false,

        plugins: {

            legend: {
                display: false
            }

        },

        scales: {

            x: {

                grid: {
                    display: false
                },

                ticks: {
                    color: '#666',
                    font: {
                        size: 11
                    }
                }

            },

            y: {

                beginAtZero: true,

                grid: {
                    color: '#e5e7eb'
                },

                ticks: {
                    color: '#666',
                    font: {
                        size: 11
                    }
                }

            }

        }

    };


    // ================================================
    // WEBSITE VIEWS
    // ================================================

    if (!window.chartInitialized) {
        const websiteChartEl = document.getElementById('websiteChart');
        if (websiteChartEl && websiteChartEl.offsetParent !== null) {
            try {
                new Chart(
                    websiteChartEl,
                    {
                        type: 'bar',
                        data: {
                            labels: ['M', 'T', 'W', 'T', 'F', 'S', 'S'],
                            datasets: [{
                                data: [50, 45, 20, 27, 50, 60, 75],
                                backgroundColor: '#43a047',
                                borderRadius: 4,
                                barPercentage: 0.65
                            }]
                        },
                        options: commonOptions
                    }
                );
            } catch(e) {}
        }
    }


    // ================================================
    // DAILY SALES
    // ================================================

    if (!window.chartInitialized) {
        const salesChartEl = document.getElementById('salesChart');
        if (salesChartEl && salesChartEl.offsetParent !== null) {
            try {
                new Chart(
                    salesChartEl,
                    {
                        type: 'line',
                        data: {
                            labels: ['J', 'F', 'M', 'A', 'M', 'J', 'J', 'A', 'S', 'O', 'N', 'D'],
                            datasets: [{
                                data: [120, 230, 130, 430, 250, 350, 270, 180, 90, 300, 310, 220],
                                borderColor: '#43a047',
                                backgroundColor: '#43a047',
                                borderWidth: 2,
                                pointRadius: 3,
                                pointBackgroundColor: '#43a047',
                                tension: 0.25
                            }]
                        },
                        options: commonOptions
                    }
                );
            } catch(e) {}
        }
    }


    // ================================================
    // COMPLETED TASKS
    // ================================================

    if (!window.chartInitialized) {
        const tasksChartEl = document.getElementById('tasksChart');
        if (tasksChartEl && tasksChartEl.offsetParent !== null) {
            try {
                new Chart(
                    tasksChartEl,
                    {
                        type: 'line',
                        data: {
                            labels: ['Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                            datasets: [{
                                data: [50, 40, 300, 220, 500, 250, 400, 220, 500],
                                borderColor: '#43a047',
                                backgroundColor: '#43a047',
                                borderWidth: 2,
                                pointRadius: 3,
                                pointBackgroundColor: '#43a047',
                                tension: 0.2
                            }]
                        },
                        options: commonOptions
                    }
                );
            } catch(e) {}
        }
    }

</script>

</body>
</html>