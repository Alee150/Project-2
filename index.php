<?php include 'header.php';?>


<style>
.overlay-blue {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, 
        rgba(26, 82, 118, 0.8) 0%, 
        rgba(52, 152, 219, 0.7) 50%, 
        rgba(41, 128, 185, 0.6) 100%);
    z-index: 1;
}

.owl-carousel-item {
    position: relative;
    height: 100vh;
    min-height: 600px;
    overflow: hidden;
}

.owl-carousel-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
</style>
<!-- Carousel Start -->
 <div id="home"></div>
<div class="owl-carousel-item position-relative">
  <img class="img-fluid w-100" src="img/Carousel-img.jpeg" alt="" />
  
  <!-- Overlay with lower z-index -->
  <div class="overlay-blue" style="z-index: 1;"></div>

  <!-- Content with higher z-index -->
  <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="z-index: 2;">
    <div class="container">
      <div class="row justify-content-start">
        <div class="col-10 col-lg-8">
          <h1 class="display-2 text-white animated slideInDown mb-4">
           "Shaping Future Leaders Through Quality Education"
          </h1>
          <p class="fs-5 fw-medium text-white mb-4 pb-2">
           Where education meets excellence. Inspiring minds, fostering growth, and building future leaders
          </p>
            <a href="contact.php" class="btn btn-primary rounded-pill py-sm-3 px-sm-5 me-3 animated slideInLeft" style="background-color: #ffffff; border-color: #4B7A98;color: black;"
            onmouseover="this.style.backgroundColor='#3a5f7a'; this.style.borderColor='#3a5f7a'" 
                onmouseout="this.style.backgroundColor='#ffffff'; this.style.borderColor='#ffffff'"> Learn More</a>

        </div>
      </div>
    </div>
  </div>
</div>
<!-- Carousel End --> <hr> <div id="programs"></div>

 <!-- Programs Start -->
<section class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h1 class="mb-5">Our Academic Programs</h1>
            <p class="mb-5">Comprehensive educational programs designed to nurture young minds from early years to secondary level</p>
        </div>
        
        <div class="row g-4">
            <!-- Early Years Program -->
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="program-card text-center p-4 rounded shadow h-100 position-relative overflow-hidden">
                    <a href="early-Years.php"><div class="program-bg" style="background: linear-gradient(rgba(26, 82, 118, 0.8), rgba(26, 82, 118, 0.8)), url('img/about-us.jpeg');"></div></a>
                    
                    <div class="position-relative" style="z-index: 1;">
                        <div class="program-icon bg-white rounded-circle mx-auto mb-4">
                            <i class="fa fa-child fa-2x text-primary"></i>
                        </div>
                         <a href="early-Years.php"><h4 class="mb-3 text-white">Early Years</h4></a>  
                         <a href="early-Years.php"><h6 class="text-warning mb-3">Playgroup to Kindergarten</h6></a>
                         <a href="early-Years.php">
                        <p class="mb-3 text-white">Play-based learning approach that fosters curiosity, creativity, and social skills in a safe environment.</p></a>
                        <a href="early-Years.php">
                        <ul class="list-unstyled text-start text-white">
                            <li class="mb-2"><i class="fa fa-check text-warning me-2"></i>Age 2-5 years</li>
                            <li class="mb-2"><i class="fa fa-check text-warning me-2"></i>Activity Based Learning</li>
                            <li class="mb-2"><i class="fa fa-check text-warning me-2"></i>Phonics & Basic Numeracy</li>
                            <li class="mb-2"><i class="fa fa-check text-warning me-2"></i>Creative Arts & Play</li>
                        </ul></a>
                        <li> <br>
                          <a href="early-Years.php" class="btn btn-primary rounded-pill px-3 d-none d-lg-block" style="background-color: #FE5D37; border-color: #FE5D37"> Learn More <i class="fa fa-arrow-right ms-3"></i></a>
                        </li>
                    </div>
                </div>
            </div>

            <!-- Primary School Program -->
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="program-card text-center p-4 rounded shadow h-100 position-relative overflow-hidden">
                    <a href="primary-program.php"><div class="program-bg" style="background: linear-gradient(rgba(44, 62, 80, 0.8), rgba(44, 62, 80, 0.8)), url('img/g6.jpeg');"></div></a>
                    
                    <div class="position-relative" style="z-index: 1;">
                        <div class="program-icon bg-white rounded-circle mx-auto mb-4">
                            <i class="fa fa-book-reader fa-2x text-primary"></i>
                        </div>
                       
                        <a href="primary-program.php"><h4 class="mb-3 text-white">Primary School</h4></a>
                        <a href="primary-program.php"><h6 class="text-warning mb-3">Grade 1 to Grade 5</h6></a>
                        <p class="mb-3 text-white">Building strong foundations in literacy, numeracy, and scientific thinking while encouraging exploration.</p>
                        <a href="primary-program.php">
                        <ul class="list-unstyled text-start text-white">
                            <li class="mb-2"><i class="fa fa-check text-warning me-2"></i>Comprehensive National Curriculum</li>
                            <li class="mb-2"><i class="fa fa-check text-warning me-2"></i>English, Math, Science</li>
                            <li class="mb-2"><i class="fa fa-check text-warning me-2"></i>Urdu & Islamic Studies</li>
                            <li class="mb-2"><i class="fa fa-check text-warning me-2"></i>Computer & General Knowledge</li>
                            </ul></a>
                            <li> <br>
                          <a href="primary-program.php" class="btn btn-primary rounded-pill px-3 d-none d-lg-block" style="background-color: #FE5D37; border-color: #FE5D37"> Learn More <i class="fa fa-arrow-right ms-3"></i></a>
                        </li>
                    </div>
                </div>
            </div>

            <!-- Secondary School Program -->
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                <div class="program-card text-center p-4 rounded shadow h-100 position-relative overflow-hidden">
                    <div class="program-bg" style="background: linear-gradient(rgba(58, 95, 122, 0.8), rgba(58, 95, 122, 0.8)), url('img/g4.jpeg')"></div>
                    
                    <div class="position-relative" style="z-index: 1;">
                        <div class="program-icon bg-white rounded-circle mx-auto mb-4">
                            <i class="fa fa-graduation-cap fa-2x text-primary"></i>
                        </div>
                        <a href="seconadry-program.php"><h4 class="mb-3 text-white">Secondary School</h4></a>
                        <a href="seconadry-program.php"><h6 class="text-warning mb-3">Grade 6 to Matriculation</h6></a>
                        <a href="seconadry-program.php"><p class="mb-3 text-white">Comprehensive curriculum preparing students for board examinations with expert guidance.</p></a>
                        <a href="seconadry-program.php"><ul class="list-unstyled text-start text-white">
                            <li class="mb-2"><i class="fa fa-check text-warning me-2"></i>Matriculation Preparation</li>
                            <li class="mb-2"><i class="fa fa-check text-warning me-2"></i>Science & General Groups</li>
                            <li class="mb-2"><i class="fa fa-check text-warning me-2"></i>Career Counseling</li>
                            <li class="mb-2"><i class="fa fa-check text-warning me-2"></i>College Preparation</li>
                        </ul></a>
                        <li> <br>
                          <a href="seconadry-program.php" class="btn btn-primary rounded-pill px-3 d-none d-lg-block" style="background-color: #FE5D37; border-color: #FE5D37"> Learn More <i class="fa fa-arrow-right ms-3"></i></a>
                            </li>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Programs End --> <hr>



