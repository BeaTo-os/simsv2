<!DOCTYPE html>
<html lang="en" dir="ltr" data-nav-layout="vertical" data-vertical-style="overlay" class="light"
    data-header-styles="light" data-menu-styles="light" data-toggled="close">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Ice Plant - Sign In </title>
    <meta name="Description" content="Sign in to your Smart Farm Management System">

    <link rel="icon" href="{{ asset('assets/images/brand-logos/favicon.ico') }}" type="image/x-icon">

    <script src="{{ asset('assets/js/authentication-main.js') }}"></script>

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body class="bg-white dark:!bg-bodybg">

    <div class="container">
        <div
            class="grid grid-cols-12 authentication authentication-basic items-center h-full text-defaultsize text-defaulttextcolor">
            <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-4 md:col-span-3 sm:col-span-2"></div>
            <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-4 md:col-span-6 sm:col-span-8 col-span-12">
                <div class="my-[2.5rem] flex justify-center">
                    <a href="{{ url('/') }}">
                        <h3 class="font-bold text-primary text-2xl">Ice Plant</h3>
                    </a>
                </div>
                <div class="box">
                    <div class="box-body !p-[3rem]">
                        <p
                            class="h5 font-semibold mb-2 text-center !text-defaulttextcolor dark:!text-defaulttextcolor/85">
                            Sign In</p>
                        <p class="mb-4 text-[#8c9097] opacity-[0.7] font-normal text-center">Welcome back!</p>

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="grid grid-cols-12 gap-y-4">
                                <div class="xl:col-span-12 col-span-12">
                                    <label for="email" class="form-label text-default">Email</label>
                                    <input type="email" name="email"
                                        class="form-control form-control-lg w-full !rounded-md @error('email') is-invalid @enderror"
                                        id="email" placeholder="Enter your email" required autofocus
                                        value="{{ old('email') }}">
                                    @error('email')
                                        <div class="text-danger mt-1 text-xs">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="xl:col-span-12 col-span-12">
                                    <label for="password" class="form-label text-default block">Password
                                        @if (Route::has('password.request'))
                                            <a href="{{ route('password.request') }}"
                                                class="float-right text-danger">Forget password?</a>
                                        @endif
                                    </label>
                                    <div class="input-group">
                                        <input type="password" name="password"
                                            class="form-control form-control-lg !rounded-tl-md !rounded-bl-md @error('password') is-invalid @enderror"
                                            id="password" placeholder="password" required>
                                        <button class="ti-btn ti-btn-light !rounded-tl-none !rounded-bl-none !mb-0"
                                            type="button" onclick="createpassword('password',this)"
                                            id="button-addon2"><i class="ri-eye-off-line align-middle"></i></button>
                                    </div>
                                    @error('password')
                                        <div class="text-danger mt-1 text-xs">{{ $message }}</div>
                                    @enderror

                                    <div class="mt-2">
                                        <div class="form-check flex items-center gap-2">
                                            <input class="form-check-input" type="checkbox" name="remember"
                                                id="remember_me">
                                            <label class="form-check-label text-[#8c9097] font-normal"
                                                for="remember_me">
                                                Remember password ?
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="xl:col-span-12 col-span-12 grid">
                                    <button type="submit"
                                        class="ti-btn ti-btn-lg bg-primary !border-0 text-white !font-medium">Sign
                                        In</button>
                                </div>
                            </div>
                        </form>
                        <div class="text-center">
                            <p class="text-[0.75rem] text-[#8c9097] mt-4">Dont have an account? <a
                                    href="{{ route('register') }}" class="text-primary">Sign Up</a></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-4 md:col-span-3 sm:col-span-2"></div>
        </div>
    </div>

    <script src="{{ asset('assets/js/show-password.js') }}"></script>

</body>

</html>
