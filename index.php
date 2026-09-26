<?php require_once('header.php'); ?>


    <div class="rev_slider_wrapper">

        <div id="rev_slider_2" class="rev_slider" style="display:none">
            <!-- BEGIN SLIDES LIST -->
            <ul>
        <?php
        $i=0;
        $c=2;
        $statement = $pdo->prepare("SELECT * FROM tbl_slider");
        $statement->execute();
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
        foreach ($result as $row) {            
            ?>
                <li data-index="rs-170<?php echo $c; ?>" data-transition="fade" data-slotamount="7" data-hideafterloop="0" data-hideslideonmobile="off"  data-easein="default" data-easeout="default" data-masterspeed="1000"  data-rotate="0"  data-saveperformance="off"  data-title="Slide" data-param1="" data-param2="" data-param3="" data-param4="" data-param5="" data-param6="" data-param7="" data-param8="" data-param9="" data-param10="" data-description="">

                <div class="slider-overlay"></div>

                <!-- SLIDE'S MAIN BACKGROUND IMAGE -->
                <img src="assets/uploads/<?php echo $row['photo']; ?>" alt="Sky" class="rev-slidebg"  data-bgposition="center center" data-bgfit="cover" data-bgrepeat="no-repeat" data-bgparallax="10" class="rev-slidebg" data-no-retina>

                    <!-- LAYER NR. 1 -->
                    <div class="tp-caption font-lora sfb tp-resizeme letter-space-5 h-p" 
                        data-x="['center','center','center','center']" data-hoffset="['0','0','0','0']" 
                        data-y="['middle','middle','middle','middle']" data-voffset="['-300','-280','-250','-200']" 
                        data-fontsize="['60','40','30','18']"
                        data-lineheight="['70','80','70','70']"
                        data-width="none"
                        data-height="none"
                        data-whitespace="nowrap"
                        data-type="text" 
                        data-responsive_offset="on" 
                        data-frames='[{"from":"z:0;rX:0;rY:0;rZ:0;sX:0.9;sY:0.9;skX:0;skY:0;opacity:0;","speed":400,"to":"o:1;","delay":100,"split":"chars","splitdelay":0.05,"ease":"Power3.easeInOut"},{"delay":"wait","speed":100,"to":"y:[100%];","mask":"x:inherit;y:inherit;s:inherit;e:inherit;","ease":"Power2.easeInOut"}]'

                        style="z-index: 7; color:#fff; font-family:'Rubik', sans-serif; max-width: auto; max-height: auto; white-space: nowrap; font-weight:500;"><?php echo nl2br($row['content']); ?>
                    </div>

                    <!-- LAYER NR. 2 -->
                    <div class="tp-caption NotGeneric-Title   tp-resizeme" 
                         id="slide-3045-layer-1" 
                         data-x="['center','center','center','center']" data-hoffset="['0','0','0','0']" 
                         data-y="['middle','middle','middle','middle']" data-voffset="['-150','-140','-120','-120']"
                        data-fontsize="['170','120','80','40']"
                        data-lineheight="['200','120','70','70']"
                        data-width="none"
                        data-height="none"
                        data-whitespace="nowrap"
                        data-type="text" 
                        data-responsive_offset="on" 
                        data-frames='[{"from":"x:[105%];z:0;rX:45deg;rY:0deg;rZ:90deg;sX:1;sY:1;skX:0;skY:0;","mask":"x:0px;y:0px;s:inherit;e:inherit;","speed":2000,"to":"o:1;","delay":1000,"split":"chars","splitdelay":0.05,"ease":"Power4.easeInOut"},{"delay":"wait","speed":1000,"to":"y:[100%];","mask":"x:inherit;y:inherit;s:inherit;e:inherit;","ease":"Power2.easeInOut"}]'
                        data-paddingtop="[10,10,10,10]"
                        data-paddingright="[0,0,0,0]"
                        data-paddingbottom="[10,10,10,10]"
                        data-paddingleft="[0,0,0,0]"

                        style="z-index: 5; font-family:'Roboto', sans-serif; font-weight: 700; white-space: nowrap;text-transform:left;"><br><?php echo $row['heading']; ?>
                    </div>

                    
                    <!-- LAYER NR. 5 -->
                    <div class="tp-caption rev-btn rev-btn right-btn" 
                        id="slide-2939-layer-8" 
                        data-x="['center','center','center','center']" data-hoffset="['380','-280','-190','-120']" 
                        data-y="['middle','middle','top','top']"  data-voffset="['360','220','600','450']" 
                        data-fontsize="['14','14','10','8']"
                        data-lineheight="['34','34','30','20']"
                        data-width="none"
                        data-height="none"
                        data-whitespace="nowrap"
                        data-type="button" 
                        data-actions='[{"event":"click","action":"jumptoslide","slide":"rs-2939","delay":""}]'
                        data-responsive_offset="on" 
                        data-responsive="off"
                       data-frames='[{"from":"x:-50px;opacity:0;","speed":1000,"to":"o:1;","delay":1750,"ease":"Power2.easeOut"},{"delay":"wait","speed":1500,"to":"opacity:0;","ease":"Power4.easeIn"},{"frame":"hover","speed":"300","ease":"Linear.easeNone","to":"o:1;rX:0;rY:0;rZ:0;z:0;","style":"c:#fff;bg:#ff5a2c;bw:2px 2px 2px 2px; "}]'
                        data-textAlign="['left','left','left','left']"
                        data-paddingtop="[12,12,8,8]"
                            data-paddingright="[40,40,30,25]"
                        data-paddingbottom="[12,12,8,8]"
                        data-paddingleft="[40,40,30,25]"

                    style="z-index: 14; white-space: nowrap;  font-weight:500; color:#ffffff; font-family:Rubik; text-transform:uppercase; background-color:#092ace; letter-spacing:1px; border-radius: 3px;">
                    <a href="<?php echo $row['button_url']; ?>"><?php echo $row['button_text']; ?></a>
                    </div>
                </li>
                 <?php
            $i++;
            $c=$c+2;
             }
            ?>
                
            </ul><!-- END SLIDES LIST -->

        </div><!-- END SLIDER CONTAINER -->

    </div><!-- END SLIDER CONTAINER WRAPPER -->
    <section class="unlimited_possibilities">
    <div class="container">
        <div class="row">
            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                <div class="sub_title">
                    <h2>Course</h2>
                    <p>All study opportunities  in one single place </p>  
                </div><!-- ends: .section-header -->
            </div>
            <?php
        $i=0;
        
        $statement = $pdo->prepare("SELECT * FROM course");
        $statement->execute();
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
        foreach ($result as $row) {            
            ?>
            <div class="col-12 col-sm-6 col-md-4 col-lg-4">
                 <div class="single_item single_item_first">
                    <div class="icon_wrapper">

                        <img src="assets/uploads/<?php echo $row['logo']; ?>" alt="icon">
                    </div>
                    <div class="blog_title">
                        <h3><a href="<?php echo $row['button_url']; ?>" title=""><?php echo $row['Heading']; ?></a></h3> 
                        <p ><?php echo nl2br($row['content']); ?></p>                    
                    </div>   
                </div>
            </div>
            <?php
            $i++;
            
             }
            ?>     
        </div>
    </div>
