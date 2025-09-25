<!DOCTYPE html>
<html>
      <head lang="en">
            <style>
                /* Sidebar styles */
                .sidebar {
                    height: 100%;
                    width: 0;
                    position: fixed;
                    z-index: 1050;
                    top: 0;
                    left: 0;
                    background-color: #111;
                    overflow-x: hidden;
                    transition: 0.5s;
                    padding-top: 60px;
                }

                .sidebar a {
                    padding: 8px 8px 8px 32px;
                    text-decoration: none;
                    font-size: 20px;
                    color: #818181;
                    display: block;
                    transition: 0.3s;
                }

                .sidebar a:hover {
                    color: #f1f1f1;
                }

                .sidebar .close-btn {
                    position: absolute;
                    top: 0;
                    right: 25px;
                    font-size: 36px;
                    margin-left: 50px;
                }
            </style>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width,initial-scale=1">
            <link rel="stylesheet" href="{{asset('styles/bootstrap/dist/css/bootstrap.min.css')}}">
            <link rel="stylesheet" href="{{asset('styles/main/style.css')}}">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
            <title>{{$title}}</title>
      </head>

      <body>
        
        <!-- Sidebar -->
        <div id="sidebar-menu" class="sidebar">
            <a href="javascript:void(0)" class="close-btn" id="sidebarClose">&times;</a>
            <a href="/">Home</a>
            <a href="#">About</a>
            <a href="#">Contact</a>
        </div>

        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
            <div class="container">
                <button class="btn btn-outline-light me-2" id="sidebarToggle"><i class="fas fa-bars"></i></button>
                @php
                    use App\Models\Logo;
                    $logo = null;
                    // For logged in user
                    if(Auth::check()) {
                        $logo = Logo::where('user_id', Auth::id())->latest()->first();
                    } else {
                        // For visitors, try to get logo by organization if on /client/{organization_url}
                        $orgUrl = request()->segment(2);
                        if(request()->is('client/*') && $orgUrl) {
                            $userInfo = \App\Models\UserInfo::where('urls', $orgUrl)->first();
                            if($userInfo) {
                                $logo = Logo::where('user_id', $userInfo->user_id)->latest()->first();
                            }
                        }
                    }
                @endphp
                <a class="navbar-brand" href="/">
                    @if($logo && $logo->file_name)
                        <img src="{{ asset('uploads/' . $logo->file_name) }}" alt="Logo" style="max-height:40px;">
                    @else
                        <span>Your Logo</span>
                    @endif
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link active" href="/">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Contact</a>
                        </li>
                        @guest
                            @if (!request()->is('client/*'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">Login</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('registration') }}">Register</a>
                                </li>
                            @endif
                        @endguest
                        @auth
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    {{ Auth::user()->name }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                    <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>
                                    <li>
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                            @csrf
                                        </form>
                                        <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                                    </li>
                                </ul>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>
        <!-- End of Navbar -->

        <main>