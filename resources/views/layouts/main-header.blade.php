        <!--=================================
 header start-->
 <style>

img:hover{
  transform: scale(1.3);transition: .3s;
}

#jj:hover{
 transform: scale(1.6);transition: .3s; 
}
</style>
        <nav class="admin-header navbar navbar-default col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
            <!-- logo -->
            <div class=" navbar-brand-wrapper">
                <a class="navbar-brand brand-logo center" href="#"><img id="jj" src="{{asset('assets/images/logo111.png')}}" style="width:30%;height:30%;" alt=""></a>
                     
            </div>
            <!-- Top bar left -->
            <ul class="nav navbar-nav mr-auto">
                <li class="nav-item">
                    <a id="button-toggle" class="button-toggle-nav inline-block ml-20 pull-left"
                        href="javascript:void(0);"><i class="zmdi zmdi-menu ti-align-right"></i></a>
                </li>
                <li class="nav-item">
                    <div class="search">
                        <a class="search-btn not_click" href="javascript:void(0);"></a>
                        <div class="search-box not-click">
                            <input type="text" class="not-click form-control" placeholder="Search" value=""
                                name="search">
                            <button class="search-button" type="submit"> <i class="fa fa-search not-click"></i></button>
                        </div>
                    </div>
                </li>
            </ul>
            <!-- top bar right -->
            <ul class="nav navbar-nav ml-auto">
                <li class="nav-item dropdown ">
                    <a class="nav-link top-nav" data-toggle="dropdown" href="#" role="button" aria-haspopup="true"
                        aria-expanded="false">
                        <i class="ti-bell"></i>
                        <span class="badge badge-danger notification-status"> </span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right dropdown-big dropdown-notifications">
                        <div class="dropdown-header notifications">
                            <strong>{{trans('main_trans.notifications')}}</strong>
                            <span class="badge badge-pill badge-warning">05</span>
                        </div>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item">New registered user <small
                                class="float-right text-muted time">Just now</small> </a>
                       
                    </div>
                </li>
                <li class="nav-item dropdown ">
                    <a class="nav-link top-nav" data-toggle="dropdown" href="#" role="button" aria-haspopup="true"
                        aria-expanded="true"> <i class=" ti-view-grid"></i> </a>
                    <div class="dropdown-menu dropdown-menu-right dropdown-big">
                        <div class="dropdown-header">
                            <strong>Quick Links</strong>
                        </div>
                        <div class="dropdown-divider"></div>
                        <div class="nav-grid">
                            <a href="#" class="nav-grid-item"><i class="ti-files text-primary"></i>
                                <h5>New Task</h5>
                            </a>
                            <a href="#" class="nav-grid-item"><i class="ti-check-box text-success"></i>
                                <h5>Assign Task</h5>
                            </a>
                        </div>
                        <div class="nav-grid">
                            <a href="#" class="nav-grid-item"><i class="ti-pencil-alt text-warning"></i>
                                <h5>Add Orders</h5>
                            </a>
                            <a href="#" class="nav-grid-item"><i class="ti-truck text-danger "></i>
                                <h5>New Orders</h5>
                            </a>
                        </div>
                    </div>
                </li>
                <li class="nav-item dropdown mr-30">
                    <a class="nav-link nav-pill user-avatar" data-toggle="dropdown" href="#" role="button"
                        aria-haspopup="true" aria-expanded="false">
                        <img src="{{asset('assets/images/admin.png')}}" alt="avatar">
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <div class="dropdown-header">
                            <div class="media">
                                <div class="media-body">
                                    @if(auth('student')->check())
                                    <h5 class="mt-0 mb-0">{{Auth('student')->user()->name}}</h5>
                                    <span>{{Auth('student')->user()->email}}</span>
                                    @elseif(auth('teacher')->check())
                                    <h5 class="mt-0 mb-0">{{Auth('teacher')->user()->name}}</h5>
                                    <span>{{Auth('teacher')->user()->email}}</span>
                                    @elseif(auth('parent')->check())
                                    <h5 class="mt-0 mb-0">{{Auth('parent')->user()->name}}</h5>
                                    <span>{{Auth('parent')->user()->email}}</span>
                                    @else
                                    <h5 class="mt-0 mb-0">{{Auth('web')->user()->name}}</h5>
                                    <span>{{Auth('web')->user()->email}}</span>
                                    @endif  
                                </div>
                            </div>
                        </div>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#"><i class="text-secondary ti-reload"></i>Activity</a>
                        <a class="dropdown-item" href="#"><i class="text-success ti-email"></i>Messages</a>
                        <a class="dropdown-item" href="#"><i class="text-warning ti-user"></i>Profile</a>
                        <a class="dropdown-item" href="#"><i class="text-dark ti-layers-alt"></i>Projects <span
                                class="badge badge-info">6</span> </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#"><i class="text-info ti-settings"></i>Settings</a>
                        {{-- <a class="dropdown-item" href="{{route('logout')}}"><i class="text-danger ti-unlock"></i>Logout</a> --}}

                        @if(auth('student')->check())
                        <form method="GET" action="{{ route('logout','student') }}">
                        @elseif(auth('teacher')->check())
                        <form method="GET" action="{{ route('logout','teacher') }}">
                        @elseif(auth('parent')->check())
                        <form method="GET" action="{{ route('logout','parent') }}">
                        @else
                        <form method="GET" action="{{ route('logout','web') }}">
                        @endif

                        @csrf
                            <a class="dropdown-item" href="#" onclick="event.preventDefault();this.closest('form').submit();"><i class="text-danger ti-power-off"></i>تسجيل الخروج</a>
                        </form>

                    </div>
                </li>
            </ul>

         
                <div class="dropdown mr-5 ml-5">
                    <button class="btn dropdown-toggle bg-white" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                         
                        @if (App::getLocale() == 'en')
                        <img style="width:40%;height:40%" src="{{asset('assets/images/usa.png')}}" alt="avatar">
@else
<img style="width:40%;height:40%" src="{{asset('assets/images/syr.png')}}" alt="avatar">
@endif

                        
                        
                        
                        
                    </button> 
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                        <ul style="list-style: none;padding:0!important;">
                            @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                                <li>
                                    <a class="dropdown-item" rel="alternate" hreflang="{{ $localeCode }}" href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
                                        {{ $properties['native'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                  </div>
          
        </nav>

      
