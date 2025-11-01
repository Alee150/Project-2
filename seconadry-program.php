<?php include 'header.php';?>
<main class="main">

    <!-- Carousel Start -->
    <div id="home"></div>
    <div class="owl-carousel-item position-relative">
        <img class="img-fluid w-100" src="img/g4.jpeg" style="height: auto; min-height: 300px; max-height: 800px; width: 100%; object-fit: cover;" alt="">
        
        <!-- Overlay with lower z-index -->
        <div class="overlay-blue" style="z-index: 1;"></div>

        <!-- Content with higher z-index -->
        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="z-index: 2;">
            <div class="container">
                <div class="row justify-content-start">
                    <div class="col-12 col-lg-8">
                        <h1 class="display-4 display-md-2 text-white animated slideInDown mb-3 mb-md-4">
                            "Secondary Education"
                        </h1>
                        <p style="color: white;" class="mb-0">
                            <a href="index.php" class="text-white">Home > </a> Secondary Education
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Carousel End -->

    <!-- scholarship -->
    <style>
        .gradient-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 20px;
            color: white;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border: 3px solid rgba(255, 255, 255, 0.1);
            margin: 20px 0;
            position: relative;
            overflow: hidden;
        }

        @media (min-width: 768px) {
            .gradient-box {
                padding: 30px;
            }
        }

        .gradient-box::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                45deg,
                transparent,
                rgba(255, 255, 255, 0.1),
                transparent
            );
            transform: rotate(45deg);
            pointer-events: none;
        }

        .gradient-box pre {
            background: rgba(0, 0, 0, 0.3);
            border-radius: 10px;
            padding: 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            overflow-x: auto;
            margin: 15px 0;
        }

        @media (min-width: 768px) {
            .gradient-box pre {
                padding: 20px;
            }
        }

        .gradient-box code {
            color: #f8f9fa;
            font-family: 'Courier New', monospace;
            font-size: 14px;
        }

        .gradient-box h3 {
            margin-top: 0;
            font-size: 1.3rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            text-align: center;
        }

        @media (min-width: 768px) {
            .gradient-box h3 {
                font-size: 1.5rem;
            }
        }

        .gradient-box p {
            line-height: 1.6;
            margin-bottom: 15px;
            font-size: 16px;
            text-align: center;
        }

        @media (min-width: 768px) {
            .gradient-box p {
                font-size: 20px;
            }
        }

        .scholarship-item {
            text-align: center;
            padding: 15px;
            margin-bottom: 20px;
        }

        .scholarship-item h4 {
            color: black !important;
            font-size: 1.1rem;
            margin-bottom: 10px;
        }

        @media (min-width: 768px) {
            .scholarship-item h4 {
                font-size: 1.25rem;
            }
        }

        .scholarship-item p {
            color: white !important;
            font-size: 14px;
            text-align: center;
        }

        @media (min-width: 768px) {
            .scholarship-item p {
                font-size: 16px;
            }
        }

        .details-item {
            padding: 15px;
        }

        @media (min-width: 768px) {
            .details-item {
                padding: 20px;
            }
        }

        .details-item h3 {
            color: black;
            text-align: center;
            text-decoration: underline;
            font-size: 1.3rem;
            margin-bottom: 15px;
        }

        @media (min-width: 768px) {
            .details-item h3 {
                font-size: 1.5rem;
                margin-bottom: 20px;
            }
        }

        .details-item p {
            font-size: 14px;
            line-height: 1.6;
            text-align: justify;
        }

        @media (min-width: 768px) {
            .details-item p {
                font-size: 16px;
                text-align: left;
            }
        }

        .content-list {
            list-style: none;
            padding-left: 0;
        }

        .content-list li {
            padding: 8px 0;
            font-size: 14px;
            display: flex;
            align-items: flex-start;
        }

        @media (min-width: 768px) {
            .content-list li {
                font-size: 16px;
            }
        }

        .content-list li i {
            color: #4B7A98;
            margin-right: 10px;
            margin-top: 2px;
            flex-shrink: 0;
        }

        .btn-primary {
            background-color: #4B7A98 !important;
            border-color: #4B7A98 !important;
            padding: 10px 25px;
            font-size: 14px;
            width: 100%;
            margin-top: 15px;
        }

        @media (min-width: 992px) {
            .btn-primary {
                width: auto;
                margin-top: 0;
            }
        }

        /* Mobile-specific adjustments */
        @media (max-width: 767px) {
            .display-4 {
                font-size: 2rem;
            }
            
            .scholarship-img img {
                width: 100%;
                height: auto;
            }
            
            .row {
                margin-left: -10px;
                margin-right: -10px;
            }
            
            .col-lg-4, .col-lg-6 {
                padding-left: 10px;
                padding-right: 10px;
            }
        }

        /* Extra small devices */
        @media (max-width: 575px) {
            .gradient-box {
                border-radius: 15px;
                padding: 15px;
                margin: 15px 0;
            }
            
            .gradient-box h3 {
                font-size: 1.2rem;
            }
            
            .gradient-box p {
                font-size: 14px;
            }
            
            .scholarship-item {
                padding: 10px;
            }
        }
    </style>

    <div class="gradient-box">
        <div class="scholarship pt-60 pt-md-120">
            <div class="container">
                <div class="scholarship-content">
                    <div class="scholarship-img text-center mb-4">
                        <img src="assets/img/banner2.png" alt="" class="img-fluid" style="max-height: 300px;">
                    </div>
                    <div class="my-3 my-md-4">
                        <h3 class="mb-2 mb-md-3" style="color: rgb(0, 0, 0); text-decoration: underline;">Secondary Education</h3>
                        <p style="color: rgb(255, 255, 255);">At KidZone Grammar School, our Secondary Education program prepares students to step confidently into higher education and the wider world. We emphasize critical thinking, independent learning, and personal growth — empowering students to discover their strengths, refine their skills, and develop a lifelong commitment to excellence.</p>
                    </div>
                    <hr>
                    <div class="mb-3 mb-md-4">
                        <h3 class="mb-3 mb-md-5" style="color: rgb(0, 0, 0); text-decoration: underline; text-align: center;">Our Philosophy - Inspiring Excellency and Responsiblity</h3>
                        <p style="color: rgb(255, 255, 255); text-align: center;">
                            We implement a well-structured and dynamic curriculum that blends academic rigor with creative exploration. Our goal is to help students not only achieve strong academic results but also become thoughtful, responsible, and compassionate individuals ready to contribute meaningfully to society.
                        </p>
                        <br>
                        <p>
                            Our Secondary Education framework focuses on holistic development across the following areas:

                        </p>
                        <div class="container">
                            <div class="row">
                                <div class="col-12 col-md-6 col-lg-4 mb-3 mb-lg-0">
                                    <div class="scholarship-item">
                                        <h4 style="color: black;">Intellectual and Academic Growth</h4>
                                        <p>
                                           Encouraging analytical thinking, research-based learning, and academic independence through challenging coursework, interactive projects, and examinations that prepare students for future academic pursui
                                        </p>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 col-lg-4 mb-3 mb-lg-0">
                                    <div class="scholarship-item">
                                        <h4 style="color: black;">Personal and Social Growth</h4>
                                        <p>
                                            Nurturing leadership, collaboration, empathy, and confidence. Students engage in group work, presentations, and extracurricular activities that enhance their interpersonal skills and self-awareness.
                                        </p>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <div class="scholarship-item">
                                        <h4 style="color: black;">Physical Development</h4>
                                        <p>
                                            Promoting fitness, discipline, and creative expression through sports, performing arts, and visual creativity — ensuring a healthy balance between mind and body.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <hr>
        
        <!-- scholarship details -->
        <div class="campus-life-details pb-60 pb-md-80">
            <div class="container">
                <div class="details-wrapper">
                    <div class="row">
                        <div class="col-12 col-lg-6 mb-4 mb-lg-0">
                            <div class="details-item">
                                <h3 class="mb-3" style="color: black; text-decoration: underline;">Guidance and Advice</h3>
                                <p>
                                    At KidZone Grammar School, we recognize that the Primary years (ages 11–18) are crucial for developing independence and confidence. Our teachers act as mentors, ensuring that each child receives the individual attention and encouragement needed to thrive academically and personally.
                                    <br><br>
                                    We work closely with parents to create a strong partnership that supports the child's growth both at home and in school.
                                </p>
                                <a href="https://wa.me/923009214974?text=Hi%20Kidszone%20Grammar%20School%2C%20I%20want%20more%20information%20about%20admissions" class="btn btn-primary rounded-pill px-3 mt-3">Apply Now <i class="fa fa-arrow-right ms-2"></i></a>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="details-item">
                                <h3 class="mb-3" style="color: black; text-decoration: underline;">Requirements</h3>
                                <p>
                                    To ensure a smooth admission process for your child in our Early Childhood Education program, please prepare and submit the following documents and fulfill the age criteria: 
                                </p>
                                <ul class="content-list mt-2">
                                    <li><i class="fas fa-check-circle"></i>Age Eligibility: The child must meet the minimum age requirement for the specific grade level e.g., (6+ years for Grade 1).</li>
                                    <li><i class="fas fa-check-circle"></i>Completed Application Form: A fully and accurately filled Kidszone Grammar School Admission Form.</li>
                                    <li><i class="fas fa-check-circle"></i>Official Birth Certificate: A certified photocopy of the child's NADRA Birth Certificate or B-Form.</li>
                                    <li><i class="fas fa-check-circle"></i>Parent/Guardian ID: Photocopies of the CNIC (Computerized National Identity Card) of both parents/guardians.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- scholarship details end -->
    </div>
    <!-- scholarship end -->

</main>
<?php include 'footer.php';?>