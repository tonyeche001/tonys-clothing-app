<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="adminHMD professional admin dashboard template">
  <title>Tables | adminHMD</title>

  <link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
  <link rel="stylesheet" href="{{asset('assets/css/style.css') }}">
</head>

<body>
  <div class="admin-shell">
    <div class="sidebar-backdrop" data-sidebar-close></div>

    <aside class="admin-sidebar" id="adminSidebar" aria-label="Main navigation">
      <div class="sidebar-header">
        <a class="brand-mark" href="index.html" aria-label="adminHMD dashboard">
          <span class="brand-icon"><i class="bi bi-grid-1x2-fill" aria-hidden="true"></i></span>
          <span class="brand-copy">
            <span class="brand-title">adminHMD</span>
            <span class="brand-subtitle">Admin Template</span>
          </span>
        </a>
      </div>

      <nav class="sidebar-nav">
         <a class="nav-link" href="{{route('admin.dashboard')}}">
          <span class="nav-icon"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
          <span class="nav-text">Dashboard</span>
        </a>
         <a class="nav-link" href="{{route('products.index')}}">
          <span class="nav-icon"><i class="bi bi-box" aria-hidden="true"></i></span>
          <span class="nav-text">Products</span>
        </a>
        

        <a class="nav-link" href="users.html">
          <span class="nav-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
          <span class="nav-text">Users</span>
        </a>
        <a class="nav-link" href="add-user.html">
          <span class="nav-icon"><i class="bi bi-person-plus" aria-hidden="true"></i></span>
          <span class="nav-text">Add User</span>
        </a>
        <a class="nav-link" href="profile.html">
          <span class="nav-icon"><i class="bi bi-person-badge" aria-hidden="true"></i></span>
          <span class="nav-text">Profile</span>
        </a>
        <a class="nav-link" href="charts.html">
          <span class="nav-icon"><i class="bi bi-bar-chart-line" aria-hidden="true"></i></span>
          <span class="nav-text">Charts</span>
        </a>
        <a class="nav-link active" href="tables.html" aria-current="page">
          <span class="nav-icon"><i class="bi bi-table" aria-hidden="true"></i></span>
          <span class="nav-text">Tables</span>
        </a>
        <a class="nav-link" href="forms.html">
          <span class="nav-icon"><i class="bi bi-ui-checks-grid" aria-hidden="true"></i></span>
          <span class="nav-text">Forms</span>
        </a>
        <a class="nav-link" href="components.html">
          <span class="nav-icon"><i class="bi bi-grid-3x3-gap" aria-hidden="true"></i></span>
          <span class="nav-text">Components</span>
        </a>
        <a class="nav-link" href="alerts.html">
          <span class="nav-icon"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i></span>
          <span class="nav-text">Alerts</span>
        </a>
        <a class="nav-link" href="modals.html">
          <span class="nav-icon"><i class="bi bi-window-stack" aria-hidden="true"></i></span>
          <span class="nav-text">Modals</span>
        </a>
        <a class="nav-link" href="settings.html">
          <span class="nav-icon"><i class="bi bi-gear" aria-hidden="true"></i></span>
          <span class="nav-text">Settings</span>
        </a>
        <a class="nav-link" href="blank.html">
          <span class="nav-icon"><i class="bi bi-file-earmark" aria-hidden="true"></i></span>
          <span class="nav-text">Blank Page</span>
        </a>
      </nav>

      <div class="sidebar-user">
        <img class="avatar-img avatar-md sidebar-user-avatar" src="../assets/images/avatar/avatar.jpg" alt="Admin Hasan">
        <strong>Admin Hasan</strong>
        <small>Active Workspace</small>
      </div>

      <div class="sidebar-footer">
        <span class="status-dot"></span>
        <span class="sidebar-footer-text">System running smoothly</span>
      </div>
    </aside>

    <div class="admin-main">
      <nav class="navbar admin-navbar navbar-expand bg-white">
        <div class="container-fluid px-3 px-lg-4">
          <button class="sidebar-toggle" type="button" data-sidebar-toggle aria-controls="adminSidebar" aria-expanded="true" aria-label="Toggle sidebar">
            <span></span>
            <span></span>
            <span></span>
          </button>

          <form class="d-none d-md-flex ms-3 flex-grow-1" role="search">
            <input class="form-control search-input" type="search" placeholder="Search users, orders, reports" aria-label="Search">
          </form>

          <div class="navbar-actions ms-auto">
            <button class="icon-button theme-toggle" type="button" data-theme-toggle aria-label="Switch color theme" title="Switch color theme">
              <i class="bi bi-moon-stars" data-theme-icon aria-hidden="true"></i>
            </button>
            <div class="dropdown">
              <button class="icon-button" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
                <span class="notification-dot"></span>
                <i class="bi bi-bell" aria-hidden="true"></i>
              </button>
              <div class="dropdown-menu dropdown-menu-end notification-menu">
                <div class="dropdown-header fw-bold text-body">Notifications</div>
                <a class="dropdown-item" href="users.html">
                  <span class="notification-title">New user registered</span>
                  <span class="notification-time">4 minutes ago</span>
                </a>
                <a class="dropdown-item" href="charts.html">
                  <span class="notification-title">Revenue target reached</span>
                  <span class="notification-time">32 minutes ago</span>
                </a>
                <a class="dropdown-item" href="settings.html">
                  <span class="notification-title">Security review completed</span>
                  <span class="notification-time">1 hour ago</span>
                </a>
              </div>
            </div>

            <div class="dropdown">
              <button class="profile-button dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <img class="avatar-img avatar-sm" src="../assets/images/avatar/avatar.jpg" alt="Admin Hasan">
                <span class="profile-name d-none d-sm-inline">Admin Hasan</span>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="profile.html">Profile</a></li>
                <li><a class="dropdown-item" href="settings.html">Account settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="login.html">Sign out</a></li>
              </ul>
            </div>
          </div>
        </div>
      </nav>

      <main class="dashboard-content">
        <div class="container-fluid px-3 px-lg-4 py-4">
          <div class="page-heading">
            <div class="page-heading-copy">
              <span class="page-icon"><i class="bi bi-pencil-square" aria-hidden="true"></i></span>
              <div>
                <p class="eyebrow mb-1">Shop</p>
                <h1 class="h3 mb-1">Edit Product</h1>
                <p class="text-muted mb-0">Update details for {{$product->name}}.</p>
              </div>
            </div>
            
          </div>

          <section class="panel">
            <div class="panel-header">
              <h2 class="h5 mb-1 section-title">Product Details</h2>
            </div>
            <div class="p-4">
              <form action="{{route('products.update', $product)}}" method="POST" enctype="multipart/form-data">
                @csrf 
                @method('PUT')
                <div class="mb-3">
                  <label class="form-label fw-bold">Product Name</label> 
                  <input type="text" name="name" class="form-control"value="{{old('name',$product->name)}}" required> 
                  @error('name')  
                  <div class="text-danger small mt-1">{{$message}}</div>     
                  @enderror       
                </div>
                <div class="mb-3">
                  <label class="form-label fw-bold">Description</label> 
                  <textarea name="description" class="form-control"rows="4">{{old('description', $product->description)}}</textarea> 
                  @error('description')  
                  <div class="text-danger small mt-1">{{$message}}</div>     
                  @enderror       
                </div>
                <div class="row g-3 mb-3">
                  <div class="md-6">
                  <label class="form-label fw-bold">Price ($)</label> 
                  <input type="number" step="0.01" name="price" class="form-control"value="{{old('price',$product->price)}}" required> 
                  @error('price')  
                  <div class="text-danger small mt-1">{{$message}}</div>     
                  @enderror       
                </div>
                 <div class="md-6">
                  <label class="form-label fw-bold">Stock Quantity</label> 
                  <input type="number" name="stock" class="form-control"value="{{old('stock',$product->stock)}}"> 
                        
                </div>
                </div>
                <div class="row g-3 mb-3">
                  <div class="col-md-6">
                    <label class="form-label fw-semi-bold">Category</label>
                    <select name="category" class="form-control"required>
                      <option value="">Select Category</option>
                      <option value="male"{{old('category', $product->category)=='male' ? 'selected' : ''}}>Male</option>
                      <option value="female"{{old('category', $product->category)=='female' ? 'selected' : ''}}>Female</option>
                      <option value="accessories"{{old('category', $product->category)=='accessories' ? 'selected' : ''}}>Accessories</option>
                    </select>
                    @error('category')
                    <div class="text-danger small mt-1">{{$message}}

                    </div>
                    @enderror
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-semibold">Current Image</label>
                    <div class="mb-2">
                      @if($product->image_path)
                      <img src="{{ asset('storage/'.$product->image_path) }}" style="width:80px;height:80px;object-fit:cover;border-radius:4px;">
                      @else 
                      <span class="text-muted small">No image uploaded</span>
                      @endif 
                    </div>
                    <label class="form-label fw-semibold">Replace Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    @error('image')
                    <div class="text-danger small mt-1">{{$message}}

                    </div>
                    @enderror 
                  </div>
                  <div class="mb-4 form-check">
                    <input type="checkbox" name="is_new_arrival" value="1" class="form-check-input" id="isNewArrival"
                    {{old('is_new_arrival', $product->is_new_arrival) ? 'checked' : ''}}>
                    <label class="form-check-label fw-semibold" for="isNewArrival">Feature In New Arrival</label>
                  </div>
                  <button type="submit" class="btn btn-dark">Update Product</button>
                  <a href="{{route('products.index')}}" class="btn btn-outline-secondary">Cancel</a>
                
        
              </form>
            </div>
          </section>
        </div>
      </main>

      <footer class="admin-footer">
        <div class="container-fluid px-3 px-lg-4">
          
        </div>
      </footer>
    </div>
  </div>

  <script src="../assets/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/main.js"></script>
</body>
</html>
