<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="description" content="<?php bloginfo('description'); ?>" />
    <meta name="keywords" content="charity,crowdfunding,nonprofit,orphan,Poor,funding,fundrising,ngo,children" />
    <meta name="author" content="" />

    <?php wp_head(); ?>

    <!-- Favicon and Touch Icons -->
    <link href="<?php echo get_template_directory_uri(); ?>/assets/images/favicon.html" rel="shortcut icon" type="image/png">

    <!-- Facebook Pixel Code -->
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '4006211216072287');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=4006211216072287&amp;ev=PageView&amp;noscript=1"
    /></noscript>

    <div id="fb-root"></div>
    <script>(function(d, s, id) {
      var js, fjs = d.getElementsByTagName(s)[0];
      if (d.getElementById(id)) return;
      js = d.createElement(s); js.id = id;
      js.src = 'https://connect.facebook.net/en_GB/sdk.js#xfbml=1&version=v3.0&appId=1619532718337748&autoLogAppEvents=1';
      fjs.parentNode.insertBefore(js, fjs);
    }(document, 'script', 'facebook-jssdk'));</script>
</head>
<body <?php body_class(); ?>>
<div id="wrapper" class="clearfix">
  <!-- preloader -->
  <div id="preloader">
    <div id="spinner">
      <div class="preloader-dot-loading">
        <div class="cssload-loading"><i></i><i></i><i></i><i></i></div>
      </div>
    </div>
    <div id="disable-preloader" class="btn btn-default btn-sm">Disable Preloader</div>
  </div>

  <!-- Header -->
  <header class="header">
    <div class="header-top bg-theme-colored sm-text-center">
      <div class="container">
        <div class="row">
          <div class="col-md-2">
            <div class="widget no-border m-0">
              <ul class="styled-icons icon-dark icon-theme-colored icon-sm sm-text-center">
                <li><a href="https://www.facebook.com/nationalcrsorg/"><i class="fa fa-facebook"></i></a></li>
                <li><a href="https://twitter.com/nationalcrs2"><i class="fa fa-twitter"></i></a></li>
                <li><a href="https://in.linkedin.com/in/nationalcrs"><i class="fa fa-linkedin"></i></a></li>
              </ul>
            </div>
          </div>
          <div class="col-md-7">
            <div class="widget no-border m-0">
              <ul class="list-inline pull-right flip sm-pull-none sm-text-center mt-5">
                <li style="color:#FFF; font-weight:bold">All Donations are exempted Under Section 80 G(5)(vi) of Income Tax Act 1961</li>
                <li class="m-0 pl-10 pr-10"> <i class="fa fa-phone text-white"></i> <a class="text-white" href="tel:0129-4300549"> 0129-4300549</a> </li>
                <li class="m-0 pl-10 pr-10"> <i class="fa fa-envelope-o text-white"></i> <a class="text-white" href="mailto:support@nationalcrs.org">support@nationalcrs.org</a> </li>
              </ul>
            </div>
          </div>
          <div class="col-md-3">
            <div class="widget no-border m-0">
              <ul class="list-inline pull-right flip sm-pull-none sm-text-center mt-5">
                <li class="mt-sm-10 mb-sm-10">
                  <a class="btn btn-default btn-flat btn-xs bg-light p-5 font-11 pl-10 pr-10 fts-top" href="https://payu.in/pay/9E5FE41D81B039F7D2058FFD68DB1423?source=slashPay" target="_blank">Donate Now</a>
                </li>
                <li class="mt-sm-10 mb-sm-10">
                  <a class="btn btn-default btn-flat btn-xs bg-light p-5 font-11 pl-10 pr-10 fts-top" href="<?php echo home_url('/join-now'); ?>">Join Us</a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="header-nav">
      <div class="header-nav-wrapper navbar-scrolltofixed bg-silver-light">
        <div class="container">
          <nav id="menuzord-right" class="menuzord default no-bg" style=" padding-bottom:13px;">
            <a class="menuzord-brand pull-left flip" href="<?php echo home_url(); ?>"><img src="<?php echo get_template_directory_uri(); ?>/assets/Images/logo.png"></a>
            <ul class="menuzord-menu">
              <li class="">
                <a href="<?php echo home_url(); ?>">Home</a>
              </li>
              <li class="">
                <a href="#">About Us</a>
                <ul class="dropdown">
                  <li><a href="<?php echo home_url('/about-us'); ?>">What We Do</a></li>
                  <li><a href="<?php echo home_url('/legal'); ?>">Legal</a></li>
                  <li><a href="<?php echo home_url('/press-release'); ?>">Press Release</a></li>
                </ul>
              </li>
              <li class="">
                <a href="#">Gallery</a>
                <ul class="dropdown">
                  <li><a href="<?php echo home_url('/gallery'); ?>">Photo Gallery</a></li>
                  <li><a href="<?php echo home_url('/video'); ?>">Video Gallery</a></li>
                </ul>
              </li>
              <li class="">
                <a href="<?php echo home_url('/news'); ?>">News</a>
              </li>
              <li class="">
                <a href="<?php echo home_url('/events'); ?>">Events</a>
              </li>
              <li class="">
                <a href="<?php echo home_url('/projects'); ?>">Projects</a>
              </li>
              <li class="">
                <a href="<?php echo home_url('/contact'); ?>">Contact Us</a>
              </li>
              <li class="">
                <a href="<?php echo home_url('/donate'); ?>">Donate</a>
              </li>
            </ul>
          </nav>
        </div>
      </div>
    </div>
  </header>

  <!-- Start main-content -->
  <div class="main-content">