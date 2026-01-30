<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ILARIA</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">
<style>
    body { font-family: 'Lato', sans-serif; }
    .abcd { position: relative; text-align: center; color: white; }
    .bottom-right { position: absolute; bottom: 20px; right: 30px; font-size: 4rem; color: rgb(129, 90, 53); }
    /* .carousel-inner img { height: 500px; object-fit: cover; width: 100%; } */
    .card h1 { margin: 0; padding: 20px; }
   
    .zoom:hover { transform: scale(1.05); transition: transform 0.3s; }
    .sale-card h1 { text-align:center; font-size:70px; font-style: italic; color: wheat; padding:30px 0; }
    .product-card img { height: 250px; object-fit: cover; width: 100%; }
    .card-body h5, .card-body p { margin: 0; padding: 0; }
    .price { color: rgb(129, 90, 53); font-weight: bold; }
    .offer-price { text-decoration: line-through; color: grey; margin-left: 10px; }

    /* .carousel-img {
    height: 700px;           
    object-fit: cover;       
    width: 100%;             
} */
 .centered {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  font-style: italic;
}

/* testimonial*/
.testimonial {
  position: relative;
  background: url('{{ asset('storage/images/testimonial.jpg') }}') center center/cover no-repeat; /* Replace with your image */
  padding: 80px 0;
  color: #fff;
  overflow: hidden;
}

 /*.testimonial .overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.6);  60% black overlay 
  z-index: 1;
} */

.testimonial .container {
  position: relative;
  z-index: 2; /* keeps text above the overlay */
}

.testimonial4_slide p {
  font-size: 1.1rem;
  line-height: 1.7;
}

.carousel-control-prev-icon,
.carousel-control-next-icon {
  filter: invert(100%);
}


.hijab-section-bg {
    /* background:url('{{ asset('storage/images/bridal.jpg') }}') no-repeat center center/cover; */
    padding: 60px 0;
}


.category-box {
    height: 130px;
    border-radius: 15px;
    background-size: cover;
    background-position: center;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    font-size: 20px;
    cursor: pointer;
    transition: 0.3s;
}

.category-box:hover {
    transform: scale(1.05);
}

.category-overlay {
    position: absolute;
    width: 100%;
    height: 100%;
    border-radius: 15px;
    background: rgba(0, 0, 0, 0.30);
}

.category-text {
    z-index: 2;
    text-shadow: 0px 2px 5px rgba(0,0,0,0.5);
}


</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-md fixed-top" style="background-color: beige;">
    <div class="container-fluid">
        <img src="{{ asset('storage/images/logoo22.jpg') }}" 
             class="rounded-circle me-3" width="60" height="60" alt="Logo">

        <a class="navbar-brand fw-bold" href="#" 
           style="font-style: italic; color: rgb(129, 90, 53); font-size: 2rem;">
           I L A R I A
        </a>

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