</section><!-- End Unlimited Possibilities -->



<section class="scrollable" style="border: 2px solid red;  padding: 20px; margin: 20px;
    border-radius: 8px;">
<center><h2 style="color: red;">Payment Disclaimer</h2></center>
<marquee direction="right" behavior="alternate"
             style="border:BLACK 2px SOLID"><h4 style="color: blue; white-space: nowrap;overflow-x: auto;width: 100%;padding: 10px;">Please read this disclaimer carefully regarding payment obligations.</h4></marquee>
    <p>
    <font color="red">**important**</font>: If Your transaction id do not matched in our database then your registration won't be proceed and it will show rejection message.</p>
   <p>
    <font color="red">**Payment Obligations**</font>: By utilizing our services or products, you agree to adhere to the payment terms and conditions specified in our agreements or invoices.
    </p>
    <p>
    <font color="red">**Non-payment**</font>: Failure to make payments within the specified timeframes may result in penalties, interest charges, or legal actions, as outlined in the relevant agreements.
    </p>
    <font color="red"> **Notice**</font>: after filling the form and payment successfully completed you will have to carry your payment snapshot to approve yourself.
    </p>
    <p>
      By continuing to use our services or products, you acknowledge and accept the terms outlined in this disclaimer.
    </p>
    <p>
    <center><h4 style="color: red;">[BIIT]YOUR TEAM</h4></center>
    </p>
  </section>

  <style>
  .bordered-box {
    border: 2px solid #000; /* Black border */
    padding: 20px;
    border-radius: 8px; /* Rounded corners */
    width: 300px; /* Width of the box */
    margin: 50px auto; /* Center the box horizontally */
  }
</style>





   


