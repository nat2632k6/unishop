<footer class="footer-section" style="background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);">
    <div class="container mx-auto px-4 py-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Column 1: About UniShop -->
            <div>
                <h5 class="footer-title mb-4">
                    <i class="fas fa-store me-2"></i>UniShop
                </h5>
                <p class="footer-description mb-4">
                    Giới thiệu: Cửa hàng thời trang hàng đầu Việt Nam
                </p>
                
                <div class="footer-contact-info">
                    <div class="mb-3">
                        <i class="fas fa-map-marker-alt me-2" style="color: #6EE7B7;"></i>
                        <span class="text-white">123 Đường ABC, TP.HCM</span>
                    </div>
                    <div class="mb-3">
                        <i class="fas fa-envelope me-2" style="color: #6EE7B7;"></i>
                        <a href="mailto:info@unishop.vn" class="text-white text-decoration-none">
                            info@unishop.vn
                        </a>
                    </div>
                    <div class="mb-3">
                        <i class="fas fa-phone me-2" style="color: #6EE7B7;"></i>
                        <a href="tel:0123456789" class="text-white text-decoration-none">
                            0123 456 789
                        </a>
                    </div>
                </div>
            </div>

            <!-- Column 2: Categories -->
            <div>
                <h5 class="footer-title mb-4">Danh mục</h5>
                <ul class="list-unstyled footer-links">
                    <li class="mb-3">
                        <a href="{{ route('category.show', 'thoi-trang-nam') }}" class="text-white text-decoration-none">
                            <i class="fas fa-chevron-right me-2" style="color: #6EE7B7;"></i>Thời trang Nam
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="{{ route('category.show', 'thoi-trang-nu') }}" class="text-white text-decoration-none">
                            <i class="fas fa-chevron-right me-2" style="color: #6EE7B7;"></i>Thời trang Nữ
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="{{ route('category.show', 'tre-em') }}" class="text-white text-decoration-none">
                            <i class="fas fa-chevron-right me-2" style="color: #6EE7B7;"></i>Trẻ em
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="{{ route('category.show', 'nuoc-hoa') }}" class="text-white text-decoration-none">
                            <i class="fas fa-chevron-right me-2" style="color: #6EE7B7;"></i>Nước hoa
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Column 3: Support -->
            <div>
                <h5 class="footer-title mb-4">Hỗ trợ</h5>
                <ul class="list-unstyled footer-links">
                    <li class="mb-3">
                        <a href="#" class="text-white text-decoration-none">
                            <i class="fas fa-chevron-right me-2" style="color: #6EE7B7;"></i>Chính sách đổi trả
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="#" class="text-white text-decoration-none">
                            <i class="fas fa-chevron-right me-2" style="color: #6EE7B7;"></i>Chính sách vận chuyển
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="#" class="text-white text-decoration-none">
                            <i class="fas fa-chevron-right me-2" style="color: #6EE7B7;"></i>Thanh toán
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="#" class="text-white text-decoration-none">
                            <i class="fas fa-chevron-right me-2" style="color: #6EE7B7;"></i>FAQ
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Column 4: Newsletter & Social -->
            <div>
                <h5 class="footer-title mb-4">Nhận khuyến mãi</h5>
                <p class="text-white mb-3" style="font-size: 0.95rem;">Đăng ký để nhận thông tin khuyến mãi mới nhất</p>
                
                <form class="mb-4">
                    <div class="input-group mb-3">
                        <input type="email" class="form-control" placeholder="Email của bạn" required style="background-color: rgba(255, 255, 255, 0.1); border: 1px solid rgba(110, 231, 183, 0.5); color: white; padding: 0.6rem 0.75rem; font-size: 0.9rem; border-radius: 0.375rem 0 0 0.375rem;">
                        <button class="btn btn-subscribe" type="submit" style="background-color: #6EE7B7; color: #0f2027; border: none; font-weight: 600; padding: 0.6rem 1.2rem; border-radius: 0 0.375rem 0.375rem 0; cursor: pointer;">
                            <i class="fas fa-paper-plane me-1"></i>Đăng ký
                        </button>
                    </div>
                </form>

                <h6 class="text-white mb-3" style="font-size: 0.95rem;">Theo dõi chúng tôi</h6>
                <div class="social-links d-flex gap-2">
                    <a href="#" class="social-icon me-2" title="Facebook" style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; background-color: rgba(110, 231, 183, 0.1); color: #6EE7B7; border-radius: 50%; text-decoration: none; transition: all 0.3s ease;">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="social-icon me-2" title="Instagram" style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; background-color: rgba(110, 231, 183, 0.1); color: #6EE7B7; border-radius: 50%; text-decoration: none; transition: all 0.3s ease;">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="social-icon" title="TikTok" style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; background-color: rgba(110, 231, 183, 0.1); color: #6EE7B7; border-radius: 50%; text-decoration: none; transition: all 0.3s ease;">
                        <i class="fab fa-tiktok"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Divider -->
        <hr class="my-4" style="border-color: rgba(110, 231, 183, 0.3);">

        <!-- Copyright -->
        <div class="text-center">
            <p class="text-white mb-0">
                © 2026 UniShop. Tất cả quyền được bảo lưu.
            </p>
        </div>
    </div>
</footer>

<style>
    .footer-section {
        color: white;
    }

    .footer-title {
        color: #6EE7B7;
        font-weight: 600;
        font-size: 1.1rem;
        letter-spacing: 0.5px;
    }

    .footer-description {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.95rem;
        line-height: 1.6;
    }

    .footer-contact-info {
        font-size: 0.95rem;
    }

    .footer-contact-info a {
        transition: color 0.3s ease;
    }

    .footer-contact-info a:hover {
        color: #6EE7B7;
    }

    .footer-links a {
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }

    .footer-links a:hover {
        color: #6EE7B7;
        padding-left: 5px;
    }

    .form-control::placeholder {
        color: rgba(255, 255, 255, 0.6);
    }

    .form-control:focus {
        background-color: rgba(255, 255, 255, 0.15);
        border-color: #6EE7B7;
        color: white;
        box-shadow: 0 0 0 0.2rem rgba(110, 231, 183, 0.25);
        outline: none;
    }

    .btn-subscribe:hover {
        background-color: #5dd9a8;
        color: #0f2027;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(110, 231, 183, 0.3);
    }

    .social-icon:hover {
        background-color: #6EE7B7;
        color: #0f2027;
        transform: translateY(-3px);
    }

    .input-group {
        display: flex;
        gap: 0;
    }

    .input-group .form-control {
        flex: 1;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .footer-title {
            font-size: 1rem;
        }

        .footer-description,
        .footer-contact-info,
        .footer-links a {
            font-size: 0.9rem;
        }

        .input-group {
            flex-direction: column;
        }

        .form-control,
        .btn-subscribe {
            width: 100%;
            border-radius: 0.375rem;
        }

        .btn-subscribe {
            margin-top: 0.5rem;
        }

        .social-links {
            justify-content: flex-start;
        }
    }

    @media (max-width: 576px) {
        .footer-title {
            font-size: 0.95rem;
        }

        .footer-description,
        .footer-contact-info,
        .footer-links a {
            font-size: 0.85rem;
        }

        .social-icon {
            width: 36px !important;
            height: 36px !important;
            font-size: 0.9rem;
        }
    }
</style>
