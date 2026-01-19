 <header class="header-area header-sticky">
     <div class="container">
         <div class="row">
             <div class="col-12">
                 <nav class="main-nav">
                     <a href="{{ route('home') }}" class="logo">Tour and <em> Travels</em></a>

                     <ul class="nav">
                         <li><a href="{{ route('home') }}" class="active">Home</a></li>
                         <li><a href="{{ route('packages') }}">Packages</a></li>
                         <li><a href="{{ route('blogs') }}">Blogs</a></li>
                         <li><a href="{{ route('about-us') }}">About Us</a></li>
                         <li><a href="{{ route('contact-us') }}">Contact Us</a></li>

                         @guest
                             {{-- Register --}}
                             <li class="dropdown">
                                 <a class="dropdown-toggle" data-toggle="dropdown" href="#" role="button">
                                     Register
                                 </a>
                                 <div class="dropdown-menu">
                                     <a class="dropdown-item" href="{{ route('user-register') }}">User</a>
                                     <a class="dropdown-item" href="{{ route('author.author-register') }}">Author</a>
                                 </div>
                             </li>

                             {{-- Login --}}
                             <li class="dropdown">
                                 <a class="dropdown-toggle" data-toggle="dropdown" href="#" role="button">
                                     Login
                                 </a>
                                 <div class="dropdown-menu">
                                     <a class="dropdown-item" href="{{ route('login') }}">User</a>
                                     <a class="dropdown-item" href="{{ route('author.login') }}">Author</a>
                                 </div>
                             </li>
                         @endguest

                         @auth
                             <li class="dropdown">
                                 <a class="dropdown-toggle" data-toggle="dropdown" href="#" role="button">
                                     {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
                                 </a>

                                 <div class="dropdown-menu dropdown-menu-right">


                                     @if (Auth::user()->role === 'admin')
                                         <a class="dropdown-item" href="{{ route('admin.index') }}">
                                             Dashboard
                                         </a>


                                         <form action="{{ route('admin.logout') }}" method="POST" class="px-3">
                                             @csrf
                                             <button type="submit" class="btn btn-link p-0 text-danger">Logout</button>
                                         </form>
                                     @elseif (Auth::user()->role === 'author')



                                         <form action="{{ route('author.logout') }}" method="POST" class="px-3">
                                             @csrf
                                             <button type="submit" class="btn btn-link p-0 text-danger">Logout</button>
                                         </form>
                                     @else



                                         <form action="{{ route('logout') }}" method="POST" class="px-3">
                                             @csrf
                                             <button type="submit" class="btn btn-link p-0 text-danger">Logout</button>
                                         </form>
                                     @endif

                                 </div>
                             </li>
                         @endauth



                     </ul>
                     <a class='menu-trigger'>
                         <span>Menu</span>
                     </a>
                     <!-- ***** Menu End ***** -->
                 </nav>
             </div>
         </div>
     </div>
 </header>
