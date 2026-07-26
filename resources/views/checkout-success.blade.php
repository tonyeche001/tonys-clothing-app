<!DOCTYPE html>
<html lang="en">
<head>
  <title>Order Success | Tony's Clothing</title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
  <link rel="stylesheet" type="text/css" href="{{ asset('css/vendor.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('style.css') }}">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Marcellus&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: #fcf9f6;
    }
    .success-icon {
      width: 72px;
      height: 72px;
      background-color: rgba(25, 135, 84, 0.1);
      color: #198754;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      font-size: 2.2rem;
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

  <!-- Success Section -->
  <section class="py-5">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="bg-white p-5 border rounded shadow-sm text-center">
            
            <div class="success-icon mb-4">
              <svg width="32" height="32" fill="currentColor" class="bi bi-check-lg" viewBox="0 0 16 16">
                <path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z"/>
              </svg>
            </div>

            <h2 class="text-uppercase fw-bold mb-2" style="letter-spacing: 0.5px;">Thank You for Your Purchase!</h2>
            <p class="text-muted mb-4">Your order has been placed successfully. Order Reference: <strong>#ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</strong></p>
            
            <div class="row text-start mt-5 g-4">
              <!-- Customer Info -->
              <div class="col-md-6 border-end pe-4">
                <h5 class="text-uppercase fw-semibold mb-3" style="font-size:0.95rem; letter-spacing:0.5px;">Shipping & Contact</h5>
                <p class="mb-1 text-uppercase fw-semibold small text-dark">{{ $order->customer_name }}</p>
                <p class="mb-1 text-muted small">{{ $order->customer_email }}</p>
                @if($order->customer_phone)
                  <p class="mb-3 text-muted small">{{ $order->customer_phone }}</p>
                @endif
                <h6 class="text-uppercase small fw-bold text-muted mb-1" style="font-size:0.7rem;">Delivery Address:</h6>
                <p class="text-muted small mb-0">{{ $order->shipping_address }}</p>
              </div>

              <!-- Order Details -->
              <div class="col-md-6 ps-4">
                <h5 class="text-uppercase fw-semibold mb-3" style="font-size:0.95rem; letter-spacing:0.5px;">Order Details</h5>
                
                <ul class="list-unstyled mb-4">
                  @foreach($order->items as $item)
                    <li class="d-flex justify-content-between mb-2 pb-2 border-bottom">
                      <span class="small text-uppercase text-muted" style="max-width: 70%;">{{ $item->product_name }} <strong class="text-dark">x{{ $item->quantity }}</strong></span>
                      <span class="small fw-semibold text-dark">${{ number_format($item->price * $item->quantity, 2) }}</span>
                    </li>
                  @endforeach
                </ul>

                <div class="d-flex justify-content-between">
                  <span class="text-uppercase fw-bold" style="font-size:0.85rem;">Grand Total</span>
                  <strong class="text-success fs-5">${{ number_format($order->total_amount, 2) }}</strong>
                </div>
              </div>
            </div>

            <div class="mt-5 pt-3 border-top d-flex justify-content-center gap-3">
              <a href="/shop" class="btn btn-dark text-uppercase py-3 px-5 rounded-0 fw-semibold" style="letter-spacing: 1px; font-size:0.85rem;">Continue Shopping</a>
            </div>

          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer id="footer" class="border-top py-5 bg-white mt-5">
    <div class="container text-center">
      <p class="mb-0">&copy; 2026 Tony's Clothing. All Rights Reserved.</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe"
    crossorigin="anonymous"></script>
</body>
</html>
