<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="adminHMD professional admin dashboard template">
  <title>Tables | adminHMD</title>

  <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="../assets/vendors/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
  <div class="admin-shell">
    <div class="sidebar-backdrop" data-sidebar-close></div>

    <aside class="admin-sidebar" id="adminSidebar" aria-label="Main navigation">
      <div class="sidebar-header">
        <a class="brand-mark" href="index.html" aria-label="adminHMD dashboard">
          <span class="brand-icon"><i class="bi bi-grid-1x2-fill" aria-hidden="true"></i></span>
          <span class="brand-copy">
            <span class="brand-title">Tony's Clothing</span>
            <span class="brand-subtitle">admin</span>
          </span>
        </a>
      </div>

      <nav class="sidebar-nav">
        <div class="sidebar-section-header">Core</div>
        <a class="nav-link" href="{{route('admin.dashboard')}}" aria-current="page">
          <span class="nav-icon"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
          <span class="nav-text">Dashboard</span>
        </a>
        <a class="nav-link"  href="{{route('products.index')}}">
          <span class="nav-icon"><i class="bi bi-box" aria-hidden="true"></i></span>
          <span class="nav-text">Products</span>
        </a>
        <a class="nav-link" href="{{route('orders.index')}}">
          <span class="nav-icon"><i class="bi bi-cart-check" aria-hidden="true"></i></span>
          <span class="nav-text">Orders</span>
        </a>
        <a class="nav-link" href="{{route('customer.index')}}">
          <span class="nav-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
          <span class="nav-text">Customers</span>
        </a>
        <a class="nav-link active" href="{{route('messages.index')}}">
          <span class="nav-icon"><i class="bi bi-envelope" aria-hidden="true"></i></span>
          <span class="nav-text">Messages</span>
        </a>
      </nav>



      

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
            <input class="form-control search-input" type="search" placeholder="Search messages" aria-label="Search">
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
              <span class="page-icon"><i class="bi bi-envelope" aria-hidden="true"></i></span>
              <div>
                <h1 class="h3 mb-1">Contact Messages</h1>
                <p class="text-muted mb-0">View and manage customers enquires sent from the contact page.</p>
              </div>
            </div>
            
          </div>
          @if(session('success'))
          <div class="alert alert-succcess alert-dismissible fade show mb-4" role="alert">
            {{session('success')}}
            <button type="button" class="btn close" data-bs-dismiss="alert" arial-label="close"></button>
          </div>
          @endif 

          <section class="panel">
            <div class="panel-header">
              <div>
                <h2 class="h5 mb-1 section-title">
                  <i class="bi bi-envelope me-1" arial-hidden="true"></i>
                  Message List 
                </h2>
              </div>
            </div>
            <div class="table table-respronsive">
              <table class="table align middle mb-0" id="ordersTable">
                <thead>
                  <tr>
                    <th>Status</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Messages</th>
                    <th>Date</th>
                    <th class="text-end">Action</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($messages as $message)
                  <tr class="{{!$message->is_read ? 'fw-bold' : ''}}">
                    <td>
                      @if($message->is_read)
                      <span class="badge bg-secondary">Read</span>
                      @else
                      <span class="badge bg-primary">New</span>
                      @endif 
                    </td>
                    <td class="fw-semi-bold">{{$message->name}}</td>
                    <td>
                      <a href="mailto{{$message->email}}"class="text-decoration-none">
                        {{$message->email}}
                      </a>
                    </td>
                    <td>
                      {{Str::limit($message->message,40)}}
                    </td>
                    <td class="text-small">
                      {{$message->created_at->format('M d,Y h:i A')}}
                    </td>
                    <td class="text-end">
                      <a href="{{route('messages.show',$message->id)}}"class="btn btn-sm btn-outline-primary me-1">
                        View
                      </a>
                      <form action="{{route('messages.destroy',$message)}}" method="POST" class="d-inline"
                      onsubmit="return confirm('Delete this message?');">
                      @csrf 
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger">
                        Delete 
                      </button>
                    </form>
                    </td>

                  </tr>
                  @empty 
                  <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                      No contact message found.
                    </td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
                
              </div>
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
