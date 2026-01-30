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
                <li class="nav-item"><a class="nav-link text-dark" href="cart">🛒</a></li>
                <li class="nav-item"><a class="nav-link text-dark" href="review">REVIEW</a></li>
                <li class="nav-item"><a class="nav-link text-dark" href="contactus">CONTACT US</a></li>
            </ul>
        </div>
    </div>
</nav>

<br><br>

<div class="container-fluid mt-5 mt-3">

<h3 class="mb-5">🛒 Your Cart</h3>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Image</th>
            <th>Name</th>
            <th>Price</th>
            <th width="150">Quantity</th>
            <th>Total</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
    @php $grandTotal = 0; @endphp

    @foreach($cart as $key => $item)
        @php 
            $total = $item['price'] * $item['quantity'];
            $grandTotal += $total;
        @endphp

        <tr>
            <td><img src="{{ asset('storage/' . $item['image']) }}" width="70"></td>
            <td>{{ $item['name'] }}</td>
            <td>₹{{ $item['price'] }}</td>

            <!-- Quantity Update Form -->
            <td>
                <form action="{{ route('cart.update') }}" method="POST" class="d-flex">
                    @csrf
                    <input type="hidden" name="id" value="{{ $key }}">
                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" class="form-control" style="width:80px" min="1">
                    <button class="btn btn-primary btn-sm ms-2">Update</button>
                </form>
            </td>

            <td>₹{{ $total }}</td>

            <td>
                <form action="{{ route('cart.remove') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="{{ $key }}">
                    <button class="btn btn-danger btn-sm">Remove</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

<h3 class="text-end mt-4">Grand Total: <strong>₹{{ $grandTotal }}</strong></h3>

</div>
</body>
</html>
