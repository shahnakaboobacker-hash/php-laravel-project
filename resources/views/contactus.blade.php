<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - ILARIA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<style>
    .centered {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  font-style: italic;
}
</style>
<body>

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-md fixed-top" style="background-color: beige;">
    <div class="container-fluid">
           <img src="{{ asset('storage/images/logoo22.jpg') }}"  class="rounded-circle me-3" width="60" height="60" alt="Logo">
        <a class="navbar-brand fw-bold" href="#" style="font-style: italic; color: rgb(129, 90, 53); font-size: 2rem;">I L A R I A</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active text-dark" href="index">HOME</a></li>
                <li class="nav-item"><a class="nav-link text-dark" href="shop">SHOP</a></li>
                <li class="nav-item"><a class="nav-link text-dark" href="cart">CART</a></li>
                <li class="nav-item"><a class="nav-link text-dark" href="review">REVIEW</a></li>
                <li class="nav-item"><a class="nav-link text-dark" href="contactus">CONTACT US</a></li>
            </ul>
        </div>
    </div>
</nav>


  <!-- HEADER IMAGE -->
  <div class="container-fluid px-0">
      <img src="{{ asset('storage/images/bg1.png') }}"  alt="chicago" class="d-block img-fluid " style="width:100%; height:700px;">
      <div class="centered"><h1 style="color: rgba(237, 235, 233, 1); font-size: 400%;">Elegance in every stitch</h1>
       <p style="color: rgba(237, 235, 233, 1); font-size: 150%;">Redefine your wardrobe with timeless trends and collections.</p>
       <center> <a href="#" class="btn btn-light btn-lg mt-3 rounded-pill shadow-sm px-4 py-2 " style="color: rgb(129, 90, 53); font-size: 30px;">Contact us</a></center>
            </div>  </div>

 <!-- ILARIA STORES SECTION -->
<div class="container mt-5 mb-5">
    <h1 class="text-center fw-bold mb-5"
        style="color: rgb(129, 90, 53); font-style: italic;">
        Our Stores
    </h1>

    <div class="row text-center">

        <!-- Store 1 -->
        <div class="col-md-4 mb-5">
            <img src="{{ asset('storage/images/shop1.jpg') }}" 
                 class="img-fluid rounded shadow"
                 style="height: 330px; width: 100%; object-fit: cover;">
            <h3 class="mt-3 fw-bold" style="color: rgb(129, 90, 53); font-style: italic;">
                Coimbatore 
            </h3>
            <p style="font-style: italic; color: #6b4c32; line-height: 1.6;">
                Near Gandhipuram Bus Stand, Coimbatore – 641012 <br>
                Bridal, casual and luxury collections available.
            </p>
        </div>

        <!-- Store 2 -->
        <div class="col-md-4 mb-5">
            <img src="{{ asset('storage/images/shop2.jpg') }}" 
                 class="img-fluid rounded shadow"
                 style="height: 330px; width: 100%; object-fit: cover;">
            <h3 class="mt-3 fw-bold" style="color: rgb(129, 90, 53); font-style: italic;">
                Chennai 
            </h3>
            <p style="font-style: italic; color: #6b4c32; line-height: 1.6;">
                T. Nagar, Chennai – 600017 <br>
                Spacious showroom with festive & designer outfits.
            </p>
        </div>

        <!-- Store 3 -->
        <div class="col-md-4 mb-5">
             <img src="{{ asset('storage/images/shop3.jpg') }}"                 
              class="img-fluid rounded shadow"
                 style="height: 330px; width: 100%; object-fit: cover;">
            <h3 class="mt-3 fw-bold" style="color: rgb(129, 90, 53); font-style: italic;">
                Bangalore 
            </h3>
            <p style="font-style: italic; color: #6b4c32; line-height: 1.6;">
                Indiranagar, Bangalore – 560038 <br>
                Trendy collections for modern everyday fashion.
            </p>
        </div>

    </div>
