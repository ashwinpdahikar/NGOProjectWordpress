<?php
/*
Template Name: Gallery
*/
get_header(); ?>

    <!-- Section: Blog -->
    <section>
      <div class="container mt-30 mb-30 pt-30 pb-30">
        <div class="row">
          <!--right sidebar-->
          <div class="col-md-9 pull-right flip sm-pull-none">
            <div class="blog-posts single-post">
              <div style="line-height:55px; font-size:24px">
                <strong>GALLERY</strong>
              </div>
              <div class="row">
                <div class="col-md-4">
                  <a href="<?php echo home_url('/details/17'); ?>">
                    <img src="<?php echo get_template_directory_uri(); ?>/uploads/event/covid4.jpg" width="250" height="250" style="border:1px solid #ddd;padding: 4px;border-radius: 4px;">
                    <p class="mt-10"><b>Covid-19</b></p>
                  </a>
                </div>
                <div class="col-md-4">
                  <a href="<?php echo home_url('/details/18'); ?>">
                    <img src="<?php echo get_template_directory_uri(); ?>/uploads/event/blank5.jpg" width="250" height="250" style="border:1px solid #ddd;padding: 4px;border-radius: 4px;">
                    <p class="mt-10"><b>Blanket Distribution</b></p>
                  </a>
                </div>
                <div class="col-md-4">
                  <a href="<?php echo home_url('/details/19'); ?>">
                    <img src="<?php echo get_template_directory_uri(); ?>/uploads/event/6763611.jpg" width="250" height="250" style="border:1px solid #ddd;padding: 4px;border-radius: 4px;">
                    <p class="mt-10"><b>Holi celebration</b></p>
                  </a>
                </div>
                <div class="col-md-4">
                  <a href="<?php echo home_url('/details/20'); ?>">
                    <img src="<?php echo get_template_directory_uri(); ?>/uploads/event/1438611.jpg" width="250" height="250" style="border:1px solid #ddd;padding: 4px;border-radius: 4px;">
                    <p class="mt-10"><b>Republic Day Celebration 2017</b></p>
                  </a>
                </div>
                <div class="col-md-4">
                  <a href="<?php echo home_url('/details/21'); ?>">
                    <img src="<?php echo get_template_directory_uri(); ?>/uploads/event/6228812.jpg" width="250" height="250" style="border:1px solid #ddd;padding: 4px;border-radius: 4px;">
                    <p class="mt-10"><b>Books Donation Drive</b></p>
                  </a>
                </div>
                <div class="col-md-4">
                  <a href="<?php echo home_url('/details/22'); ?>">
                    <img src="<?php echo get_template_directory_uri(); ?>/uploads/event/1415812.jpg" width="250" height="250" style="border:1px solid #ddd;padding: 4px;border-radius: 4px;">
                    <p class="mt-10"><b>Painting Competition</b></p>
                  </a>
                </div>
                <div class="col-md-4">
                  <a href="<?php echo home_url('/details/23'); ?>">
                    <img src="<?php echo get_template_directory_uri(); ?>/uploads/event/8734511.jpg" width="250" height="250" style="border:1px solid #ddd;padding: 4px;border-radius: 4px;">
                    <p class="mt-10"><b>Global Sustainability Summit 2017</b></p>
                  </a>
                </div>
              </div>
            </div>
          </div>

          <!--left sidebar-->
          <div class="col-md-3">
            <div class="sidebar sidebar-left mt-sm-30">
              <aside class="widget widget_upcoming_events">
                <div class="panel panel-success">
                  <div class="panel-heading">
                    <h3 class="panel-title" style="font-family:'Trebuchet MS', Arial, Helvetica, sans-serif">How you can help</h3>
                  </div>
                  <div class="panel-body">
                    <div style="line-height:35px;"><i class="fa fa-angle-double-right"></i> <a href="<?php echo home_url('/donate'); ?>">Get Involved</a></div>
                    <div style="line-height:35px;"><i class="fa fa-angle-double-right"></i> <a href="<?php echo home_url('/donate'); ?>">Corporate Social Responsibility</a></div>
                    <div style="line-height:35px;"><i class="fa fa-angle-double-right"></i> <a href="https://www.payumoney.com/paybypayumoney/#/26D9FD6B6246DC960DA10E235557A31A">Donate Now</a></div>
                  </div>
                </div>
              </aside>

              <aside class="widget widget_upcoming_events">
                <div class="panel panel-success">
                  <div class="panel-heading">
                    <h3 class="panel-title" style="font-family:'Trebuchet MS', Arial, Helvetica, sans-serif">Cases</h3>
                  </div>
                  <div class="panel-body">
                    <!-- Cases here -->
                  </div>
                </div>
              </aside>

              <div class="fb-page" data-href="https://www.facebook.com/nationalcrsorg/?fref=ts" data-tabs="timeline" data-height="325" data-small-header="true" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true">
                <blockquote cite="https://www.facebook.com/nationalcrsorg/?fref=ts" class="fb-xfbml-parse-ignore">
                  <a href="https://www.facebook.com/nationalcrsorg/?fref=ts">National Child Relief Services</a>
                </blockquote>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

<?php get_footer(); ?>