<div id="msg"></div>
    
        <!-- Call To Action Start -->
         <h1 style="text-align: center;">Message From The Principal</h1>
        <div class="container-xxl py-5">
            <div class="container">
                <div class="bg-light rounded">
                    <div class="row g-0">
                        <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s" style="min-height: 400px;">
                            <div class="position-relative h-100">
                                <img class="position-absolute w-100 h-100 rounded" src="img/Principal.jpeg" style="object-fit: cover;">
                            </div>
                        </div>
                        <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                            <div class="h-100 d-flex flex-column justify-content-center p-5">
                                <h1 class="mb-4">Dear parents and students,</h1>
                                <p class="mb-4">It is with great pleasure that I welcome you to Kidszone Grammar School, where we have been shaping young minds since 2005. Our commitment to providing quality education in a nurturing environment remains unwavering.
                                </p>
                                <p>At Kidszone, we believe that every child is unique and possesses immense potential. Our dedicated team of educators strives to create a learning experience that balances academic excellence with character development, preparing students not just for exams, but for life.</p>
                                <p>We take pride in our Cambridge curriculum, modern facilities, and the safe, inclusive environment we provide. Together, let's build a foundation for your child's successful future.</p>
                                <p>Warm regards,<br>
                                    Muhammad Rafiq, <br>
                                        Principal, <br>
                                            Kidszone Grammar School.</p>
                                <!-- <a class="btn btn-primary py-3 px-5" href="">Get Started Now<i class="fa fa-arrow-right ms-2"></i></a> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Call To Action End -->

            <hr> <div id="reviews"></div>
           <!-- Testimonial Start -->
        <div class="container-xxl py-5">
            <div class="container">
                <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                    <h1 class="mb-3">Why choose us?</h1>
                    <strong> <p>Discover why parents prefer Kid Zone Grammar School.Hundreds of parents trust their chiildren's education with us,  Our reviews speak for us.</p></strong> 
                </div>
                <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.1s">
                    <div class="testimonial-item bg-light rounded p-5">
                        <p class="fs-5">Kidszone Grammar School has transformed my child's confidence. The teachers are also great</p>
                        <div class="d-flex align-items-center bg-white me-n5" style="border-radius: 50px 0 0 50px;">
                            <img class="img-fluid flex-shrink-0 rounded-circle" src="img/Testimonial-Pictures.jpg" style="width: 90px; height: 90px;">
                            <div class="ps-3">
                                <h3 class="mb-1" style="margin-top: 50px;">Rimsha_</h3>
                               
                            </div>
                            <i class="fa fa-quote-right fa-3x text-primary ms-auto d-none d-sm-flex"></i>
                        </div>
                    </div>
                    <div class="testimonial-item bg-light rounded p-5">
                        <p class="fs-5">As a parent, I appreciate the school's focus on character building alongside education. The Islamic values and moral teachings are exactly what we were looking for.</p>
                        <div class="d-flex align-items-center bg-white me-n5" style="border-radius: 50px 0 0 50px;">
                            <img class="img-fluid flex-shrink-0 rounded-circle" src="img/Testimonial-Pictures.jpg" style="width: 90px; height: 90px;">
                            <div class="ps-3">
                                <h3 class="mb-1">Khalilullah</h3>
                            </div>
                            <i class="fa fa-quote-right fa-3x text-primary ms-auto d-none d-sm-flex"></i>
                        </div>
                    </div>
                    <div class="testimonial-item bg-light rounded p-5">
                        <p class="fs-5">The communication from school management is excellent. We always feel involved in our child's educational journey through regular parentteacher meetings</p>
                        <div class="d-flex align-items-center bg-white me-n5" style="border-radius: 50px 0 0 50px;">
                            <img class="img-fluid flex-shrink-0 rounded-circle" src="img/Testimonial-Pictures.jpg" style="width: 90px; height: 90px;">
                            <div class="ps-3">
                                <h3 class="mb-1">Rehman</h3>
                                
                            </div>
                            <i class="fa fa-quote-right fa-3x text-primary ms-auto d-none d-sm-flex"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Testimonial End -->

         <hr> <div id="admission"></div>  

            <!-- Admission Process Start -->
            <section class="container-xxl py-5">
            <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h1 class="mb-4">Admission Process</h1>
            <p class="mb-5">Join the Kidszone Grammar School family through our simple 4-step admission procedure</p>
        </div>
