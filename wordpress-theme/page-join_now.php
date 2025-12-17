<?php
/*
Template Name: Join Now
*/
get_header(); ?>

    <!-- Section: inner-header -->
    <section class="inner-header divider parallax layer-overlay overlay-dark-5" data-bg-img="<?php echo get_template_directory_uri(); ?>/assets/images/bg/bg1.html">
      <div class="container pt-100 pb-50">
        <!-- Section Content -->
        <div class="section-content pt-100">
          <div class="row">
            <div class="col-md-12">
              <h3 class="title text-white">Join Now<span id="ContentPlaceHolder2_lbl_heading"></span></h3>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Section: Blog -->
    <section>
      <div class="container mt-30 mb-30 pt-30 pb-30">
        <div class="row">
          <!--right sidebar-->
          <div class="col-md-9 pull-right flip sm-pull-none">
            <div class="blog-posts single-post">
              <div class="row">
                <div class="col-md-12">
                                      <h3>Enquiry Form</h3>
                  <hr>
                  <form action="https://www.nationalcrs.org/home/send_join_now" method="post">
                    <div class="form-group col-md-6">
                      <label>Donar Name</label>
                      <input type="text" name="donar_name" class="form-control" required>
                    </div>
                    <div class="form-group col-md-6">
                      <label>Contact No.</label>
                      <input type="tel" name="mob" class="form-control" required>
                    </div>
                    <div class="form-group col-md-6">
                      <label>Email ID</label>
                      <input type="email" name="mail" class="form-control" required>
                    </div>
                    <div class="form-group col-md-6">
                      <label>Volunteer Name</label>
                      <input type="text" name="volinter_name" class="form-control" required>
                    </div>
                    <div class="form-group col-md-6">
                      <label>Address</label>
                      <input type="text" name="address" class="form-control" required>
                    </div>
                    <div class="form-group col-md-6">
                      <label>City</label>
                      <input type="text" name="city" class="form-control" required>
                    </div>
                    <div class="form-group col-md-12">
                      <label>Message</label>
                      <textarea name="msg" class="form-control" rows="10"></textarea>
                    </div>
                    <div class="form-group col-md-12">
                      <input type="submit" value="Submit" class="btn btn-primary">
                    </div>
                  </form>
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
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-7'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/Aliza.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Aliza</strong></span></br>
                        <span>Age : 1 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-8'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/samar.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Samar</strong></span></br>
                        <span>Age : 2 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-9'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/priya.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Priya</strong></span></br>
                        <span>Age : 3 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-10'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/ansh.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Ansh</strong></span></br>
                        <span>Age : 4 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-11'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/priyanka.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Priyanka</strong></span></br>
                        <span>Age : 5 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-12'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/anshul.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Anshul</strong></span></br>
                        <span>Age : 6 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-13'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/priya1.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Priya</strong></span></br>
                        <span>Age : 7 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-14'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/anshika.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Anshika</strong></span></br>
                        <span>Age : 8 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-15'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/priyanshu.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Priyanshu</strong></span></br>
                        <span>Age : 9 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-16'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/anshuman.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Anshuman</strong></span></br>
                        <span>Age : 10 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-17'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/priyanka1.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Priyanka</strong></span></br>
                        <span>Age : 11 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-18'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/ansh1.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Ansh</strong></span></br>
                        <span>Age : 12 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-19'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/priya2.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Priya</strong></span></br>
                        <span>Age : 13 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-20'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/anshik.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Anshik</strong></span></br>
                        <span>Age : 14 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-21'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/priyanshi.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Priyanshi</strong></span></br>
                        <span>Age : 15 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-22'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/ansh2.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Ansh</strong></span></br>
                        <span>Age : 16 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-23'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/priya3.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Priya</strong></span></br>
                        <span>Age : 17 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-24'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/anshika1.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Anshika</strong></span></br>
                        <span>Age : 18 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-25'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/priyanshu1.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Priyanshu</strong></span></br>
                        <span>Age : 19 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-26'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/anshuman1.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Anshuman</strong></span></br>
                        <span>Age : 20 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-27'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/priyanka2.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Priyanka</strong></span></br>
                        <span>Age : 21 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-28'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/ansh3.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Ansh</strong></span></br>
                        <span>Age : 22 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-29'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/priya4.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Priya</strong></span></br>
                        <span>Age : 23 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-30'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/anshik1.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Anshik</strong></span></br>
                        <span>Age : 24 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-31'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/priyanshi1.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Priyanshi</strong></span></br>
                        <span>Age : 25 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-32'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/ansh4.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Ansh</strong></span></br>
                        <span>Age : 26 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-33'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/priya5.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Priya</strong></span></br>
                        <span>Age : 27 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-34'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/anshika2.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Anshika</strong></span></br>
                        <span>Age : 28 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-35'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/priyanshu2.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Priyanshu</strong></span></br>
                        <span>Age : 28 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-36'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/anshuman2.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Anshuman</strong></span></br>
                        <span>Age : 29 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-37'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/priyanka3.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Priyanka</strong></span></br>
                        <span>Age : 30 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-39'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/ansh5.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Ansh</strong></span></br>
                        <span>Age : 31 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-40'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/priya6.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Priya</strong></span></br>
                        <span>Age : 32 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-41'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/anshik2.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Anshik</strong></span></br>
                        <span>Age : 33 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-42'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/priyanshi2.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Priyanshi</strong></span></br>
                        <span>Age : 34 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-43'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/ansh6.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Ansh</strong></span></br>
                        <span>Age : 35 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-44'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/priya7.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Priya</strong></span></br>
                        <span>Age : 36 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-45'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/anshika3.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Anshika</strong></span></br>
                        <span>Age : 37 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-46'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/priyanshu3.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Priyanshu</strong></span></br>
                        <span>Age : 38 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-47'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/anshuman3.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Anshuman</strong></span></br>
                        <span>Age : 39 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-48'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/priyanka4.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Priyanka</strong></span></br>
                        <span>Age : 40 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-49'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/ansh7.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Ansh</strong></span></br>
                        <span>Age : 41 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-54'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/priya8.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Priya</strong></span></br>
                        <span>Age : 42 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                    <div class="row">
                      <div class="col-md-4">
                        <a href="<?php echo home_url('/patient-details-55'); ?>">	
                          <img src='<?php echo get_template_directory_uri(); ?>/uploads/patient/anshik3.jpg' style="width:100%">
                        </a>
                      </div>
                      <div class="col-md-8" style="font-size:12px">
                        <span><strong>Anshik</strong></span></br>
                        <span>Age : 43 Years</span></br>
                        <span>Disease : Blood Cancer(ALL)</span></br>
                      </div>
                    </div>
                    <div class="large-12 columns">&nbsp;</div>
                  </div>
                </div>
              </aside>
            </div>
          </div>
        </div>
      </div>
    </section>
<?php get_footer(); ?>