<section class="unlimited_possibilities">
    <div class="container">
        <div class="row">
            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                <div class="sub_title">
                    <h2>Unlimited Possibilities</h2>
                    <font color="black" font-family="Rubik">There are provide lot's of opportunities to grow your career.</font> 
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-lg-4">
                 <div class="single_item single_item_first">
                    <div class="icon_wrapper">
                        <i class="flaticon-student"></i>
                    </div>
                    <div class="blog_title">
                        <h3><a href="course.php" title="">Education</a></h3> 
                        <font color="black">Effective use of education equipment can enhance the learning experience and help students develop new skills and knowledge. However, it's important to ensure that equipment is properly maintained, updated, and used in a safe and responsible manner.</font>                  
                    </div>   
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-lg-4">
                <div class="single_item single_item_center">
                    <div class="icon_wrapper">
                        <i class="flaticon-university"></i>
                    </div>
                    <div class="blog_title">
                        <h3><a href="course.php" title="">Result</a></h3> 
                        <font color="black">One of the biggest advantages of online courses is their flexibility. Students can learn at their own pace, and often at their own time, making it easier to fit education into their busy schedules. They can also choose from a wide range of courses and instructors from all over the world.</font>                
                    </div>   
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-lg-4">
               <div class="single_item single_item_last">
                <div class="icon_wrapper">
                        <i class="flaticon-diploma"></i>
                    </div>
                    <div class="blog_title">
                        <h3><a href="course.php" title="">Placement</a></h3> 
                        <font color="black">Our placement program is dedicated to helping students find the right job opportunities upon completing their studies. We collaborate with leading companies to ensure a bright future for our graduates. A student gets place through campus placement.</font>
                    </div>   
                </div>
            </div> 
            <div class="col-12 col-sm-6 col-md-4 col-lg-4">
                <div class="single_item single_item_center">
                    <div class="icon_wrapper">
                      <i class="flaticon-diploma"></i>
                    </div>
                    <div class="blog_title">
                        <h3><a href="course.php" title="">Our Mission</a></h3> 
                        <font color="black">To unlock the potential of the people of eastern India and to strengthen rural/semi rural and backward communities by upgrading their skills and making them capable of earning their livelihood and to optimize human potential, increase happiness,
                             and maximize the engagement of people by providing superior solutions to them.</font>              
                    </div>   
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-lg-4">
               <div class="single_item single_item_last">
                <div class="icon_wrapper">
                        <i class="flaticon-diploma"></i>
                    </div>
                    <div class="blog_title">
                        <h3><a href="course.php" title="">Our Vision</a></h3> 
                        <font color="black">To prepare youth for a productive adulthood through entrepreneurship, technology and life skills education and to enhance the livelihood quality of individual, family, community and groups seeking assistance by upgrading their knowledge and skills. 
                            To create an organization which could provide employment.</font>
                    </div>   
                </div>
            </div>            
            <div class="col-12 col-sm-6 col-md-4 col-lg-4">
                <div class="single_item single_item_last">
                    <div class="icon_wrapper">
                        <i class="flaticon-open-book"></i>
                    </div>
                    <div class="blog_title">
                        <h3><a href="course.php" title="">Book Library</a></h3> 
                        <font color="black">A library is a place where collections of books and other resources are stored and made available to the public for reading, reference, and research. Libraries play a crucial role in promoting literacy and education by providing access to a wide range of materials. Now it is most demandable thing in college or university.</font>                    
                    </div>   
                </div>
            </div>
                                
        </div>
    </div>
</section><!-- End Unlimited Possibilities -->

<section class="learn_shep">
    <div class="container">            
        <div class="row">
            <div class="col-12 col-sm-12 col-md-12 col-lg-5">
                <div class="title">
                    <h2>All study opportunities in one single place</h2>
                    <font color="black">To increase your chances of securing a good placement, you can
                        Research the industry: Learn about the job roles, skills required, and the demand for those roles in the industry you are interested in.
                        Build relevant skills: Develop the skills required for the job role you are targeting by taking additional courses, doing internships or projects, and practicing relevant skills.
                        Network: Attend industry events, connect with professionals in the field, and participate in online forums and communities related to your desired job role.
                        Apply for job opportunities: Look for job openings in your desired field and apply to the ones that align with your skills and interests.
                        Build relevant skills: Develop the skills required for the job role you are targeting by taking additional courses, doing internships or projects, and practicing relevant skills.
                        Network: Attend industry events, connect with professionals in the field, and participate in online forums and communities related to your desired job role.
                        Build relevant skills: Develop the skills required for the job role you are targeting by taking additional courses, doing internships or projects, and practicing relevant skills.
                    </font><br><br>

                    <a href="about.php" title="">Learn More</a><br>
                 </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">            
        <div class="row">
            <div class="col-12 col-sm-12 col-md-12 col-lg-7 ml-auto p-0">
                <div class="shep_banner_wrapper">
                    <div class="step_single_banner">
                        <img src="images/features/courses_provide_2.jpg" alt="" class="img-fluid">
                        <img src="images\banner\instructor.jpg" alt="" class="img-fluid">
                    </div>
                    <div class="step_single_banner">
                        <img src="images\features\features_2_2.jpg" alt="" class="img-fluid">
                        <img src="images\features\courses_provide_6.jpg" alt="" class="img-fluid">
                    </div>
                 </div>

            </div>
        </div>
    </div>