<div class="row g-4 row-cols-1 row-cols-md-2 row-cols-lg-4">
    <!-- Step 1 -->
    <div class="col">
        <div class="admission-step text-center p-4 rounded shadow h-100">
            <div class="step-number bg-primary text-white rounded-circle mx-auto mb-3" style="width: 60px; height: 60px; line-height: 60px; font-size: 24px;"><i class="fa-solid fa-question"></i></div>
            <h5 class="mb-3">Inquiry & Visit</h5>
            <p>Contact us for information and schedule a campus tour to see our facilities</p>
        </div>
    </div>
    
    <!-- Step 2 -->
    <div class="col">
        <div class="admission-step text-center p-4 rounded shadow h-100">
            <div class="step-number bg-primary text-white rounded-circle mx-auto mb-3" style="width: 60px; height: 60px; line-height: 60px; font-size: 24px;"><i class="fa-solid fa-scroll"></i></div>
            <h5 class="mb-3">Application</h5>
            <p>Submit completed form with required documents</p>
        </div>
    </div>
    
    <!-- Step 3 -->
    <div class="col">
        <div class="admission-step text-center p-4 rounded shadow h-100">
            <div class="step-number bg-primary text-white rounded-circle mx-auto mb-3" style="width: 60px; height: 60px; line-height: 60px; font-size: 24px;"><i class="fa fa-3x fa-edit" style="font-size: 25px;"></i> </div>
            <h5 class="mb-3">Assessment</h5>
            <p>Age-appropriate assessment and interview</p>
        </div>
    </div>
    
    <!-- Step 4 -->
    <div class="col">
        <div class="admission-step text-center p-4 rounded shadow h-100">
            <div class="step-number bg-primary text-white rounded-circle mx-auto mb-3" style="width: 60px; height: 60px; line-height: 60px; font-size: 24px;"><i class="fa fa-3x fa-graduation-cap" style="font-size: 25px;"></i> </div>
            <h5 class="mb-3">Enrollment</h5>
            <p>Complete admission formalities and welcome!</p>
        </div>
    </div>
</div>
    </div>
    <div id="#contact"></div>
    <div class="text-center" style="margin-top: 20px;">
    <a href="https://wa.me/923009214974?text=Hi%20Kidszone%20Grammar%20School%2C%20I%20want%20more%20information%20about%20admissions" class="btn btn-primary rounded-pill py-sm-3 px-sm-5 me-3 animated slideInLeft" 
       style="background-color: #ffffff; border-color: #4B7A98; color: black;"
       onmouseover="this.style.backgroundColor='#3a5f7a'; this.style.borderColor='#3a5f7a'; this.style.color='white'" 
       onmouseout="this.style.backgroundColor='#ffffff'; this.style.borderColor='#4B7A98'; this.style.color='black'">
        Learn More
    </a>
</div>   </section>

<style>
.program-card {
    background: white;
    transition: all 0.3s ease;
    border: 1px solid #e0e0e0;
    min-height: 550px;
}

.program-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
}

.program-bg {
    background-size: cover !important;
    background-position: center !important;
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 0;
}

.program-icon {
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.3s ease;
}

.program-card:hover .program-icon {
    transform: scale(1.1);
}
</style>




<?php include'footer.php';?>