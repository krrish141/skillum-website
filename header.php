   <!-- Start Navbar Area -->
   <div class="navbar-area fixed-top">
       <div class="mobile-responsive-nav">
           <div class="container">
               <div class="mobile-responsive-menu">
                   <div class="logo">
                       <a href="index.php">
                           <img src="assets/images/skillum-logo.png" alt="logo">
                       </a>
                   </div>
               </div>
           </div>
       </div>

       <?php
        $current_page = basename($_SERVER['PHP_SELF']);
        ?>

       <div class="desktop-nav">
           <div class="container">
               <nav class="navbar navbar-expand-md navbar-light">

                   <!-- Logo -->
                   <a class="navbar-brand me-0" href="./index.php">
                       <img src="assets/images/skillum-logo.png" alt="logo">
                   </a>

                   <div class="collapse navbar-collapse mean-menu" id="navbarSupportedContent">

                       <ul class="navbar-nav mx-auto">

                           <!-- Home -->
                           <li class="nav-item">
                               <a href="./index.php" class="nav-link <?php if ($current_page == 'index.php') {
                                                                            echo 'active';
                                                                        } ?>">
                                   Home
                               </a>
                           </li>

                           <!-- About -->
                           <li class="nav-item">
                               <a href="./about.php" class="nav-link <?php if ($current_page == 'about.php') {
                                                                            echo 'active';
                                                                        } ?>">
                                   About
                               </a>
                           </li>

                           <!-- Courses -->
                           <li class="nav-item mega-menu">
                               <a href="#" class="dropdown-toggle nav-link ">
                                   Courses
                               </a>

                               <ul class="dropdown-menu mega-dropdown">

                                   <!-- Mechanical -->
                                   <li class="nav-item submenu-parent">
                                       <a href="#" class="nav-link">
                                           Mechanical <i class="fa-solid fa-chevron-right"></i>
                                       </a>

                                       <ul class="submenu-dropdown">

                                           <li>
                                               <a href="./mechanical-draughtsman.php">
                                                   Mechanical Draughtsman
                                               </a>
                                           </li>

                                           <li>
                                               <a href="./autocad-mechanical.php">
                                                   AutoCAD Mechanical
                                               </a>
                                           </li>

                                           <li>
                                               <a href="./solidworks-mechanical.php">
                                                   Solidworks
                                               </a>
                                           </li>

                                           <li>
                                               <a href="./nx.php">
                                                   NX
                                               </a>
                                           </li>

                                           <li>
                                               <a href="./catia.php">
                                                   Catia
                                               </a>
                                           </li>

                                           <li>
                                               <a href="./creo.php">
                                                   Creo
                                               </a>
                                           </li>

                                           <li>
                                               <a href="./inventor.php">
                                                   Inventor
                                               </a>
                                           </li>

                                           <li>
                                               <a href="./fusion360.php">
                                                   Fusion 360
                                               </a>
                                           </li>

                                           <li>
                                               <a href="./revit-MEP-BIM.php">
                                                   Revit MEP BIM
                                               </a>
                                           </li>

                                           <li>
                                               <a href="./ansys.php">
                                                   Ansys
                                               </a>
                                           </li>

                                           <li>
                                               <a href="./GD&T-mechanical.php">
                                                   GD&T
                                               </a>
                                           </li>

                                       </ul>
                                   </li>

                                   <!-- Civil BIM -->
                                   <li class="nav-item submenu-parent">
                                       <a href="#" class="nav-link">
                                           Civil BIM <i class="fa-solid fa-chevron-right"></i>
                                       </a>

                                       <ul class="submenu-dropdown">
                                           <li><a href="./civil-draughtsman.php">Civil Draughtsman</a></li>
                                           <li><a href="./autocad-civil.php">AutoCAD Civil</a></li>
                                           <li><a href="./civil-revitstructure.php">Revit Structure</a></li>
                                           <li><a href="./civil-revit-architecture.php">Revit Architecture</a></li>
                                       </ul>
                                   </li>

                                   <!-- Industrial Automation -->
                                   <li class="nav-item submenu-parent">
                                       <a href="#" class="nav-link">
                                           Industrial Automation <i class="fa-solid fa-chevron-right"></i>
                                       </a>

                                       <ul class="submenu-dropdown">
                                           <li><a href="./electrical-autocad-ia.php">Electrical AutoCAD</a></li>
                                           <li><a href="./plc-scada-ia.php">PLC Scada</a></li>
                                           <li><a href="./e-plan-ia.php">E-Plan</a></li>
                                           <li><a href="./hmi-ia.php">HMI</a></li>
                                           <li><a href="./mcc-panel-and-vfd-ia.php">MCC & VFD</a></li>

                                       </ul>
                                   </li>

                                   <!-- Data Science -->
                                   <li class="nav-item submenu-parent">
                                       <a href="#" class="nav-link">
                                           Data Science/IT <i class="fa-solid fa-chevron-right"></i>
                                       </a>

                                       <ul class="submenu-dropdown">
                                           <li><a href="./python-full-stack-development.php">Python Full Stack Development</a></li>
                                           <li><a href="./java-full-stack-development.php">Java Full Stack Development</a></li>
                                           <li><a href="./sql-course.php">SQL</a></li>
                                           <li><a href="./advance-excel-course.php">Advance Excel</a></li>
                                           <li><a href="./power-bi-course.php">Power BI</a></li>

                                       </ul>
                                   </li>

                               </ul>
                           </li>

                           <style>
                               /* Desktop */
                               .mega-menu {
                                   position: relative;
                               }

                               .mega-dropdown {
                                   width: 300px;
                                   padding: 0;
                                   border: none;
                                   border-radius: 0;
                                   background: #f5f5f5;
                               }

                               .submenu-parent {
                                   position: relative;
                               }

                               .submenu-parent>a {
                                   display: flex !important;
                                   justify-content: space-between;
                                   align-items: center;
                                   padding: 12px 20px !important;
                                   font-size: 18px;
                                   color: #222 !important;
                                   background: #f5f5f5;
                               }

                               .submenu-parent:hover>a {
                                   background: #f57c00;
                                   color: #fff !important;
                               }

                               .submenu-dropdown {
                                   position: absolute;
                                   left: 100%;
                                   top: 0;
                                   width: 320px;
                                   padding-left: 0;
                                   background: #fff;
                                   display: none;
                                   min-height: 100%;
                                   box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
                               }

                               .submenu-parent:hover .submenu-dropdown {
                                   display: block;
                               }

                               .submenu-dropdown li {
                                   list-style: none;
                               }

                               .submenu-dropdown li a {
                                   display: block;
                                   padding: 12px 15px;
                                   color: #222;
                                   font-size: 16px;
                                   text-decoration: none;
                                   transition: 0.3s;
                               }

                               .submenu-dropdown li a:hover {
                                   color: #f57c00;
                                   padding-left: 20px;
                               }


                               /* Mobile View */
                               @media only screen and (max-width: 991px) {

                                   .mega-dropdown {
                                       width: 100%;
                                       background: #fff;
                                   }

                                   .submenu-parent>a {
                                       padding: 14px 15px !important;
                                       font-size: 16px;
                                       background: #fff;
                                       border-bottom: 1px solid #eee;
                                   }

                                   .submenu-parent:hover>a {
                                       background: #f57c00;
                                       color: #fff !important;
                                   }

                                   .submenu-dropdown {
                                       position: static;
                                       width: 100%;
                                       display: none;
                                       box-shadow: none;
                                       background: #f9f9f9;
                                       min-height: auto;
                                   }

                                   .submenu-dropdown.active {
                                       display: block;
                                   }

                                   .submenu-dropdown li a {
                                       padding: 12px 25px;
                                       font-size: 15px;
                                       border-bottom: 1px solid #eee;
                                   }
                               }
                           </style>
                           <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
                           <script>
                               document.querySelectorAll('.submenu-parent > a').forEach(function(menu) {

                                   menu.addEventListener('click', function(e) {

                                       // Mobile only
                                       if (window.innerWidth <= 991) {

                                           e.preventDefault();

                                           let submenu = this.nextElementSibling;

                                           document.querySelectorAll('.submenu-dropdown').forEach(function(item) {
                                               if (item !== submenu) {
                                                   item.classList.remove('active');
                                               }
                                           });

                                           submenu.classList.toggle('active');
                                       }

                                   });

                               });
                           </script>
                           <!-- Reviews -->



                           <li class="nav-item">
                               <a href="./testimonials.php" class="nav-link <?php if ($current_page == 'testimonials.php') {
                                                                                echo 'active';
                                                                            } ?>">
                                   Testimonials
                               </a>
                           </li>

                           <li class="nav-item">
                               <a href="./contact.php" class="nav-link <?php if ($current_page == 'contact.php') {
                                                                            echo 'active';
                                                                        } ?>">
                                   Contact us
                               </a>
                           </li>


                       </ul>

                       <!-- Button -->
                       <div class="others-option position-relative d-flex align-items-center">
                           <div class="option-item">
                               <a href="./contact.php" class="default-btn2">
                                   Contact Us
                                   <img src="assets/images/icon/left-small.svg" alt="icon">
                               </a>
                           </div>
                       </div>

                   </div>
               </nav>
           </div>
       </div>
       <div class="others-option-for-responsive">
           <div class="container">
               <div class="dot-menu">
                   <div class="inner">
                       <div class="circle circle-one"></div>
                       <div class="circle circle-two"></div>
                       <div class="circle circle-three"></div>
                   </div>
               </div>

               <div class="container">
                   <div class="option-inner">
                       <div class="others-options justify-content-center d-flex align-items-center">
                           <div class="option-item">
                               <a href="./contact.php" class="default-btn2">
                                   Contact Us
                                   <img src="assets/images/icon/left-small.svg" alt="icon">
                               </a>
                           </div>
                       </div>
                   </div>
               </div>
           </div>
       </div>
   </div>
   <!-- End Navbar Area -->