   <!-- Start Navbar Area -->
   <div class="navbar-area fixed-top">
       <div class="mobile-responsive-nav">
           <div class="container">
               <div class="mobile-responsive-menu">
                   <div class="logo">
                       <a href="index.html">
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
                           <li class="nav-item">
                               <a href="#" class="dropdown-toggle nav-link 
                        <?php if (in_array($current_page, ['courses-list.html', 'courses-grid.html', 'courses-details.html', 'courses-with-sidebar.html'])) {
                            echo 'active';
                        } ?>">
                                   Courses
                               </a>

                               <ul class="dropdown-menu">
                                   <li class="nav-item">
                                       <a href="course.php" class="nav-link">Courses List</a>
                                   </li>
                                   <li class="nav-item">
                                       <a href="courses-grid.html" class="nav-link">Courses Grid</a>
                                   </li>
                                   <li class="nav-item">
                                       <a href="courses-details.html" class="nav-link">Courses Details</a>
                                   </li>
                                   <li class="nav-item">
                                       <a href="courses-with-sidebar.html" class="nav-link">Courses With Sidebar</a>
                                   </li>
                               </ul>
                           </li>

                           <!-- Reviews -->
                          

                           <!-- Blog -->
                           <li class="nav-item">
                               <a href="#" class=" nav-link 
                        <?php if (in_array($current_page, ['blog-standard.html', 'blog-details.html', 'blog-with-sidebar.html', 'blog-without-sidebar.html'])) {
                            echo 'active';
                        } ?>">
                                   Blog
                               </a>

                              
                           </li>

                            <li class="nav-item">
                               <a href="./testimonials.php" class="nav-link <?php if ($current_page == 'testimonials.php') {
                                                                                echo 'active';
                                                                            } ?>">
                                   Reviews
                               </a>
                           </li>

                           <!-- Contact -->
                           <li class="nav-item">
                               <a href="./contact.php" class="nav-link <?php if ($current_page == 'contact.php') {
                                                                            echo 'active';
                                                                        } ?>">
                                   Contacts
                               </a>
                           </li>

                       </ul>

                       <!-- Button -->
                       <div class="others-option position-relative d-flex align-items-center">
                           <div class="option-item">
                               <a href="courses-details.html" class="default-btn2">
                                   Start Free Trial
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
                               <a href="#" class="default-btn2">
                                   Start Free Trial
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