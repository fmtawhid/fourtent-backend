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
                class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">


                <!-- Card 1 -->

                <div
                    class="bg-white border border-slate-200 rounded-lg overflow-hidden">

                    <div class="p-4 flex items-start justify-between">

                        <div>

                            <p class="text-[13px] text-slate-500">
                                Today's Money
                            </p>

                            <h2 class="text-[25px] font-bold text-slate-900 mt-1">
                                $53k
                            </h2>

                        </div>


                        <div
                            class="w-12 h-12 rounded-lg bg-gradient-to-br from-[#303035] to-[#222226] flex items-center justify-center shadow-lg">

                            <i
                                data-lucide="briefcase-business"
                                class="w-5 h-5 text-white">
                            </i>

                        </div>

                    </div>


                    <div
                        class="border-t border-slate-100 px-4 py-3">

                        <p class="text-[13px]">
                            <span class="text-green-500 font-semibold">
                                +55%
                            </span>

                            <span class="text-slate-500">
                                than last week
                            </span>
                        </p>

                    </div>

                </div>


                <!-- Card 2 -->

                <div
                    class="bg-white border border-slate-200 rounded-lg overflow-hidden">

                    <div class="p-4 flex items-start justify-between">

                        <div>

                            <p class="text-[13px] text-slate-500">
                                Today's Users
                            </p>

                            <h2 class="text-[25px] font-bold text-slate-900 mt-1">
                                2300
                            </h2>

                        </div>


                        <div
                            class="w-12 h-12 rounded-lg bg-gradient-to-br from-[#303035] to-[#222226] flex items-center justify-center shadow-lg">

                            <i
                                data-lucide="user-round"
                                class="w-5 h-5 text-white">
                            </i>

                        </div>

                    </div>


                    <div
                        class="border-t border-slate-100 px-4 py-3">

                        <p class="text-[13px]">
                            <span class="text-green-500 font-semibold">
                                +3%
                            </span>

                            <span class="text-slate-500">
                                than last month
                            </span>
                        </p>

                    </div>

                </div>


                <!-- Card 3 -->

                <div
                    class="bg-white border border-slate-200 rounded-lg overflow-hidden">

                    <div class="p-4 flex items-start justify-between">

                        <div>

                            <p class="text-[13px] text-slate-500">
                                Ads Views
                            </p>

                            <h2 class="text-[25px] font-bold text-slate-900 mt-1">
                                3,462
                            </h2>

                        </div>


                        <div
                            class="w-12 h-12 rounded-lg bg-gradient-to-br from-[#303035] to-[#222226] flex items-center justify-center shadow-lg">

                            <i
                                data-lucide="bar-chart-3"
                                class="w-5 h-5 text-white">
                            </i>

                        </div>

                    </div>


                    <div
                        class="border-t border-slate-100 px-4 py-3">

                        <p class="text-[13px]">
                            <span class="text-red-500 font-semibold">
                                -2%
                            </span>

                            <span class="text-slate-500">
                                than yesterday
                            </span>
                        </p>

                    </div>

                </div>


                <!-- Card 4 -->

                <div
                    class="bg-white border border-slate-200 rounded-lg overflow-hidden">

                    <div class="p-4 flex items-start justify-between">

                        <div>

                            <p class="text-[13px] text-slate-500">
                                Sales
                            </p>

                            <h2 class="text-[25px] font-bold text-slate-900 mt-1">
                                $103,430
                            </h2>

                        </div>


                        <div
                            class="w-12 h-12 rounded-lg bg-gradient-to-br from-[#303035] to-[#222226] flex items-center justify-center shadow-lg">

                            <i
                                data-lucide="wallet-cards"
                                class="w-5 h-5 text-white">
                            </i>

                        </div>

                    </div>


                    <div
                        class="border-t border-slate-100 px-4 py-3">

                        <p class="text-[13px]">
                            <span class="text-green-500 font-semibold">
                                +5%
                            </span>

                            <span class="text-slate-500">
                                than yesterday
                            </span>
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
                            Website Views
                        </h3>

                        <p class="text-[13px] text-slate-500 mt-1">
                            Last Campaign Performance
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
                                campaign sent 2 days ago
                            </span>

                        </div>

                    </div>

                </div>


                <!-- Daily Sales -->

                <div
                    class="bg-white border border-slate-200 rounded-lg p-4">

                    <div class="mb-5">

                        <h3 class="text-[16px] font-semibold text-slate-900">
                            Daily Sales
                        </h3>

                        <p class="text-[13px] text-slate-500 mt-1">
                            (+15%) increase in today sales.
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
                                updated 4 min ago
                            </span>

                        </div>

                    </div>

                </div>


                <!-- Completed Tasks -->

                <div
                    class="bg-white border border-slate-200 rounded-lg p-4">

                    <div class="mb-5">

                        <h3 class="text-[16px] font-semibold text-slate-900">
                            Completed Tasks
                        </h3>

                        <p class="text-[13px] text-slate-500 mt-1">
                            Last Campaign Performance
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
                                just updated
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </section>


@endsection

  