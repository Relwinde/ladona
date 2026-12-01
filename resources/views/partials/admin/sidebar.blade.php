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
                 <strong class="text-uppercase">La Dona</strong>
                 <span>|</span>
                 <span>Admin</span>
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

                 @can('orders.view')
                     <li class="nav-main-item">
                         <a @class(['nav-main-link', 'active' => Request::routeIs('orders.*')]) href="{{ route('orders.index') }}">
                             <i class="nav-main-link-icon si si-basket"></i>
                             <span class="nav-main-link-name">Commandes</span>
                         </a>
                     </li>
                 @endcan

                 @can('users.view')
                     <li class="nav-main-item">
                         <a @class(['nav-main-link', 'active' => Request::routeIs('users.*')]) href="{{ route('users.index') }}">
                             <i class="nav-main-link-icon si si-users"></i>
                             <span class="nav-main-link-name">Utilisateurs</span>
                         </a>
                     </li>
                 @endcan

                 @can('products.view')
                     <li class="nav-main-item">
                         <a @class(['nav-main-link', 'active' => Request::routeIs('products.*')]) href="{{ route('products.index') }}">
                             <i class="nav-main-link-icon si si-bag"></i>
                             <span class="nav-main-link-name">Produits</span>
                         </a>
                     </li>
                 @endcan

                 @can('categories.view')
                     <li class="nav-main-item">
                         <a @class([
                             'nav-main-link',
                             'active' => Request::routeIs('categories.*'),
                         ]) href="{{ route('categories.index') }}">
                             <i class="nav-main-link-icon si si-tag"></i>
                             <span class="nav-main-link-name">Catégories</span>
                         </a>
                     </li>
                 @endcan

                 @can('roles.view')
                     <li class="nav-main-item">
                         <a @class(['nav-main-link', 'active' => Request::routeIs('roles.*')]) href="{{ route('roles.index') }}">
                             <i class="nav-main-link-icon si si-lock"></i>
                             <span class="nav-main-link-name">Rôles &amp; permissions</span>
                         </a>
                     </li>
                 @endcan

                 <li @class([
                     'nav-main-item',
                     'open' => Request::routeIs('delivery_addresses.*', 'announcements.*', 'coupons.*'),
                 ])>
                     <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true"
                         aria-expanded="{{ Request::routeIs('delivery_addresses.*', 'announcements.*', 'coupons.*') ? true : false }}"
                         href="javascript::void()">
                         <i class="nav-main-link-icon si si-settings"></i>
                         <span class="nav-main-link-name">Paramètres</span>
                     </a>

                     <ul class="nav-main-submenu">
                         <li class="nav-main-item">
                             <a @class([
                                 'nav-main-link',
                                 'active' => Request::routeIs('delivery_addresses.*'),
                             ]) href="{{ route('delivery_addresses.index') }}">
                                 <i class="nav-main-link-icon fa fa-map-marker-alt"></i>
                                 <span class="nav-main-link-name">Lieux de livraison</span>
                             </a>
                         </li>
                         @can('announcements.view')
                             <li class="nav-main-item">
                                 <a @class([
                                     'nav-main-link',
                                     'active' => Request::routeIs('announcements.*'),
                                 ]) href="{{ route('announcements.index') }}">
                                     <i class="nav-main-link-icon fa fa-bullhorn"></i>
                                     <span class="nav-main-link-name">Annonces promo</span>
                                 </a>
                             </li>
                         @endcan
                         @can('coupons.view')
                             <li class="nav-main-item">
                                 <a @class([
                                     'nav-main-link',
                                     'active' => Request::routeIs('coupons.*'),
                                 ]) href="{{ route('coupons.index') }}">
                                     <i class="nav-main-link-icon fa fa-ticket-alt"></i>
                                     <span class="nav-main-link-name">Codes promo</span>
                                 </a>
                             </li>
                         @endcan
                     </ul>
                 </li>
             </ul>
         </div>
         <!-- END Side Navigation -->
     </div>
     <!-- END Sidebar Scrolling -->
 </nav>
