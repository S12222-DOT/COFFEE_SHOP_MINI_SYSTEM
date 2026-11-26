<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'BrewHub Coffee Shop')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    body {
      background: linear-gradient(to bottom right, #fff8f0, #f0ebe1);
      font-family: 'Poppins', sans-serif;
      overflow-x: hidden;
    }

    /* Navbar */
    .navbar {
      background-color: #fdfaf6;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      padding: 10px 20px;
      z-index: 1050;
    }
    .navbar-brand img {
      height: 45px;
      width: 45px;
      object-fit: cover;
      border-radius: 50%;
    }
    .nav-link {
      color: #5a3825 !important;
      font-weight: 500;
      cursor: pointer;
    }
    .nav-link:hover {
      color: #c49b66 !important;
      text-decoration: none;
    }

    .cart-badge {
      position: absolute;
      top: -8px;
      right: -8px;
      background-color: #dc3545;
      color: white;
      border-radius: 50%;
      padding: 2px 6px;
      font-size: 0.75rem;
      font-weight: bold;
    }

    /* Sidebar */
    aside {
      background: linear-gradient(180deg, #4e342e, #3b2416);
      color: #fff;
      min-height: 100vh;
      padding: 2rem 1rem;
    }

    aside h2 {
      color: #f8e4c8;
      letter-spacing: 1px;
    }

    aside p {
      color: #e0c9a6;
      font-size: 0.9rem;
    }

    aside a.btn {
      border: 1px solid #d2b48c;
      color: #fff;
      background-color: transparent;
      transition: 0.3s ease-in-out;
    }

    aside a.btn:hover {
      background-color: #d2b48c;
      color: #3b2416 !important;
    }

    /* Menu Section */
    .menu-section {
      background-color: #ffffff;
      border-radius: 12px;
      padding: 30px;
      margin: 30px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .menu-card {
      background-color: #fff;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.08);
      padding: 15px;
      text-align: center;
      transition: transform 0.2s ease-in-out;
    }

    .menu-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    }

    .menu-card img {
      height: 130px;
      width: 100%;
      object-fit: cover;
      border-radius: 10px;
    }

    .menu-card.hidden {
      display: none;
    }

    .btn-add {
      background-color: #8b5e3c;
      color: #fff;
      border: none;
    }

    .btn-add:hover {
      background-color: #6d4226;
    }

    .price {
      font-size: 1.1rem;
      font-weight: bold;
      color: #8b5e3c;
      margin: 8px 0;
    }

    /* Cart Modal */
    .cart-item {
      border-bottom: 1px solid #eee;
      padding: 10px 0;
    }

    .cart-item:last-child {
      border-bottom: none;
    }

    .empty-cart {
      text-align: center;
      padding: 40px;
      color: #999;
    }

    /* Responsive */
    @media (max-width: 991px) {
      aside {
        display: none;
      }
      .offcanvas-body aside {
        display: block;
        min-height: auto;
        padding: 1.5rem 1rem;
      }
    }
  </style>
</head>
<body>

  @include('layout.navbar')
  <div class="container-fluid">
    <div class="row">
      @include('layout.sidebar')
      <main class="col-12 col-lg-10">
        @yield('content')
      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  @yield('scripts')
</body>
</html>