</section><!-- End Larnign Step -->
<br>
<!--========={ Register Area }========-->
<section class="register_area">
    <div class="container">
        <div class="row">
            <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                <div class="row">
                    <div class="form-full-box">
                        <div class="form_title">
                            <h2>Become A Membar</h2>
                            <p>Get Instant access to <span>5000+ </span>Video courses </p>
                        </div>
                        <form action="" method="post">
                            <div class="register-form">
                                <div class="row">
                                    <div class="col-12 col-xs-12 col-md-12">
                                        <div class="form-group">
                                            <label><i class="fas fa-user"></i></label>
                                            <input class="form-control" name="faq_id" placeholder="Write Your Name" required="" type="text">
                                        </div>
                                    </div>

                                    <div class="col-12 col-xs-12 col-md-12">
                                        <div class="form-group">
                                            <label><i class="flaticon-email"></i></label>
                                            <input class="form-control" name="faq_title" placeholder="Write Your E-mail" required="" type="email">
                                        </div>
                                    </div>
                                    <div class="col-12 col-xs-12 col-md-12">
                                        <div class="form-group massage_text">
                                            <label><i class="flaticon-copywriting"></i></label>
                                            <textarea class="form-control" name="faq_content" placeholder="Write Something Here" required=""></textarea>
                                        </div>
                                    </div>
                                    <div class="col-12 col-xs-12 col-md-12 register-btn-box">
                                        <button class="register-btn" type="submit">Send Now</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-12 col-md-7 col-lg-7 form-content">
                <h2>All study opportunities<br>in one single place</h2>
                <p>Effective use of education equipment can enhance the learning experience and help students develop new skills and knowledge. 
                    However, it's important to ensure that equipment is properly maintained, updated, and used in a safe and responsible manner.
                </p>
                <div class="count_student">
                    <div class="single_count">
                        <span class="counter">54000</span>
                        <span class="department_name">Students</span>
                    </div>                    
                    <div class="single_count">
                        <span class="counter">1650</span>
                        <span class="department_name">Scholarships</span>
                    </div>                    
                    <div class="single_count">
                        <span class="counter">5</span>
                        <span class="department_name">Courses</span>
                    </div>
                </div>  
            </div>
        </div>
    </div>
</section>

<!-- ./ End Register Area section -->
<section class="out_count_student">
    <div class="container">
        <div class="row">
            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                <div class="sub_title">
                    <h2>Everything Is BIIT</h2>
                    <p>I must explain to you how all this mistaken idea of denouncing pleasure and praising pain was born and I will give you a complete account of the system,
                         and expound the actual teachings of the great explorer of the truth, the master-builder of human happiness.
                    </p>  
                </div><!-- ends: .section-header -->
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                <div class="counter_wrapper">
                    <div class="counter_single_wrapper">
                        <div class="section count_single">
                            <div class="project-count"><span class="counter">1200 </span><span class="count_icon">+</span></div>
                            <span>Active students</span>
                        </div>
                    </div>

                    <div class="counter_single_wrapper">
                        <div class="section count_single">
                            <div class="project-count"><span class="counter">1300 </span><span class="count_icon">+</span></div>
                            <span>Online Courses</span>
                        </div>  
                    </div>  

                    <div class="counter_single_wrapper">
                        <div class="section count_single">
                            <div class="project-count"><span class="counter">1050 </span><span class="count_icon">+</span></div>
                            <span>Satisfaction</span>
                        </div>
                    </div>

                    <div class="counter_single_wrapper">
                        <div class="section count_single">
                            <div class="project-count"><span class="counter">1500 </span><span class="count_icon">+</span></div>
                            <span>Fraduates</span>
                        </div>  
                    </div> 
                </div> 
            </div>
        </div>
    </div>
    <div class="bg_shapes">
        
    </div>
</section><!-- End Testimonial -->



