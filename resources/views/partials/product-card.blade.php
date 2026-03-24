<div class="card product-card h-100 border-0 shadow-sm">
    <!-- Product Image -->
    <div class="position-relative overflow-hidden">
        <a href="{{ route('product.show', $product->slug) }}">
            <img src="{{ asset('storage/' . $product->image) }}" 
                 class="card-img-top product-image" 
                 alt="{{ $product->name }}"
                 style="height: 250px; object-fit: cover;">
        </a>
        
        <!-- Badges -->
        <div class="position-absolute top-0 start-0 m-2">
            @if($product->is_featured)
                <span class="badge bg-danger">Nổi bật</span>
            @endif
            @if($product->discount_percentage > 0)
                <span class="badge bg-success">-{{ $product->discount_percentage }}%</span>
            @endif
        </div>
        
        <!-- Quick Actions -->
        <div class="product-actions position-absolute top-0 end-0 m-2">
            <button class="btn btn-light btn-sm rounded-circle mb-2" 
                    title="Yêu thích">
                <i class="far fa-heart"></i>
            </button>
            <button class="btn btn-light btn-sm rounded-circle" 
                    title="So sánh">
                <i class="fas fa-exchange-alt"></i>
            </button>
        </div>
    </div>
    
    <!-- Product Body -->
    <div class="card-body">
        <!-- Category -->
        <div class="product-category mb-2">
            <a href="{{ route('category.show', $product->category->slug) }}" 
               class="text-muted small text-decoration-none">
                {{ $product->category->name }}
            </a>
        </div>
        
        <!-- Title -->
        <h5 class="product-title mb-2">
            <a href="{{ route('product.show', $product->slug) }}" 
               class="text-dark text-decoration-none">
                {{ Str::limit($product->name, 50) }}
            </a>
        </h5>
        
        <!-- Rating -->
        <div class="product-rating mb-2">
            @php
                $rating = $product->average_rating ?? 0;
                $fullStars = floor($rating);
                $halfStar = $rating - $fullStars >= 0.5;
            @endphp
            
            @for($i = 1; $i <= 5; $i++)
                @if($i <= $fullStars)
                    <i class="fas fa-star text-warning small"></i>
                @elseif($halfStar && $i == $fullStars + 1)
                    <i class="fas fa-star-half-alt text-warning small"></i>
                @else
                    <i class="far fa-star text-warning small"></i>
                @endif
            @endfor
            <small class="text-muted ms-1">({{ $product->reviews_count ?? 0 }})</small>
        </div>
        
        <!-- Price -->
        <div class="product-price mb-3">
            @if($product->sale_price && $product->sale_price < $product->price)
                <span class="current-price text-danger fw-bold fs-5">
                    {{ number_format($product->sale_price) }}₫
                </span>
                <del class="original-price text-muted ms-2">
                    {{ number_format($product->price) }}₫
                </del>
            @else
                <span class="current-price fw-bold fs-5">
                    {{ number_format($product->price) }}₫
                </span>
            @endif
        </div>
        
        <!-- Add to Cart -->
        <button class="btn btn-primary w-100 add-to-cart" 
                data-product-id="{{ $product->id }}">
            <i class="fas fa-shopping-cart me-2"></i> Thêm vào giỏ
        </button>
    </div>
</div>