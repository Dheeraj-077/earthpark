<?php

$firstname = trim($_POST['name']);
$email = trim($_POST['email']);
$phonef = '+91'.$_REQUEST['mobile'];

?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-gb" lang="en-gb" dir="ltr">


<meta http-equiv="content-type" content="text/html;charset=utf-8" />


<head>

    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link rel="shortcut icon" href="assets/images/favicon.png" type="image/x-icon">

    <!-- bootstrap css-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous" />

    <!-- font awesome link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <!-- owl carousel css -->
    <link href="https://owlcarousel2.github.io/OwlCarousel2/assets/owlcarousel/assets/owl.carousel.min.css"
        rel="stylesheet" />
    <link href="https://owlcarousel2.github.io/OwlCarousel2/assets/owlcarousel/assets/owl.theme.default.min.css"
        rel="stylesheet" />

    <!-- aos -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- css link -->
    <link rel="stylesheet" href="assets/css/style.css" />


    <title>Earth Park | Thank You</title>
</head>

<body class="site com-sppagebuilder view-page no-layout no-task itemid-550 en-gb ltr  sticky-header layout-fluid">

    <div class="body-innerwrapper">
        <!-- header section -->
        <?php include './includes/header.php' ?>

        <section>
            <div class="text-center">
                <div class="wrap" style="">
                    <div class="text-center mb-4">

                        <div class="msgicon" aria-hidden="true"><i class="fa fa-check" aria-hidden="true"></i></div>
                    </div>

                    <h2 class="oops">You're all set!</h2>
                    <h3 class="oops-greet" style="text-align:center;">Greetings From Earth Park
                    </h3>
                    <h3 class="oops-subtitle" style="text-align:center;">
                        Thank you for expressing interest on our website.<br />
                        Our expert will get in touch with you shortly.
                    </h3>

                    <a href="index.php" style="text-decoration: none;display: inline-block">
                        <div>

                            <div class="go-home"><span class="" aria-hidden="true"><i class="fa fa-arrow-left"
                                        aria-hidden="true"></i></span> Go Back Home
                            </div>
                        </div>
                    </a>

                </div>

            </div>
        </section>



        <!-- footer section -->
        <?php include './includes/footer.php' ?>


    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <!-- bootstrap js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
        </script>
    <script src="assets/js/script.js"></script>
    <script src="assets/js/jquery.validate.js"></script>
    <script src="assets/js/mobilevalidation.js"></script>
    <script src="assets/js/cookie.js"></script>
    <script src="assets/js/url-tracking.js"></script>

</body>


</html>