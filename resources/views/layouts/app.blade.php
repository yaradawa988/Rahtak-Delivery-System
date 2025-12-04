<!doctype html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('custom-css/index.css') }}">
    @yield('styles')
    <!-- Custom styles pushed from views -->
    @stack('styles')
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/logo.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('img/logo.png') }}">
<link rel="shortcut icon" href="{{ asset('img/logo.png') }}">



    <style>
    .btn-orange {
    background-color:rgb(252, 184, 122); 
    border: none;
    transition: all 0.3s ease-in-out;
    font-size: 16px;
    padding: 8px 18px;
    border-radius: 8px;
}

.btn-orange:hover {
    background-color: #ff7f00; 
    transform: scale(1.08);
    color: #fff !important;
}
.search-input {
    border-radius: 8px;
    padding: 10px 14px;
    border: 2px solid #ff9f43;
    transition: all 0.3s ease-in-out;
    font-size: 15px;
}

.search-input:focus {
    border-color: #ff7f00;
    box-shadow: 0 0 6px rgba(255, 159, 67, 0.5);
}

.btn-transparent-search {
    background: transparent;
    border: none;
    color: #ff9f43; 
    font-size: 22px;
    transition: all 0.3s ease-in-out;
}

.btn-transparent-search:hover {
    color: #ff7f00; 
    transform: scale(1.2);
}
.custom-btn-orange {
    background-color: #ff9f43;
    color: #fff !important;
    font-weight: bold;
    border-radius: 8px;
    padding: 8px 16px;
    transition: all 0.3s ease-in-out;
    font-size: 15px;
}

.custom-btn-orange:hover {
    background-color: #ff7f00;
    transform: scale(1.05);
    color: #fff !important;
}


</style>
</head>

<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-light-subtle shadow-sm">
            <div class="container">
                <a class="navbar-brand ms-auto" href="{{ url('/') }}">
                    <img src="{{ asset('img/logo.png') }}" style="width: 3rem;" />
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav ms-auto ">
                        @auth
                        <li class="nav-item">
    @php
        $role = auth()->user()->role;
    @endphp

    <li class="nav-item d-flex">
    <a class="btn custom-btn-orange align-self-center" href="
        {{ $role == 'admin' ? route('admin.dashboard') : ($role == 'driver' ? route('driver.dashboard') : route('home')) }}
    ">
        <i class="bi bi-speedometer2 me-1"></i>
        {{ $role == 'admin' ? 'لوحة التحكم' : ($role == 'driver' ? 'لوحة التحكم' : ' الرئيسية') }}
    </a>
</li>


                        @endauth
                        <li class="nav-item">
    <a class="btn btn-orange fw-bold text-white mx-2 d-flex align-items-center" 
       href="{{ route('stores.index', ['user_mode' => 1]) }}">
        <i class="bi bi-shop me-2"></i> المتاجر
    </a>
</li>

                    </ul>

                    <!-- Right Side Of Navbar -->

                    <div class="d-flex">
    <div class="container-fluid align-self-center">
        <form class="d-flex" role="search" action="{{ route('stores.index', ['user_mode' => 1]) }}" method="GET">
            <input 
                class="form-control search-input" 
                name="search_word" 
                type="search" 
                placeholder="ابحث عن متجر..." 
                aria-label="Search" 
                value="{{ request('search_word') }}" 
            />
            <button class="btn btn-transparent-search ms-2" type="submit">
                <i class="bi bi-search"></i>
            </button>
        </form>
    </div>
</div>



                        <ul class="navbar-nav me-auto">

                      



                            <!-- Authentication Links -->
                            @guest
    @if (Route::has('login'))
        <li class="nav-item d-flex">
            <a class="btn btn-orange fw-bold text-white mx-2" href="{{ route('login') }}">
                تسجيل الدخول
            </a>
        </li>
    @endif

    @if (Route::has('register'))
        <li class="nav-item d-flex">
            <a class="btn btn-orange fw-bold text-white mx-2" href="{{ route('register') }}">
                إنشاء حساب
            </a>
        </li>
    @endif


                            @else
                            <li class="nav-item d-flex">
    <a href="{{ route('cart.index') }}" class="btn btn-light position-relative m-2">
       
        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30"
            fill="currentColor" class="bi bi-cart4" viewBox="0 0 16 16">
            <path
                d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61 3H.5a.5.5 0 0 1-.5-.5M3.14 5l.5 2H5V5zM6 5v2h2V5zm3 0v2h2V5zm3 0v2h1.36l.5-2zm1.11 3H12v2h.61zM11 8H9v2h2zM8 8H6v2h2zM5 8H3.89l.5 2H5zm0 5a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0m9-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0" />
        </svg>

        @if($cart_count > 0)
    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
        {{ $cart_count }}
    </span>
