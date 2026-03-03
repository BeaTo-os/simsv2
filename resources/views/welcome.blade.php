<!DOCTYPE html>
<html lang="en" class="h-full" dir="ltr" data-nav-layout="horizontal" data-nav-style="menu-click"
    data-menu-position="fixed">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Bobong Ice Plant </title>
    <meta name="description"
        content="An AI-enabled inventory and delivery management system for Bobong Ice Plant to track stock, sales, and logistics.">

    <link rel="icon" href="{{ asset('assets/images/brand-logos/favicon.ico') }}" type="image/x-icon">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <style>
        :root {
            --primary-rgb: 236, 72, 153;
            /* Tailwind Pink 500 */
        }

        /* Text Colors */
        .text-primary {
            color: #ec4899 !important;
        }

        .hover\:text-primary:hover {
            color: #db2777 !important;
        }

        /* Background Colors */
        .bg-primary {
            background-color: #ec4899 !important;
        }

        .bg-primary\/10 {
            background-color: rgba(236, 72, 153, 0.1) !important;
        }

        /* Borders */
        .border-primary,
        .\!border-primary {
            border-color: #ec4899 !important;
        }

        /* Buttons */
        .ti-btn-primary,
        .ti-btn-primary-full {
            background-color: #ec4899 !important;
            border-color: #ec4899 !important;
            color: #ffffff !important;
        }

        .ti-btn-primary:hover,
        .ti-btn-primary-full:hover {
            background-color: #db2777 !important;
            /* Darker Pink on Hover */
            border-color: #db2777 !important;
        }

        /* Theme Switcher specific */
        .color-primary-1 {
            background-color: #ec4899 !important;
        }

        /* Icons inside specific badges */
        .bg-img.text-primary i {
            color: #ec4899 !important;
        }

        .bxs-badge-check.text-primary {
            color: #ec4899 !important;
        }
    </style>

</head>

