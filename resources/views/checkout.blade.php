<!DOCTYPE html>
<html lang="en">
<head>
  <title>Checkout | Tony's Clothing</title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
  <link rel="stylesheet" type="text/css" href="css/vendor.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
  <link rel="stylesheet" type="text/css" href="style.css">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Marcellus&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: #fcf9f6;
    }
  </style>
</head>

<body>
  <!-- Header -->
  <nav class="navbar navbar-expand-lg bg-light text-uppercase fs-6 p-3 border-bottom align-items-center">
    <div class="container-fluid">
      <div class="row justify-content-between align-items-center w-100">
        <div class="col-auto">
          <a href="/" class="navbar-brand text-dark fs-4 fw-bold">
            TONY'S CLOTHING
          </a>
        </div>
        <div class="col-auto">
          <ul class="navbar-nav gap-3">
            <li class="nav-item">
              <a class="nav-link" href="/">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="/shop">Shop</a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </nav>

  <!-- Checkout Section -->
  <section class="py-5">
    <div class="container">
      <div class="row mb-4">
        <div class="col-12">
          <h2 class="text-uppercase fw-bold text-center" style="letter-spacing: 1px;">Checkout</h2>
          <p class="text-muted text-center">Please provide your details below to complete the order.</p>
        </div>
      </div>

      @if(session('error'))
        <div class="row justify-content-center mb-4">
          <div class="col-md-10">
            <div class="alert alert-danger rounded-0 py-3" role="alert">
              {{ session('error') }}
            </div>
          </div>
        </div>
      @endif

      <div class="row justify-content-center g-5">
        <!-- Billing Details Form -->
        <div class="col-lg-7">
          <div class="bg-white p-5 border rounded shadow-sm">
            <h4 class="mb-4 text-uppercase fw-semibold" style="font-size:1.15rem; letter-spacing:0.5px;">Shipping Details</h4>
            
            <form action="{{ route('checkout.store') }}" method="POST" class="needs-validation" novalidate>
              @csrf
              
              <div class="mb-3">
                <label for="customer_name" class="form-label small fw-bold text-uppercase" style="font-size:0.75rem; letter-spacing:0.5px;">Full Name</label>
                <input type="text" class="form-control rounded-0 py-2 @error('customer_name') is-invalid @enderror" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required placeholder="e.g. John Doe">
                @error('customer_name')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-3">
                <label for="customer_email" class="form-label small fw-bold text-uppercase" style="font-size:0.75rem; letter-spacing:0.5px;">Email Address</label>
                <input type="email" class="form-control rounded-0 py-2 @error('customer_email') is-invalid @enderror" id="customer_email" name="customer_email" value="{{ old('customer_email') }}" required placeholder="e.g. john@example.com">
                @error('customer_email')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-3">
                <label for="customer_phone" class="form-label small fw-bold text-uppercase" style="font-size:0.75rem; letter-spacing:0.5px;">Phone Number (Optional)</label>
                <input type="text" class="form-control rounded-0 py-2 @error('customer_phone') is-invalid @enderror" id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" placeholder="e.g. +234 800 000 0000">
                @error('customer_phone')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-4">
                <label for="shipping_address" class="form-label small fw-bold text-uppercase" style="font-size:0.75rem; letter-spacing:0.5px;">Shipping Address</label>
                <textarea class="form-control rounded-0 py-2 @error('shipping_address') is-invalid @enderror" id="shipping_address" name="shipping_address" rows="4" required placeholder="Enter your complete delivery address here...">{{ old('shipping_address') }}</textarea>
                @error('shipping_address')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="d-grid pt-2">
                <button type="submit" class="btn btn-dark text-uppercase py-3 rounded-0 fw-semibold" style="letter-spacing: 1px;">Place Order</button>
              </div>
            </form>
          </div>
        </div>

        <!-- Order Summary Column -->
        <div class="col-lg-5">
          <div class="bg-white p-5 border rounded shadow-sm">
            <h4 class="mb-4 text-uppercase fw-semibold" style="font-size:1.15rem; letter-spacing:0.5px;">Order Summary</h4>
            
            <ul class="list-group list-group-flush mb-4">
              @php $total = 0; @endphp
              @foreach($cart as $id => $details)
                @php $total += $details['price'] * $details['quantity']; @endphp
                <li class="list-group-item py-3 px-0 border-bottom">
                  <div class="row align-items-center g-2">
                    <div class="col-3">
                      <img src="{{$details['image_path'] ? asset('storage/'.$details['image_path']) : asset('assets/images/placeholder.png')}}" alt="{{$details['name']}}" class="img-fluid rounded border">
                    </div>
                    <div class="col-7">
                      <h6 class="mb-0 fw-semibold small text-uppercase" style="font-size:0.8rem; letter-spacing:0.5px;">{{ $details['name'] }}</h6>
                      <small class="text-muted">Qty: {{ $details['quantity'] }} • ${{ number_format($details['price'], 2) }}</small>
                    </div>
                    <div class="col-2 text-end">
                      <span class="fw-semibold small">${{ number_format($details['price'] * $details['quantity'], 2) }}</span>
                    </div>
                  </div>
                </li>
              @endforeach
            </ul>

            <div class="border-top pt-3">
              <div class="d-flex justify-content-between mb-2">
                <span class="text-uppercase fw-semibold" style="font-size:0.8rem;">Subtotal</span>
                <span class="fw-semibold">${{ number_format($total, 2) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <span class="text-uppercase fw-semibold" style="font-size:0.8rem;">Shipping</span>
                <span class="text-success fw-semibold small text-uppercase">Free</span>
              </div>
              <hr class="my-3">
              <div class="d-flex justify-content-between mb-2">
                <span class="text-uppercase fw-bold" style="font-size:0.9rem; letter-spacing:0.5px;">Total</span>
                <strong class="fs-5">${{ number_format($total, 2) }}</strong>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer id="footer" class="border-top py-5 bg-white">
    <div class="container text-center">
      <p class="mb-0">&copy; 2026 Tony's Clothing. All Rights Reserved.</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe"
    crossorigin="anonymous"></script>
</body>
</html>