<section class="popular_courses" id="popular_courses_2">
    <div class="container"> 
        <div class="row">
            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                <div class="sub_title">
                    <h2>Our Add-On Courses</h2>
                    <p>It's important to note that the availability of add-on courses may vary depending on the educational institution and the specific program or course. Students should consult with their academic advisors or course instructors to learn about available add-on courses and how they can complement their education.</p>  
                </div><!-- ends: .section-header -->
            </div>
            <?php
        $i=0;
        
        $statement = $pdo->prepare("SELECT * FROM tb1_addoncourse");
        $statement->execute();
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
        foreach ($result as $row) {            
            ?>

            <div class="col-12 col-sm-6 col-md-6 col-lg-4">
                <div class="single-courses">
                    <div class="courses_banner_wrapper">
                        <div class="courses_banner"><a href="<?php echo $row['button_url']; ?>"><img src="assets/uploads/<?php echo $row['logo']; ?>" alt="" class="img-fluid"></a></div>
                        <div class="purchase_price">
                            <a href="<?php echo $row['button_url']; ?>" class="read_more-btn">Add-On</a>
                        </div>
                    </div>
                    <div class="courses_info_wrapper">
                        <div class="courses_title">
                            <h3><a href="course.php"><?php echo $row['Heading']; ?></a></h3>
                            <div class="teachers_name"><?php echo nl2br($row['content']); ?></div>
                        </div>
                        <!-- <div class="courses_info">
                            <ul class="list-unstyled">
                                <li><i class="fas fa-calendar-alt"></i>180 Days</li>
                                <li><i class="fas fa-user"></i>30 Students</li>
                            </ul>
                            <a href="#" class="cart_btn">Apply Now !</a>
                        </div> -->
                    </div>
                </div><!-- Ends: .single courses -->
            </div><!-- Ends: . -->

            <?php
            $i++;
            
             }
            ?>
            
        </div>
    </div>
    <div class="shape_bg">
        <span class="shape_1"></span> 
        <span class="shape_2"></span> 
        <span class="shape_3"></span>
    </div>    
</section> <!-- ./ End Courses Area section -->


<!-- <section class="register_area">
    <div class="container">
        <div class="row">
            <div class="col-12 col-sm-12 col-md-6 col-lg-5">
                <div class="row">
                    <div class="form-full-box">
                        <div class="form_title">
                            <h2>Become A Membar</h2>
                            <p>Get Instant access to <span>5000+ </span>Video courses </p>
                        </div>
                        <form>
                            <div class="register-form">
                                <div class="row">
                                    <div class="col-12 col-xs-12 col-md-12">
                                        <div class="form-group">
                                            <label><i class="fas fa-user"></i></label>
                                            <input class="form-control" name="name" placeholder="Write Your Name" required="" type="text">
                                        </div>
                                    </div>

                                    <div class="col-12 col-xs-12 col-md-12">
                                        <div class="form-group">
                                            <label><i class="flaticon-email"></i></label>
                                            <input class="form-control" name="email" placeholder="Write Your E-mail" required="" type="email">
                                        </div>
                                    </div>
                                    <div class="col-12 col-xs-12 col-md-12">
                                        <div class="form-group massage_text">
                                            <label><i class="flaticon-copywriting"></i></label>
                                            <textarea class="form-control"  placeholder="Write Something Here" required=""></textarea>
                                        </div>
                                    </div>
                                    <div class="col-12 col-xs-12 col-md-12 register-btn-box">
                                        <button class="register-btn" type="submit">Send Now</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-12 col-md-6 col-lg-7 form-content">
                <h2>All study opportunities<br> in one single place</h2>
                <p>Lorem ipsum dolor sit amet mollis felis dapibus arcu donec viverra. Pede phasellus<br> eget.felis dapibus arcu donec viverra. Pede phasellus eget. Etiam maecenas vel<br> vici quis dictum rutrum nec nisi et.</p>
                <div class="count_student">
                    <div class="single_count">
                        <span class="counter">54000</span>
                        <span class="department_name">Students</span>
                    </div>                    
                    <div class="single_count">
                        <span class="counter">1650</span>
                        <span class="department_name">Scholarships</span>
                    </div>                    
                    <div class="single_count">
                        <span class="counter">150</span>
                        <span class="department_name">Courses</span>
                    </div>
                </div>  
            </div>
        </div>
    </div>
</section>./ End Register Area section -->



