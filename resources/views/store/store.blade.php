@extends('layouts.app')

@section('content')
<div class="container">


    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show text-end" role="alert">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>
        </div>
    @endif


    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show text-end" role="alert">
            <i class="bi bi-x-circle-fill"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>
        </div>
    @endif

    <div class="card mb-4 shadow-sm border-0 rounded-3">
        <div class="card-body d-flex align-items-center">
            <img src="{{ asset('storage/' . $store->image) }}" 
                 alt="{{ $store->name }}" 
                 class="img-thumbnail me-3 rounded-3 shadow-sm" 
                 style="width:150px; height:150px; object-fit:cover;">

            <div class="flex-grow-1 text-end">
                <h3 class="fw-bold">{{ $store->name }}</h3>
                <p class="mb-1">
                    <i class="bi bi-cash-coin text-success"></i> 
                    <strong>سعر التوصيل:</strong> {{ $store->delivery_price }}ل.س
                </p>
                <p class="mb-1">
                    <i class="bi bi-shop text-primary"></i> 
                    <strong>النوع:</strong> {{ ucfirst($store->type) }}
                </p>
                <p class="mb-0">
                    <i class="bi bi-star-fill text-warning"></i> 
                    <strong>الأكثر شهرة:</strong> {{ $store->popular ? 'نعم' : 'لا' }}
                </p>
            </div>

            @if(Auth::check() && Auth::user()->role === 'admin')
                <div class="d-flex flex-column text-end ms-3">
                    <a href="{{ route('stores.edit', $store->id) }}" class="btn btn-primary mb-2">
                        <i class="bi bi-pencil-square"></i> تعديل المتجر
                    </a>
                    <form action="{{ route('stores.destroy', $store->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger mb-2">
                            <i class="bi bi-trash"></i> حذف المتجر
                        </button>
                    </form>
                    <a href="{{ route('products.create', $store->id) }}" class="btn btn-success">
                        <i class="bi bi-plus-circle"></i> إضافة منتج
                    </a>
                </div>
            @endif
        </div>
    </div>

    
    <h4 class="mb-3 fw-bold text-end"><i class="bi bi-box-seam"></i> المنتجات</h4>
    
<div class="row">
    @forelse($products as $product)
    <div class="col-md-4">
          <div class="card product-card h-100 shadow-sm border-0 rounded-3">
          
            @if($product->image)
              <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top product-img" alt="{{ $product->name }}">
            @else
              <img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top product-img" alt="No Image">
            @endif

            <div class="card-body">
              <h5 class="card-title fw-bold text-primary">{{ $product->name }}</h5>
              <p class="card-text text-muted">{{ $product->description ?? 'لا يوجد وصف' }}</p>
              <p class="mb-1"><strong>السعر:</strong>{{ $product->price }}ل.س</p>
              @if($product->store)
                <p class="mb-0"><strong>المتجر:</strong> {{ $product->store->name }}</p>
              @endif
            </div>

            <div class="card-footer bg-white d-flex justify-content-between align-items-center">
        
              <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mb-2">
                @csrf
                <button type="submit" class="btn btn-sm btn-cart w-100">
                  <i class="bi bi-cart-plus-fill"></i> أضف إلى السلة
                </button>
              </form>

              <div class="d-flex align-items-center gap-2">
         
                <form action="{{ route('favorite.toggle', $product->id) }}" method="POST" class="d-inline favorite-form">
                  @csrf
                  <button type="submit" class="btn btn-light btn-sm d-inline-flex align-items-center justify-content-center rounded-2 icon-btn"
                          aria-label="إزالة من المفضلة" data-bs-toggle="tooltip" data-bs-placement="top" title="إزالة من المفضلة">
                    <i class="bi bi-heart-fill icon-lg text-danger"></i>
                  </button>
                </form>

   
                @if(auth()->check() && auth()->user()->role === 'admin')
                  <a href="{{ route('products.edit', $product->id) }}" class="btn btn-outline-primary btn-sm icon-btn" data-bs-toggle="tooltip" title="تعديل">
                    <i class="bi bi-pencil-square icon-lg"></i>
                  </a>
                  <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm icon-btn" data-bs-toggle="tooltip" title="حذف">
                      <i class="bi bi-trash icon-lg"></i>
                    </button>
                  </form>
                @endif
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>

</div>
@endsection

@section('styles')
<style>
  
  .btn-cart{
    background-color:#ff9f43;
    border-color:#ff9f43;
    color:#fff;
    font-weight:500;
    border-radius:8px;
  }
  .btn-cart:hover{
    background-color:#ff8533;
    border-color:#ff8533;
  }

  .product-card{
    transition:transform .3s ease, box-shadow .3s ease;
    border-radius:15px;
    overflow:hidden;
  }
  .product-card:hover{
    transform:translateY(-8px);
    box-shadow:0 8px 20px rgba(0,0,0,.15);
  }
  .product-img{
    height:220px; object-fit:cover; transition:transform .4s ease;
  }
  .product-card:hover .product-img{ transform:scale(1.05); }

  .card-footer{ border-top:none; }
  .icon-btn{ min-width:2.4rem; min-height:2.4rem; border-radius:8px; }
  .icon-lg{ font-size:1.2rem; }
</style>
@endsection


@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
  tooltipTriggerList.map(function (el) { return new bootstrap.Tooltip(el) })


  const isAuth = {{ auth()->check() ? 'true' : 'false' }};
  if (!isAuth) return;

  document.querySelectorAll('.favorite-form').forEach(function(form){
    form.addEventListener('submit', function(e){
      e.preventDefault();
      const cardCol = form.closest('.col-md-4');

      fetch(form.getAttribute('action'), {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
      })
      .then(res => { if (!res.ok) throw res; return res.json(); })
      .then(data => {
       
        if (!data.status && cardCol) {
          cardCol.style.transition = 'opacity .4s ease';
          cardCol.style.opacity = '0';
          setTimeout(() => cardCol.remove(), 400);
        }
      })
      .catch(() => form.submit()); 
    });
  });
});
</script>
@endsection
