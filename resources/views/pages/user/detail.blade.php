@extends('layouts.user.main')

@section('content')
<!-- Start Banner Area -->
<section class="bg-gray-100 py-8">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap items-center justify-start"> <!-- Ubah dari justify-end ke justify-start -->
            <div class="w-full md:w-auto">
                <h1 class="text-3xl font-bold text-dark mb-2">Halaman Detail Produk</h1>
                <nav class="flex items-center text-gray-600 text-sm space-x-2">
                    <a href="{{ route('user.index') }}" class="hover:text-primary transition">Home</a>
                    <span>/</span>
                    <span class="text-gray-800">Detail Produk</span>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- End Banner Area -->

<!-- Product Detail Section -->
<section class="py-8 md:py-12">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row gap-8">
            <!-- Product Image -->
            <div class="md:w-1/2">
                <div class="bg-white rounded-xl shadow-md p-4 sticky top-20">
                    <img class="w-full h-auto rounded-lg object-cover" src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}">
                </div>
            </div>

            <!-- Product Info -->
            <div class="md:w-1/2">
                <div class="bg-white rounded-xl shadow-md p-6 flex flex-col gap-4">
                    <span class="bg-secondary/10 text-secondary text-xs font-medium px-2 py-0.5 rounded">
                        {{ $product->category }}
                    </span>
                    <h2 class="text-3xl font-bold text-dark">{{ $product->name }}</h2>
                    <p class="text-2xl font-semibold text-primary">{{ $product->price }} Points</p>
                    <p class="text-gray-600 leading-relaxed">{{ $product->description }}</p>

                    <button 
                        onclick="confirmPurchase('{{ $product->id }}', '{{ Auth::user()->id }}')"
                        class="flex items-center justify-center bg-primary hover:bg-primary/90 text-white font-medium py-2 px-6 rounded-lg transition shadow-md">
                        <i class="fas fa-shopping-bag mr-2"></i>
                        Beli Sekarang - {{ $product->price }} Points
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmPurchase(productId, userId) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: 'Anda akan membeli produk ini!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Beli!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `/user/product/purchase/${productId}/${userId}`;
        }
    });
}
</script>
@endsection