<!-- Carousel -->
<!-- <div class="container-fluid mt-5 pt-4">
    <div id="demo" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active abcd">
                <img src="images/coro.png" class="d-block w-100 carousel-img" alt="Slide 1">
                <div class="bottom-right">I L A R I A</div>
            </div>
            <div class="carousel-item">
                <img src="images/grphjb.jpg" class="d-block w-100 carousel-img" alt="Slide 2">
            </div>
            <div class="carousel-item">
                <img src="images/hijb.jpg" class="d-block w-100 carousel-img" alt="Slide 3">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</div> -->

    <div class="container-fluid mt-5">
   
      <div id="demo" class="carousel slide" data-bs-ride="carousel">
    
   

             <div class="carousel-indicators">
                <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#demo" data-bs-slide-to="1" ></button>
                <button type="button" data-bs-target="#demo" data-bs-slide-to="2" ></button>

            </div>
               <div class="carousel-inner">
                <div class="carousel-item active ">
                    <div class="abcd">
               <img src="{{ asset('storage/images/coro.png') }}" alt="london"  class=" d-block img-fluid " style="width:100%; height:700px;">
               <div class="bottom-right" style="color:  rgb(129, 90, 53); font-size: 400%;">I L A R I A</div>
                    </div>
           </div>

                <div class="carousel-item">
               <div class="abcd">

                   <img src="{{ asset('storage/images/aa.jpg') }}" alt="chicago" class="d-block img-fluid " style="width:100%; height:700px;">
               <div class="centered"><h1 style="color: beige; font-size: 400%;">Elegance in every stitch</h1>
                                     <p style="color: beige; font-size: 150%;">Redefine your wardrobe with timeless trends and collections.</p>
                                     <a href="#" class="btn btn-light btn-lg mt-3 rounded-pill shadow-sm px-4 py-2" style="color: rgb(129, 90, 53); font-size: 100%;">Shop Now</a>
            </div>
             

                </div>
                </div>
                 <div class="carousel-item">
                    <div class="abcd">

                   <img src="{{ asset('storage/images/whitegrl1.png') }}"alt="chicago" class="d-block img-fluid " style="width:100%; height:700px;">
               <div class="centered"><h1 style="color: beige; font-size: 400%;"> Where Fashion Meets Passion</h1>
                                     <p style="color: beige; font-size: 150%;">Explore luxurious styles crafted for your confidence and comfort.</p>
                                     <a href="#" class="btn btn-light btn-lg mt-3 rounded-pill shadow-sm px-4 py-2" style="color: rgb(129, 90, 53); font-size: 100%;">Shop Now</a>
            </div>
             

            </div>
             </div>


            <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
                </button>
            <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
          
               </div>
     </div> 
      </div>

      <div class="container my-5">
    <h3 class="fw-bold mb-4">Browse by category</h3>

    <div class="row g-3">

        <!-- Category 1 -->
        <div class="col-md-3 col-6">
            <div class="category-box" style=" background-image: url('{{ asset('storage/images/bridal.jpg') }}');">
                <div class="category-overlay"></div>
                <div class="category-text">Bridal Gowns</div>
            </div>
        </div>

        <!-- Category 2 -->
        <div class="col-md-3 col-6">
         <div class="category-box" style=" background-image: url('{{ asset('storage/images/crdst1.jpg') }}');">


                <div class="category-overlay"></div>
                <div class="category-text">Co-ord sets</div>
            </div>
        </div>

        <!-- Category 3 -->
        <div class="col-md-3 col-6">
         <div class="category-box" style=" background-image: url('{{ asset('storage/images/ethnic.jpg') }}');">
                <div class="category-overlay"></div>
                <div class="category-text">Ethnics</div>
            </div>
        </div>

        <!-- Category 4 -->
        <div class="col-md-3 col-6">
                     <div class="category-box" style=" background-image: url('{{ asset('storage/images/pants.jpg') }}');">

                <div class="category-overlay"></div>
                <div class="category-text">Pants</div>
            </div>
        </div>

        <!-- Category 5 -->
        <div class="col-md-3 col-6">
                     <div class="category-box" style=" background-image: url('{{ asset('storage/images/kids1.jpg') }}');">

                <div class="category-overlay"></div>
                <div class="category-text">kids Wear</div>
            </div>
        </div>

        <!-- Category 6 -->
        <div class="col-md-3 col-6">
                     <div class="category-box" style=" background-image: url('{{ asset('storage/images/manshirt1.jpg') }}');">

                <div class="category-overlay"></div>
                <div class="category-text">Men's Wear</div>
            </div>
        </div>

        <!-- Category 7 -->
        <div class="col-md-3 col-6">
                     <div class="category-box" style=" background-image: url('{{ asset('storage/images/tunics.jpg') }}');">

                <div class="category-overlay"></div>
                <div class="category-text">Tunics</div>
            </div>
        </div>

        <!-- Category 8 -->
        <div class="col-md-3 col-6">
                     <div class="category-box" style=" background-image: url('{{ asset('storage/images/scarf.jpg') }}');">

                <div class="category-overlay"></div>
                <div class="category-text">Scarfs</div>
            </div>
        </div>

        

    </div>
</div>

<div class="container-fluid mt-5" style="background-color: bisque;">
    <div class="row align-items-center">
        <div class="col-lg-6 text-center">
            <h1 style="color: rgb(129, 90, 53); font-size: 4rem; font-family: 'Playfair Display', serif;">
                We Are Proudly <br>Launching Our <br>Newly Designs...
            </h1>

            <p style="
                font-family: 'Playfair Display', serif; 
                font-size: 1.3rem; 
                line-height: 1.9; 
                letter-spacing: 0.5px; 
                padding: 25px 40px; 
                text-indent: 60px;
                text-align: justify;
                color: #5a3e26;
                font-style: italic;
            ">
                Discover a collection where luxury meets effortless elegance. Each design is crafted with refined 
                details, gentle tones, and modern silhouettes that celebrate your natural style. 
                Our newest launch brings together timeless sophistication and contemporary charm—created to elevate 
                your presence with a look that feels as beautiful as it appears.
            </p>
        </div>

        <div class="col-lg-6">
            <img src="{{ asset('storage/images/pinhang.jpg') }}" class="img-fluid" alt="Launch">
        </div>
    </div>
