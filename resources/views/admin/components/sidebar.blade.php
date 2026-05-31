
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
      @if($siteInfo->site_logo != '')
      <img src="{{asset('site/'.$siteInfo->site_logo)}}" class="bg-white py-2 px-4 w-100" >
      @else
      <span class="brand-text font-weight-light">{{$siteInfo->site_name}}</span>
      @endif
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="info">
          <a href="javascript:void(0)" class="d-block">{{session()->get('admin_name')}}</a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item">
            <a href="{{url('admin/dashboard')}}" class="nav-link {{(Request::path() == 'admin/dashboard')? 'active':''}}">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Dashboard
              </p>
            </a>
          </li>
          <li class="nav-item has-treeview {{(Request::path() == 'admin/rooms' || Request::path() == 'admin/category' || Request::path() == 'admin/facilities' || Request::path() == 'admin/taxes')? 'menu-open':''}}">
            <a href="javascript:void(0)" class="nav-link">
              <i class="nav-icon fas fa-hotel"></i>
              <p>Hotel <i class="fas fa-angle-left right"></i></p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{url('admin/rooms')}}" class="nav-link {{(Request::path() == 'admin/rooms')? 'active bg-primary':''}}">
                  <p>Rooms</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('admin/category')}}" class="nav-link {{(Request::path() == 'admin/category')? 'active bg-primary':''}}">
                  <p>Room categories</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('admin/facilities')}}" class="nav-link {{(Request::path() == 'admin/facilities')? 'active bg-primary':''}}">
                  <p>Facilities</p>
                </a>
              </li>
              
            </ul> 
          </li>
          <li class="nav-item">
            <a href="{{url('admin/booking')}}" class="nav-link {{(Request::path() == 'admin/booking')? 'active':''}}">
              <i class="nav-icon fas fa-calendar-alt"></i>
              <p>
                Bookings
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{url('admin/contact')}}" class="nav-link {{(Request::path() == 'admin/contact')? 'active':''}}">
              <i class="nav-icon fas fa-envelope"></i>
              <p>
                Contact
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{url('admin/users')}}" class="nav-link {{(Request::path() == 'admin/users')? 'active':''}}">
              <i class="nav-icon fas fa-users"></i>
              <p>
                Users
              </p>
            </a>
          </li>
          <li class="nav-item has-treeview {{(Request::path() == 'admin/banner' || Request::path() == 'admin/hotel-rules')? 'menu-open':''}}">
            <a href="javascript:void(0)" class="nav-link">
              <i class="nav-icon fas fa-paint-brush"></i>
              <p>Appearance <i class="fas fa-angle-left right"></i></p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{url('admin/banner')}}" class="nav-link {{(Request::path() == 'admin/banner')? 'active bg-primary':''}}">
                  <p>Banner Slider</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('admin/hotel-rules')}}" class="nav-link {{(Request::path() == 'admin/hotel-rules')? 'active bg-primary':''}}">
                  <p>Hotel Rules</p>
                </a>
              </li>
            </ul> 
          </li>
          <li class="nav-item has-treeview {{(Request::path() == 'admin/general-settings' || Request::path() == 'admin/profile-settings' || Request::path() == 'admin/social-links')? 'menu-open':''}}">
            <a href="javascript:void(0)" class="nav-link">
              <i class="nav-icon fas fa-cogs"></i>
              <p>Settings <i class="fas fa-angle-left right"></i></p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{url('admin/general-settings')}}" class="nav-link {{(Request::path() == 'admin/general-settings')? 'active bg-primary':''}}">
                  <p>General</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('admin/social-links')}}" class="nav-link {{(Request::path() == 'admin/social-links')? 'active bg-primary':''}}">
                  <p>Social Links</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('admin/profile-settings')}}" class="nav-link {{(Request::path() == 'admin/profile-settings')? 'active bg-primary':''}}">
                  <p>Profile</p>
                </a>
              </li>
            </ul> 
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
