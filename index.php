<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link rel="shortcut icon" href="assets/images/favicon.ico" type="image/x-icon">
    <meta name="description" content="Abundance is here - in nature, in amenities, in opportunity. ">
    <!-- bootstrap css-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous" />

    <!-- font awesome link -->
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" /> -->

    <!-- owl carousel css -->
    <link href="https://owlcarousel2.github.io/OwlCarousel2/assets/owlcarousel/assets/owl.carousel.min.css"
        rel="stylesheet" />
    <link href="https://owlcarousel2.github.io/OwlCarousel2/assets/owlcarousel/assets/owl.theme.default.min.css"
        rel="stylesheet" />

    <!-- aos -->
    <!-- <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet"> -->

    <!-- css link -->
    <link rel="stylesheet" href="assets/css/style.css" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.5.0/css/all.min.css"
        integrity="sha512-QfDd74mlg8afgSqm3Vq2Q65e9b3xMhJB4GZ9OcHDVy1hZ6pqBJPWWnMsKDXM7NINoKqJANNGBuVRIpIJ5dogfA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- mobilenav css -->

    <link rel="stylesheet" href="assets/css/mobilenav.css">

    <!-- Fancybox -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.css" />

    <title>Earth Park</title>
    <style>
        .form_content select {
            width: 90%;
            outline: none;
            border: none;
            border-bottom: 1px solid #ccc;
            margin: 1rem auto;
            font-size: 1.5rem;
        }
    </style>
</head>