</div>


<br><br>
<div class="hijab-section-bg">
    <div class="container my-5">
    <!-- Model 1 -->
    <div class="row align-items-center mb-5">
        <div class="col-md-6">
            <img src="{{ asset('storage/images/bridal1.jpg') }}"  class="img-fluid rounded" style="max-height:350px; object-fit:cover;" alt="">
          <img src="{{ asset('storage/images/bridal2.jpg') }}"  class="img-fluid rounded" style="max-height:350px; object-fit:cover;" alt="">

        </div>
        <div class="col-md-6">
            <h2>Bridals </h2>
            <p style="font-style: italic; font-size: 1.2rem ; line-height: 1.5; ">
                Where elegance meets timeless beauty, our bridal designs are crafted to make every moment unforgettable.
                  Delicate detailing and luxurious fabrics bring your dream look to life.
                   Step into your special day with grace, confidence, and unmatched radiance.
            </p>
        </div>
    </div>

    <!-- Model 2 -->
    <div class="row align-items-center mb-5">
        <div class="col-md-6 order-md-2">

            <img src="{{ asset('storage/images/crdst6.jpg') }}" class="img-fluid rounded" style="max-height:350px; object-fit:cover;" alt="">
        <img src="{{ asset('storage/images/crdst4.jpg') }}"  class="img-fluid rounded" style="max-height:350px; object-fit:cover;" alt="">

        </div>
        <div class="col-md-6 order-md-1">
            <h2>Co-ord Sets</h2>
            <p style="font-style: italic; font-size: 1.2rem ; line-height: 1.5; ">
                Effortless style begins with our perfectly paired co-ord sets, designed for modern trend lovers.
              Chic silhouettes and vibrant tones create a look that is bold yet beautifully balanced.
                Dress smart, feel confident, and stand out with coordinated perfection.
            </p>
        </div>
    </div>

    <!-- Model 3 -->
    <div class="row align-items-center mb-5">
        <div class="col-md-6">
            <img src="{{ asset('storage/images/winter1.jpg') }}"  class="img-fluid rounded" style="max-height:350px; object-fit:cover;" alt="">
                        <img src="{{ asset('storage/images/winter2.jpg') }}"  class="img-fluid rounded" style="max-height:350px; object-fit:cover;" alt="">

        </div>
        <div class="col-md-6">
            <h2>Winter Wears</h2>
            <p style="font-style: italic; font-size: 1.2rem ; line-height: 1.5; ">
                Embrace the season with warm, stylish layers crafted to keep you cozy and fashionable.
              Soft textures, rich colors, and premium comfort define our winter essentials.
               Stay snug, stay stylish, and step into winter with elegance
            </p>
        </div>
    </div>
    </div>
</div>


<!-- Sale Section -->
<div class="container mt-5">
    <div class="row text-center">
        <div class="col-lg-4">
            <div class="card bg-dark text-white">
                    <h1 style="background-color:rgb(129, 90, 53); font-style: italic; color: wheat; text-align: center;font-size: 70px;"> sale <br>is<br> live!!</h1>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card bg-light text-dark">
                    <h1 style="background-color:  wheat; font-style: italic; color: rgb(129, 90, 53); text-align:center;font-size: 70px;"> UpTo<br> 50% <br>Off**</h1>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card bg-dark text-white">
                    <h1 style="background-color:  rgb(129, 90, 53); font-style: italic; color: wheat;text-align: center;font-size: 70px;"> Grab <br>Your <br>Favourite</h1>
            </div>
        </div>
    </div>
</div>

