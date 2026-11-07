 @use('Illuminate\Support\Facades\Request')

 <nav id="sidebar" aria-label="Main Navigation">
     <!-- Side Header -->
     <div class="content-header bg-white-5">
         <!-- Logo -->
         <a class="font-w600 text-dual" href="index.html">
             <span class="smini-visible">
                 <i class="fa fa-circle-notch text-primary"></i>
             </span>
             <span class="smini-hide font-size-h5 tracking-wider font-w400">
                 Administration
             </span>
         </a>
         <!-- END Logo -->
     </div>
     <!-- END Side Header -->

     <!-- Sidebar Scrolling -->
     <div class="js-sidebar-scroll">
         <!-- Side Navigation -->
         <div class="content-side">
             <ul class="nav-main">
                 <li class="nav-main-item">
                     <a @class([
                         'nav-main-link',
                         'active' => Request::routeIs('admin.dashboard'),
                     ]) href="{{ route('admin.dashboard') }}">
                         <i class="nav-main-link-icon si si-speedometer"></i>
                         <span class="nav-main-link-name">Dashboard</span>
                     </a>
                 </li>
             </ul>
         </div>
         <!-- END Side Navigation -->
     </div>
     <!-- END Sidebar Scrolling -->
 </nav>
