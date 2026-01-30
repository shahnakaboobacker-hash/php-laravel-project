<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
.price {
    color: rgb(129, 90, 53);
    font-weight: bold;
}
    .zoom:hover { transform: scale(1.05); transition: transform 0.3s; }

  
    .centered {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  font-style: italic;
}
</style>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
<body>
    
     <nav class="navbar navbar-expand-md fixed-top" style="background-color: beige;">
    <div class="container-fluid">
           <img src="{{ asset('storage/images/logoo22.jpg') }}" class="rounded-circle me-3" width="60" height="60" alt="Logo">        <a class="navbar-brand fw-bold" href="#" style="font-style: italic; color: rgb(129, 90, 53); font-size: 2rem;">I L A R I A</a>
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
     <div class="container-fluid px-0">
          <img src="{{ asset('storage/images/bg1.png') }}" alt="chicago" class="d-block img-fluid " style="width:100%; height:700px;">
           <div class="centered"><h1 style="color: rgba(237, 235, 233, 1); font-size: 400%;">Elegance in every stitch</h1>
            <p style="color: rgba(237, 235, 233, 1); font-size: 150%;">Redefine your wardrobe with timeless trends and collections.</p>
             <center> <a href="#" class="btn btn-light btn-lg mt-3 rounded-pill shadow-sm px-4 py-2 " style="color: rgb(129, 90, 53); font-size: 25px;">Shop Now</a></center>
           </div>  
     </div>


<div class="container-fluid mt-5">
    <h2 class="mb-4  text-center">LADIES WEAR</h1>
    <h3 class="mb-4">Ethnic wear</h3>
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card text-center">
                <img src="{{ asset('storage/images/download (8) - Copy.jpg') }}"  class="card-img-top img-fluid zoom" alt="Ethnic Dress 1" style="height: 300px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">Floral Beige kurti</h5>
                    <p class="price">$120</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <img src="{{ asset('storage/images/download (10) - Copy.jpg') }}"class="card-img-top img-fluid zoom" alt="Ethnic Dress 2" style="height: 300px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">Yellow kurta </h5>
                    <p class="price">$90</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <img src="{{ asset('storage/images/download (12) - Copy.jpg') }}" class="card-img-top img-fluid zoom" alt="Ethnic Dress 3" style="height: 300px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">Red Kurti</h5>
                    <p class="price">$150</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <img src="{{ asset('storage/images/ethnic.jpg') }}"class="card-img-top img-fluid zoom" alt="Ethnic Dress 4" style="height: 300px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">Yellow Anarkali</h5>
                    <p class="price">$130</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid mt-5">
    <h3 class="mb-4">Co-ord Sets</h3>
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card text-center">
                <img src="{{ asset('storage/images/crdst1.jpg') }}" class="card-img-top img-fluid zoom" alt="Formal Shirt" style="height: 300px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">Blue lined<br>Co-ord set </h5>
                    <p class="price">$50</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <img src="{{ asset('storage/images/crdst5.jpg') }}"class="card-img-top img-fluid zoom" alt="Casual T-Shirt" style="height: 300px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">Multi Colored <br>Co-ord Set</h5>
                    <p class="price">$35</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <img src="{{ asset('storage/images/crdst2.jpg') }}" class="card-img-top img-fluid zoom" alt="Jeans" style="height: 300px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">Denim Flayered<br>Co-ord Set</h5>
                    <p class="price">$60</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <img src="{{ asset('storage/images/crdst4.jpg') }}" class="card-img-top img-fluid zoom" alt="Blazer" style="height: 300px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">Off-White <br>Co-ord Set </h5>
                    <p class="price">$120</p>
                </div>
            </div>
        </div>
    </div>