<!-- Best Sellers -->
<div class="container mt-5">
    <h4 class="mb-5 text-center fw-bold">Best Sellers</h4>
    <div class="row g-4">
        <div class="col-lg-3 col-md-6">
            <div class="card product-card">
                <img src="{{ asset('storage/images/pin3.jpg') }}"  class="card-img-top img-fluid zoom" alt="Jacket">
                <div class="card-body text-center">
                    <h5>Leather Jacket</h5>
                    <p class="price">$120 <span class="offer-price">$180</span></p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card product-card">
                <img src="{{ asset('storage/images/ChatGPT Image Aug 17, 2025, 04_00_50 PM.png') }}" class="card-img-top img-fluid zoom" alt="Jacket">
                <div class="card-body text-center">
                    <h5>Denim Jacket</h5>
                    <p class="price">$90 <span class="offer-price">$150</span></p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card product-card">
                <img src="{{ asset('storage/images/girl orng - Copy.jpg') }}"  class="card-img-top img-fluid zoom" alt="Jacket">
                <div class="card-body text-center">
                    <h5>Long Gown</h5>
                    <p class="price">$75 <span class="offer-price">$120</span></p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card product-card">
                <img src="{{ asset('storage/images/top.jpg') }}"  class="card-img-top img-fluid zoom" alt="Jacket">
                <div class="card-body text-center">
                    <h5>Black Jacket</h5>
                    <p class="price">$100 <span class="offer-price">$160</span></p>
                </div>
            </div>
        </div>
    </div>
    <div class="mt-5 text-center">
        <button class="btn btn-lg text-white" style="background-color: rgb(129, 90, 53);">Check More</button>
    </div>
</div>

<!-- Best Offers -->
<div class="container mt-5 text-center">
    <h4 class="mb-5 text-center fw-bold">Best Offers </h4>
    <div class="row g-4">
        <div class="col-lg-3 col-md-6">
            <div class="card product-card">
                <img src="{{ asset('storage/images/maxi1.jpg') }}" class="card-img-top img-fluid zoom" alt="Offer">
                <div class="card-body text-center">
                    <h5>Red Dress</h5>
                    <p class="price">$85 <span class="offer-price">$130</span></p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card product-card">
                <img src="{{ asset('storage/images/skirt2.jpg') }}" class="card-img-top img-fluid zoom" alt="Offer">
                <div class="card-body text-center">
                    <h5>Blue Dress</h5>
                    <p class="price">$95 <span class="offer-price">$140</span></p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card product-card">
                <img src="{{ asset('storage/images/maxi3.jpg') }}" class="card-img-top img-fluid zoom" alt="Offer">
                <div class="card-body text-center">
                    <h5>Green Dress</h5>
                    <p class="price">$80 <span class="offer-price">$125</span></p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card product-card">
                <img src="{{ asset('storage/images/winter3.jpg') }}"class="card-img-top img-fluid zoom" alt="Offer">
                <div class="card-body text-center">
                    <h5>Yellow Dress</h5>
                    <p class="price">$90 <span class="offer-price">$140</span></p>
                </div>
            </div>
        </div>
    </div>
    <div class="mt-5">
        <button class="btn btn-lg text-white" style="background-color: rgb(129, 90, 53);">Check More</button>
    </div>
</div>


 <!--php section for product display-->
<div class="container mt-5 mb-5">


    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    <div class="row g-4">
                   <h3 class="text-center">PRODUCTS</h2>

        @foreach ($products as $product)
            <div class="col-lg-3 col-md-4">
                <div class="card h-100 shadow-sm text-center">
                    <!-- Product Image -->
                    <img src="{{ asset('storage/' . $product->photo) }}"
                         class="card-img-top"
                         style="height:250px; object-fit:cover;"
                         alt="{{ $product->name }}">

                    <div class="card-body">
                        <h5>{{ $product->name }}</h5>
                        <p>{{ $product->description }}</p>
                        <p><strong>Price:</strong> ₹{{ $product->price }}</p>

                         <form action="{{ route('add.to.cart') }}" method="POST">
                        @csrf
                        <input type="hidden" name="id" value="{{ $product['id'] }}">
                        <input type="hidden" name="name" value="{{ $product['name'] }}">
                        <input type="hidden" name="price" value="{{ $product['price'] }}">
                        <input type="hidden" name="image" value="{{ $product['image'] }}">

                        <button class="btn btn-primary">Add to Cart</button>
                    </form>

                        <!-- Update Button -->
                        <!-- <a href="{{ route('updateproduct', $product->id) }}" 
                        class="btn btn-md text-white" style="background-color: rgb(129, 90, 53);"> Add To Cart </a>
 -->

                        
                    </div>

                </div>
            </div>
        @endforeach

    </div>

