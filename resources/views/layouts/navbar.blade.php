<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container-fluid">
    <button class="btn btn-outline-secondary d-lg-none me-2" type="button" 
            data-bs-toggle="offcanvas" 
            data-bs-target="#sidebarOffcanvas" 
            aria-controls="sidebarOffcanvas">
      <i class="fa-solid fa-bars"></i>
    </button>
    <a class="navbar-brand" href="#"><img src="https://c8.alamy.com/comp/M61H2M/small-shop-mini-market-single-flat-vector-icon-striped-awning-and-M61H2M.jpg" alt="Coffee Logo" style="height:45px;width:45px;border-radius:50%;"></a>

    <form class="d-flex mx-auto w-50" onsubmit="return false;">
      <div class="input-group rounded-pill border border-secondary-subtle shadow-sm overflow-hidden">
        <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
        <input type="search" id="searchInput" class="form-control" placeholder="Search coffee and more..." aria-label="Search" />
      </div>
    </form>

    <div class="d-flex align-items-center">
      <a href="#" class="nav-link me-3"><i class="fa-solid fa-user"></i> Account</a>
      <a href="#" class="nav-link me-3"><i class="fa-solid fa-box"></i> Orders</a>
      <a href="#" class="nav-link me-3"><i class="fa-solid fa-heart"></i> Favorites</a>
      <a href="#" class="nav-link position-relative" data-bs-toggle="modal" data-bs-target="#cartModal">
        <i class="fa-solid fa-cart-shopping"></i> Cart
        <span id="cartBadge" class="cart-badge" style="display:none;">0</span>
      </a>
    </div>
  </div>
</nav>

