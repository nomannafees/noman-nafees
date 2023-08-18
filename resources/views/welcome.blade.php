<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="{{asset('frontend/assets/css/style.css')}}">
    <title>Portfolio</title>
</head>

<body>
    <!--------------------------- navbar --------------------------------->

    <nav class="navbar navbar-expand-lg bg-light fixed-top shadow">
        <div class="container">
            <a class="navbar-brand" href="index.htm">Portfolio</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#portfolio">Portfolio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#skill">skills</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!--------------------------- navbar End ------------------------------>


    <!--------------------------- home section ------------------------------>

    <section class="home" id="home">
        <div class="container">
            <div class="row mt-5 ">
                <div class="col-md-6">
                    <div class="home_content">
                        <h3>Hello, It's Me</h3>
                        <h1>Noman Nafees</h1>
                        <h3>And I'm a <span>FullStack Developer</span></h3>
                        <p>
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Ex modi suscipit dignissimos
                            ducimus
                            omnis qui, nisi, aperiam ratione illo veritatis dolorem fugit vitae quasi voluptatem,
                            nesciunt in harum saepe consequuntur!
                        </p>
                        <div class="social_media">
                            <a href="#"><i class="fa fa-facebook"></i></a>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                            <a href="#"><i class="fa fa-instagram"></i></a>
                            <a href="#"><i class="fa fa-linkedin"></i></a>
                        </div>
                        <a href="#" class="btn1 ">Download CV</a>
                    </div>
                </div>
                <div class="col-md-6 mt-5">
                    <img src="assets/img/noman.jpg" alt="">
                </div>
            </div>
        </div>
    </section>

    <!--------------------------- home section End------------------------------>


    <!--------------------------- about section ------------------------------>

    <section class="about" id="about">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mt-3 mb-5 justify-content-center align-item-center">
                    <img src="assets/img/noman.jpg" alt="">
                </div>
                <div class="col-md-6">
                    <div class="about_content">
                        <h2 class="heading">About <span>Me</span></h2>
                        <h3>FullStack Developer</h3>
                        <p>
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Laboriosam sit voluptates illo
                            dolores provident tenetur ullam quaerat placeat quidem soluta, dolor voluptatibus debitis
                            quam ex minima ipsum a expedita. Natus.
                        </p>
                        <a href="#" class="btn1">Read More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--------------------------- about section End------------------------------>

    <!---------------------------------- services section --------------------------------->

    <div class="services pb-5" id="services">
        <div class="container pb-5">
            <h2 class="heading" style="padding-top: 70px;padding-bottom: 70px;">Our <span>Services</span></h2>
            <div class="services_container">
                <div class="row">
                    <div class="col-md-4 mt-4">
                        <div class="services_box">
                            <i class="fa fa-code"></i>
                            <h3>Web Designing</h3>
                            <p>
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Ad illum sapiente in ratione!
                                Animi vero
                                delectus sunt earum eveniet ipsam dolores laborum minus quo, fuga eaque perspiciatis
                                quaerat, quod nam!
                            </p>
                            <a href="#" class="btn1">Read More</a>
                        </div>
                    </div>

                    <div class="col-md-4 mt-4">

                        <div class="services_box">
                            <i class="fa fa-code"></i>
                            <h3>Web Developer</h3>
                            <p>
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Ad illum sapiente in
                                ratione! Animi
                                vero
                                delectus sunt earum eveniet ipsam dolores laborum minus quo, fuga eaque perspiciatis
                                quaerat,
                                quod
                                nam!
                            </p>
                            <a href="#" class="btn1">Read More</a>
                        </div>
                    </div>
                    <div class="col-md-4 mt-4">
                        <div class="services_box">
                            <i class="fa fa-cloud"></i>
                            <h3>Devops</h3>
                            <p>
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Ad illum sapiente in
                                ratione! Animi
                                vero
                                delectus sunt earum eveniet ipsam dolores laborum minus quo, fuga eaque perspiciatis
                                quaerat,
                                quod
                                nam!
                            </p>
                            <a href="#" class="btn1">Read More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!---------------------------------- services section End ------------------------------->

    <!---------------------------------- portfolio section --------------------------------->

    <section class="portfolio pb-5" id="portfolio">
        <div class="container pt-5 pb-5">
            <h2 class="heading pt-5">Latest <span>Project</span></h2>
            <div class="portfolio_container">
                <div class="portfolio_box">
                    <div class="row mt-5">
                        <div class="col-md-4">
                            <div class="card mt-4">
                                <img src="assets/img/project1.jpg" alt="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card mt-4">
                                <img src="assets/img/project2.jpg" alt="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card mt-4">
                                <img src="assets/img/project3.jpeg" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="row mt-5">
                        <div class="col-md-4">
                            <div class="card mt-4">
                                <img src="assets/img/project4.webp" alt="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card mt-4">
                                <img src="assets/img/project5.png" alt="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card mt-4">
                                <img src="assets/img/project6.jpg" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!---------------------------------- portfolio section End --------------------------------->


    <!---------------------------------- sklill section  --------------------------------->

    <section class="skill pt-5 pb-5" id="skill">
        <div class="container pb-5">
            <div class="skill_content pt-5 ">
                <h2 class="heading">My <span>Skills</span></h2>
                <div class="row mt-5">
                    <div class="col-md-6">
                        <h3 class="technical text-center">Technical Skills</h3>
                        <div class="technical_bar pt-5">
                            <div class="bar"><i class="bx bxl-html5"></i>
                                <div class="info">
                                    <span>HTML</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger"
                                        role="progressbar" aria-label="Animated striped example" aria-valuenow="75"
                                        aria-valuemin="0" aria-valuemax="100" style="width: 85%;"></div>
                                </div>
                            </div>
                            <div class="bar pt-5"><i class="bx bxl-css3"></i>
                                <div class="info">
                                    <span>CSS</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
                                        role="progressbar" aria-label="Animated striped example" aria-valuenow="75"
                                        aria-valuemin="0" aria-valuemax="100" style="width: 95%;"></div>
                                </div>
                            </div>
                            <div class="bar pt-5"><i class="bx bxl-javascript"></i>
                                <div class="info">
                                    <span>Javascript</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-success"
                                        role="progressbar" aria-label="Animated striped example" aria-valuenow="75"
                                        aria-valuemin="0" aria-valuemax="100" style="width: 65%;"></div>
                                </div>
                            </div>
                            <div class="bar pt-5"><i class="bx bxl-react"></i>
                                <div class="info">
                                    <span>React Js</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-info"
                                        role="progressbar" aria-label="Animated striped example" aria-valuenow="75"
                                        aria-valuemin="0" aria-valuemax="100" style="width: 50%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h3 class="technical text-center">Professional Skills</h3>
                        <div class="professional_bar">
                            <div class="bar pt-5"><i class="bx bxl-php"></i>
                                <div class="info">
                                    <span>PHP</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar php progress-bar-striped progress-bar-animated bg-info"
                                        role="progressbar" aria-label="Animated striped example" aria-valuenow="75"
                                        aria-valuemin="0" aria-valuemax="100" style="width: 50%;"></div>
                                </div>
                            </div>
                            <div class="bar pt-5"><i class="Laravel_icon" style="font-size: 19px;">Laravel</i>
                                <div class="info pt-2">
                                    <span>Laravel</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar Laravel progress-bar-striped progress-bar-animated bg-info"
                                        role="progressbar" aria-label="Animated striped example" aria-valuenow="75"
                                        aria-valuemin="0" aria-valuemax="100" style="width: 50%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!---------------------------------- sklill section End --------------------------------->


    <!---------------------------------- contact section --------------------------------->

    <section class="contact mt-5 pb-5 pt-5" id="contact">
        <div class="container">
            <h2 class="heading pt-5">Contact <span>Me!</span></h2>
            <form action="#" class="mt-5">
                <div class="row">
                    <div class="col-md-6">
                        <input type="text" placeholder="First name" class="form-control mt-3">
                    </div>
                    <div class="col-md-6">
                        <input type="email" placeholder="Email" class="form-control mt-3">
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <input type="number" placeholder="Mobile Number" class="form-control mt-3">
                    </div>
                    <div class="col-md-6">
                        <input type="text" placeholder="Email Subject" class="form-control mt-3">
                    </div>
                </div>
                <textarea name="" id="" cols="30" rows="10" class="form-control mt-3"
                    placeholder="Your Message"></textarea>
                <a href="#" class="btn1 mt-5" type="submit">Send</a>
            </form>
        </div>
    </section>

    <!---------------------------------- contact section End --------------------------------->


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4"
        crossorigin="anonymous"></script>

</body>

</html>