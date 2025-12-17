<?php
/*
Template Name: Contact
*/
get_header(); ?>

    <!-- Section: Blog -->
    <section>
      <div class="container mt-30 mb-30 pt-30 pb-30">
        <div class="row">
          <!--right sidebar-->
          <div class="col-md-9 pull-right flip sm-pull-none">
            <div class="blog-posts single-post">
              <div class="col-md-11" style="line-height:55px; font-size:24px">
                <strong>Contact Us</strong>
              </div>
              <div class="col-md-12" style="" class="text">
                <p><strong>National Child Relief Services</strong></p>
                <p>1160, Ram Nagar colony,<br />
                N.I.T Faridabad - 121006,Haryana, India</p>
                <p>Phone: 0129-4300549<br />
                Mail: support@nationalcrs.org</p>
              </div>
              <br /><br />
              <div class="col-md-12">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3510.2976027841164!2d77.30923816507689!3d28.380077982518024!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cdc4027fd1601%3A0x395db4d8ed7e029a!2sRam+Nagar%2C+New+Industrial+Town%2C+Faridabad%2C+Haryana+121001!5e0!3m2!1sen!2sin!4v1510838637512" width="100%" height="350" frameborder="0" style="border:0" allowfullscreen></iframe>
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