<section class="our_instructors">
    <div class="container">
        <div class="row">
            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                <div class="sub_title">
                    <h2>Meet Our Professors</h2>
                    <p></p>  
                </div><!-- ends: .section-header -->
            </div>
            <div class="single-wrapper  col-12 col-sm-6 col-md-4 col-lg-4">
                <div class="team-single-item ">
                    <figure>
                        <div class="member-img">
                            <div class="teachars_pro">
                                <img src="images/team/team_1.jpg" alt="member img" class="img-fluid">
                            </div>
                        </div>
                        <figcaption>
                            <div class="member-name">
                                <h4><a href="" title="">Mr.Alger</a></h4>
                                <span>CHAIRMAN, BIIT GROUP</span>
                            </div>                            
                        </figcaption>
                    </figure>
                </div>
            </div>
            <div class="single-wrappe col-12 col-sm-6 col-md-4 col-lg-4">
                <div class="team-single-item">
                    <figure>
                        <div class="member-img">
                            <div class="teachars_pro">
                                <img src="images/team/team_2.jpg" alt="member img" class="img-fluid">
                            </div>
                        </div>
                        <figcaption>
                            <div class="member-name">
                                <h4><a href="" title="">Mr.JOHN</a></h4>
                                <span>Director,Professor</span>
                            </div>                            
                        </figcaption>
                    </figure>
                </div>
            </div>
            
            <div class="single-wrapper col-12 col-sm-6 col-md-4 col-lg-4">
                <div class="team-single-item">
                    <figure>
                        <div class="member-img">
                            <div class="teachars_pro">
                                <img src="images/team/team_3.jpg" alt="member img" class="img-fluid">
                            </div>
                        </div>
                        <figcaption>
                            <div class="member-name">
                                <h4><a href="" title="">Mrs. Healy</a></h4>
                                <span>Principle Mam</span>
                            </div>                            
                        </figcaption>
                    </figure>
                </div>
            </div>
            
            <div class="single-wrapper  col-12 col-sm-6 col-md-4 col-lg-4">
                <div class="team-single-item ">
                    <figure>
                        <div class="member-img">
                            <div class="teachars_pro">
                                <img src="images/team/team_4.jpg" alt="member img" class="img-fluid">
                            </div>
                        </div>
                        <figcaption>
                            <div class="member-name">
                                <h4><a href="" title="">Mr. Starc</a></h4>
                                <span>Dean, Professor</span>
                            </div>                            
                        </figcaption>
                    </figure>
                </div>
            </div>

            <div class="single-wrapper  col-12 col-sm-6 col-md-4 col-lg-4">
                <div class="team-single-item ">
                    <figure>
                        <div class="member-img">
                            <div class="teachars_pro">
                                <img src="images/team/team_5.jpg" alt="member img" class="img-fluid">
                            </div>
                        </div>
                        <figcaption>
                            <div class="member-name">
                                <h4><a href="" title="">Mr. Duploy</a></h4>
                                <span>HOD, IT Department</span>
                            </div>                            
                        </figcaption>
                    </figure>
                </div>
            </div>

            <div class="single-wrapper  col-12 col-sm-6 col-md-4 col-lg-4">
                <div class="team-single-item ">
                    <figure>
                        <div class="member-img">
                            <div class="teachars_pro">
                                <img src="images/team/team_6.jpg" alt="member img" class="img-fluid">
                            </div>
                        </div>
                        <figcaption>
                            <div class="member-name">
                                <h4><a href="" title="">Mr. Warner</a></h4>
                                <span>HOD, MGMT Department</span>
                            </div>                            
                        </figcaption>
                    </figure>
                </div>
            </div>
                               
                                
                             
        </div>
    </div>
</section><!-- ./ End Our Instructiors -->



<section class="testimonial_2">
    <div class="container">
        <div class="row">
            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                <div class="title">
                    <h2>What Our Student Say About Us</h2>
                </div>
            </div>
            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                 <div class="testimonial_wrapper_4">
                    <div class="testimonial_single">
                        <p>"This is really good institute for IT and Management Course, Also Provide Some Add-On Course that is industry based and job oriented.<br> Thank You Bihar Institute Of Information Technology"</p>
                        <div class="reviewer_info">
                            <div class="member-img">
                                <img src="" alt="member img" class="img-fluid  wow zoomIn" data-wow-duration="2s" data-wow-delay=".2s">
                            </div>
                            <h4>Komal Kashyap</h4>
                            <span>Software Developer</span>
                        </div>
                    </div>
                    <div class="testimonial_single">
                        <p>This is good institute to pursue your career in IT and Management Field. You should visit this institute before taking admission in any other colleges.</p>
                        <div class="reviewer_info">
                            <div class="member-img">
                                <img src="" alt="member img" class="img-fluid">
                            </div>
                            <h4>Surbhi Kumari</h4>
                            <span>Java Developer</span>
                        </div>
                    </div>
                    <div class="testimonial_single">
                        <p>This is good institute to pursue your career in IT and Management Field. You should visit this institute before taking admission in any other colleges.</p>
                        <div class="reviewer_info">
                            <div class="member-img">
                                <img src="" alt="member img" class="img-fluid">
                            </div>
                            <h4>Karishma Singh</h4>
                            <span>Web Developer</span>
                        </div>
                    </div>
                </div>
            </div>            
        </div>
    </div>
    <div class="shape_wrapper">
        <img src="images/shapes/testimonial_2_shpe_2.png" alt="" class="shape_1">        
        <img src="images/shapes/testimonial_2_shpe_3.png" alt="" class="shape_2">        
        <img src="images/shapes/testimonial_2_shpe_1.png" alt="" class="shape_3">
    </div>
