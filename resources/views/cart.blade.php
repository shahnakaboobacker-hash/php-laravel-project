<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>I L A R I A - Registration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</head>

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


  <!-- IMAGE SECTION -->
  <div class="container-fluid mt-5">
    <div class="row">
      <img src="{{ asset('storage/images/pic.jpg') }}"  alt="cfgv" class="img-fluid">
    </div>
  </div>

  <!-- HOT DEALS -->
  <!-- <div class="container-fluid mt-5">
    <h3>HOT DEALS</h3>
    <div class="row">
      <div class="col-md-4 img-fluid">
        <img src="{{ asset('storage/images/pin4.jpg') }}"  alt="cfgv" height="350px" width="300px">
        <p>LINEN OFF-WHITE BLAZERS FULL SLEEVE<br> $-1234 <br> Review : good product...</p>
        <p style="color: rgb(44, 165, 123);">Rating : * * * * (1234).</p>
        <button type="button" class="btn btn-secondary">Remove</button>
        <button type="button" class="btn btn-secondary">Buy Now</button>
      </div>

      <div class="col-md-4 img-fluid">
        <img src="{{ asset('storage/images/kids5.jpg') }}"  alt="cfgv" height="350px" width="300px">
        <p>BABY GIRL FROCK<br> $-453 <br> Review : Nice Product...</p>
        <p style="color: rgb(44, 165, 123);">Rating : * * * (834).</p>
        <button type="button" class="btn btn-secondary">Remove</button>
        <button type="button" class="btn btn-secondary">Buy Now</button>
      </div>

      <div class="col-md-4 img-fluid">
        <img src="{{ asset('storage/images/pinman6.jpg') }}"  alt="cfgv" height="350px" width="300px">
        <p>MEN CASUAL SHIRT<br> $-4576<br> Review : Awesome product...</p>
        <p style="color: rgb(44, 165, 123);">Rating : * * * * (8765).</p>
        <button type="button" class="btn btn-secondary">Remove</button>
        <button type="button" class="btn btn-secondary">Buy Now</button>
      </div>
    </div>
  </div> -->

  <!-- REGISTRATION FORM -->
  <div class="container my-5 p-5 rounded-4 shadow" style="background-color: beige;">
    
    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    <h2 class="text-center mb-4" style="color: rgb(129, 90, 53); font-style: italic;">Create an Account</h2>

   <form action="{{ route('registercart') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Name</label>
                <input type="text" class="form-control" name="name" placeholder="Enter your full name" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Email</label>
                <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Phone Number</label>
                <input type="tel" class="form-control" name="phonenum" placeholder="Enter your phone number" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Gender</label>
                <select name="gender" class="form-select" required>
                    <option value="">Select Gender</option>
                    <option value="female">Female</option>
                    <option value="male">Male</option>
                    <option value="other">Other</option>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Password</label>
                <input type="password" class="form-control" name="password" placeholder="Enter password" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Confirm Password</label>
                <input type="password" class="form-control" name="confirmPassword" placeholder="Re-enter password" required>
            </div>
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-lg text-white" style="background-color: rgb(129, 90, 53); border: none;">
                Register
            </button>  
      
        </div>
    </form>
</div>

 <div class="container my-5 p-5 rounded-4 shadow" style="background-color: beige;">
    
    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    <h2 class="text-center mb-4" style="color: rgb(129, 90, 53); font-style: italic;">Already have an Account</h2>

    <form action="{{ route('loginregister') }}"  method="POST">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Email</label>
                <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Password</label>
                <input type="password" class="form-control" name="password" placeholder="Enter password" required>
            </div>
        </div>
        <div class="text-center mt-4">
            <button type="submit" class="btn btn-lg text-white" style="background-color: rgb(129, 90, 53); border: none;">
                Login
            </button>  
      
        </div>
    </form>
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




