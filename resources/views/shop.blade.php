<head>
  <title>Tony's Clothings - Bootstrap 5 Fashion Store HTML CSS Template</title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="format-detection" content="telephone=no">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="author" content="TemplatesJungle">
  <meta name="keywords" content="ecommerce,fashion,store">
  <meta name="description" content="Bootstrap 5 Fashion Store HTML CSS Template">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
  <link rel="stylesheet" type="text/css" href="css/vendor.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
  <link rel="stylesheet" type="text/css" href="style.css">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&family=Marcellus&display=swap"
    rel="stylesheet">
</head>

<nav class="navbar navbar-expand-lg bg-light text-uppercase fs-6 p-3 border-bottom align-items-center">
    <div class="container-fluid">
      <div class="row justify-content-between align-items-center w-100">

        <div class="col-auto">
          <a class="navbar-brand text-dark fs-4 fw-bold">
            TONY'S CLOTHING
           
          </a>
        </div>

        <div class="col-auto">
          <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar"
            aria-controls="offcanvasNavbar">
            <span class="navbar-toggler-icon"></span>
          </button>

          <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar"
            aria-labelledby="offcanvasNavbarLabel">
            <div class="offcanvas-header">
              <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Menu</h5>
              <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
            </div>

            <div class="offcanvas-body">
                <ul class="navbar-nav justify-content-end flex-grow-1 gap-1 gap-md-5 pe-3">
                <li class="nav-item">
                  <a class="nav-link" href="/" >Home</a>
                </li>
                </ul>
                
                  <ul class="navbar-nav justify-content-end flex-grow-1 gap-1 gap-md-5 pe-3">
                <li class="nav-item">
                  <a class="nav-link" href="#" id="dropdownShop" data-bs-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">Shop</a>
                  
                </li>
                  </ul>
                  <ul class="navbar-nav justify-content-end flex-grow-1 gap-1 gap-md-5 pe-3">
                <li class="nav-item">
                  <a class="nav-link" href="/about" >About</a>
                  
                </li>
                  </ul>
                
                 <ul class="navbar-nav justify-content-end flex-grow-1 gap-1 gap-md-5 pe-3">
                <li class="nav-item">
                  <a class="nav-link" href="/contact">Contact</a>
                </li>
              </ul>
            </div>
          </div>
        </div>

        <div class="col-3 col-lg-auto">
          <ul class="list-unstyled d-flex m-0 align-items-center">
            
            <li class="d-none d-lg-block">
              <a href="#" class="text-uppercase mx-3" data-bs-toggle="offcanvas" data-bs-target="#offcanvasCart"
                aria-controls="offcanvasCart">Cart <span class="cart-count">({{ session('cart') ? array_sum(array_column(session('cart'), 'quantity')) : 0 }})</span>
              </a>
            </li>
            <li class="d-lg-none">
              <a href="#" class="mx-2">
                <svg width="24" height="24" viewBox="0 0 24 24">
                  <use xlink:href="#heart"></use>
                </svg>
              </a>
            </li>
            <li class="d-lg-none position-relative">
              <a href="#" class="mx-2" data-bs-toggle="offcanvas" data-bs-target="#offcanvasCart"
                aria-controls="offcanvasCart">
                <svg width="24" height="24" viewBox="0 0 24 24">
                  <use xlink:href="#cart"></use>
                </svg>
                <span class="badge bg-dark rounded-pill position-absolute translate-middle-y border" style="font-size: 0.65rem; top: -5px; right: 2px;">{{ session('cart') ? array_sum(array_column(session('cart'), 'quantity')) : 0 }}</span>
              </a>
            </li>
            <li class="search-box" class="mx-2">
              <a href="#search" class="search-button">
                <svg width="24" height="24" viewBox="0 0 24 24">
                  <use xlink:href="#search"></use>
                </svg>
              </a>
            </li>
          </ul>
        </div>

      </div>

    </div>
  </nav>
  <section class="py-5"style="background-color:#F5EBE6">
    <div class="container">
        <div class="text-center mb-5">
            <h3 class="text-uppercase"style="letter-spacing:2px;font-weight:700;color:#222;">
                OUR COLLECTION</h3>
                <p class="text-muted">Explore our curated selection of premium streetwear and everyday 
                    wardrobe essentials.
                </p>
                <h4 style="font-size:2rem;font-weight:600;text-align:center;">
                    @if($category)
                    SHOP {{strtoupper($category)}}
                    @else 
                    OUR NEW ARRIVALS 
                    @endif 
                </h4>
            

        </div>
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="p-4 bg-white rounded shadow-sm">
                    <h5 class="text-uppercase mb-3 small fw-bold"style="letter-spacing:1px;color:#222;">
                        Shop Department
                    </h5>
                    <ul class="list-unstyled 1h-lg mb-4">
                        <li><a href="#" class="text-decoration-none text-dark fw-semibold"
                    style="color:#b13434;">All Collection</a></li>
                    <li><a href="{{route('shop',['category'=>'male'])}}"class="text-decoration-none text-muted">Shop Male</a></li>
                    <li><a href="{{route('shop',['category'=>'female'])}}"class="text-decoration-none text-muted">Shop Female</a></li>
                    <li><a href="{{route('shop',['category'=>'accessories'])}}"class="text-decoration-none text-muted">Shop Accessories</a></li>
                    </ul>
                    <hr class="my-3">
                    <h5 class="text-uppercase mb-3 small fw-bold"style="letter-spacing:1px;color:#222;">
                        Product Type
                    </h5>
                    <ul class="list-unstyled 1h-lg mb-4">
                        <li><a href="#"class="text-decoration-none text-muted">T-Shrits</a></li>
                        <li><a href="#"class="text-decoration-none text-muted">Sweatshirts & Hoodies</a></li>
                        <li><a href="#"class="text-decoration-none text-muted">Jackets</a></li>
                        <li><a href="#"class="text-decoration-none text-muted">Dresses And Blazers</a></li>

                    </ul>
                    <hr class="my-3">
                    <h5 class="text-uppercase mb-3 small fw-bold"style="letter-spacing:1px;color:#222;">
                        Filter By Price
                    </h5>
                    <ul class="list-unstyled 1h-lg">
                        <li><a href="#"class="text-decoration-none text-muted">Under $50</a></li>
                        <li><a href="#"class="text-decoration-none text-muted">$50-100</a></li>
                        <li><a href="#"class="text-decoration-none text-muted">Over $100</a></li>

                    </ul>

                </div>
            </div>
            
            <div class="col-md-9">
                <div class="row g-4">
                    @php 
                    $displayProducts = $category ? $products : $newArrivals;
                    @endphp 
                    @forelse($displayProducts as $product)

                    <div class="col-sm-6 col-md-4">
                        <div class="product-card text-center mb-4">
                            <div class="bg-light rounded mb-3 overflow-hidden"style="height:250px;">
                                <img src="{{$product->image_path ? asset('storage/'.$product->image_path) : asset('assets/images/placeholder.png')}}"alt="{{$product->name}}" class="w-100 h-100 obkect-fit-cover">
                            </div>
                            <h6 class="text-uppercase mb-1 small fw-bold" style="letter-spacing:1px;">
                                {{$product->name}}
                            </h6>
                            <p class="text-muted small mb-2">${{number_format($product->price, 2)}}</p>
                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-dark btn-sm w-100 rounded-pill text-uppercase py-2 fw-semibold" style="font-size:0.75rem; letter-spacing:1px;">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                    @empty 
                    <p class="text-center text-muted" style="font-weight: 600;font-size:2rem;">No Products Found.</p>
                    @endforelse 
                </div>
            </div>
        </div>

    </div>
  </section>