</section><!-- End Testimonial -->



<!-- <section class="latest_news_2">
    <div class="container">
        <div class="row">
            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                <div class="sub_title">
                    <h2>Latest SIIT News</h2>
                    <p>Lorem ipsum dolor sit amet mollis felis dapibus arcu donec viverra. Pede phasellus eget. Etiam maecenas vel vici quis dictum rutrum nec nisi et.</p>  
                </div>ends: .section-header
            </div>

            <div class="col-12 col-sm-6 col-md-4 col-lg-4">
                 <div class="single_item">
                    <div class="item_wrapper">
                        <div class="blog-img">
                            <a href="#" title=""><img src="images/courses/courses_5.jpg" alt="" class="img-fluid"></a>
                        </div>
                        <h3><a href="#" title="">How to Become Master In CSS within qa Week.</a></h3> 
                    </div>
                    <div class="blog_title">
                        <ul class="post_bloger">
                            <li><i class="fas fa-user"></i>Jhon Dheo</li> 
                            <li><i class="fas fa-comment"></i>0 Comments</li>
                            <li><i class="fas fa-thumbs-up"></i> 0 Like</li>
                        </ul>               
                    </div> 
                    <div class="twitter_post">
                        <div class="blog_title">
                            <div class="icon_wrapper">
                                <i class="fab fa-twitter twitt-icon"></i>
                            </div>
                            <p>Lorem ipsum dolor sit amet mollis felis dapibus arcu donec viverra. Pede phasellus eget. Etiam maecenas vel vici quis dictum rutrum nec nisi et.</p>
                            <a href="#" title="">https://t.co/djPsTmfgh</a>
                        </div>              
                    </div>  
                </div>
            </div>            

           <div class="col-12 col-sm-6 col-md-4 col-lg-4">
                 <div class="single_item">
                    <div class="item_wrapper">
                        <div class="blog-img">
                            <a href="#" title=""><img src="images/courses/courses_6.jpg" alt="" class="img-fluid"></a>
                        </div>
                        <h3><a href="#" title="">Students work together to solve a problem</a></h3> 
                    </div>
                    <div class="blog_title">
                        <ul class="post_bloger">
                            <li><i class="fas fa-user"></i>Jhon Dheo</li> 
                            <li><i class="fas fa-comment"></i>0 Comments</li>
                            <li><i class="fas fa-thumbs-up"></i> 0 Like</li>
                        </ul>               
                    </div> 
                    <div class="twitter_post">
                        <div class="blog_title">
                            <div class="icon_wrapper">
                                <i class="fab fa-twitter twitt-icon"></i>
                            </div>
                            <p>Lorem ipsum dolor sit amet mollis felis dapibus arcu donec viverra. Pede phasellus eget. Etiam maecenas vel vici quis dictum rutrum nec nisi et.</p>
                            <a href="#" title="">https://t.co/djPsTmfgh</a>
                        </div>              
                    </div>  
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-lg-4">
                 <div class="single_item">
                    <div class="item_wrapper">
                        <div class="blog-img">
                            <a href="#" title=""><img src="images/courses/courses_4.jpg" alt="" class="img-fluid"></a>
                        </div>
                        <h3><a href="#" title="">Magazine Design Start to Finish The Cover</a></h3> 
                    </div>
                    <div class="blog_title">
                        <ul class="post_bloger">
                            <li><i class="fas fa-user"></i>Jhon Dheo</li> 
                            <li><i class="fas fa-comment"></i>0 Comments</li>
                            <li><i class="fas fa-thumbs-up"></i> 0 Like</li>
                        </ul>               
                    </div> 
                    <div class="twitter_post">
                        <div class="blog_title">
                            <div class="icon_wrapper">
                                <i class="fab fa-twitter twitt-icon"></i>
                            </div>
                            <p>Lorem ipsum dolor sit amet mollis felis dapibus arcu donec viverra. Pede phasellus eget. Etiam maecenas vel vici quis dictum rutrum nec nisi et.</p>
                            <a href="#" title="">https://t.co/djPsTmfgh</a>
                        </div>              
                    </div>  
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-lg-4">
                 <div class="single_item">
                    <div class="item_wrapper">
                        <div class="blog-img">
                            <a href="#" title=""><img src="images/courses/courses_3.jpg" alt="" class="img-fluid"></a>
                        </div>
                        <h3><a href="#" title="">Magazine Design Start to Finish The Cover</a></h3> 
                    </div>
                    <div class="blog_title">
                        <ul class="post_bloger">
                            <li><i class="fas fa-user"></i>Jhon Dheo</li> 
                            <li><i class="fas fa-comment"></i>0 Comments</li>
                            <li><i class="fas fa-thumbs-up"></i> 0 Like</li>
                        </ul>               
                    </div> 
                    <div class="twitter_post">
                        <div class="blog_title">
                            <div class="icon_wrapper">
                                <i class="fab fa-twitter twitt-icon"></i>
                            </div>
                            <p>Lorem ipsum dolor sit amet mollis felis dapibus arcu donec viverra. Pede phasellus eget. Etiam maecenas vel vici quis dictum rutrum nec nisi et.</p>
                            <a href="#" title="">https://t.co/djPsTmfgh</a>
                        </div>              
                    </div>  
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-lg-4">
                 <div class="single_item">
                    <div class="item_wrapper">
                        <div class="blog-img">
                            <a href="#" title=""><img src="images/courses/courses_1.jpg" alt="" class="img-fluid"></a>
                        </div>
                        <h3><a href="#" title="">Adobe Dimension Essential Training The Basics</a></h3> 
                    </div>
                    <div class="blog_title">
                        <ul class="post_bloger">
                            <li><i class="fas fa-user"></i>Jhon Dheo</li> 
                            <li><i class="fas fa-comment"></i>0 Comments</li>
                            <li><i class="fas fa-thumbs-up"></i> 0 Like</li>
                        </ul>               
                    </div> 
                    <div class="twitter_post">
                        <div class="blog_title">
                            <div class="icon_wrapper">
                                <i class="fab fa-twitter twitt-icon"></i>
                            </div>
                            <p>Lorem ipsum dolor sit amet mollis felis dapibus arcu donec viverra. Pede phasellus eget. Etiam maecenas vel vici quis dictum rutrum nec nisi et.</p>
                            <a href="#" title="">https://t.co/djPsTmfgh</a>
                        </div>              
                    </div>  
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-lg-4">
                 <div class="single_item">
                    <div class="item_wrapper">
                        <div class="blog-img">
                            <a href="#" title=""><img src="images/courses/courses_2.jpg" alt="" class="img-fluid"></a>
                        </div>
                        <h3><a href="#" title="">How to Become Master In CSS within qa Week.</a></h3> 
                    </div>
                    <div class="blog_title">
                        <ul class="post_bloger">
                            <li><i class="fas fa-user"></i>Jhon Dheo</li> 
                            <li><i class="fas fa-comment"></i>0 Comments</li>
                            <li><i class="fas fa-thumbs-up"></i> 0 Like</li>
                        </ul>               
                    </div> 
                    <div class="twitter_post">
                        <div class="blog_title">
                            <div class="icon_wrapper">
                                <i class="fab fa-twitter twitt-icon"></i>
                            </div>
                            <p>Lorem ipsum dolor sit amet mollis felis dapibus arcu donec viverra. Pede phasellus eget. Etiam maecenas vel vici quis dictum rutrum nec nisi et.</p>
                            <a href="#" title="">https://t.co/djPsTmfgh</a>
                        </div>              
                    </div>  
                </div>
            </div>

        </div>
    </div>
