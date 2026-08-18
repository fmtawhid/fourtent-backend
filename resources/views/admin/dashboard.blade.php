@extends('layouts.admin-master')
@section('content')



        <!-- ================================================= -->
        <!-- CONTENT -->
        <!-- ================================================= -->

        <section class="px-5 lg:px-4 xl:px-4 pb-8">


            <!-- Heading -->

            <div class="mb-6">

                <h1 class="text-[24px] font-bold text-slate-900">
                    Dashboard
                </h1>

                <p class="text-[15px] text-slate-500 mt-1">
                    Check the sales, value and bounce rate by country.
                </p>

            </div>


            <!-- ================================================= -->
            <!-- STAT CARDS -->
            <!-- ================================================= -->

            <div
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">


                <!-- Card 1 - Total Blogs -->

                <div
                    class="bg-white border border-slate-200 rounded-lg overflow-hidden">

                    <div class="p-4 flex items-start justify-between">

                        <div>

                            <p class="text-[13px] text-slate-500">
                                Total Blogs
                            </p>

                            <h2 class="text-[25px] font-bold text-slate-900 mt-1">
                                {{ $total_blogs }}
                            </h2>

                        </div>


                        <div
                            class="w-12 h-12 rounded-lg bg-gradient-to-br from-[#303035] to-[#222226] flex items-center justify-center shadow-lg">

                            <i
                                data-lucide="file-text"
                                class="w-5 h-5 text-white">
                            </i>

                        </div>

                    </div>


                    <div
                        class="border-t border-slate-100 px-4 py-3">

                        <p class="text-[13px]">
                            <a href="{{ route('admin.blogs.index') }}" class="text-blue-500 font-semibold hover:underline">
                                View All →
                            </a>
                        </p>

                    </div>

                </div>


                <!-- Card 2 - Total Brands -->

                <div
                    class="bg-white border border-slate-200 rounded-lg overflow-hidden">

                    <div class="p-4 flex items-start justify-between">

                        <div>

                            <p class="text-[13px] text-slate-500">
                                Total Brands
                            </p>

                            <h2 class="text-[25px] font-bold text-slate-900 mt-1">
                                {{ $total_brands }}
                            </h2>

                        </div>


                        <div
                            class="w-12 h-12 rounded-lg bg-gradient-to-br from-[#303035] to-[#222226] flex items-center justify-center shadow-lg">

                            <i
                                data-lucide="briefcase"
                                class="w-5 h-5 text-white">
                            </i>

                        </div>

                    </div>


                    <div
                        class="border-t border-slate-100 px-4 py-3">

                        <p class="text-[13px]">
                            <a href="{{ route('admin.brands.index') }}" class="text-blue-500 font-semibold hover:underline">
                                View All →
                            </a>
                        </p>

                    </div>

                </div>


                <!-- Card 3 - Total Services -->

                <div
                    class="bg-white border border-slate-200 rounded-lg overflow-hidden">

                    <div class="p-4 flex items-start justify-between">

                        <div>

                            <p class="text-[13px] text-slate-500">
                                Total Services
                            </p>

                            <h2 class="text-[25px] font-bold text-slate-900 mt-1">
                                {{ $total_services }}
                            </h2>

                        </div>


                        <div
                            class="w-12 h-12 rounded-lg bg-gradient-to-br from-[#303035] to-[#222226] flex items-center justify-center shadow-lg">

                            <i
                                data-lucide="wrench"
                                class="w-5 h-5 text-white">
                            </i>

                        </div>

                    </div>


                    <div
                        class="border-t border-slate-100 px-4 py-3">

                        <p class="text-[13px]">
                            <a href="{{ route('admin.services.index') }}" class="text-blue-500 font-semibold hover:underline">
                                View All →
                            </a>
                        </p>

                    </div>

                </div>


                <!-- Card 4 - Total Portfolios -->

                <div
                    class="bg-white border border-slate-200 rounded-lg overflow-hidden">

                    <div class="p-4 flex items-start justify-between">

                        <div>

                            <p class="text-[13px] text-slate-500">
                                Total Portfolios
                            </p>

                            <h2 class="text-[25px] font-bold text-slate-900 mt-1">
                                {{ $total_portfolios }}
                            </h2>

                        </div>


                        <div
                            class="w-12 h-12 rounded-lg bg-gradient-to-br from-[#303035] to-[#222226] flex items-center justify-center shadow-lg">

                            <i
                                data-lucide="image"
                                class="w-5 h-5 text-white">
                            </i>

                        </div>

                    </div>


                    <div
                        class="border-t border-slate-100 px-4 py-3">

                        <p class="text-[13px]">
                            <a href="{{ route('admin.portfolios.index') }}" class="text-blue-500 font-semibold hover:underline">
                                View All →
                            </a>
                        </p>

                    </div>

                </div>


                <!-- Card 5 - Total Testimonials -->

                <div
                    class="bg-white border border-slate-200 rounded-lg overflow-hidden">

                    <div class="p-4 flex items-start justify-between">

                        <div>

                            <p class="text-[13px] text-slate-500">
                                Total Testimonials
                            </p>

                            <h2 class="text-[25px] font-bold text-slate-900 mt-1">
                                {{ $total_testimonials }}
                            </h2>

                        </div>


                        <div
                            class="w-12 h-12 rounded-lg bg-gradient-to-br from-[#303035] to-[#222226] flex items-center justify-center shadow-lg">

                            <i
                                data-lucide="message-square"
                                class="w-5 h-5 text-white">
                            </i>

                        </div>

                    </div>


                    <div
                        class="border-t border-slate-100 px-4 py-3">

                        <p class="text-[13px]">
                            <a href="{{ route('admin.testimonials.index') }}" class="text-blue-500 font-semibold hover:underline">
                                View All →
                            </a>
                        </p>

                    </div>

                </div>


                <!-- Card 6 - Total Contact Messages -->

                <div
                    class="bg-white border border-slate-200 rounded-lg overflow-hidden">

                    <div class="p-4 flex items-start justify-between">

                        <div>

                            <p class="text-[13px] text-slate-500">
                                Total Contact SMS
                            </p>

                            <h2 class="text-[25px] font-bold text-slate-900 mt-1">
                                {{ $total_contact_messages }}
                            </h2>

                        </div>


                        <div
                            class="w-12 h-12 rounded-lg bg-gradient-to-br from-[#303035] to-[#222226] flex items-center justify-center shadow-lg">

                            <i
                                data-lucide="mail"
                                class="w-5 h-5 text-white">
                            </i>

                        </div>

                    </div>


                    <div
                        class="border-t border-slate-100 px-4 py-3">

                        <p class="text-[13px]">
                            <a href="{{ route('admin.contact-messages.index') }}" class="text-blue-500 font-semibold hover:underline">
                                View All →
                            </a>
                        </p>

                    </div>

                </div>


                <!-- Card 7 - Total Newsletter Subscribers -->

                <div
                    class="bg-white border border-slate-200 rounded-lg overflow-hidden">

                    <div class="p-4 flex items-start justify-between">

                        <div>

                            <p class="text-[13px] text-slate-500">
                                Total Newsletter Email
                            </p>

                            <h2 class="text-[25px] font-bold text-slate-900 mt-1">
                                {{ $total_newsletter_subscribers }}
                            </h2>

                        </div>


                        <div
                            class="w-12 h-12 rounded-lg bg-gradient-to-br from-[#303035] to-[#222226] flex items-center justify-center shadow-lg">

                            <i
                                data-lucide="mail-check"
                                class="w-5 h-5 text-white">
                            </i>

                        </div>

                    </div>


                    <div
                        class="border-t border-slate-100 px-4 py-3">

                        <p class="text-[13px]">
                            <a href="{{ route('admin.newsletter-subscribers.index') }}" class="text-blue-500 font-semibold hover:underline">
                                View All →
                            </a>
                        </p>

                    </div>

                </div>

            </div>


            <!-- ================================================= -->
            <!-- CHARTS -->
            <!-- ================================================= -->

            <div
                class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-5">


                <!-- Website Views -->

                <div
                    class="bg-white border border-slate-200 rounded-lg p-4">

                    <div class="mb-5">

                        <h3 class="text-[16px] font-semibold text-slate-900">
                            Blogs (Last 7 Days)
                        </h3>

                        <p class="text-[13px] text-slate-500 mt-1">
                            Blogs created by day
                        </p>

                    </div>

                    <div class="h-[220px]">

                        <canvas id="websiteChart"></canvas>

                    </div>


                    <div
                        class="border-t border-slate-100 pt-4 mt-3">

                        <div class="flex items-center gap-2 text-[12px]">

                            <i
                                data-lucide="clock-3"
                                class="w-3.5 h-3.5 text-slate-500">
                            </i>

                            <span class="text-slate-500">
                                updated now
                            </span>

                        </div>

                    </div>

                </div>


                <!-- Daily Sales -->

                <div
                    class="bg-white border border-slate-200 rounded-lg p-4">

                    <div class="mb-5">

                        <h3 class="text-[16px] font-semibold text-slate-900">
                            Total by Category
                        </h3>

                        <p class="text-[13px] text-slate-500 mt-1">
                            Content distribution
                        </p>

                    </div>

                    <div class="h-[220px]">

                        <canvas id="salesChart"></canvas>

                    </div>


                    <div
                        class="border-t border-slate-100 pt-4 mt-3">

                        <div class="flex items-center gap-2 text-[12px]">

                            <i
                                data-lucide="clock-3"
                                class="w-3.5 h-3.5 text-slate-500">
                            </i>

                            <span class="text-slate-500">
                                updated now
                            </span>

                        </div>

                    </div>

                </div>


                <!-- Completed Tasks -->

                <div
                    class="bg-white border border-slate-200 rounded-lg p-4">

                    <div class="mb-5">

                        <h3 class="text-[16px] font-semibold text-slate-900">
                            Contact Overview
                        </h3>

                        <p class="text-[13px] text-slate-500 mt-1">
                            Messages and subscriptions
                        </p>

                    </div>

                    <div class="h-[220px]">

                        <canvas id="tasksChart"></canvas>

                    </div>


                    <div
                        class="border-t border-slate-100 pt-4 mt-3">

                        <div class="flex items-center gap-2 text-[12px]">

                            <i
                                data-lucide="clock-3"
                                class="w-3.5 h-3.5 text-slate-500">
                            </i>

                            <span class="text-slate-500">
                                updated now
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <script>
            // Chart data from controller
            const chartLabels = {!! $chartLabels ?? json_encode(['M', 'T', 'W', 'T', 'F', 'S', 'S']) !!};
            const blogChartData = {!! $chartData ?? json_encode([0,0,0,0,0,0,0]) !!};
            const totalBlogs = {{ $total_blogs }};
            const totalBrands = {{ $total_brands }};
            const totalServices = {{ $total_services }};
            const totalPortfolios = {{ $total_portfolios }};
            const totalTestimonials = {{ $total_testimonials }};
            const totalContactMessages = {{ $total_contact_messages }};
            const totalNewsletterSubscribers = {{ $total_newsletter_subscribers }};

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

            // Website Views Chart (Blogs)
            setTimeout(() => {
                const websiteChartEl = document.getElementById('websiteChart');
                if (websiteChartEl) {
                    new Chart(websiteChartEl, {
                        type: 'bar',
                        data: {
                            labels: JSON.parse(chartLabels),
                            datasets: [{
                                data: blogChartData,
                                backgroundColor: '#43a047',
                                borderRadius: 4,
                                barPercentage: 0.65
                            }]
                        },
                        options: commonOptions
                    });
                }
            }, 100);

            // Sales Chart (Category Distribution)
            setTimeout(() => {
                const salesChartEl = document.getElementById('salesChart');
                if (salesChartEl) {
                    new Chart(salesChartEl, {
                        type: 'line',
                        data: {
                            labels: ['Blogs', 'Brands', 'Services', 'Portfolios', 'Testimonials'],
                            datasets: [{
                                data: [totalBlogs, totalBrands, totalServices, totalPortfolios, totalTestimonials],
                                borderColor: '#43a047',
                                backgroundColor: '#43a047',
                                borderWidth: 2,
                                pointRadius: 3,
                                pointBackgroundColor: '#43a047',
                                tension: 0.25
                            }]
                        },
                        options: commonOptions
                    });
                }
            }, 100);

            // Tasks Chart (Contact Overview)
            setTimeout(() => {
                const tasksChartEl = document.getElementById('tasksChart');
                if (tasksChartEl) {
                    new Chart(tasksChartEl, {
                        type: 'doughnut',
                        data: {
                            labels: ['Contact Messages', 'Newsletter'],
                            datasets: [{
                                data: [totalContactMessages, totalNewsletterSubscribers],
                                backgroundColor: ['#43a047', '#2196F3'],
                                borderWidth: 0
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom'
                                }
                            }
                        }
                    });
                }
            }, 100);
        </script>

@endsection

  