<?php
/*
Template Name: Video
*/
get_header(); ?>

    <!-- Section: inner-header -->
    <section class="inner-header divider parallax layer-overlay overlay-dark-5" data-bg-img="<?php echo get_template_directory_uri(); ?>/assets/images/bg/bg1.html">
      <div class="container pt-100 pb-50">
        <!-- Section Content -->
        <div class="section-content pt-100">
          <div class="row">
            <div class="col-md-12">
              <h3 class="title text-white">Video Gallery</h3>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Section: Blog -->
    <section>
      <div class="container mt-30 mb-30 pt-30 pb-30">
        <div class="row">
          <div class="col-md-9 pull-right flip sm-pull-none">
            <div class="blog-posts single-post">
              <div class="row">
                <!-- Videos can be added here -->
              </div>
            </div>
          </div>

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