<div class="text-center mt-4">
     <center>  <button class="btn btn-lg text-white" style="background-color: rgb(129, 90, 53); padding:10;">Check More</button></center>
    </div>
 </div>

 <div class="container-fluid mt-5">
    <h2 class="mb-4 text-center ">MENS WEAR</h2>
    <h3 class="mb-4">Shirts</h3>
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card text-center">
                <img src="{{ asset('storage/images/manshirt1.jpg') }}"  class="card-img-top img-fluid zoom" alt="Formal Shirt" style="height: 300px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">Formal Cotton<br>Soft Shirt</h5>
                    <p class="price">$50</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <img src="{{ asset('storage/images/shirt2.jpg') }}" class="card-img-top img-fluid zoom" alt="Casual T-Shirt" style="height: 300px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">Yellow & White<br>cheque shirt</h5>
                    <p class="price">$35</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <img src="{{ asset('storage/images/manshrt2.jpg') }}"  class="card-img-top img-fluid zoom" alt="Jeans" style="height: 300px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">Pink A-line <br>Linen Shirt</h5>
                    <p class="price">$60</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <img src="{{ asset('storage/images/shirt3.jpg') }}"  class="card-img-top img-fluid zoom" alt="Blazer" style="height: 300px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">Green Shaded<br>Cotton Shirt</h5>
                    <p class="price">$120</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mt-5">
    <h3 class="mb-4">Tousers</h3>
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card text-center">
                <img src="{{ asset('storage/images/pant1.jpg') }}" class="card-img-top img-fluid zoom" alt="Formal Shirt" style="height: 300px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">Cargo khaki Pant</h5>
                    <p class="price">$50</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <img src="{{ asset('storage/images/pant2.jpg') }}" class="card-img-top img-fluid zoom" alt="Casual T-Shirt" style="height: 300px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">Brown korean Trouser</h5>
                    <p class="price">$35</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <img src="{{ asset('storage/images/pant3.jpg') }}"class="card-img-top img-fluid zoom" alt="Jeans" style="height: 300px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">Olive Green Pant</h5>
                    <p class="price">$60</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <img src="{{ asset('storage/images/pant4.jpg') }}"class="card-img-top img-fluid zoom" alt="Blazer" style="height: 300px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">Faded Cotton pant</h5>
                    <p class="price">$120</p>
                </div>
            </div>
        </div>
    </div>
    <div class="text-center mt-4">
     <center>  <button class="btn btn-lg text-white" style="background-color: rgb(129, 90, 53); padding:10;">Check More</button></center>
    </div>
</div>

<!-- KIDS WEAR -->
<div class="container-fluid mt-5">
    <h2 class="mb-4 text-center">KIDS WEAR</h2>
    <h3 class="mb-4">Frocks</h3>
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card text-center">
                <img src="{{ asset('storage/images/kids1.jpg') }}" class="card-img-top img-fluid zoom" alt="Kids Dress 1" style="height: 300px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">Pink Frock</h5>
                    <p class="price">$25</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <img src="{{ asset('storage/images/kids2.jpg') }}"class="card-img-top img-fluid zoom" alt="Kids Dress 2" style="height: 300px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">Green Frock</h5>
                    <p class="price">$20</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <img src="{{ asset('storage/images/kids3.jpg') }}" class="card-img-top img-fluid zoom" alt="Kids Dress 3" style="height: 300px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">Brown Frock</h5>
                    <p class="price">$30</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <img src="{{ asset('storage/images/kids4.jpg') }}" class="card-img-top img-fluid zoom" alt="Kids Dress 4" style="height: 300px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">Royal Frock</h5>
                    <p class="price">$22</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid mt-5">
    <h3 class="mb-4">Party wear</h3>
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card text-center">
                <img src="{{ asset('storage/images/party1.jpg') }}" class="card-img-top img-fluid zoom" alt="Formal Shirt" style="height: 300px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">Denim Set</h5>
                    <p class="price">$50</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <img src="{{ asset('storage/images/party2.jpg') }}"class="card-img-top img-fluid zoom" alt="Casual T-Shirt" style="height: 300px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">Black Set</h5>
                    <p class="price">$35</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <img src="{{ asset('storage/images/party3.jpg') }}"class="card-img-top img-fluid zoom" alt="Jeans" style="height: 300px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">Peach Set</h5>
                    <p class="price">$60</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <img src="{{ asset('storage/images/party4.jpg') }}" class="card-img-top img-fluid zoom" alt="Blazer" style="height: 300px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">Rose Set</h5>
                    <p class="price">$120</p>
                </div>
            </div>
        </div>
    </div>

<div class="text-center mt-4">
     <center>  <button class="btn btn-lg text-white" style="background-color: rgb(129, 90, 53); padding:10;">Check More</button></center>
    </div>
 </div>
 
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