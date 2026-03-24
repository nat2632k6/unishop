function addToCart() {
    const isPerfume = '{{ $product->category->slug }}' === 'nuoc-hoa';
    if (!selectedColor) {
        alert(isPerfume ? 'Vui lòng chọn mùi hương!' : 'Vui lòng chọn màu!');
        return;
    }
    if (!selectedSize) {
        alert(isPerfume ? 'Vui lòng chọn dung tích!' : 'Vui lòng chọn size!');
        return;
    }
    
    const quantity = parseInt(document.getElementById('quantity').value);
    
    fetch('/cart/add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: quantity,
            color: selectedColor,
            size: selectedSize
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            const cartCount = document.getElementById('cart-count');
            if (cartCount) {
                cartCount.textContent = data.cart_count;
            }
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra!');
    });
}

function buyNow() {
    const isPerfume = '{{ $product->category->slug }}' === 'nuoc-hoa';
    if (!selectedColor) {
        alert(isPerfume ? 'Vui lòng chọn mùi hương!' : 'Vui lòng chọn màu!');
        return;
    }
    if (!selectedSize) {
        alert(isPerfume ? 'Vui lòng chọn dung tích!' : 'Vui lòng chọn size!');
        return;
    }
    
    const quantity = parseInt(document.getElementById('quantity').value);
    
    fetch('/cart/add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: quantity,
            color: selectedColor,
            size: selectedSize
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = '/checkout';
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra!');
    });
}