<body>

    <!-- header section -->
    <?php include './includes/header.php' ?>
    <!-- home section -->
    <div class="home" id="home">
        <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel" data-bs-interval="8000">
            <div class="carousel-inner">

                <div class="carousel-item active">
                    <img src="assets/images/slider/web.webp" class="d-none d-md-block w-100" alt="banner1" />
                    <img src="assets/images/slider/mob.webp" class="d-block d-md-none w-100" alt="banner1" />
                </div>

            </div>
            <!-- <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button> -->
        </div>
    </div>

    <!-- config banner -->
    <!-- <div class="banner" id="banner" style="background-color:#f1f1f1;">
        <div class="container">
            <div class="row">
                <div class="col-6 col-md-3 d-flex align-items-start mb-4">
                    <div class="bann_icon">
                        <i class="fa-solid fa-house"></i>
                    </div>
                    <div class="bann_content">
                        <b>Configuration :</b> 2 & 3 Bed<br> Homes
                    </div>
                </div>
                <div class="col-6 col-md-3  d-flex align-items-start mb-4">
                    <div class="bann_icon">
                        <i class="fa-solid fa-trowel-bricks"></i>
                    </div>
                    <div class="bann_content">
                        <b>Status :</b> Under<br> Construction
                    </div>
                </div>
                <div class="col-6 col-md-3  d-flex align-items-start mb-4">
                    <div class="bann_icon">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div class="bann_content">
                        <b>Location :</b> Chembur,<br> Mumbai
                    </div>
                </div>
                <div class="col-6 col-md-3  d-flex align-items-start mb-4">
                    <div class="bann_icon">
                        <i class="fa-solid fa-indian-rupee-sign"></i>
                    </div>
                    <div class="bann_content">
                        <b>Price :</b> Starting at<br> ₹2.40 CR* (ALL INCLUSIVE)
                    </div>
                </div>
            </div>
        </div>
    </div> -->

    <!-- form -->


    <div class="container d-block d-md-none w-100 form-padd">
        <div class="row justify-content-center mt-5">
            <div class="col-md-5" data-aos="flip-right" data-aos-duration="1500">
                <form class="form_content" id="mshortForm" action="thank-you.php" name="reg-form" method="POST">
                    <h2 class="form_header">1, 2 & 3 BED PREMIUM HOMES
                        Book a Free Site Visit today</h2>
                    <div class="row">
                        <div class="form-group col-md-12 mb-3">
                            <div class="input-group input_grp">
                                <div class="input-group-addon grp_addon"><i class="fa fa-user form-ico"
                                        aria-hidden="true"></i>
                                </div>
                                <input type="hidden" name="source" value="Contact Form">
                                <input type="text" class="form-control" onkeyup="send_otp('mshortForm')"
                                    id="first_namemshort" name="name" placeholder="Full Name" required>
                            </div>
                            <label for="first_namemshort" generated="true" class="error mt-2"></label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-md-12 mb-3">
                            <div class="input-group input_grp">
                                <div class="input-group-addon grp_addon"><i class="fa fa-envelope"
                                        aria-hidden="true"></i>
                                </div>
                                <input type="email" class="form-control" onkeyup="send_otp('mshortForm')"
                                    id="emailmshort" name="email" placeholder="Email" required>
                            </div>
                            <label for="emailmshort" generated="true" class="error mt-2"></label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-12 mb-3">
                            <div class="input-group input_grp">
                                <div class="input-group-addon grp_addon"
                                    style="padding-right: 15px; padding-left: 15px;">
                                    <i class="fa fa-mobile form-ico" aria-hidden="true"></i>
                                </div>
                                <input type="text" class="form-control" placeholder="Phone*"
                                    onkeyup="send_otp('mshortForm')" id="mobilemshort" name="mobile" required
                                    onkeypress="return isNumberKey(event)" autocomplete="off" readonly
                                    onfocus="this.removeAttribute('readonly');">
                            </div>
                            <label for="mobilemshort" generated="true" class="error mt-2"></label>
                            <p id="mshortForm-mobdigits" style="color: #000"></p>
                        </div>
                    </div>
                    <!-- <div class="condition">
                        I consent to the processing of my personal data according to the
                        Privacy Policy
                    </div> -->

                    <!--<div class="text-center">
                            <button type="submit" class="form_btn" id="btnButtonshort">Submit</button>
                            <button type="submit" id="btnButtonshortfrm" class="btn btn-search"
                                style="color:#000; border:none; display:none;">Submit</button>

                        </div>-->
                </form>
            </div>

        </div>
    </div>



    <!-- mobile nav bottom -->
    <!-- <div class="menu-body">
        <div class="navigation">
            <div class="nav-list">
                <div class="nav-item active">
                    <div class="nav-icon"><i class="fa-brands fa-whatsapp"></i></div>
                    <div class="nav-txt">Download Brochure</div>
                </div>

                <div class="nav-item">
                    <div class="nav-icon"><i class="fa-brands fa-whatsapp"></i></div>
                    <div class="nav-txt">Register Interest</div>
                </div>

                <div class="nav-item">
                    <div class="nav-icon"><i class="fa-brands fa-whatsapp"></i></div>
                    <div class="nav-txt">View Plan</div>
                </div>
            </div>
        </div>
    </div> -->



    <!-- mobile nav copy -->


    <div class="menu-body">
        <div class="navigationo">
            <ul class="py-3">

                <li class="list down-broch-class"> <a href="#" id="whatsapp"> <span class="icon" data-bs-toggle="modal"
                            data-bs-target="#brochure"><i class="fas fa-download"></i></span>
                        <span class="text">Download Brochure</span> </a> </li>
                <li class="list register-interest-class"> <a href="#" data-bs-toggle="modal"
                        data-bs-target="#interested"> <span class="icon"><i class="fas fa-pencil-alt"></i></span> <span
                            class="text"> Register Interest</span> </a>
                </li>
                <!--<li class="list view-plan-class"> <a href="#" data-bs-toggle="modal" data-bs-target="#price"> <span
                            class="icon nowinquire"><i class="fa-regular fa-eye"></i></span> <span class="text">View
                            Plan</span> </a>-->
                <li class="list view-plan-class">
                    <a href="tel:7506708080">
                        <i class="fa fa-phone icon"></i>
                        <span class="text">Call Now</span>
                    </a>
                </li>

                <div class="indicatora"></div>
            </ul>
        </div>
    </div>






    <!-- overview section -->
    <section class="overview" id="overview">
        <div class="container">
            <h2 class="sec_heading" data-aos="fade-down" data-aos-duration="1500">Overview</h2>
            <h1 class="sub_heading" data-aos="fade-up" data-aos-duration="1500">
                Abundance is here - in nature, in amenities, in opportunity.
            </h1>
            <div class="sub_text"></div>

            <p class="para" data-aos="zoom-in" data-aos-duration="1100">
                Welcome to a home where every corner blooms with life, and every moment brings you more than you ever
                expected.
            </p>
            <div class="row gap-2 justify-content-center align-items-center">
                <div class="col-md-5" data-aos="flip-left" data-aos-duration="1500">
                    <div class="img_box position-relative">
                        <img src="assets/images/overview.png" alt="project overview" class="overview_img" />
                        <span class="inter_impr">Artist's Impression</span>
                    </div>
                </div>
                <div class="col-md-5 d-none d-md-block" data-aos="flip-right" data-aos-duration="1500">
                    <!--<div class="col-md-5" data-aos="flip-right" data-aos-duration="1500"> -->

                    <form class="form_content" id="shortForm" action="thank-you.php" name="reg-form" method="POST">
                        <h2 class="form_header">1, 2 & 3 BHK Premium Homes in Kalyan.
                            Book a Free Site Visit today
                        </h2>



                        <div class="row">
                            <div class="form-group col-md-12 mb-3">
                                <div class="input-group input_grp">
                                    <div class="input-group-addon grp_addon"><i class="fa fa-user form-ico"
                                            aria-hidden="true"></i>
                                    </div>
                                    <input type="hidden" name="source" value="Contact Form">
                                    <input type="text" class="form-control" onkeyup="send_otp('shortForm')"
                                        id="first_nameshort" name="name" placeholder="Full Name" required>
                                </div>
                                <label for="first_nameshort" generated="true" class="error mt-2"></label>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-12 mb-3">
                                <div class="input-group input_grp">
                                    <div class="input-group-addon grp_addon"><i class="fa fa-envelope"
                                            aria-hidden="true"></i>
                                    </div>
                                    <input type="email" class="form-control" onkeyup="send_otp('shortForm')"
                                        id="emailshort" name="email" placeholder="Email" required>
                                </div>
                                <label for="emailshort" generated="true" class="error mt-2"></label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-12 mb-3">
                                <div class="input-group input_grp">
                                    <div class="input-group-addon grp_addon"
                                        style="padding-right: 15px; padding-left: 15px;">
                                        <i class="fa fa-mobile form-ico" aria-hidden="true"></i>
                                    </div>
                                    <input type="text" class="form-control" placeholder="Phone*"
                                        onkeyup="send_otp('shortForm')" id="mobileshort" name="mobile" required
                                        onkeypress="return isNumberKey(event)" autocomplete="off" readonly
                                        onfocus="this.removeAttribute('readonly');">
                                </div>
                                <label for="mobileshort" generated="true" class="error mt-2"></label>
                                <p id="shortForm-mobdigits" style="color: #000"></p>
                            </div>
                        </div>
                       
                        <!--<div class="text-center">
                            <button type="submit" class="form_btn" id="btnButtonshort">Submit</button>
                            <button type="submit" id="btnButtonshortfrm" class="btn btn-search"
                                style="color:#000; border:none; display:none;">Submit</button>

                        </div>-->
                    </form>
                </div>
            </div>
        </div>
    </section>




    <!-- why earthpark -->

    <section id="why-earthpark" class="position-relative">
        <div class="container">
            <div class="row ">
                <div class="col-md-12">
                    <div class="sec_heading" data-aos="fade-down" data-aos-duration="1500">
                        Why Earth Park
                    </div>

                </div>
                <div class="col-md-6 mt-4">
                    <div class="img-wrapper position-relative">
                        <div class="bird1 position-absolute">
                            <img src="./assets/images/bird-1.png" alt="" class="w-100">
                        </div>
                        <img src="./assets/images/whyearthpark.jpg" alt="" class="img-fluid">
                    </div>
                </div>
                <div class="col-md-6 mt-5">
                    <div class="info-wrapper">

                        <div class="row ">
                            <div class="col-md-12">
                                <p class="para mb-4 w-100 text-start pe-md-3">For the first time ever we bring you
                                    homes designed with the earth, not
                                    against it. </p>
                            </div>
                            <div class="col-md-12 aos-init aos-animate" data-aos="flip-down" data-aos-duration="500">
                                <div class="icons text-center">
                                    <!-- <img src="assets/images/ame_icon/club.webp" alt=""> -->
                                    <p class="icon-info">Homes that follow the land's natural contours. </p>
                                </div>
                            </div>
                            <div class="col-md-12 aos-animate" data-aos="flip-down" data-aos-duration="500">
                                <div class="icons text-center">
                                    <!-- <img src="assets/images/ame_icon/club.webp" alt=""> -->
                                    <p class="icon-info">Green avenues that change with the seasons. </p>
                                </div>
                            </div>
                            <div class="col-md-12 aos-animate" data-aos="flip-down" data-aos-duration="500">
                                <div class="icons text-center">
                                    <!-- <img src="assets/images/ame_icon/club.webp" alt=""> -->
                                    <p class="icon-info">Amenities that feel like gifts from mother earth herself. </p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="flowereff position-absolute bottom-0 end-0 pe-md-5">
            <img src="./assets/images/flowereff.png" alt="flower" class="img-fluid">
        </div>
    </section>


    <!-- location advnatgaes -->


    <section class="location_adv" id="location_adv">
        <div class="container">
            <div class="sec_heading" data-aos="fade-down" data-aos-duration="1500">
                Location Advantages
            </div>
            <div class="sub_header" data-aos="fade-up" data-aos-duration="1500">
                Kalyan is Mumbai's next hub of growth -
                with metro, road, and rail transforming
                connectivity. <br /> And now, it's also the place where
                abundance takes root.
            </div>
            <div class="row justify-content-center">
                <div class="col-md-5" data-aos="flip-left" data-aos-duration="1500">

                    <div class="img_box">
                        <img src="assets/images/map.webp" alt="map" class="location_ad_img">
                        <a href='assets/images/map.webp' data-fancybox="gallery">
                            <div class="ami-overlay"></div>
                        </a>
                    </div>
                </div>
                <div class="col-md-6" data-aos="flip-right" data-aos-duration="1500">
                    <div class="accordion accordion-flush" id="accordionFlushExample">
                        <div class="accordion-item acc_item">
                            <h2 class="accordion-header acc_header" id="flush-headingOne">
                                <button class="accordion-button acc_btn" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#flush-collapseOne" aria-expanded="true"
                                    aria-controls="flush-collapseOne">
                                    Connectivity
                                </button>
                            </h2>
                            <div id="flush-collapseOne" class="accordion-collapse collapse show"
                                aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                                <div class="panel-body panel_body">
                                    <p>Kalyan Railway Station – 10 mins</p>
                                    <p>Upcoming Kalyan Metro Station – 12 mins</p>
                                    <p>Durgadi Bridge & Ring Road – 8 mins</p>
                                    <p>Mumbai–Nashik Expressway – 20 mins</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item acc_item">
                            <h2 class="accordion-header acc_header" id="flush-headingTwo">
                                <button class="accordion-button acc_btn collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false"
                                    aria-controls="flush-collapseTwo">
                                    Education
                                </button>
                            </h2>
                            <div id="flush-collapseTwo" class="accordion-collapse collapse"
                                aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                                <div class="panel-body panel_body">
                                    <p>Birla School & College – 5 mins</p>
                                    <p>Don Bosco School – 8 mins</p>
                                    <p>Poddar International School – 10 mins</p>
                                    <p>St. Xavier’s International School – 12 mins</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item acc_item">
                            <h2 class="accordion-header acc_header" id="flush-headingThree">
                                <button class="accordion-button acc_btn collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#flush-collapseThree"
                                    aria-expanded="false" aria-controls="flush-collapseThree">
                                    Healthcare
                                </button>
                            </h2>
                            <div id="flush-collapseThree" class="accordion-collapse collapse"
                                aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                                <div class="panel-body panel_body">
                                    <p>Fortis Hospital – 10 mins</p>
                                    <p>Shree Devi Hospital – 8 mins</p>
                                    <p>Holy Cross Hospital – 12 mins</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item acc_item">
                            <h2 class="accordion-header acc_header" id="flush-headingFour">
                                <button class="accordion-button acc_btn collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#flush-collapseFour" aria-expanded="false"
                                    aria-controls="flush-collapseFour">
                                    Shopping & Lifestyle
                                </button>
                            </h2>
                            <div id="flush-collapseFour" class="accordion-collapse collapse"
                                aria-labelledby="flush-headingFour" data-bs-parent="#accordionFlushExample">
                                <div class="panel-body panel_body">
                                    <p>Metro Junction Mall – 12 mins</p>
                                    <p>Sarvoday Mall – 10 mins</p>
                                    <p>D Mart & Local Markets – 8 mins</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item acc_item">
                            <h2 class="accordion-header acc_header" id="flush-headingFive">
                                <button class="accordion-button acc_btn collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#flush-collapseFive" aria-expanded="false"
                                    aria-controls="flush-collapseFive">
                                    Leisure & Recreation
                                </button>
                            </h2>
                            <div id="flush-collapseFive" class="accordion-collapse collapse"
                                aria-labelledby="flush-headingFive" data-bs-parent="#accordionFlushExample">
                                <div class="panel-body panel_body">
                                    <p>Kala Talav Park – 8 mins</p>
                                    <p>Spring Time Club – 10 mins</p>
                                    <p>Durgadi Fort & Temple – 10 mins</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item acc_item">
                            <h2 class="accordion-header acc_header" id="flush-headingSix">
                                <button class="accordion-button acc_btn collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#flush-collapseSix" aria-expanded="false"
                                    aria-controls="flush-collapseSix">
                                    City Connections
                                </button>
                            </h2>
                            <div id="flush-collapseSix" class="accordion-collapse collapse"
                                aria-labelledby="flush-headingSix" data-bs-parent="#accordionFlushExample">
                                <div class="panel-body panel_body">
                                    <p>Thane – 35 mins</p>
                                    <p>Navi Mumbai – 40 mins</p>
                                    <p>Mumbai Eastern Express Highway – 45 mins</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
    </section>


    <!-- configuration section -->
    <section class="configuration" id="configuration">
        <div class="container">
            <div class="sec_heading" data-aos="fade-down" data-aos-duration="1500">Configuration</div>
        </div>
        <div class="col-md-6 mx-auto">
            <table class="table table_cust" data-aos="flip-down" data-aos-duration="1500">
                <thead>
                    <tr>
                        <th>Configuration</th>
                        <th>Area</th>
                        <th>Price</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1 BHK</td>
                        <td>389.02 Sq. Ft.</td>
                        <td><a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#price"
                                class="price-btn">Check Price</a>
                        </td>
                    </tr>
                    <tr>
                        <td>2 BHK</td>
                        <td>555.42 Sq. Ft.</td>
                        <td><a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#price"
                                class="price-btn">Check Price</a>
                        </td>
                    </tr>
                    <tr>
                        <td>3 BHK</td>
                        <td>733.55 - 735 Sq. Ft.</td>
                        <td><a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#price"
                                class="price-btn">Check Price</a>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>
    </section>


    <!-- project videos -->

    <!-- <section class="gallery" id="project-video">
        <div class="container">
            <div class="sec_heading" data-aos="fade-down" data-aos-duration="1500">
                Project Videos
            </div>
            <div class="row">
                <div class="col-md-10 mx-auto">
                    <ul class="nav nav-pills mb-3 justify-content-center" id="pills-tab" role="tablist"
                        style="margin: 2rem 0;" data-aos="flip-down" data-aos-duration="1500">
                        <li class="nav-item nav_item" role="presentation">
                            <button class="nav-link nav_link active" id="pills-interior-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-interior" type="button" role="tab" aria-controls="pills-interior"
                                aria-selected="true">Introduction</button>
                        </li>

                        <li class="nav-item nav_item" role="presentation">
                            <button class="nav-link nav_link" id="pills-master-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-master" type="button" role="tab" aria-controls="pills-master"
                                aria-selected="false">Walkthrough</button>
                        </li>
                        <li class="nav-item nav_item" role="presentation">
                            <button class="nav-link nav_link border_none" id="pills-videos-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-videos" type="button" role="tab" aria-controls="pills-videos"
                                aria-selected="false">Customer Testimonial</button>
                        </li>
                    </ul>
                    <div class="tab-content tab_content" id="pills-tabContent" data-aos="flip-down"
                        data-aos-duration="1500">
                        <div class="tab-pane fade show active" id="pills-interior" role="tabpanel"
                            aria-labelledby="pills-interior-tab">
                            <div class="col-md-12 mx-auto">
                                <iframe width="100%" height="400" src="https://www.youtube.com/embed/6QCoXHXjR2E"
                                    title="YouTube video player" frameborder="0"
                                    allow="accelerometer; autostop; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen></iframe>

                            </div>
                        </div>

                        <div class="tab-pane fade" id="pills-master" role="tabpanel" aria-labelledby="pills-master-tab">
                            <div class="col-md-12 mx-auto">
                                <iframe width="100%" height="400" src="https://www.youtube.com/embed/2PN1_wM73Ak"
                                    title="YouTube video player" frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-videos" role="tabpanel" aria-labelledby="pills-videos-tab">

                            <div class="col-md-12 mx-auto">
                                <iframe width="100%" height="400"
                                    src="https://www.youtube.com/embed/y1dar1LF118?si=2dQ4PfxaD2jRlVIn"
                                    title="YouTube video player" frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="col-md-8 mx-auto text-center">
                <button type="submit" class="form_btn shake-button" id="btnButtonshort" data-bs-toggle="modal"
                    data-bs-target="#price">Discover More About Your Future Home</button>

            </div>
            <div class="col-md-8 mx-auto text-center">

                <button type="submit" class="form_btn shake-button" id="btnButtonshort" data-bs-toggle="modal"
                    data-bs-target="#interested">Register Your Interest</button>
            </div>

        </div>
    </section> -->

    <!-- floor plan -->
    <section id="flr-pln" class="position-relative">
        <div class="leaf leaf2">
            <img src="assets/images/Leaf_2.png" alt="" class="img-fluid">
        </div>
        <div class="leaf leaf1">
            <img src="assets/images/Leaf_1.png" alt="" class="img-fluid">
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="title">
                        <div class="sec_heading" data-aos="fade-down" data-aos-duration="1500">Floor Plan</div>
                    </div>
                    <div class="tab-pane fade show active" id="pills-floorplan" role="tabpanel"
                        aria-labelledby="pills-floorplan-tab">
                        <div class="owl-carousel owl-theme gall_carousel position-relative">
                            <!-- <div class="item">
                                <img src="assets/images/floorplan/flr-pln-A/1.jpg" alt="project floor"
                                    class="d-block w-100" data-bs-toggle="modal" data-bs-target="#floorplan"
                                    style="height:300px; filter:blur(2px);" />
                                <div class="inter_desc">Unit Plan 1</div>
                            </div> -->
                            <div class="item">
                                <img src="assets/images/floorplan/1.webp" alt="project floor" class="d-block w-100"
                                    data-bs-toggle="modal" data-bs-target="#floorplan"
                                    style="height:300px; filter:blur(2px);" />
                            </div>
                            <div class="item">
                                <img src="assets/images/floorplan/2.webp" alt="project floor" class="d-block w-100"
                                    data-bs-toggle="modal" data-bs-target="#floorplan"
                                    style="height:300px; filter:blur(2px);" />
                            </div>
                            <div class="item">
                                <img src="assets/images/floorplan/3.webp" alt="project floor" class="d-block w-100"
                                    data-bs-toggle="modal" data-bs-target="#floorplan"
                                    style="height:300px; filter:blur(2px);" />
                            </div>
                            <div class="item">
                                <img src="assets/images/floorplan/4.webp" alt="project floor" class="d-block w-100"
                                    data-bs-toggle="modal" data-bs-target="#floorplan"
                                    style="height:300px; filter:blur(2px);" />
                            </div>
                            <div class="item">
                                <img src="assets/images/floorplan/5.webp" alt="project floor" class="d-block w-100"
                                    data-bs-toggle="modal" data-bs-target="#floorplan"
                                    style="height:300px; filter:blur(2px);" />
                            </div>
                            <div class="item">
                                <img src="assets/images/floorplan/6.webp" alt="project floor" class="d-block w-100"
                                    data-bs-toggle="modal" data-bs-target="#floorplan"
                                    style="height:300px; filter:blur(2px);" />
                            </div>
                            <div class="item">
                                <img src="assets/images/floorplan/7.webp" alt="project floor" class="d-block w-100"
                                    data-bs-toggle="modal" data-bs-target="#floorplan"
                                    style="height:300px; filter:blur(2px);" />
                            </div>
                            <div class="item">
                                <img src="assets/images/floorplan/8.webp" alt="project floor" class="d-block w-100"
                                    data-bs-toggle="modal" data-bs-target="#floorplan"
                                    style="height:300px; filter:blur(2px);" />
                            </div>
                            <div class="item">
                                <img src="assets/images/floorplan/9.webp" alt="project floor" class="d-block w-100"
                                    data-bs-toggle="modal" data-bs-target="#floorplan"
                                    style="height:300px; filter:blur(2px);" />
                            </div>
                            <div class="item">
                                <img src="assets/images/floorplan/10.webp" alt="project floor" class="d-block w-100"
                                    data-bs-toggle="modal" data-bs-target="#floorplan"
                                    style="height:300px; filter:blur(2px);" />
                            </div>
                            <div class="item">
                                <img src="assets/images/floorplan/11.webp" alt="project floor" class="d-block w-100"
                                    data-bs-toggle="modal" data-bs-target="#floorplan"
                                    style="height:300px; filter:blur(2px);" />
                            </div>
                            <div class="item">
                                <img src="assets/images/floorplan/12.webp" alt="project floor" class="d-block w-100"
                                    data-bs-toggle="modal" data-bs-target="#floorplan"
                                    style="height:300px; filter:blur(2px);" />
                            </div>
                            <div class="item">
                                <img src="assets/images/floorplan/13.webp" alt="project floor" class="d-block w-100"
                                    data-bs-toggle="modal" data-bs-target="#floorplan"
                                    style="height:300px; filter:blur(2px);" />
                            </div>
                            <div class="item">
                                <img src="assets/images/floorplan/14.webp" alt="project floor" class="d-block w-100"
                                    data-bs-toggle="modal" data-bs-target="#floorplan"
                                    style="height:300px; filter:blur(2px);" />
                            </div>
                            <div class="item">
                                <img src="assets/images/floorplan/15.webp" alt="project floor" class="d-block w-100"
                                    data-bs-toggle="modal" data-bs-target="#floorplan"
                                    style="height:300px; filter:blur(2px);" />
                            </div>
                            <div class="item">
                                <img src="assets/images/floorplan/16.webp" alt="project floor" class="d-block w-100"
                                    data-bs-toggle="modal" data-bs-target="#floorplan"
                                    style="height:300px; filter:blur(2px);" />
                            </div>

                        </div>
                    </div>
                </div>
                <!-- CAT Btn -->
                <div class="col-md-8 mx-auto text-center">
                    <button type="submit" class="form_btn shake-button" id="btnButtonshort" data-bs-toggle="modal"
                        data-bs-target="#floorplan">View Our Innovative Floor Plans</button>
                </div>
                <div class="col-md-8 mx-auto text-center">

                    <button type="submit" class="form_btn shake-button" id="btnButtonshort" data-bs-toggle="modal"
                        data-bs-target="#interested">Register Your Interest</button>
                </div>
            </div>
        </div>
    </section>



    <!-- amenities -->
    <section class="amenities" id="amenities">
        <div class="container">
            <div class="sec_heading" data-aos="fade-down" data-aos-duration="1500">Amenities</div>
            <div class="row">
                <div class="col-md-12 mx-auto d-none d-md-block">
                    <div class="ame_contain text-center">
                        <div class="ame_grp col-md-2">
                            <div class="ame_icon" data-aos="fade-left" data-aos-duration="1500" data-aos-delay="100">
                                <div class="icons-wrap">
                                    <img src="assets/images/ame_icon/amphitheatre.webp" alt="Amphitheatre" />
                                </div>
                                <div class="ame_head">Amphitheatre</div>
                            </div>
                        </div>
                        <div class="ame_grp col-md-2">
                            <div class="ame_icon" data-aos="fade-left" data-aos-duration="1500" data-aos-delay="100">
                                <div class="icons-wrap">
                                    <img src="assets/images/ame_icon/tree-house.png" alt="Amphitheatre" />
                                </div>
                                <div class="ame_head">Tree House</div>
                            </div>
                        </div>
                        <div class="ame_grp col-md-2">
                            <div class="ame_icon" data-aos="fade-left" data-aos-duration="1500" data-aos-delay="100">
                                <div class="icons-wrap">
                                    <img src="assets/images/ame_icon/bonfire.png" alt="Amphitheatre" />
                                </div>
                                <div class="ame_head">Fire Pit</div>
                            </div>
                        </div>
                        <div class="ame_grp col-md-2" data-aos="fade-left" data-aos-duration="1500"
                            data-aos-delay="600">
                            <div class="ame_icon">
                                <div class="icons-wrap">
                                    <img src="assets/images/ame_icon/yoga.webp" alt="Yoga" />
                                </div>
                                <div class="ame_head">Yoga Zone</div>
                            </div>
                        </div>
                        <div class="ame_grp col-md-2" data-aos="fade-left" data-aos-duration="1500"
                            data-aos-delay="600">
                            <div class="ame_icon">
                                <div class="icons-wrap">
                                    <img src="assets/images/ame_icon/waterfall.png" alt="Yoga" />
                                </div>
                                <div class="ame_head">Rock Waterfall</div>
                            </div>
                        </div>

                        <div class="ame_grp col-md-2" data-aos="fade-left" data-aos-duration="1500"
                            data-aos-delay="600">
                            <div class="ame_icon">
                                <div class="icons-wrap">
                                    <img src="assets/images/ame_icon/pond.png" alt="Yoga" />
                                </div>
                                <div class="ame_head">Lagoon Pool</div>
                            </div>
                        </div>

                        <div class="ame_grp col-md-2" data-aos="fade-left" data-aos-duration="1500"
                            data-aos-delay="900">
                            <div class="ame_icon">
                                <div class="icons-wrap">
                                    <img src="assets/images/ame_icon/park.png" alt="Hammock" />
                                </div>
                                <div class="ame_head">Herb + Zen Garden</div>
                            </div>
                        </div>
                        <div class="ame_grp col-md-2" data-aos="fade-left" data-aos-duration="1500"
                            data-aos-delay="900">
                            <div class="ame_icon">
                                <div class="icons-wrap">
                                    <img src="assets/images/ame_icon/bridge.png" alt="Hammock" />
                                </div>
                                <div class="ame_head">Elevated Board-walk</div>
                            </div>
                        </div>
                        <div class="ame_grp col-md-2" data-aos="fade-left" data-aos-duration="1500"
                            data-aos-delay="900">
                            <div class="ame_icon">
                                <div class="icons-wrap">
                                    <img src="assets/images/ame_icon/picnic.png" alt="Hammock" />
                                </div>
                                <div class="ame_head">Picnic Sit-outs</div>
                            </div>
                        </div>
                        <div class="ame_grp col-md-2" data-aos="fade-left" data-aos-duration="1500"
                            data-aos-delay="900">
                            <div class="ame_icon">
                                <div class="icons-wrap">
                                    <img src="assets/images/ame_icon/road.png" alt="Hammock" />
                                </div>
                                <div class="ame_head">Sensory Trail</div>
                            </div>
                        </div>
                        <div class="ame_grp col-md-2" data-aos="fade-left" data-aos-duration="1500"
                            data-aos-delay="1100">
                            <div class="ame_icon">
                                <div class="icons-wrap">
                                    <img src="assets/images/ame_icon/reflexology.webp" alt="Reflexology" />
                                </div>
                                <div class="ame_head">Reflexology Path</div>
                            </div>
                        </div>
                        <div class="ame_grp col-md-2" data-aos="fade-left" data-aos-duration="1500"
                            data-aos-delay="1100">
                            <div class="ame_icon">
                                <div class="icons-wrap">
                                    <img src="assets/images/ame_icon/hammock.webp" alt="Reflexology" />
                                </div>
                                <div class="ame_head">Hammock Grove</div>
                            </div>
                        </div>
                        <div class="ame_grp col-md-2" data-aos="fade-left" data-aos-duration="1500"
                            data-aos-delay="1100">
                            <div class="ame_icon">
                                <div class="icons-wrap">
                                    <img src="assets/images/ame_icon/shop.png" alt="Reflexology" />
                                </div>
                                <div class="ame_head">Flower Nursery</div>
                            </div>
                        </div>
                        <div class="ame_grp col-md-2" data-aos="fade-left" data-aos-duration="1500"
                            data-aos-delay="1100">
                            <div class="ame_icon">
                                <div class="icons-wrap">
                                    <img src="assets/images/ame_icon/grass.png" alt="Reflexology" />
                                </div>
                                <div class="ame_head">Activity Lawns</div>
                            </div>
                        </div>



                    </div>
                </div>
                <div class="col-md-12 d-block d-md-none mt-5" data-aos="fade-up" data-aos-duration="1500">
                    <div class="owl-carousel owl-theme ame_carousel">
                        <div class="item">
                            <div class="ame_grp col-md-2">
                                <div class="ame_icon" data-aos="fade-left" data-aos-duration="1500"
                                    data-aos-delay="100">
                                    <div class="icons-wrap">
                                        <img src="assets/images/ame_icon/amphitheatre.webp" alt="Amphitheatre" />
                                    </div>
                                    <div class="ame_head">Amphitheatre</div>
                                </div>
                            </div>
                            <div class="ame_grp col-md-2">
                                <div class="ame_icon" data-aos="fade-left" data-aos-duration="1500"
                                    data-aos-delay="100">
                                    <div class="icons-wrap">
                                        <img src="assets/images/ame_icon/tree-house.png" alt="Amphitheatre" />
                                    </div>
                                    <div class="ame_head">Tree House</div>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="ame_grp col-md-2">
                                <div class="ame_icon" data-aos="fade-left" data-aos-duration="1500"
                                    data-aos-delay="100">
                                    <div class="icons-wrap">
                                        <img src="assets/images/ame_icon/bonfire.png" alt="Amphitheatre" />
                                    </div>
                                    <div class="ame_head">Fire Pit</div>
                                </div>
                            </div>
                            <div class="ame_grp col-md-2" data-aos="fade-left" data-aos-duration="1500"
                                data-aos-delay="600">
                                <div class="ame_icon">
                                    <div class="icons-wrap">
                                        <img src="assets/images/ame_icon/yoga.webp" alt="Yoga" />
                                    </div>
                                    <div class="ame_head">Yoga Zone</div>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="ame_grp col-md-2" data-aos="fade-left" data-aos-duration="1500"
                                data-aos-delay="600">
                                <div class="ame_icon">
                                    <div class="icons-wrap">
                                        <img src="assets/images/ame_icon/waterfall.png" alt="Yoga" />
                                    </div>
                                    <div class="ame_head">Rock Waterfall</div>
                                </div>
                            </div>

                            <div class="ame_grp col-md-2" data-aos="fade-left" data-aos-duration="1500"
                                data-aos-delay="600">
                                <div class="ame_icon">
                                    <div class="icons-wrap">
                                        <img src="assets/images/ame_icon/pond.png" alt="Yoga" />
                                    </div>
                                    <div class="ame_head">Lagoon Pool</div>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="ame_grp col-md-2" data-aos="fade-left" data-aos-duration="1500"
                                data-aos-delay="900">
                                <div class="ame_icon">
                                    <div class="icons-wrap">
                                        <img src="assets/images/ame_icon/park.png" alt="Hammock" />
                                    </div>
                                    <div class="ame_head">Herb + Zen Garden</div>
                                </div>
                            </div>
                            <div class="ame_grp col-md-2" data-aos="fade-left" data-aos-duration="1500"
                                data-aos-delay="900">
                                <div class="ame_icon">
                                    <div class="icons-wrap">
                                        <img src="assets/images/ame_icon/bridge.png" alt="Hammock" />
                                    </div>
                                    <div class="ame_head">Elevated Board-walk</div>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="ame_grp col-md-2" data-aos="fade-left" data-aos-duration="1500"
                                data-aos-delay="900">
                                <div class="ame_icon">
                                    <div class="icons-wrap">
                                        <img src="assets/images/ame_icon/picnic.png" alt="Hammock" />
                                    </div>
                                    <div class="ame_head">Picnic Sit-outs</div>
                                </div>
                            </div>
                            <div class="ame_grp col-md-2" data-aos="fade-left" data-aos-duration="1500"
                                data-aos-delay="900">
                                <div class="ame_icon">
                                    <div class="icons-wrap">
                                        <img src="assets/images/ame_icon/road.png" alt="Hammock" />
                                    </div>
                                    <div class="ame_head">Sensory Trail</div>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="ame_grp col-md-2" data-aos="fade-left" data-aos-duration="1500"
                                data-aos-delay="1100">
                                <div class="ame_icon">
                                    <div class="icons-wrap">
                                        <img src="assets/images/ame_icon/reflexology.webp" alt="Reflexology" />
                                    </div>
                                    <div class="ame_head">Reflexology Path</div>
                                </div>
                            </div>
                            <div class="ame_grp col-md-2" data-aos="fade-left" data-aos-duration="1500"
                                data-aos-delay="1100">
                                <div class="ame_icon">
                                    <div class="icons-wrap">
                                        <img src="assets/images/ame_icon/hammock.webp" alt="Reflexology" />
                                    </div>
                                    <div class="ame_head">Hammock Grove</div>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="ame_grp col-md-2" data-aos="fade-left" data-aos-duration="1500"
                                data-aos-delay="1100">
                                <div class="ame_icon">
                                    <div class="icons-wrap">
                                        <img src="assets/images/ame_icon/shop.png" alt="Reflexology" />
                                    </div>
                                    <div class="ame_head">Flower Nursery</div>
                                </div>
                            </div>
                            <div class="ame_grp col-md-2" data-aos="fade-left" data-aos-duration="1500"
                                data-aos-delay="1100">
                                <div class="ame_icon">
                                    <div class="icons-wrap">
                                        <img src="assets/images/ame_icon/grass.png" alt="Reflexology" />
                                    </div>
                                    <div class="ame_head">Activity Lawns</div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <!-- CAT Btn -->
            <!-- <div class="col-md-8 mx-auto text-center">
                <button type="submit" class="form_btn shake-button" id="btnButtonshort" data-bs-toggle="modal"
                    data-bs-target="#price">Check Out Our Exceptional Amenities</button>
            </div> -->
            <div class="col-md-8 mx-auto text-center">

                <button type="submit" class="form_btn shake-button" id="btnButtonshort" data-bs-toggle="modal"
                    data-bs-target="#interested">Register Your Interest</button>
            </div>
    </section>


    <!-- highlights section -->
    <!-- <section class="highlights" id="highlights">
        <div class="container">
            <h2 class="sec_heading" data-aos="fade-down" data-aos-duration="1500">Project Highlights</h2>
            <div class="sub_heading" data-aos="fade-up" data-aos-duration="1500">
                Chembur’s Finest Residences with Global Indulgences
            </div>
            <div class="row justify-content-center align-items-center">
                <div class="col-md-8 mx-auto" data-aos="zoom-in" data-aos-duration="1500">
                    <div class="owl-carousel owl-theme pro_carousel position-relative">
                        <div class="item">
                            <div class="img_box position-relative">
                                <img src="assets/images/highlights/bluenex.webp" alt="project highlights"
                                    class="high_img d-block w-100" style="height:500px" />
                                <span class="inter_impr">Stock Image</span>
                                <a href='assets/images/highlights/bluenex.webp' data-fancybox="gallery">
                                    <div class="ami-overlay"></div>
                                </a>
                            </div>
                            <p class="para_list">BlueNex Technology Enabled Smart Homes</p>
                        </div>
                        <div class="item">
                            <div class="img_box position-relative">
                                <img src="assets/images/highlights/oxygenated-second.webp" alt="project highlights"
                                    class="high_img d-block w-100" style="height:500px" />
                                <span class="inter_impr">Stock Image</span>
                                <a href='assets/images/highlights/oxygenated-second.webp' data-fancybox="gallery">
                                    <div class="ami-overlay"></div>
                                </a>
                            </div>
                            <p class="para_list">
                                Oxygenated Clubhouse for Wellness Focused Escapades
                            </p>
                        </div>
                        <div class="item">
                            <div class="img_box position-relative">
                                <img src="assets/images/highlights/exotic.webp" alt="project highlights"
                                    class="high_img d-block w-100" style="height:500px" />
                                <span class="inter_impr">Stock Image</span>
                                <a href='assets/images/highlights/exotic.webp' data-fancybox="gallery">
                                    <div class="ami-overlay"></div>
                                </a>
                            </div>
                            <p class="para_list">
                                Exotic Indulgences Designed by Andy Fisher, Singapore
                            </p>
                        </div>
                        <div class="item">
                            <div class="img_box position-relative">
                                <img src="assets/images/highlights/fitness.webp" alt="project highlights"
                                    class="high_img d-block w-100" style="height:500px" />
                                <span class="inter_impr">Stock Image</span>
                                <a href='assets/images/highlights/fitness.webp' data-fancybox="gallery">
                                    <div class="ami-overlay"></div>
                                </a>
                            </div>
                            <p class="para_list">
                                INTEGRATED
                                FITNESS LOOP INSPIRED BY THE SKYRUNNER WORLD SERIES.
                            </p>
                        </div>
                        <div class="item">
                            <div class="img_box position-relative">
                                <img src="assets/images/highlights/fresh-drinking-water.webp" alt="project highlights"
                                    class="high_img d-block w-100" style="height:500px" />
                                <span class="inter_impr">Stock Image</span>
                                <a href='assets/images/highlights/fresh-drinking-water.webp' data-fancybox="gallery">
                                    <div class="ami-overlay"></div>
                                </a>
                            </div>
                            <p class="para_list">
                                Fresh drinking water straight to your kitchen tap
                            </p>
                        </div>
                    </div>
                </div>
            </div>
   
            <div class="col-md-8 mx-auto text-center">
                <button type="submit" class="form_btn shake-button" id="btnButtonshort" data-bs-toggle="modal"
                    data-bs-target="#price">Request for more information</button>
            </div>
            <div class="col-md-8 mx-auto text-center">

                <button type="submit" class="form_btn shake-button" id="btnButtonshort" data-bs-toggle="modal"
                    data-bs-target="#interested">Register Your Interest</button>
            </div>
        </div>
    </section> -->


    <!-- -->

    <!-- <section class="about" id="about">
        <div class="container">
            <div class="sec_heading" data-aos="fade-down" data-aos-duration="1500">

            </div>
            <span class="about_para" data-aos="fade-up" data-aos-duration="1500">
               </span>
            </span><a href="javascript:void(0)" onclick="myFunction()" id="myBtn">Read more</a>
            <div class="row justify-content-center align-items-center">
                <div class="col-6 col-md-3" data-aos="fade-down" data-aos-duration="1500" data-aos-delay="200">
                    <div class="about_box">
                        <div class="icon_box">
                            <i class="fa-solid fa-building"></i>
                        </div>
                        <p class="abt_desc">
                            A Legacy of 50 Years
                        </p>
                    </div>
                </div>
                <div class="col-6 col-md-3" data-aos="fade-down" data-aos-duration="1500" data-aos-delay="400">
                    <div class="about_box">
                        <div class="icon_box">
                            <i class="fa-solid fa-industry"></i>
                        </div>
                        <p class="abt_desc">
                            ~50 Million sq.ft. Developed
                        </p>
                    </div>
                </div>
                <div class="col-6 col-md-3" data-aos="fade-down" data-aos-duration="1500" data-aos-delay="600">
                    <div class="about_box">
                        <div class="icon_box">
                            <i class="fa-solid fa-face-smile"></i>
                        </div>
                        <p class="abt_desc">
                            50000+ Homes delivered
                        </p>
                    </div>
                </div>
                <div class="col-6 col-md-3" data-aos="fade-down" data-aos-duration="1500" data-aos-delay="800">
                    <div class="about_box border_none">
                        <div class="icon_box">
                            <i class="fa-solid fa-award"></i>
                        </div>
                        <p class="abt_desc">
                            Pioneers of theme-based<br /> projects in India
                        </p>
                    </div>
                </div>
                <div class="col-6 col-md-3" data-aos="fade-down" data-aos-duration="1500" data-aos-delay="800">
                    <div class="about_box border_none">
                        <div class="icon_box">
                            <i class="fa-solid fa-people-group"></i>
                        </div>
                        <p class="abt_desc">
                            83+ Completed Projects
                        </p>
                    </div>
                </div>
                <div class="col-6 col-md-3" data-aos="fade-down" data-aos-duration="1500" data-aos-delay="800">
                    <div class="about_box border_none">
                        <div class="icon_box">
                            <i class="fa-solid fa-city"></i>
                        </div>
                        <p class="abt_desc">
                            Presence in 9 Cities
                        </p>
                    </div>
                </div>
                <div class="col-6 col-md-3" data-aos="fade-down" data-aos-duration="1500" data-aos-delay="800">
                    <div class="about_box border_none">
                        <div class="icon_box">
                            <i class="fa-solid fa-building"></i>
                        </div>
                        <p class="abt_desc">
                            2 Lacs Happy Residents
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section> -->



    <!-- gallery section -->
    <section class="gallery" id="gallery-sec">
        <div class="container">
            <div class="sec_heading" data-aos="fade-down" data-aos-duration="1500">
                gallery
            </div>

            <div class="row">
                <div class="col-md-10 mx-auto">
                    <div class="galleryslider">
                        <div class="tab-pane fade show active" id="pills-interiors" role="tabpanel"
                            aria-labelledby="pills-interiors-tab">
                            <div class="owl-carousel owl-theme gall_carousel1 position-relative">
                                <div class="item">
                                    <div class="img_box position-relative">
                                        <img src="assets/images/gallery/1.webp" alt="project exterior"
                                            class="d-block w-100" style="height:300px" />
                                        <span class="inter_impr">Artist's Impression</span>
                                        <a href='assets/images/gallery/1.webp' data-fancybox="gallery">
                                            <div class="ami-overlay"></div>
                                        </a>
                                    </div>
                                    <!-- <div class="inter_desc">
                                    living room
                                </div> -->
                                </div>

                                <div class="item">
                                    <div class="img_box position-relative">
                                        <img src="assets/images/gallery/2.webp" alt="project exterior"
                                            class="d-block w-100" style="height:300px" />
                                        <span class="inter_impr">Artist's Impression</span>
                                        <a href='assets/images/gallery/2.webp' data-fancybox="gallery">
                                            <div class="ami-overlay"></div>
                                        </a>
                                    </div>
                                    <!-- <div class="inter_desc">
                                        bedroom
                                    </div> -->
                                </div>

                                <div class="item">
                                    <div class="img_box position-relative">
                                        <img src="assets/images/gallery/3.webp" alt="project exterior"
                                            class="d-block w-100" style="height:300px" />
                                        <span class="inter_impr">Artist's Impression</span>
                                        <a href='assets/images/gallery/3.webp' data-fancybox="gallery">
                                            <div class="ami-overlay"></div>
                                        </a>
                                    </div>
                                </div>

                                <div class="item">
                                    <div class="img_box position-relative">
                                        <img src="assets/images/gallery/4.webp" alt="project exterior"
                                            class="d-block w-100" style="height:300px" />
                                        <span class="inter_impr">Artist's Impression</span>
                                        <a href='assets/images/gallery/4.webp' data-fancybox="gallery">
                                            <div class="ami-overlay"></div>
                                        </a>
                                    </div>
                                </div>

                                <div class="item">
                                    <div class="img_box position-relative">
                                        <img src="assets/images/gallery/5.webp" alt="project exterior"
                                            class="d-block w-100" style="height:300px" />
                                        <span class="inter_impr">Artist's Impression</span>
                                        <a href='assets/images/gallery/5.webp' data-fancybox="gallery">
                                            <div class="ami-overlay"></div>
                                        </a>
                                    </div>
                                </div>

                                <div class="item">
                                    <div class="img_box position-relative">
                                        <img src="assets/images/gallery/6.webp" alt="project exterior"
                                            class="d-block w-100" style="height:300px" />
                                        <span class="inter_impr">Artist's Impression</span>
                                        <a href='assets/images/gallery/6.webp' data-fancybox="gallery">
                                            <div class="ami-overlay"></div>
                                        </a>
                                    </div>
                                </div>

                                <div class="item">
                                    <div class="img_box position-relative">
                                        <img src="assets/images/gallery/7.webp" alt="project exterior"
                                            class="d-block w-100" style="height:300px" />
                                        <span class="inter_impr">Artist's Impression</span>
                                        <a href='assets/images/gallery/7.webp' data-fancybox="gallery">
                                            <div class="ami-overlay"></div>
                                        </a>
                                    </div>
                                </div>

                                <div class="item">
                                    <div class="img_box position-relative">
                                        <img src="assets/images/gallery/8.webp" alt="project exterior"
                                            class="d-block w-100" style="height:300px" />
                                        <span class="inter_impr">Artist's Impression</span>
                                        <a href='assets/images/gallery/8.webp' data-fancybox="gallery">
                                            <div class="ami-overlay"></div>
                                        </a>
                                    </div>
                                </div>

                                <div class="item">
                                    <div class="img_box position-relative">
                                        <img src="assets/images/gallery/9.webp" alt="project exterior"
                                            class="d-block w-100" style="height:300px" />
                                        <span class="inter_impr">Artist's Impression</span>
                                        <a href='assets/images/gallery/9.webp' data-fancybox="gallery">
                                            <div class="ami-overlay"></div>
                                        </a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- <ul class="nav nav-pills mb-3 justify-content-center" id="pills-tab" role="tablist"
                        data-aos="flip-down" data-aos-duration="1500">
                        <li class="nav-item nav_item" role="presentation">
                            <button class="nav-link nav_link active" id="pills-interiors-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-interiors" type="button" role="tab"
                                aria-controls="pills-interiors" aria-selected="true">interior</button>
                        </li>
            

                        <li class="nav-item nav_item" role="presentation">
                            <button class="nav-link nav_link" id="pills-masterplans-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-masterplans" type="button" role="tab"
                                aria-controls="pills-masterplans-tab" aria-selected="false">Master Layout Plan</button>
                        </li>

                    </ul> -->
                    <!-- <div class="tab-content tab_content" id="pills-tabContent" data-aos="flip-down"
                        data-aos-duration="1500">
                        <div class="tab-pane fade show active" id="pills-interiors" role="tabpanel"
                            aria-labelledby="pills-interiors-tab">
                            <div class="owl-carousel owl-theme gall_carousel1 position-relative">
                                <div class="item">
                                    <div class="img_box position-relative">
                                        <img src="assets/images/interior/interior03.webp" alt="project exterior"
                                            class="d-block w-100" style="height:300px" />
                                        <span class="inter_impr">Artist's Impression</span>
                                        <a href='assets/images/interior/interior03.webp' data-fancybox="gallery">
                                            <div class="ami-overlay"></div>
                                        </a>
                                    </div>
                                    <div class="inter_desc">
                                        living room
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="img_box position-relative">
                                        <img src="assets/images/interior/interior04.webp" alt="project exterior"
                                            class="d-block w-100" style="height:300px" />
                                        <span class="inter_impr">Artist's Impression</span>
                                        <a href='assets/images/interior/interior04.webp' data-fancybox="gallery">
                                            <div class="ami-overlay"></div>
                                        </a>
                                    </div>
                                    <div class="inter_desc">
                                        bedroom
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="pills-masterplans" role="tabpanel"
                            aria-labelledby="pills-masterplans-tab">
                            <div class="col-md-6 mx-auto">
                                <img src="assets/images/masterplan/masterpaln01.webp" alt="matser" class="d-block w-100"
                                    data-bs-toggle="modal" data-bs-target="#floorplan"
                                    style="height:300px; width:100%; border: 1px solid #1c447f;filter:blur(2px);">
                            </div>
                        </div>

                    </div> -->

                </div>
            </div>
        </div>
    </section>


    <!-- location section -->
    <section id="location">
        <div class="overlay-location">
            <div class="location">
                <div class="sec_heading text-white">
                    Location
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-md-6">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3766.5869253727033!2d73.11880897610679!3d19.26131904612679!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be79787a9edb69d%3A0xf3f94cf8efc0c3af!2sEarth%20Park%20Sales%20Lounge!5e0!3m2!1sen!2sin!4v1759739449068!5m2!1sen!2sin"
                                width="100%" height="495" style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                        <div class="col-md-6 p-0" id="contact">
                            <div class="contact-back">
                                <div class="form_title">
                                    Contact Us
                                </div>
                                <div class="form_cond">
                                    Please enter the details below to get in touch with us
                                </div>
                                <form class="form_box" id="shortsubForm" action="thank-you.php" name="contact-form"
                                    method="POST">
                                    <div class="row">
                                        <div class="form-group col-md-12 mb-5">
                                            <div class="input-group input_grp">
                                                <div class="input-group-addon grp_addon"><i class="fa fa-user form-ico"
                                                        aria-hidden="true"></i>
                                                </div>
                                                <input type="hidden" name="source" value="Contact Form">
                                                <input type="text" class="form-control"
                                                    onkeyup="send_otp('shortsubForm')" id="first_nameshortsub"
                                                    name="name" placeholder="Full Name" required>
                                            </div>
                                            <label for="first_nameshortsub" generated="true" class="error mt-2"></label>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-12 mb-5">
                                            <div class="input-group input_grp">
                                                <div class="input-group-addon grp_addon"><i class="fa fa-envelope"
                                                        aria-hidden="true"></i>
                                                </div>
                                                <input type="email" class="form-control"
                                                    onkeyup="send_otp('shortsubForm')" id="emailshortsub" name="email"
                                                    placeholder="Email" required>
                                            </div>
                                            <label for="emailshortsub" generated="true" class="error mt-2"></label>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-12 mb-5">
                                            <div class="input-group input_grp">
                                                <div class="input-group-addon grp_addon"
                                                    style="padding-right: 15px; padding-left: 15px;">
                                                    <i class="fa fa-mobile form-ico" aria-hidden="true"></i>
                                                </div>
                                                <input type="text" class="form-control" placeholder="Phone*"
                                                    onkeyup="send_otp('shortsubForm')" id="mobileshortsub" name="mobile"
                                                    required onkeypress="return isNumberKey(event)" autocomplete="off"
                                                    readonly onfocus="this.removeAttribute('readonly');">
                                            </div>
                                            <label for="mobileshortsub" generated="true" class="error mt-2"></label>
                                            <p id="shortsubForm-mobdigits" style="color: #000"></p>
                                        </div>
                                        
                                    </div>
                                    <!--<div class="text-center">


                                        <button type="submit" style='border:1px solid #fff;' class="form_btn"
                                            id="btnButtonshortsub">Submit
                                        </button>
                                        <button type="submit" id="btnButtonshortsubfrm" class="btn btn-search"
                                            style="color:#000; border:none; display:none;">Submit</button>
                                    </div>-->
                                </form>
                            </div>
                        </div>
                    </div>
                    <br> <br>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="site_add">
                                <div class="sec_heading text-white">
                                    site address:
                                </div>
                                <p class="site_add_loc text-white">
                                    Adharwadi, West, Khadakpada, Kalyan, Maharashtra 421301
                                </p>
                                <!--<div class='phone-location'>
                                    <i class="fa fa-phone f-icon" aria-hidden="true"></i><a href="tel:+918422890377"
                                        class="call-me">+91 84228 90377</a>
                                </div>-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- footer section -->
    <?php include './includes/footer.php' ?>


    <!-- fixed btns -->
    <button class="btn_interest shake-button d-none d-md-inline" data-bs-toggle="modal" data-bs-target="#interested">
        Register Your Interest
    </button>

    <button class="btn_brochure d-none d-md-inline" data-bs-toggle="modal" data-bs-target="#brochure">
        Download Brochure
    </button>


    <!-- interested -->
    <div class="modal fade" id="interested" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content modal_content">
                <div class="modal-header modal_head">
                    <h5 class="modal-title modal_title" id="exampleModalLabel">Book Your
                        Site Visit Today!</h5>

                    <button type="button" class="btn-close btn_close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body model_body">
                    <div class="modal_cond">
                        Please enter the details below to know more.
                    </div>
                    <form class="form_box" id="dbokingForm" action="thank-you.php" name="enq-form" method="POST">
                        <div class="row">
                            <div class="form-group col-md-12 mb-1">
                                <div class="input-group input_grp">
                                    <div class="input-group-addon grp_addon"><i class="fa fa-user form-ico"
                                            aria-hidden="true"></i>
                                    </div>
                                    <input type="hidden" name="source" value="Enquiry Form">
                                    <input type="text" class="form-control" onkeyup="send_otp('dbokingForm')"
                                        id="first_namedbook" name="name" placeholder="Full Name" required>
                                </div>
                                <label for="first_nameshortsub" generated="true" class="error mt-2"></label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-12 mb-1">
                                <div class="input-group input_grp">
                                    <div class="input-group-addon grp_addon"><i class="fa fa-envelope"
                                            aria-hidden="true"></i>
                                    </div>
                                    <input type="email" class="form-control" onkeyup="send_otp('dbokingForm')"
                                        id="emaildbook" name="email" placeholder="Email" required>
                                </div>
                                <label for="emailshortsub" generated="true" class="error mt-2"></label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-12 mb-1">
                                <div class="input-group input_grp">
                                    <div class="input-group-addon grp_addon"
                                        style="padding-right: 15px; padding-left: 15px;">
                                        <i class="fa fa-mobile form-ico" aria-hidden="true"></i>
                                    </div>
                                    <input type="text" class="form-control" placeholder="Phone*"
                                        onkeyup="send_otp('dbokingForm')" id="mobiledbook" name="mobile" required
                                        onkeypress="return isNumberKey(event)" autocomplete="off" readonly
                                        onfocus="this.removeAttribute('readonly');">
                                </div>
                                <label for="mobileshortsub" generated="true" class="error mt-2"></label>
                                <p id="dbokingForm-mobdigits" style="color: #000"></p>
                            </div>
                            
                        </div>
                        <!--<div class="text-center">
                            <button type="submit" class="form_btn" id="btnButtondbook">Proceed
                            </button>
                            <button type="submit" id="btnButtondbookfrm" class="btn btn-search"
                                style="color:#000; border:none; display:none;">Proceed</button>
                        </div>-->
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Video Modal -->
    <div class="modal fade" id="video-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content modal_content">
                <div class="modal-header modal_head">
                    <h5 class="modal-title modal_title" id="exampleModalLabel">Video</h5>
                    <button type="button" class="btn-close btn_close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body model_body">
                    <div class="modal_cond">
                        <!--Please enter the details below to get the detailed pricing information.-->
                        1, 2 & 3 BHK Premium Homes. Contact Us!
                    </div>
                    <form class="form_box" id="sideForm" action="thank-you.php" name="video-form" method="POST">
                        <div class="row">
                            <div class="form-group col-md-12 mb-5">
                                <div class="input-group input_grp">
                                    <div class="input-group-addon grp_addon"><i class="fa fa-user form-ico"
                                            aria-hidden="true"></i>
                                    </div>
                                    <input type="hidden" name="source" value="Video Form">
                                    <input type="text" class="form-control" onkeyup="send_otp('sideForm')"
                                        id="first_nameside" name="name" placeholder="Full Name" required>
                                </div>
                                <label for="first_nameshortsub" generated="true" class="error mt-2"></label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-12 mb-5">
                                <div class="input-group input_grp">
                                    <div class="input-group-addon grp_addon"><i class="fa fa-envelope"
                                            aria-hidden="true"></i>
                                    </div>
                                    <input type="email" class="form-control" onkeyup="send_otp('sideForm')"
                                        id="emailside" name="email" placeholder="Email" required>
                                </div>
                                <label for="emailshortsub" generated="true" class="error mt-2"></label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-12 mb-5">
                                <div class="input-group input_grp">
                                    <div class="input-group-addon grp_addon"
                                        style="padding-right: 15px; padding-left: 15px;">
                                        <i class="fa fa-mobile form-ico" aria-hidden="true"></i>
                                    </div>
                                    <input type="text" class="form-control" placeholder="Phone*"
                                        onkeyup="send_otp('sideForm')" id="mobileside" name="mobile" required
                                        onkeypress="return isNumberKey(event)" autocomplete="off" readonly
                                        onfocus="this.removeAttribute('readonly');">
                                </div>
                                <label for="mobileshortsub" generated="true" class="error mt-2"></label>
                                <p id="sideForm-mobdigits" style="color: #000"></p>
                            </div>
                            
                        </div>
                        <!--<div class="text-center">
                            <button type="submit" class="form_btn" id="btnButtonside">Submit
                            </button>
                            <button type="submit" id="btnButtonsidefrm" class="btn btn-search"
                                style="color:#000; border:none; display:none;">Submit</button>
                        </div>-->
                    </form>
                </div>
            </div>
        </div>
    </div>


    <!-- floor plan -->
    <div class="modal fade" id="floorplan" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content modal_content">
                <div class="modal-header modal_head">
                    <h5 class="modal-title modal_title" id="exampleModalLabel">Floor Plan</h5>
                    <button type="button" class="btn-close btn_close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body model_body">
                    <div class="modal_cond">
                        <!--Please enter the details below to get the detailed pricing information.-->
                        1, 2 & 3 BHK Premium Homes. Contact Us!
                    </div>
                    <form class="form_box" id="bbokingForm" action="thank-you.php" name="floor-form" method="POST">
                        <div class="row">
                            <div class="form-group col-md-12 mb-1">
                                <div class="input-group input_grp">
                                    <div class="input-group-addon grp_addon"><i class="fa fa-user form-ico"
                                            aria-hidden="true"></i>
                                    </div>
                                    <input type="hidden" name="source" value="Floor Form">
                                    <input type="text" class="form-control" onkeyup="send_otp('bbokingForm')"
                                        id="first_namebook" name="name" placeholder="Full Name" required>
                                </div>
                                <label for="first_nameshortsub" generated="true" class="error mt-2"></label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-12 mb-1">
                                <div class="input-group input_grp">
                                    <div class="input-group-addon grp_addon"><i class="fa fa-envelope"
                                            aria-hidden="true"></i>
                                    </div>
                                    <input type="email" class="form-control" onkeyup="send_otp('bbokingForm')"
                                        id="emailbook" name="email" placeholder="Email" required>
                                </div>
                                <label for="emailshortsub" generated="true" class="error mt-2"></label>
                            </div>
                        </div>
                        <div class="row">
 
                            <div class="form-group col-md-12 mb-1">
                                <div class="input-group input_grp">
                                    <div class="input-group-addon grp_addon"
                                        style="padding-right: 15px; padding-left: 15px;">
                                        <i class="fa fa-mobile form-ico" aria-hidden="true"></i>
                                    </div>
                                    <input type="text" class="form-control" placeholder="Phone*"
                                        onkeyup="send_otp('bbokingForm')" id="mobilebook" name="mobile" required
                                        onkeypress="return isNumberKey(event)" autocomplete="off" readonly
                                        onfocus="this.removeAttribute('readonly');">
                                </div>
                                <label for="mobileshortsub" generated="true" class="error mt-2"></label>
                                <p id="bbokingForm-mobdigits" style="color: #000"></p>
                            </div>
                            
                        </div>
                        <!--<div class="text-center">
                            <button type="submit" class="form_btn" id="btnButtonbook">Submit
                            </button>
                            <button type="submit" id="btnButtonbookfrm" class="btn btn-search"
                                style="color:#000; border:none; display:none;">Submit</button>
                        </div>-->
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- brochure -->
    <div class="modal fade" id="brochure" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content modal_content">
                <div class="modal-header modal_head">
                    <h5 class="modal-title modal_title" id="exampleModalLabel">Download Brochure</h5>
                    <button type="button" class="btn-close btn_close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body model_body">
                    <div class="modal_cond">
                        Please enter the details below to download brochure.
                    </div>
                    <form class="form_box" id="downloadForm" action="thank-you.php" name="brochure-form" method="POST">
                        <div class="row">
                            <div class="form-group col-md-12 mb-1">
                                <div class="input-group input_grp">
                                    <div class="input-group-addon grp_addon"><i class="fa fa-user form-ico"
                                            aria-hidden="true"></i>
                                    </div>
                                    <input type="hidden" name="source" value="Download Brochure">
                                    <input type="hidden" name="dblink" value="Clermont_EBrochure.pdf">
                                    <input type="text" class="form-control" onkeyup="send_otp('downloadForm')"
                                        id="first_namedownload" name="name" placeholder="Full Name" required>
                                </div>
                                <label for="first_nameshortsub" generated="true" class="error mt-2"></label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-12 mb-1">
                                <div class="input-group input_grp">
                                    <div class="input-group-addon grp_addon"><i class="fa fa-envelope"
                                            aria-hidden="true"></i>
                                    </div>
                                    <input type="email" class="form-control" onkeyup="send_otp('downloadForm')"
                                        id="emaildownload" name="email" placeholder="Email" required>
                                </div>
                                <label for="emailshortsub" generated="true" class="error mt-2"></label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-12 mb-1">
                                <div class="input-group input_grp">
                                    <div class="input-group-addon grp_addon"
                                        style="padding-right: 15px; padding-left: 15px;">
                                        <i class="fa fa-mobile form-ico" aria-hidden="true"></i>
                                    </div>
                                    <input type="text" class="form-control" placeholder="Phone*"
                                        onkeyup="send_otp('downloadForm')" id="mobiledownload" name="mobile" required
                                        onkeypress="return isNumberKey(event)" autocomplete="off" readonly
                                        onfocus="this.removeAttribute('readonly');">
                                </div>
                                <label for="mobileshortsub" generated="true" class="error mt-2"></label>
                                <p id="downloadForm-mobdigits" style="color: #000"></p>
                            </div>
                           
                        </div>
                        <!--<div class="text-center">
                            <button type="submit" class="form_btn" id="btnButtondownload">Submit
                            </button>
                            <button type="submit" id="btnButtondownloadfrm" class="btn btn-search"
                                style="color:#000; border:none; display:none;">Submit</button>
                        </div>-->
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- price -->
    <div class="modal fade" id="price" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content modal_content">
                <div class="modal-header modal_head">
                    <h5 class="modal-title modal_title" id="exampleModalLabel">Price</h5>
                    <button type="button" class="btn-close btn_close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body model_body">
                    <div class="modal_cond">
                        Please enter the details below to get the detailed pricing information.
                    </div>
                    <form class="form_box" id="unlockForm" action="thank-you.php" name="price-form" method="POST">
                        <div class="row">
                            <div class="form-group col-md-12 mb-3">
                                <div class="input-group input_grp">
                                    <div class="input-group-addon grp_addon"><i class="fa fa-user form-ico"
                                            aria-hidden="true"></i>
                                    </div>
                                    <input type="hidden" name="source" value="Price Form">
                                    <input type="text" class="form-control" onkeyup="send_otp('unlockForm')"
                                        id="first_nameunlock" name="name" placeholder="Full Name" required>
                                </div>
                                <label for="first_nameshortsub" generated="true" class="error mt-2"></label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-12 mb-3">
                                <div class="input-group input_grp">
                                    <div class="input-group-addon grp_addon"><i class="fa fa-envelope"
                                            aria-hidden="true"></i>
                                    </div>
                                    <input type="email" class="form-control" onkeyup="send_otp('unlockForm')"
                                        id="emailunlock" name="email" placeholder="Email" required>
                                </div>
                                <label for="emailshortsub" generated="true" class="error mt-2"></label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-12 mb-3">
                                <div class="input-group input_grp">
                                    <div class="input-group-addon grp_addon"
                                        style="padding-right: 15px; padding-left: 15px;">
                                        <i class="fa fa-mobile form-ico" aria-hidden="true"></i>
                                    </div>
                                    <input type="text" class="form-control" placeholder="Phone*"
                                        onkeyup="send_otp('unlockForm')" id="mobileunlock" name="mobile" required
                                        onkeypress="return isNumberKey(event)" autocomplete="off" readonly
                                        onfocus="this.removeAttribute('readonly');">
                                </div>
                                <label for="mobileshortsub" generated="true" class="error mt-2"></label>
                                <p id="unlockForm-mobdigits" style="color: #000"></p>
                            </div>
                            
                        </div>
                        <!--<div class="text-center">
                            <button type="submit" class="form_btn" id="btnButtonunlock">Submit
                            </button>
                            <button type="submit" id="btnButtonunlockfrm" class="btn btn-search"
                                style="color:#000; border:none; display:none;">Submit</button>
                        </div>-->
                    </form>
                </div>
            </div>
        </div>
    </div>


    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous">
        </script>

    <!-- < !--bootstrap js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
        </script>

    <script src="assets/js/jquery.validate.js"></script>
    <script src="assets/js/mobilevalidation.js"></script>
    <script src="assets/js/cookie.js"></script>
    <script src="assets/js/url-tracking.js"></script>
    <script src="assets/js/verification.js"></script>
    <script src="assets/js/script.js"></script>
    <!-- owl carousel js -->
    <script src="owlcarousel/owl.carousel.min.js"></script>
    <script src="https://owlcarousel2.github.io/OwlCarousel2/assets/owlcarousel/owl.carousel.js"></script>

    <!-- Fancybox Script -->
    <script src="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.js"></script>

    <script>
        function isNumberKey(evt) {
            var charCode = (evt.which) ? evt.which : event.keyCode;
            if ((charCode < 48 || charCode > 57))
                return false;

            return true;
        }
        $('[data-fancybox="gallery"]').fancybox({

            //slide effect- zoom-in-out
            transitionEffect: "slide",
            loop: false,

            buttons: [
                //'slideShow',
                //'share',
                'zoom',
                'fullScreen',
                'close'
                //'download'
            ],
            thumbs: {
                autoStart: false
            }
        });
    </script>

    <script type="text/javascript">
        jQuery(document).ready(function ($) {
            Delete_Cookie('formfilled');
        });
    </script>

    <script>
        $(document).ready(function () {
            jQuery(".pro_carousel").owlCarousel({
                items: 1,
                loop: true,
                margin: 10,
                autoplay: true,
                smartSpeed: 1000,
                autoplayTimeout: 2000,
                autoplayHoverPause: true,
                dots: false,
                nav: true,
                navText: [
                    "<i class='fa fa-chevron-circle-left high_left' aria-hidden='true'></i>",
                    "<i class='fa fa-chevron-circle-right high_right' aria-hidden='true'></i>",
                ],
                responsive: {
                    0: {
                        items: 1,
                    },
                    768: {
                        items: 1,
                    },
                },
            });
            jQuery(".gall_carousel").owlCarousel({
                items: 1,
                loop: true,
                margin: 15,
                autoplay: true,
                smartSpeed: 1000,
                autoplayTimeout: 2000,
                autoplayHoverPause: true,
                dots: false,
                nav: true,
                navText: [
                    "<i class='fa fa-chevron-circle-left gall_left' aria-hidden='true'></i>",
                    "<i class='fa fa-chevron-circle-right gall_right' aria-hidden='true'></i>",
                ],
                responsive: {
                    0: {
                        items: 1,
                    },
                    550: {
                        items: 2
                    },
                    768: {
                        items: 3,
                    },
                },
            });
            jQuery(".gall_carousel1").owlCarousel({
                items: 1,
                loop: true,
                margin: 15,
                autoplay: true,
                smartSpeed: 1000,
                autoplayTimeout: 2000,
                autoplayHoverPause: true,
                dots: false,
                nav: true,
                navText: [
                    "<i class='fa fa-chevron-circle-left gall_left' aria-hidden='true'></i>",
                    "<i class='fa fa-chevron-circle-right gall_right' aria-hidden='true'></i>",
                ],
                responsive: {
                    0: {
                        items: 1,
                    },
                    550: {
                        items: 1
                    },
                    768: {
                        items: 2,
                    },
                },
            });
            jQuery(".ame_carousel").owlCarousel({
                items: 1,
                loop: true,
                margin: 10,
                autoplay: false,
                smartSpeed: 1500,
                autoplayTimeout: 6000,
                autoplayHoverPause: true,
                dots: false,
                nav: true,
                navText: [
                    "<i class='fa fa-chevron-circle-left ame_left' aria-hidden='true'></i>",
                    "<i class='fa fa-chevron-circle-right ame_right' aria-hidden='true'></i>",
                ],
                responsive: {
                    0: {
                        items: 2,
                    },
                    550: {
                        items: 3
                    },
                    768: {
                        items: 4,
                    },
                },
            });
        });
    </script>

    <script type="text/javascript">
        function save_landing_pageinfo(elm) {
            jQuery('#' + elm + ' input[type=submit], #' + elm + ' button').prop('disabled', true);
            setTimeout(function () {
                jQuery('#' + elm + ' input[type=submit], #' + elm + ' button').prop('disabled',
                    false);
            }, 5000);
            var name = jQuery('#' + elm + ' input[name="fname"]').val();
            var mobileno = jQuery('#' + elm + ' input[name="mobile"]').val();
            var emailid = jQuery('#' + elm + ' input[name="email"]').val();
            var message = jQuery('#' + elm + ' textarea[name="message"]').val();
            var fsource = jQuery('#' + elm + ' input[name="source"]').val();
            var current_url = location.hostname;

            if (name == "") {
                //alert("Please Enter Your Name");
                return false;
            }

            mobileno = mobileno.replace(/[^0-9]/g, '');
            if (mobileno.length <= 7 && mobileno.length >= 14) {
                //alert("Please Enter 10 Digit Mobile Number");
                return false;
            }

            if (elm == 'price-popup') {
                emailid = "";
            } else if (elm == 'main-popup') {
                emailid = "";
            } else {
                var atpos = emailid.indexOf("@");
                var dotpos = emailid.lastIndexOf(".");
                if (atpos < 1 || dotpos < atpos + 2 || dotpos + 2 >= emailid.length) {
                    return false;
                }
            }


            if (name != "" && mobileno != "") {
                $("#pageloader").fadeIn();

                return true;

            }
            return false;
        }

        function submitForm(elm) {
            document.createElement('form').submit.call(document.getElementById(elm));
        }
    </script>

    <!-- aos js -->
    <!-- <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
    AOS.init();
    </script> -->
    <script>
        function send_otp(elm) {
            var input_name = '#' + elm + ' input[name="name"]';
            var input_emailid = '#' + elm + ' input[name="email"]';
            var input_mobileno = '#' + elm + ' input[name="mobile"]';

            var name = jQuery(input_name).val();
            var emailid = jQuery(input_emailid).val();
            var mobileno = jQuery(input_mobileno).val().replace(/[^0-9]/g, '');

            var errorBox = document.getElementById(elm + '-mobdigits');

            // ✅ Remove leading 0 ONLY if number is 11 digits and starts with 0
            if (mobileno.length === 11 && mobileno.startsWith('0')) {
                mobileno = mobileno.substring(1);
            }

            // ❌ Check for incorrect 10-digit numbers that start with 0
            if (mobileno.length === 10 && mobileno.startsWith('0')) {
                errorBox.innerHTML = "Mobile number should not start with 0.";
                return false;
            }

            // ✅ Mobile number must be exactly 10 digits
            if (mobileno.length < 10) {
                errorBox.innerHTML = (10 - mobileno.length) + " digit(s) remaining";
                return false;
            }
            if (mobileno.length > 10) {
                errorBox.innerHTML = "Mobile number must be exactly 10 digits.";
                return false;
            }

            errorBox.innerHTML = ''; // Clear previous error

            jQuery(input_mobileno).prop('readonly', true);
            setTimeout(function () {
                jQuery(input_mobileno).prop('readonly', false);
            }, 1500);

            if (name === "") {
                errorBox.innerHTML = "Please enter your name.";
                return false;
            }

            var atpos = emailid.indexOf("@");
            var dotpos = emailid.lastIndexOf(".");
            if (atpos < 1 || dotpos < atpos + 2 || dotpos + 2 >= emailid.length) {
                errorBox.innerHTML = "Please enter a valid email address.";
                return false;
            }

            if (name !== "" && mobileno !== "" && emailid !== "") {
                setTimeout(function () {
                    $("#pageloader").fadeIn();
                    $('#' + elm).submit();
                }, 1000);
                return true;
            }

            return false;
        }


    </script>
    <script>
        jQuery(document).ready(function () {
            jQuery('input[name="mobile"]').on('input', function () {
                this.value = this.value.replace(/[^0-9]/g, ''); // Remove non-digit

                // Allow max 11 digits only if starts with 0
                if (this.value.startsWith('0')) {
                    if (this.value.length > 11) {
                        this.value = this.value.slice(0, 11);
                    }
                } else {
                    if (this.value.length > 10) {
                        this.value = this.value.slice(0, 10);
                    }
                }
            });
        });

        document.addEventListener('DOMContentLoaded', function () {
            setTimeout(function () {
                const myModal = new bootstrap.Modal(document.getElementById('interested'), {
                    keyboard: false // Prevents closing the modal with the keyboard
                });
                myModal.show(); // Show the modal
            }, Math.floor(Math.random() * (10000 - 7000 + 1)) + 7000); // Random delay between 7-10 seconds
        });
    </script>
    <!-- js -->

</body>

</html>