<body class="landing-body">

    <div id="hs-overlay-switcher" class="hs-overlay hidden ti-offcanvas ti-offcanvas-right" tabindex="-1">
        <div class="ti-offcanvas-header">
            <h5 class="ti-offcanvas-title">Switcher</h5>
            <button type="button"
                class="ti-btn flex-shrink-0 p-0 transition-none text-defaulttextcolor dark:text-defaulttextcolor/70 hover:text-gray-700 focus:ring-gray-400 focus:ring-offset-white  dark:hover:text-white/80 dark:focus:ring-white/10 dark:focus:ring-offset-white/10"
                data-hs-overlay="#hs-overlay-switcher">
                <span class="sr-only">Close modal</span>
                <i class="ri-close-circle-line leading-none text-lg"></i>
            </button>
        </div>
        <div class="ti-offcanvas-body" id="switcher-body">
            <div>
                <div>
                    <p class="switcher-style-head">Theme Color Mode:</p>
                    <div class="grid grid-cols-3 gap-x-6 switcher-style">
                        <div class="flex">
                            <input type="radio" name="theme-style" class="ti-form-radio" id="switcher-light-theme"
                                checked>
                            <label for="switcher-light-theme"
                                class="text-xs text-defaulttextcolor dark:text-defaulttextcolor/70 font-semibold ltr:ml-2 rtl:mr-2 ">Light</label>
                        </div>
                        <div class="flex">
                            <input type="radio" name="theme-style" class="ti-form-radio" id="switcher-dark-theme">
                            <label for="switcher-dark-theme"
                                class="text-xs text-defaulttextcolor dark:text-defaulttextcolor/70 font-semibold ltr:ml-2 rtl:mr-2 ">Dark</label>
                        </div>
                    </div>
                </div>
                <div class="theme-colors mt-4">
                    <p class="switcher-style-head">Theme Primary:</p>
                    <div class="flex switcher-style space-x-3 rtl:space-x-reverse">
                        <div class="ti-form-radio switch-select">
                            <input class="ti-form-radio color-input color-primary-1" type="radio" name="theme-primary"
                                id="switcher-primary" checked>
                        </div>
                        <div class="ti-form-radio switch-select">
                            <input class="ti-form-radio color-input color-primary-2" type="radio" name="theme-primary"
                                id="switcher-primary1">
                        </div>
                        <div class="ti-form-radio switch-select">
                            <input class="ti-form-radio color-input color-primary-3" type="radio" name="theme-primary"
                                id="switcher-primary2">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="landing-page-wrapper relative">

        <header class="app-header">
            <div class="main-header-container container-fluid">
                <div class="header-content-left">
                    <div class="header-element">
                        <div class="horizontal-logo">
                            <a href="/" class="header-logo">
                                <h3 class="font-bold text-primary toggle-logo">Bobong Ice Plant</h3>
                                <h3 class="font-bold text-white toggle-dark">Bobong Ice Plant</h3>
                            </a>
                        </div>
                    </div>
                    <div class="header-element">
                        <a aria-label="anchor" href="javascript:void(0);" class="sidemenu-toggle header-link">
                            <span class="open-toggle">
                                <i class="ri-menu-3-line text-xl"></i>
                            </span>
                        </a>
                    </div>
                </div>

                <div class="header-content-right">
                    <div class="header-element !items-center">
                        <div class="lg:hidden block">
                            <a href="{{ route('register') }}" class="ti-btn ti-btn-primary !m-0">Sign Up</a>
                            <a aria-label="anchor" href="javascript:void(0);" class="ti-btn m-0 p-2 px-3 ti-btn-success"
                                data-hs-overlay="#hs-overlay-switcher"><i
                                    class="ri-settings-3-line animate-spin-slow"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <aside class="app-sidebar sticky !top-0" id="sidebar">
            <div class="container-xl !p-0">
                <div class="main-sidebar">
                    <nav class="main-menu-container nav nav-pills flex-column sub-open">
                        <div class="landing-logo-container my-auto hidden lg:block">
                            <div class="responsive-logo text-center mt-3">
                                <a class="responsive-logo-light font-bold text-xl text-primary" href="/">Ice
                                    Plant</a>
                                <a class="responsive-logo-dark font-bold text-xl text-white" href="/">Ice
                                    Plant</a>
                            </div>
                        </div>
                        <ul class="main-menu mt-2">
                            <li class="slide"><a class="side-menu__item" href="#home"><span
                                        class="side-menu__label">Home</span></a></li>
                            <li class="slide"><a href="#features" class="side-menu__item"><span
                                        class="side-menu__label">Features</span></a></li>
                            <li class="slide"><a href="#about" class="side-menu__item"><span
                                        class="side-menu__label">About</span></a></li>
                            <li class="slide"><a href="#contact" class="side-menu__item"><span
                                        class="side-menu__label">Contact</span></a></li>
                        </ul>
                        <div class="lg:flex hidden space-x-2 rtl:space-x-reverse mt-2">
                            <a href="{{ route('register') ?? '#' }}"
                                class="ti-btn w-[6.375rem] ti-btn-primary-full m-0 p-2">Sign Up</a>
                            <a aria-label="anchor" href="javascript:void(0);"
                                class="ti-btn m-0 p-2 px-3 ti-btn-light !font-medium"
                                data-hs-overlay="#hs-overlay-switcher"><i
                                    class="ri-settings-3-line animate-spin-slow"></i></a>
                        </div>
                    </nav>
                </div>
            </div>
        </aside>
        <div class="main-content !p-0 landing-main dark:text-defaulttextcolor/70">

            <div class="landing-banner" id="home">
                <section class="section !pt-[6rem]">
                    <div class="container main-banner-container !pt-3 sm:!pt-[6rem]">
                        <div class="grid grid-cols-12 gap-x-6">
                            <div class="xxl:col-span-2 xl:col-span-2 lg:col-span-2 md:col-span-2 col-span-1"></div>
                            <div class="xxl:col-span-8 xl:col-span-8 lg:col-span-8 md:col-span-8 col-span-10">
                                <div class="py-4 pb-lg-0 text-center">
                                    <div class="mb-3">
                                        <h5 class="font-semibold text-fixed-white op-9">Welcome to Bobong Ice Plant
                                        </h5>
                                    </div>
                                    <p class="landing-banner-heading mb-3 cursor-default">AI-Enabled Inventory &
                                        Delivery Management System</p>
                                    <div class="fs-16 mb-5 text-fixed-white op-7"> Streamline your daily ice plant
                                        operations, monitor real-time stock levels, manage delivery logistics, and
                                        leverage AI to make data-driven decisions.</div>
                                    <a href="#features" class="m-1 ti-btn ti-btn-primary-full">
                                        Explore Features
                                        <i class="fe fe-eye ms-2 align-middle"></i>
                                    </a>
                                    <a href="{{ route('login') ?? '#' }}" class="m-1 ti-btn ti-btn-info-full">
                                        Access Dashboard
                                        <i class="fe fe-arrow-right rtl:rotate-180 ms-2 rtl:ms-0 align-middle"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="xxl:col-span-2 xl:col-span-2 lg:col-span-2 md:col-span-2 col-span-1"></div>
                        </div>
                    </div>
                </section>
            </div>
            <section class="section text-defaulttextcolor dark:text-defaulttextcolor/70  section-bg " id="features">
                <div class="container text-center position-relative">
                    <p class="text-[0.75rem] font-semibold text-success mb-1">
                        <span class="landing-section-heading">Features</span>
                    </p>
                    <div class="landing-title"></div>
                    <h3 class="font-semibold mb-2">Everything You Need to Run Your Ice Plant</h3>
                    <div class="row justify-content-center">
                        <div class="col-xl-7 mx-auto">
                            <p class="text-textmuted fs-15 mb-5 font-normal">A complete suite of tools built to
                                simplify stock tracking, delivery logistics, daily sales, and AI-assisted data
                                reporting.</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-12 gap-x-6 justify-center">
                        <div class="xl:col-span-12 col-span-12">
                            <div class="grid grid-cols-12 gap-x-6 justify-evenly">

                                <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                                    <div
                                        class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-4 p-6 active">
                                        <div class="bg-img mb-2 text-primary">
                                            <i class='bx bx-brain text-[3rem]'></i>
                                        </div>
                                        <div>
                                            <h5 class="font-bold">AI Assistant</h5>
                                            <p class="mb-0">Query your business data instantly using natural language
                                                to retrieve stock status and sales insights.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                                    <div
                                        class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-2 p-6">
                                        <div class="bg-img mb-2 text-info">
                                            <i class='bx bx-box text-[3rem]'></i>
                                        </div>
                                        <div>
                                            <h5 class="font-bold">Real-Time Inventory</h5>
                                            <p class="mb-0">Monitor daily production and current stock levels to
                                                prevent stockouts and overproduction.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                                    <div
                                        class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-3 p-6">
                                        <div class="bg-img mb-2 text-warning">
                                            <i class='bx bx-truck text-[3rem]'></i>
                                        </div>
                                        <div>
                                            <h5 class="font-bold">Delivery Tracking</h5>
                                            <p class="mb-0">Document the flow of products leaving the plant, tracking
                                                assigned riders, dates, and delivery volumes.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-6 col-span-12 mb-4">
                                    <div
                                        class="card rounded-sm bg-white dark:bg-bodybg features main-features main-features-4 p-6">
                                        <div class="bg-img mb-2 text-success">
                                            <i class='bx bx-line-chart text-[3rem]'></i>
                                        </div>
                                        <div>
                                            <h5 class="font-bold">Daily Sales Summaries</h5>
                                            <p class="mb-0">Log end-of-day sales totals to automatically reconcile
                                                inventory and track financial performance.</p>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="section bg-white dark:bg-bodybg text-defaulttextcolor dark:text-defaulttextcolor/70 "
                id="about">
                <div class="container text-center">
                    <p class="text-[0.75rem] font-semibold text-success mb-1"><span
                            class="landing-section-heading">Our Mission</span></p>
                    <div class="landing-title"></div>
                    <h3 class="font-semibold mb-2"> Modernizing Ice Plant Operations </h3>
                    <p class="text-textmuted fs-15 mb-5 font-normal">We believe that transitioning from manual tracking
                        to an automated system paves the way for efficient production, reduced waste, and better
                        business decisions.</p>

                    <div class="grid grid-cols-12 justify-center items-center mx-0 mt-5">
                        <div class="xxl:col-span-5 xl:col-span-5 lg:col-span-5 col-span-12 text-center">
                            <img src="{{ asset('assets/images/authentication/9.png') }}" alt=""
                                class="img-fluid inline-flex">
                        </div>
                        <div
                            class="xxl:col-span-7 xl:col-span-7 lg:col-span-7 col-span-12 pt-5 pb-0 px-lg-2 px-5 text-start">
                            <h4 class="text-lg-start font-medium mb-4">Built specifically to optimize the daily
                                operations of Bobong Ice Plant.</h4>
                            <div class="grid grid-cols-12">
                                <div class="col-span-12 md:col-span-12">
                                    <div class="flex mb-2">
                                        <span><i class='bx bxs-badge-check text-primary text-[1.125rem]'></i></span>
                                        <div class="ms-2">
                                            <h6 class="font-medium mb-0">Centralized Data Management</h6>
                                            <p class=" text-textmuted mb-3">Say goodbye to scattered notebooks and
                                                gut-feeling estimates. Keep your production, sales, and delivery records
                                                in one secure place.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-span-12 md:col-span-12">
                                    <div class="flex mb-2">
                                        <span><i class='bx bxs-badge-check text-primary text-[1.125rem]'></i></span>
                                        <div class="ms-2">
                                            <h6 class="font-medium mb-0">User-Friendly Interface</h6>
                                            <p class=" text-textmuted mb-3">Designed with simplicity in mind so owners,
                                                staff, and riders can learn to use it quickly and easily.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="section text-defaulttextcolor dark:text-defaulttextcolor/70 text-[0.813rem]"
                id="contact">
                <div class="container text-center">
                    <p class="text-[0.75rem] font-semibold text-success mb-1"><span
                            class="landing-section-heading">CONTACT US</span></p>
                    <div class="landing-title"></div>
                    <h3 class="font-semibold mb-2">Need Help Getting Started?</h3>
                    <div class="grid grid-cols-12 gap-x-6">
                        <div class="xl:col-span-9 col-span-12 mx-auto">
                            <p class="text-textmuted fs-15 mb-5 font-normal">Reach out to the system administrator for
                                account creation, technical support, or to log a missing delivery record.</p>
                        </div>
                    </div>
                    <div class="text-start grid grid-cols-12 gap-x-6 justify-between">
                        <div class="lg:col-span-4 col-span-12">
                            <div
                                class="card bg-white dark:bg-bodybg !shadow-none rounded-sm border dark:border-defaultborder/10">
                                <div class="box-body px-[3rem] py-[1.5rem]">
                                    <div class="flex mb-3 mt-3">
                                        <div
                                            class="contact-icon contact-icon-1  border !border-primary bg-primary/10 m-0">
                                            <i class="fe fe-map-pin !text-primary text-[1.0625rem]"></i>
                                        </div>
                                        <div class="ms-3 text-start">
                                            <h6 class="mb-1 font-medium">Location</h6>
                                            <p class="mb-4">Bobong Ice Plant Office</p>
                                        </div>
                                    </div>
                                    <div class="flex mb-3">
                                        <div class="contact-icon contact-icon-2 border !border-danger bg-danger/10">
                                            <i class="fe fe-mail !text-danger text-[1.0625rem]"></i>
                                        </div>
                                        <div class="ms-3 text-start">
                                            <h6 class="mb-1 font-medium">Email</h6>
                                            <p class="mb-4">support@bobongiceplant.local</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="lg:col-span-8 col-span-12">
                            <div
                                class="card bg-white dark:bg-bodybg !shadow-none rounded-sm border dark:border-defaultborder/10">
                                <div class="box-body px-[3rem] py-[2.4rem]">
                                    <div class="grid grid-cols-12 gap-x-6 mt-1 mb-3">
                                        <div class="xl:col-span-6 col-span-12">
                                            <div class="form-group ">
                                                <label for="cusName" class="form-label">Name <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="cusName"
                                                    placeholder="Enter your name">
                                            </div>
                                        </div>
                                        <div class="xl:col-span-6 col-span-12">
                                            <div class="form-group">
                                                <label for="cusEmail" class="form-label">Email <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="cusEmail"
                                                    placeholder="Enter your email">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="cusMessage" class="form-label">Message <span
                                                class="text-danger">*</span></label>
                                        <textarea rows="4" class="form-control" id="cusMessage" placeholder="Type your message here..."></textarea>
                                    </div>
                                    <div class="form-group mb-2 pt-1">
                                        <button class="ti-btn ti-btn-primary-full">Send Message</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <div
                class="text-center landing-main-footer py-4 opacity-[0.87] bg-white dark:bg-bodybg border-t dark:border-defaultborder/10">
                <span class="text-[#8c9097] text-[0.9375rem]"> Copyright © <span id="year"></span> <a
                        href="javascript:void(0);" class="!text-primary font-semibold"><u>Bobong Ice Plant</u></a>.
                    All
                    rights reserved.</span>
            </div>
        </div>
    </div>

    <div class="scrollToTop">
        <span class="arrow"><i class="ri-arrow-up-s-fill  text-[1.25rem]"></i></span>
    </div>

    <div id="responsive-overlay"></div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2"></script>

    <script src="{{ asset('assets/js/defaultmenu.js') }}"></script>

    <script src="{{ asset('assets/js/landing.js') }}"></script>

    <script src="{{ asset('assets/js/switch.js') }}"></script>

    <script src="{{ asset('assets/js/sticky.js') }}"></script>

</body>

</html>