<footer id="footer" class="mt-5">
    <div class="container">
      <div class="row d-flex flex-wrap justify-content-between py-5">
        <div class="col-md-3 col-sm-6">
          <div class="footer-menu footer-menu-001">
            <div class="footer-intro mb-4">
             <div class="col-auto">
          <a class="navbar-brand text-dark fs-4 fw-bold">
            TONY'S CLOTHING
           
          </a>
        </div>
            </div>
            <p>Elevate your everyday style with premium,heavyweight staples engineered for maximun 
              comfort and a standout look. Your gp-to destination for modern street culture and effortless sophisticastion.
            </p>
            <div class="social-links">
              <ul class="list-unstyled d-flex flex-wrap gap-3">
                <li>
                  <a href="#" class="text-secondary">
                    <svg width="24" height="24" viewBox="0 0 24 24"style="color:blue">
                      <use xlink:href="#facebook"></use>
                    </svg>
                  </a>
                </li>
                <li>
                  <a href="#" class="text-secondary">
                    <svg width="24" height="24" viewBox="0 0 24 24"style="color:#1DA1F2;">
                      <use xlink:href="#twitter"></use>
                    </svg>
                  </a>
                </li>
                <li>
                  <a href="#" class="text-secondary">
                    <svg width="24" height="24" viewBox="0 0 24 24" style="color:#FF0000;">
                      <use xlink:href="#youtube"></use>
                    </svg>
                  </a>
                </li>
                <li>
                  <a href="#" class="text-secondary">
                    <svg width="24" height="24" viewBox="0 0 24 24"style="color:#E60023">
                      <use xlink:href="#pinterest"></use>
                    </svg>
                  </a>
                </li>
                <li>
                  <a href="#" class="text-secondary">
                    <svg width="24" height="24" viewBox="0 0 24 24"style="color:#E1306C;">
                      <use xlink:href="#instagram"></use>
                    </svg>
                  </a>
                </li>
              </ul>
            </div>
          </div>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="footer-menu footer-menu-002">
            <h5 class="widget-title text-uppercase mb-4">Quick Links</h5>
            <ul class="menu-list list-unstyled text-uppercase border-animation-left fs-6">
              <li class="menu-item">
                <a href="index.html" class="item-anchor">Home</a>
              </li>
              <li class="menu-item">
                <a href="index.html" class="item-anchor">About</a>
              </li>
              <li class="menu-item">
                <a href="blog.html" class="item-anchor">Services</a>
              </li>
              <li class="menu-item">
                <a href="styles.html" class="item-anchor">Single item</a>
              </li>
              <li class="menu-item">
                <a href="#" class="item-anchor">Contact</a>
              </li>
            </ul>
          </div>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="footer-menu footer-menu-003">
            <h5 class="widget-title text-uppercase mb-4">Help & Info</h5>
            <ul class="menu-list list-unstyled text-uppercase border-animation-left fs-6">
              <li class="menu-item">
                <a href="#" class="item-anchor">Track Your Order</a>
              </li>
              <li class="menu-item">
                <a href="#" class="item-anchor">Returns + Exchanges</a>
              </li>
              <li class="menu-item">
                <a href="#" class="item-anchor">Shipping + Delivery</a>
              </li>
              <li class="menu-item">
                <a href="#" class="item-anchor">Contact Us</a>
              </li>
              <li class="menu-item">
                <a href="#" class="item-anchor">Find us easy</a>
              </li>
              
            </ul>
          </div>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="footer-menu footer-menu-004 border-animation-left">
            <h5 class="widget-title text-uppercase mb-4">Contact Us</h5>
            <p>Do you have any questions or suggestions? <a href="mailto:contact@yourcompany.com"
                class="item-anchor">contact@yourcompany.com</a></p>
            <p>Do you need support? Give us a call. <a href="tel:+234 8127045155" class="item-anchor">+234 8127045155
                </a>
            </p>
          </div>
        </div>
      </div>
    </div>
    <div class="border-top py-4">
      <div class="container">
        <div class="row">
          <div class="col-md-6 d-flex flex-wrap">
            <div class="shipping">
              <span>We ship with:</span>
              <img src="images/arct-icon.png" alt="icon">
              <img src="images/dhl-logo.png" alt="icon">
            </div>
            <div class="payment-option">
              <span>Payment Option:</span>
              <img src="images/visa-card.png" alt="card">
              <img src="images/paypal-card.png" alt="card">
              <img src="images/master-card.png" alt="card">
            </div>
          </div>
         
        </div>
      </div>
    </div>
  </footer>
  <script src="js/jquery.min.js"></script>
  <script src="js/plugins.js"></script>
  <script src="js/SmoothScroll.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
  <script src="js/script.min.js"></script>
  @if(session('success'))
    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1055;">
      <div class="toast show align-items-center text-white bg-dark border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
          <div class="toast-body">
            {{ session('success') }}
          </div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
      </div>
    </div>
    <script>
      setTimeout(function() {
        var toastEl = document.querySelector('.toast');
        if (toastEl) {
          toastEl.classList.remove('show');
        }
      }, 3000);
    </script>
  @endif

  <!-- Offcanvas Cart Drawer -->
  <div class="offcanvas offcanvas-end" data-bs-scroll="true" tabindex="-1" id="offcanvasCart" aria-labelledby="offcanvasCartLabel">
    <div class="offcanvas-header border-bottom justify-content-between py-4 px-4">
      <h5 class="offcanvas-title text-uppercase fw-bold" id="offcanvasCartLabel" style="letter-spacing: 1px;">Your Cart</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-4">
      @if(session('cart') && count(session('cart')) > 0)
        <div class="d-flex flex-column h-100 justify-content-between">
          <div class="flex-grow-1 overflow-auto pe-2">
            <ul class="list-group list-group-flush mb-4">
              @php $total = 0; @endphp
              @foreach(session('cart') as $id => $details)
                @php $total += $details['price'] * $details['quantity']; @endphp
                <li class="list-group-item py-3 px-0 border-bottom">
                  <div class="row align-items-center g-2">
                    <div class="col-3">
                      <img src="{{$details['image_path'] ? asset('storage/'.$details['image_path']) : asset('assets/images/placeholder.png')}}" alt="{{$details['name']}}" class="img-fluid rounded border">
                    </div>
                    <div class="col-7">
                      <h6 class="mb-0 fw-semibold small text-uppercase" style="font-size:0.8rem; letter-spacing:0.5px;">{{ $details['name'] }}</h6>
                      <p class="text-muted small mb-1">${{ number_format($details['price'], 2) }}</p>
                      <div class="d-flex align-items-center gap-2">
                        <!-- Update Qty Form -->
                        <form action="{{ route('cart.update', $id) }}" method="POST" class="d-flex align-items-center">
                          @csrf
                          <label class="small text-muted me-1" style="font-size:0.7rem;">Qty:</label>
                          <input type="number" name="quantity" value="{{ $details['quantity'] }}" min="1" class="form-control form-control-sm text-center px-1" style="width: 50px; height: 26px; font-size:0.75rem;" onchange="this.form.submit()">
                        </form>
                      </div>
                    </div>
                    <div class="col-2 text-end">
                      <!-- Remove Form -->
                      <form action="{{ route('cart.remove', $id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-link text-danger p-0" title="Remove item">
                          <svg width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                            <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z"/>
                            <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z"/>
                          </svg>
                        </button>
                      </form>
                    </div>
                  </div>
                </li>
              @endforeach
            </ul>
          </div>
          
          <div class="border-top pt-3 bg-white">
            <div class="d-flex justify-content-between mb-3">
              <span class="text-uppercase fw-semibold" style="font-size:0.85rem; letter-spacing:0.5px;">Subtotal</span>
              <strong class="fs-5">${{ number_format($total, 2) }}</strong>
            </div>
            <div class="d-grid gap-2">
              <a href="{{ route('checkout.index') }}" class="btn btn-dark text-uppercase py-3 rounded-0" style="letter-spacing: 1px; font-size:0.85rem; font-weight:600;">Checkout</a>
              <form action="{{ route('cart.clear') }}" method="POST" class="d-grid">
                @csrf
                <button type="submit" class="btn btn-outline-secondary btn-sm text-uppercase py-2 rounded-0" style="font-size:0.75rem;">Clear Cart</button>
              </form>
            </div>
          </div>
        </div>
      @else
        <div class="text-center py-5">
          <svg width="48" height="48" fill="currentColor" class="bi bi-cart-x text-muted mb-3" viewBox="0 0 16 16">
            <path d="M7.354 5.646a.5.5 0 1 0-.708.708L7.793 7.5 6.646 8.646a.5.5 0 1 0 .708.708L8.5 8.207l1.146 1.147a.5.5 0 0 0 .708-.708L9.207 7.5l1.147-1.146a.5.5 0 0 0-.708-.708L8.5 6.793 7.354 5.646z"/>
            <path d="M.5 1a.5.5 0 0 0 0 1h1.11l.401 1.607 1.498 7.985A.5.5 0 0 0 4 12h1a2 2 0 1 0 0 4 2 2 0 0 0 0-4h7a2 2 0 1 0 0 4 2 2 0 0 0 0-4h1a.5.5 0 0 0 .491-.408l1.5-8A.5.5 0 0 0 14.5 3H2.89l-.405-1.621A.5.5 0 0 0 2 1H.5zm3.915 10L3.102 4h10.796l-1.313 7h-8.17zM6 14a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm7 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
          </svg>
          <p class="text-muted small">Your cart is currently empty.</p>
          <button type="button" class="btn btn-outline-dark btn-sm rounded-pill px-4 text-uppercase fw-semibold" style="font-size:0.75rem;" data-bs-dismiss="offcanvas">Continue Shopping</button>
        </div>
      @endif
    </div>
  </div>
</body>

</html>