@endif

    </a>
</li>

@php $user = auth()->user(); @endphp
@if($user && $user->role === 'user')
<li class="nav-item d-flex">
    <a href="{{ route('orders.myOrders') }}" class="btn btn-light position-relative m-2">
      
        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30"
            fill="currentColor" class="bi bi-basket-fill" viewBox="0 0 16 16">
            <path d="M2.5 1a.5.5 0 0 0 0 1h1.11l.401 1.607L6.29 12H9.71l2.279-8.393L12.39 2.607 12.5 2h1a.5.5 0 0 0 0-1h-11zM5.5 3h5l-1.5 5.5H7L5.5 3zM1 14a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-1H1v1z"/>
        </svg>
        @php
$ordersCount = auth()->user()->orders()->count();
@endphp
<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
    {{ $ordersCount }}
</span>

    </a>
</li>
@endif


<li class="nav-item d-flex">
    <a href="{{ route('favorites.index') }}" class="btn btn-light position-relative m-2">
        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30"
            fill="currentColor" class="bi bi-heart-fill" viewBox="0 0 16 16">
            <path fill-rule="evenodd"
                d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314" />
        </svg>

        @if($favoritesCount > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ $favoritesCount }}
            </span>
        @endif
    </a>
</li>


<li class="nav-item dropdown">
    <a class="btn btn-light position-relative m-2" href="{{ route('notifications.index') }}" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30"
             fill="currentColor" class="bi bi-bell-fill" viewBox="0 0 16 16">
            <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2m.995-14.901a1 1 0 1 0-1.99 0A5 5 0 0 0 3 6c0 1.098-.5 6-2 7h14c-1.5-1-2-5.902-2-7 0-2.42-1.72-4.44-4.005-4.901"/>
        </svg>

        @php
            $userNotifications = auth()->user()->notifications; // إشعارات المستخدم فقط
            $unreadCount = $userNotifications->whereNull('read_at')->count();
        @endphp

        @if($unreadCount > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ $unreadCount }}
            </span>
        @endif
    </a>

    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown" style="width: 350px;">
        @forelse($userNotifications->sortByDesc('created_at')->take(5) as $notification)
            @php
                $message = $notification->data['message'] ?? 'لديك إشعار جديد';
                $orderId = $notification->data['order_id'] ?? null;
            @endphp
            <li>
                <a href="{{ route('notifications.index') }}" class="dropdown-item d-flex align-items-start {{ $notification->read_at ? '' : 'bg-light' }}">
                    <div>
                        <p class="mb-0">{{ $message }}</p>
                        @if($orderId)
                            <small>Order #{{ $orderId }}</small><br>
                        @endif
                        <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                    </div>
                </a>
            </li>
        @empty
            <li class="dropdown-item text-center text-muted">لا توجد إشعارات</li>
        @endforelse

        <li>
            <a href="{{ route('notifications.index') }}" class="dropdown-item text-center text-primary">
                View All Notifications
            </a>
        </li>
    </ul>
</li>







                                <li class="nav-item dropdown d-flex me-3">
                                    <a id="navbarDropdown" class="nav-link dropdown-toggle align-self-center" href="#" role="button"
                                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                        {{ Auth::user()->name }}
                                    </a>

                                    <div class="dropdown-menu dropdown-menu-start" aria-labelledby="navbarDropdown">
                                        <a class="dropdown-item" href="{{ route('profile') }}">
                                            الملف الشخصي
                                        </a>

                                        <a class="dropdown-item" href="{{ route('logout') }}"
                                            onclick="event.preventDefault();
                                                        document.getElementById('logout-form').submit();">
                                            تسجيل الخروج
                                        </a>

                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                            @csrf
                                        </form>
                                    </div>
                                </li>
                            @endguest
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
      

        <main class="py-4">
            @yield('content')
        </main>
    </div>
    @yield('scripts')
</body>

</html>
