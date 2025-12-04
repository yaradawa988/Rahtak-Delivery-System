@extends('layouts.app')

@section('content')
<div class="container py-4">
  <h1 class="mb-4 text-center fw-bold "style="color:#ff9f43;">
    <i class="bi bi-heart-fill me-2"style="color:#ff9f43;"></i> المفضلة الخاصة بي
  </h1>

  @if($favorites->isEmpty())
    <div class="alert alert-warning text-center">
      <i class="bi bi-exclamation-triangle"></i> لم تقم بإضافة أي منتجات إلى المفضلة بعد.
    </div>
  @else
    <div class="row g-4">
      @foreach($favorites as $product)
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
              <p class="mb-1"><strong>السعر:</strong> ل.س{{ $product->price }}</p>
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
  @endif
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