</section>End Blog
 -->

<section class="teamgroup">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-sm-12 col-md-12 col-lg-12 p-0"> 
                <div class="teamgroup_info_wrapper">
                   <h2>Start now and turn your knowledge into a profitable course</h2>
                    <h3>Want to Know More About BIIT</h2>
                   <a href="tel:+91 9135205516" title="" class="srtarte_btn">Call Me</a>
                   <a href="mailto:singhshivu9135@gmail.com" title="" class="srtarte_btn">Email Me</a>
                    <a href="course.php" title="" class="srtarte_btn">Get Started Now</a><br><br><br>
                    <a href="processingpayment.php" title="" class="srtarte_btn">Pay Your Registration Fee Now</a>
                </div>
                
        
                
                <div class="teamgroup_info_banner">
                    <img src="images/banner/Student_banner (1).jpg" alt="" class="img-fluid">
                   <!--  <div class="image-text">
       <h2>Start now and turn your knowledge into a profitable  course</h2>
                    <a href="course.php" title="" class="srtarte_btn">Get Started Now</a>
                     </div> -->
                </div>  
            </div>
        </div>
    </div>                
</section><!-- End Team Group -->

<style type="text/css">
.image-text {
  position: absolute;
  /*top: 50%;
  left: 50%;
  transform: translate(-90%,-90%);*/
  color: white;
  font-size: 24px;
  font-weight: bold;
  text-align: center;
  /* Add any other styles you want */
}
</style>
<!-- <a href="BIIT\Payment1\processingpayment.php" class="srtarte_btn">Pay Your Registration Fee</a> -->


<?php require_once('footer.php'); ?>
