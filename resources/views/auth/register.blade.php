<!DOCTYPE html>
<html lang="en" dir="ltr" data-nav-layout="vertical" data-vertical-style="overlay" class="light"
    data-header-styles="light" data-menu-styles="light" data-toggled="close">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Ice Plant - Sign Up </title>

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
                            Sign Up</p>
                        <p class="mb-4 text-[#8c9097] opacity-[0.7] font-normal text-center">Join us by creating a free
                            account!</p>

                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <div class="grid grid-cols-12 gap-y-4">
                                <div class="xl:col-span-12 col-span-12">
                                    <label for="name" class="form-label text-default">Full Name</label>
                                    <input type="text" name="name"
                                        class="form-control form-control-lg w-full !rounded-md" id="name"
                                        placeholder="Enter your full name" value="{{ old('name') }}" required
                                        autofocus autocomplete="name">
                                    @error('name')
                                        <div class="text-danger mt-1 text-xs">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="xl:col-span-12 col-span-12">
                                    <label for="email" class="form-label text-default">Email</label>
                                    <input type="email" name="email"
                                        class="form-control form-control-lg w-full !rounded-md" id="email"
                                        placeholder="Enter your email" value="{{ old('email') }}" required
                                        autocomplete="username">
                                    @error('email')
                                        <div class="text-danger mt-1 text-xs">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="xl:col-span-12 col-span-12">
                                    <label for="password" class="form-label text-default">Password</label>
                                    <div class="input-group">
                                        <input type="password" name="password"
                                            class="form-control form-control-lg !rounded-tl-md !rounded-bl-md"
                                            id="password" placeholder="password" required autocomplete="new-password">
                                        <button class="ti-btn ti-btn-light !rounded-tl-none !rounded-bl-none !mb-0"
                                            type="button" onclick="createpassword('password',this)"><i
                                                class="ri-eye-off-line align-middle"></i></button>
                                    </div>
                                    @error('password')
                                        <div class="text-danger mt-1 text-xs">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="xl:col-span-12 col-span-12">
                                    <label for="password_confirmation" class="form-label text-default">Confirm
                                        Password</label>
                                    <div class="input-group">
                                        <input type="password" name="password_confirmation"
                                            class="form-control form-control-lg !rounded-tl-md !rounded-bl-md"
                                            id="password_confirmation" placeholder="confirm password" required
                                            autocomplete="new-password">
                                        <button class="ti-btn ti-btn-light !rounded-tl-none !rounded-bl-none !mb-0"
                                            type="button" onclick="createpassword('password_confirmation',this)"><i
                                                class="ri-eye-off-line align-middle"></i></button>
                                    </div>
                                    @error('password_confirmation')
                                        <div class="text-danger mt-1 text-xs">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="xl:col-span-12 col-span-12 grid mt-4">
                                    <button type="submit"
                                        class="ti-btn ti-btn-lg bg-primary text-white !font-medium">Create
                                        Account</button>
                                </div>
                            </div>
                        </form>
                        <div class="text-center">
                            <p class="text-[0.75rem] text-[#8c9097] mt-4">Already have an account? <a
                                    href="{{ route('login') }}" class="text-primary">Sign In</a></p>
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