</div>

<!--  Ending php code -->


<div class="container-fluid  mt-5">
        <div class="row">
            <div class="col-md-3 text-center">
                 <img src="{{ asset('storage/images/deli.jpg') }}" class="rounded-circle me-3 mb-3 " width="70" height="70" alt="Logo">
                <h3 style="font-style: italic;text-align: center">Free Delivery</h3>
                <p   style="text-align: center;padding: 10px;">Fast ,easy and  reliable <br>delivery at no extra cost.<br></p>

                </div>
                <div class="col-md-3 text-center">
                                     <img src="{{ asset('storage/images/tick.jpg') }}" class="rounded-circle me-3 mb-3 " width="70" height="70" alt="Logo">

                    <h3 style="font-style: italic;text-align: center">Quality Guarantee</h3>
                      <p   style="text-align: center; padding: 10px;">Premium quality products <br>crafted to last</p>

                </div>
                <div class="col-md-3 text-center">
                                     <img src="{{ asset('storage/images/box.jpg') }}"class="rounded-circle me-3 mb-3 " width="70" height="70" alt="Logo">

                    <h3 style="font-style: italic;text-align: center">Special Packaging</h3>
                    <p  style="text-align: center;padding: 10px;">Beautifully packed with care<br> for a perfect unboxing.</p>

                </div>
                <div class="col-md-3 text-center">
                                     <img src="{{ asset('storage/images/glbl.jpg') }}" class="rounded-circle me-3 mb-3 " width="70" height="70" alt="Logo">

                <h3 style="font-style: italic;text-align: center">Free Global Returns</h3>
                <p  class="abc" style="text-align: center;padding: 10px;">Easy and free worldwide <br>returns for every order</p>

            </div>
        </div>
       </div>  

       
    <section class="testimonial text-center mt-3">
  <div class="container position-relative">

    <div class="heading mb-5">
      <h2 style="font-weight: 700; letter-spacing: 1px; color:rgb(129, 90, 53); font-style: italic;">
        Testimonials
      </h2>
    </div>

    <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
      <div class="carousel-inner">

        <!-- Slide 1 -->
        <div class="carousel-item active">
          <div class="testimonial4_slide">
            <img src="{{ asset('storage/images/testilogo3.jpg') }}" class="rounded-circle img-fluid mb-3" style="width:120px; height:120px; object-fit:cover;">
            <p class="mx-auto" style="max-width:700px; font-style: italic; color: #3c3b3a;">
            “The collection exceeded every expectation. The detailing, the fit, and the feel are simply stunning. I’ve never felt more confident and elegant in any outfit.”            <h4 class="fw-bold mt-3" style="color: #323131;">Client 1</h4>
          </div>
        </div>

        <!-- Slide 2 -->
        <div class="carousel-item">
          <div class="testimonial4_slide">
            <img src="{{ asset('storage/images/testlogo2.jpg') }}" class="rounded-circle img-fluid mb-3" style="width:120px; height:120px; object-fit:cover;">
            <p class="mx-auto" style="max-width:700px; font-style: italic; color: #3c3b3a;">
             “Beautiful designs with a perfect blend of comfort and style. Every piece feels thoughtfully crafted and truly special to wear.”            </p>
            <h4 class="fw-bold mt-3" style="color: #0d0d0d;">Client 2</h4>
          </div>
        </div>

        <!-- Slide 3 -->
        <div class="carousel-item">
          <div class="testimonial4_slide">
            <img src="{{ asset('storage/images/testlogo1.jpg') }}" class="rounded-circle img-fluid mb-3" style="width:120px; height:120px; object-fit:cover;">
            <p class="mx-auto" style="max-width:700px; font-style: italic; color: #3c3b3a;">
            “Absolutely obsessed with their latest collection! Stylish, fresh, and so comfortable—these outfits instantly elevate my look.”            </p>
            <h4 class="fw-bold mt-3" style="color: #0d0d0d;">Client 3</h4>
          </div>
        </div>

      </div>

      <!-- Controls -->
      <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
      </button>
    </div>
  </div>
</section>


<!-- Footer (unchanged) -->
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


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
