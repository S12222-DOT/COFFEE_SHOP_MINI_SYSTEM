<aside class="col-lg-2 d-none d-lg-block text-center">
  <div class="w-100 py-3">
    <img src="https://cdn-icons-png.flaticon.com/512/924/924514.png" alt="Coffee Logo" class="w-25 mb-2 rounded-circle border border-light shadow-sm" />
    <h2 class="mb-0 fw-bold">BrewHub</h2>
    <p>Fresh Coffee Everyday ☕</p>
  </div>

  <ul class="list-unstyled mt-4">
    <a href="{{ route('user.dashboard') }}" class="btn w-100 my-1"><li><i class="bi bi-house-door-fill me-2"></i> Dashboard</li></a>
    <a href="{{ route('menu.index') }}" class="btn w-100 my-1"><li><i class="bi bi-cup-hot-fill me-2"></i> Orders</li></a>
    <a href="{{ route('menu.index') }}" class="btn w-100 my-1"><li><i class="bi bi-list-ul me-2"></i> Menu Items</li></a>
    <a href="#" class="btn w-100 my-1"><li><i class="bi bi-people-fill me-2"></i> Customers</li></a>
    <a href="#" class="btn w-100 my-1"><li><i class="bi bi-truck me-2"></i> Suppliers</li></a>
  </ul>

  <div class="mt-4">
    <form action="{{ route('logout') }}" method="POST">
      @csrf
      <button class="btn btn-danger px-4 fw-bold"><i class="bi bi-box-arrow-left"></i> Logout</button>
    </form>
  </div>
</aside>