</div>


  <!-- CONTACT US FORM -->
 <div class="container my-5 p-5 rounded-4 shadow" style="background-color: beige;">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <h2 class="text-center mb-4" style="color: rgb(129, 90, 53); font-style: italic;">Contact Us</h2>

    <form action="{{ route('contactus') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold"> Name</label>
                <input type="text" class="form-control" name="name" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Email Address</label>
                <input type="email" class="form-control" name="email" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Subject</label>
            <input type="text" class="form-control" name="subject">
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Message</label>
            <textarea class="form-control" rows="5" name="message" required></textarea>
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-lg text-white" style="background-color: rgb(129, 90, 53);">
                Send Message
            </button>
        </div>

    </form>
</div>


  <!-- MAP SECTION (RESIZED SMALL) -->
  <div class="container my-5" style="max-width: 600px;">
    <h4 class="text-center mb-3" style="color: rgb(129, 90, 53); font-style: italic;">Our Location</h4>
    <div class="shadow rounded-4 overflow-hidden">
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3916.335924113399!2d76.95583237438206!3d11.004556754380987!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba859b2eba40d33%3A0xc2a8da04439970ba!2sCoimbatore%20Railway%20Station!5e0!3m2!1sen!2sin!4v1704300000000"
        width="100%" height="400" style="border:0;" loading="lazy" allowfullscreen=""></iframe>
    </div>
  </div>

 

  <!-- FOOTER -->
  <div class="container-fluid mt-5 ">
    <div class="row">
        <div class="col-lg-3" style="background-color: beige; padding: 60px;">
            <h1 class="fw-bold" style="color: rgb(129, 90, 53); text-align: center; font-style:italic">I L A R I A</h1>
            <p style="text-align:justify; font-style:italic; padding: 20px; font-size: 1.2rem; line-height: 1.5;">
                Ilaria embraces the art of timeless beauty with designs crafted to elevate every moment.
                Blending refined elegance with modern charm, each creation reflects comfort, grace,
                and effortless style.
            </p>
        </div>

        <div class="col-lg-3" style="background-color: beige; padding: 60px;">
            <h4 style="text-decoration: underline;">CUSTOMER SUPPORT</h4>
            <p style="font-style: italic; padding: 20px; line-height: 1cm; text-align: left;">
                Customer Services<br>
                Contact Us<br>
                Track order<br>
                Shipping Info<br>
                Return & Exchange<br>
                Affiliate Program<br>
                Sale Seasons<br>
                Review Section<br>
            </p>
        </div>

        <div class="col-lg-3" style="background-color: beige; padding: 60px;">
            <h4 style="text-decoration: underline;">QUICKLINKS</h4>
            <p style="font-style: italic; padding: 20px; line-height: 1cm; text-align: left;">
                FAQs<br>
                Size Chart<br>
                Find a Store<br>
                Site Map<br>
                Gift Card<br>
                Offer Prices<br>
                Trift Store<br>
            </p>
        </div>

        <div class="col-lg-3" style="background-color: beige; padding: 60px;">
            <h4 style="text-decoration: underline;">HELPS</h4>
            <p style="font-style: italic; padding: 20px; line-height: 1cm; text-align: left;">
                Terms & Conditions<br>
                Reporting<br>
                Documentation<br>
                Support Policy<br>
                Privacy<br>
                QR Code<br>
                Review Section<br>
            </p>
        </div>
    </div>

    <!-- ⭐ Final Minimal Footer Bar -->
    <div class="row" style="background-color: #f1dfc4; padding: 12px 0; border-top: 1px solid #d2bfa6;">
        <div class="col-12 text-center">
            <p style="margin: 0; color: #6b4c32; font-size: 0.9rem; font-style: italic;">
 Designed with love • Crafted with elegance • © 2025 ILARIA. All Rights Reserved.
                            </p>
        </div>
    </div>
</div>

</body>
</html>

 

