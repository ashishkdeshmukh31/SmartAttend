<!DOCTYPE html>
<html lang="en">

<head>
  <title>Our Team</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.3/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js" integrity="sha512-Eak/29OTpb36LLo2r47IpVzPBLXnAMPAVypbSZiZ4Qkf8p/7S/XRG5xp7OKWPPYfJT6metI+IORkR5G8F900+g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.js" integrity="sha512-Rd5Gf5A6chsunOJte+gKWyECMqkG8MgBYD1u80LOOJBfl6ka9CtatRrD4P0P5Q5V/z/ecvOCSYC8tLoWNrCpPg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script>
    new WOW().init();
  </script>

  <style>
    .title {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      font-size: 3rem;
      font-weight: bold;
      text-align: center;
      margin-top: 50px;
      margin-bottom: 50px;
      color: white;
      text-shadow: 2px 2px 40px black;
      text-transform: uppercase;
      animation: titleAnimation 1s ease-in-out forwards;
    }

    @keyframes titleAnimation {
      0% {
        transform: scale(0);
        opacity: 0;
      }

      100% {
        transform: scale(1);
        opacity: 1;
      }
    }

    .image-container {
      position: relative;
      overflow: hidden;
      margin-bottom: 30px;
    }

    .image-container img {
      width: 100%;
      height: 300px;
      /* set a fixed height */
      object-fit: cover;
      /* ensure the image fills the container and maintains its aspect ratio */
      transition: transform 0.5s;
    }


    .image-container h3 {
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      padding: 10px;
      margin: 0;
      background-color: rgba(255, 255, 255, 0.5);
      color: #333;
      transition: background-color 0.5s;
    }

    .image-container:hover img {
      transform: scale(1.2);
    }

    .image-container:hover h3 {
      background-color: rgba(0, 0, 0, 0.5);
      color: #fff;
    }

    .image-container:hover {
      box-shadow: 0px 0px 20px 0px rgba(0, 0, 0, 0.75);
      transform: translateY(-5px);
    }

    h3 {
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      padding: 10px;
      margin: 0;
      background-color: rgba(255, 255, 255, 0.5);
      color: #333;
      transition: background-color 0.5s;
      text-align: center;
    }

    .visit {
      display: flex;
      justify-content: center;
      align-items: center;
      background-color: #0a181c;
      width: 200px;
      height: 50px;
      margin: 0 auto;
      border-radius: 20px;
      transition: all 0.3s ease;
      margin-bottom: 20px;
    }

    .visit:hover {
      background-color: #6a4abc;
      transform: scale(1.1);
      box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.5);
      cursor: pointer;
    }

    body {
      background-image: url("images/bg.jpg");
      background-repeat: no-repeat;
      background-size: cover;
      background-position: center center;
      padding-bottom: 10%;
    }

    @media screen and (max-width: 600px) {}



    @media only screen and (max-width: 600px) {
      .image-container img {
        height: 400px;
      }

      body {
        padding-bottom: 50%;
      }
    }
  </style>
</head>

<body>
  <div class="container">
  <h1 class="title">Our Team</h1>
    <div class="row wow animate__animated animate__fadeInUp">
      <div class="col-sm-3">
        <div class="image-container">
          <img src="images/aditya.jpeg" alt="Image 1"></a>
          <h3>Aditya Sadavare</h3>
        </div>
        <a href="https://adityasdavare.netlify.app/" target="_blank" class="btn btn-primary btn-sm visit">Visit Website</a>
      </div>
      <div class="col-sm-3">
        <div class="image-container">
          <img src="images/ashish.jpg" alt="Image 1">
          <h3>Ashish Deshmukh</h3>
        </div>
        <a href="https://ashishpersonalweb.netlify.app/" target="_blank" class="btn btn-primary btn-sm visit">Visit Website</a>
      </div>
      <div class="col-sm-3">
        <div class="image-container">
          <img src="https://picsum.photos/400/400?random=4" alt="Image 4">
          <h3>Image 4</h3>
        </div>
        <a href="https://ashishpersonalweb.netlify.app/" target="_blank" class="btn btn-primary btn-sm visit">Visit Website</a>
      </div>
      <div class="col-sm-3">
        <div class="image-container">
          <img src="https://picsum.photos/400/400?random=4" alt="Image 4">
          <h3>Image 4</h3>
        </div>
        <a href="https://ashishpersonalweb.netlify.app/" target="_blank" class="btn btn-primary btn-sm visit">Visit Website</a>
      </div>
    </div>
  </div>

</body>

</html>