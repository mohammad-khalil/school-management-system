<div class="scrollbar side-menu-bg" style="overflow: scroll">
    <ul class="nav navbar-nav side-menu" id="sidebarnav">
        <!-- menu item Dashboard-->
        <li>
            <a href="{{ url('/teacher/dashboard') }}">
                <div class="pull-left"><i class="ti-dashboard"></i><span
                        class="right-nav-text ">{{trans('main_trans.Dashboard')}}</span>
                </div>
                <div class="clearfix"></div>
            </a>
        </li>
        <!-- menu title -->
        <li class="mt-10 mb-10 text-muted pl-4 font-medium menu-title">{{Auth('teacher')->user()->name}}</li>

        <!-- الصفوف-->
        <li>
            <a href="{{route('classroomsbyteacher2',Auth('teacher')->user()->id)}}"><i class="ti-angle-double-left"></i><span
                    class="right-nav-text">الصفوف</span></a>
        </li>

        <!-- الطلاب-->
        <li>
            <a href="{{route('studentsbyteacher',Auth('teacher')->user()->id)}}"><i class="ti-angle-double-left"></i><span
                    class="right-nav-text">الطلاب</span></a>
        </li>


        <!-- الامتحانات-->
        <li>
            <a href="{{-- {{route('settings.index')}} --}}"><i class="ti-angle-double-left"></i><span
                    class="right-nav-text">الامتحانات</span></a>
        </li>

                <!-- sections-->
                <li>
                    <a href="javascript:void(0);" data-toggle="collapse" data-target="#sections-menu">
                        <div class="pull-left"><i class="ti-angle-double-left"></i><span
                                class="right-nav-text">التقارير</span></div>
                        <div class="pull-right"></div>
                        <div class="clearfix"></div>
                    </a>
                    <ul id="sections-menu" class="collapse" data-parent="#sidebarnav">
                        <li><a href="#">تقرير الحضور والغياب</a></li>
                        <li><a href="#">تقرير الامتحانات</a></li>
                    </ul>
        
                </li>

        <!-- الملف الشخصي-->
        <li>
            <a href="{{-- {{route('settings.index')}} --}}"><i class="ti-angle-double-left"></i><span
                    class="right-nav-text">الملف الشخصي</span></a>
        </li>

    </ul>
</div>
