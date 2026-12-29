{{--
    HOMEPAGE HERO BANNER - TẾT 2027 (2-SLIDE CAROUSEL)
    - Slide 1: banner_tet_2027_final.webp (1600 x 639) — Giữ nguyên text & 6 nút kính 3D chuyển động của Slide 1 cũ + lời chúc Tết 2027
    - Slide 2: banner_tet_2027_slide2_red.webp (1983 x 793) — Giữ nguyên text & 5 nút kính 3D chuyển động của Slide 2 cũ + lời chúc Tết 2027
    - Thanh 5 tính năng liền mạch sát đáy banner (khớp đúng nội dung từng slide cũ).
    - Điều khiển tự động theo ngày tại hero.blade.php: hiển thị đến hết ngày 10/02/2027, từ 11/02/2027 quay lại banner cũ.
--}}
<section class="relative w-full overflow-hidden border-b border-red-950/30 pt-0"
         id="hero-section"
         style="font-family: 'Mulish', sans-serif; background-color: #5C0505;"
         x-data="{
             currentSlide: 0,
             totalSlides: 2,
             autoplayInterval: null,
             isVisible: true,
             init() {
                 this.startAutoplay();
                 if ('IntersectionObserver' in window) {
                     const observer = new IntersectionObserver((entries) => {
                         entries.forEach(entry => {
                             this.isVisible = entry.isIntersecting;
                             this.isVisible ? this.startAutoplay() : this.stopAutoplay();
                         });
                     }, { threshold: 0 });
                     observer.observe(this.$el);
                 }
                 document.addEventListener('visibilitychange', () => {
                     if (document.hidden) this.stopAutoplay();
                     else if (this.isVisible) this.startAutoplay();
                 });
             },
             startAutoplay() {
                 this.stopAutoplay();
                 this.autoplayInterval = setInterval(() => this.nextSlide(), 5500);
             },
             stopAutoplay() {
                 if (this.autoplayInterval) {
                     clearInterval(this.autoplayInterval);
                     this.autoplayInterval = null;
                 }
             },
             nextSlide() {
                 this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
             },
             prevSlide() {
                 this.currentSlide = (this.currentSlide - 1 + this.totalSlides) % this.totalSlides;
             },
             goToSlide(i) {
                 this.currentSlide = i;
                 this.startAutoplay();
             }
         }">

    <style>
        .tf27-stage {
            position: relative;
            width: 100%;
            aspect-ratio: 1983 / 793;
            overflow: hidden;
            background-color: #6B0505;
        }

        /* Viền chỉ vàng champagne mảnh sang trọng trên/dưới banner */
        .tf27-gold-rule-top,
        .tf27-gold-rule-bottom {
            position: absolute;
            left: 0;
            right: 0;
            height: 2px;
            z-index: 30;
            pointer-events: none;
            background: linear-gradient(90deg, rgba(253, 224, 71, 0.08) 0%, rgba(253, 224, 71, 0.72) 25%, rgba(245, 158, 11, 0.95) 50%, rgba(253, 224, 71, 0.72) 75%, rgba(253, 224, 71, 0.08) 100%);
            opacity: 0.78;
        }
        .tf27-gold-rule-top { top: 0; }
        .tf27-gold-rule-bottom { bottom: 0; }

        /* Ken Burns chuyển động zoom chậm tinh tế trên nền ảnh */
        .tf27-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
            pointer-events: none;
            user-select: none;
            transform-origin: center center;
            will-change: transform;
        }
        .tf27-slide-active .tf27-bg {
            animation: tf27KenBurns 14s ease-out forwards;
        }
        @keyframes tf27KenBurns {
            0% { transform: scale(1); }
            100% { transform: scale(1.032); }
        }

        /* Hiệu ứng hoa mai, hoa đào & cánh hoa rơi nhẹ nhàng (SVG + CSS GPU) */
        .tf27-petals {
            position: absolute;
            inset: 0;
            z-index: 18;
            overflow: hidden;
            pointer-events: none;
        }
        .tf27-petal {
            position: absolute;
            top: -12%;
            opacity: 0;
            will-change: transform, opacity;
            filter: drop-shadow(0 2px 6px rgba(0, 0, 0, 0.18));
        }
        .tf27-petal svg {
            width: 100%;
            height: 100%;
            display: block;
        }
        .tf27-fall-a { animation: tf27FlowerFallA linear infinite; }
        .tf27-fall-b { animation: tf27FlowerFallB linear infinite; }

        /* Phân bố lệch pha tự nhiên: chỉ cánh hoa mai vàng & cánh hoa đào hồng rời */
        .tf27-p1  { left: 6%;  width: 16px; height: 16px; animation-duration: 16s; animation-delay: -2s; }
        .tf27-p2  { left: 16%; width: 14px; height: 14px; animation-duration: 13s; animation-delay: -7s; }
        .tf27-p3  { left: 26%; width: 15px; height: 15px; animation-duration: 18s; animation-delay: -4s; }
        .tf27-p4  { left: 35%; width: 13px; height: 13px; animation-duration: 14s; animation-delay: -10s; }
        .tf27-p5  { left: 45%; width: 17px; height: 17px; animation-duration: 17s; animation-delay: -1s; }
        .tf27-p6  { left: 53%; width: 13px; height: 13px; animation-duration: 12s; animation-delay: -5s; }
        .tf27-p7  { left: 61%; width: 16px; height: 16px; animation-duration: 19s; animation-delay: -9s; }
        .tf27-p8  { left: 69%; width: 14px; height: 14px; animation-duration: 15s; animation-delay: -3s; }
        .tf27-p9  { left: 77%; width: 15px; height: 15px; animation-duration: 17s; animation-delay: -11s; }
        .tf27-p10 { left: 85%; width: 14px; height: 14px; animation-duration: 13.5s; animation-delay: -6s; }
        .tf27-p11 { left: 93%; width: 16px; height: 16px; animation-duration: 18.5s; animation-delay: -8s; }
        .tf27-p12 { left: 22%; width: 12px; height: 12px; animation-duration: 14.5s; animation-delay: -12s; }
        .tf27-p13 { left: 48%; width: 15px; height: 15px; animation-duration: 16.5s; animation-delay: -13s; }
        .tf27-p14 { left: 74%; width: 12px; height: 12px; animation-duration: 12.5s; animation-delay: -4.5s; }

        @keyframes tf27FlowerFallA {
            0%   { opacity: 0; transform: translate3d(0, 0, 0) rotate(0deg) scale(0.95); }
            10%  { opacity: 0.85; }
            35%  { opacity: 0.8; transform: translate3d(26px, 34vh, 0) rotate(110deg) scale(1); }
            68%  { opacity: 0.72; transform: translate3d(-18px, 68vh, 0) rotate(225deg) scale(0.96); }
            92%  { opacity: 0.25; }
            100% { opacity: 0; transform: translate3d(18px, 108vh, 0) rotate(340deg) scale(0.9); }
        }
        @keyframes tf27FlowerFallB {
            0%   { opacity: 0; transform: translate3d(0, 0, 0) rotate(0deg) rotateY(0deg); }
            12%  { opacity: 0.88; }
            40%  { opacity: 0.78; transform: translate3d(-24px, 38vh, 0) rotate(-120deg) rotateY(150deg); }
            72%  { opacity: 0.68; transform: translate3d(22px, 72vh, 0) rotate(-240deg) rotateY(30deg); }
            92%  { opacity: 0.2; }
            100% { opacity: 0; transform: translate3d(-14px, 108vh, 0) rotate(-350deg) rotateY(180deg); }
        }

        /* Mũi tên chuyển slide tinh tế (hiện khi hover) */
        .tf27-nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 34;
            width: clamp(34px, 3vw, 44px);
            height: clamp(34px, 3vw, 44px);
            border-radius: 9999px;
            border: 1px solid rgba(253, 224, 71, 0.48);
            background: rgba(45, 4, 4, 0.42);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            color: #fef08a;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            transition: opacity 0.3s ease, background-color 0.25s ease, transform 0.25s ease, border-color 0.25s ease;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.28);
        }
        .tf27-stage:hover .tf27-nav-btn { opacity: 0.88; }
        .tf27-nav-btn:hover {
            opacity: 1 !important;
            background: rgba(253, 224, 71, 0.22);
            border-color: #fde047;
            transform: translateY(-50%) scale(1.08);
        }
        .tf27-nav-prev { left: clamp(12px, 1.4vw, 22px); }
        .tf27-nav-next { right: clamp(12px, 1.4vw, 22px); }

        @media (prefers-reduced-motion: reduce) {
            .tf27-slide-active .tf27-bg,
            .tf27-petal,
            .tf27-glass-tile,
            .tf27-btn-primary::after,
            .tf27-dot-active::after { animation: none !important; }
        }

        /* Phủ mờ cực nhẹ chỉ ở vùng chữ bên trái giúp chữ trắng/vàng đọc sắc nét */
        .tf27-scrim {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                90deg,
                rgba(72, 2, 2, 0.42) 0%,
                rgba(72, 2, 2, 0.2) 34%,
                rgba(72, 2, 2, 0) 48%
            );
            pointer-events: none;
        }

        .tf27-overlay {
            position: relative;
            z-index: 10;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            padding: 0 clamp(68px, 6.8vw, 114px);
            box-sizing: border-box;
        }

        .tf27-overlay-s2 {
            padding-top: 3%;
        }

        .tf27-col {
            width: 44%;
            max-width: 580px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        /* Tag pill giữ đúng nhịp banner cũ, phối vàng kim hợp nền đỏ Tết */
        .tf27-tag {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: clamp(4px, 0.35vw, 6px) clamp(10px, 0.95vw, 18px);
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1.5px solid rgba(253, 224, 71, 0.65);
            margin-bottom: clamp(10px, 1.1vw, 16px);
        }

        .tf27-tag-dot {
            width: 6px;
            height: 6px;
            border-radius: 9999px;
            background: #fde047;
            box-shadow: 0 0 8px #fde047;
        }

        .tf27-tag-text {
            font-size: clamp(8.5px, 0.72vw, 11.5px);
            font-weight: 800;
            letter-spacing: 0.06em;
            color: #fef08a;
            text-transform: uppercase;
            line-height: 1;
        }

        /* Main headline giữ text cũ */
        .tf27-h1 {
            margin: 0 0 clamp(8px, 1vw, 14px) 0;
            font-family: 'Mulish', sans-serif;
            font-weight: 900;
            font-size: clamp(24px, 3.15vw, 54px);
            line-height: 1.16;
            letter-spacing: -0.02em;
            text-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
        }

        .tf27-h1-white {
            display: block;
            color: #FFFFFF;
        }

        .tf27-h1-gold {
            display: block;
            margin-top: clamp(2px, 0.35vw, 6px);
            background: linear-gradient(135deg, #FEF9C3 0%, #FDE047 40%, #F59E0B 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 4px 14px rgba(0, 0, 0, 0.28));
        }

        .tf27-desc {
            margin: 0 0 clamp(8px, 0.9vw, 12px) 0;
            font-size: clamp(10.5px, 0.92vw, 15px);
            line-height: 1.62;
            font-weight: 500;
            color: rgba(255, 248, 235, 0.92);
            max-width: 500px;
            text-shadow: 0 1px 6px rgba(0, 0, 0, 0.2);
        }

        /* Dòng chúc Tết tinh tế đi kèm */
        .tf27-wish {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 0 0 clamp(14px, 1.5vw, 22px) 0;
            padding-left: 10px;
            border-left: 2.5px solid #fde047;
            font-size: clamp(10px, 0.85vw, 13.5px);
            font-weight: 700;
            font-style: italic;
            color: #fef08a;
            line-height: 1.4;
            text-shadow: 0 1px 8px rgba(0, 0, 0, 0.3);
        }

        .tf27-btn-row {
            display: flex;
            align-items: center;
            gap: clamp(8px, 1vw, 14px);
            flex-wrap: wrap;
        }

        .tf27-btn-primary {
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border-radius: 9999px;
            background: linear-gradient(135deg, #FEF08A 0%, #FBBF24 50%, #F59E0B 100%);
            color: #450A0A !important;
            font-weight: 900;
            text-decoration: none !important;
            padding: clamp(7px, 0.78vw, 13px) clamp(16px, 1.8vw, 30px);
            font-size: clamp(10.5px, 0.88vw, 14.5px);
            box-shadow: 0 10px 26px -6px rgba(0, 0, 0, 0.44), 0 0 0 1px rgba(255, 255, 255, 0.35) inset;
            transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.28s ease;
        }

        /* Ánh kim lướt nhẹ tinh tế trên nút CTA chính */
        .tf27-btn-primary::after {
            content: '';
            position: absolute;
            top: 0;
            left: -120%;
            width: 60%;
            height: 100%;
            background: linear-gradient(120deg, transparent 0%, rgba(255, 255, 255, 0.55) 50%, transparent 100%);
            transform: skewX(-20deg);
            animation: tf27Shimmer 5s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes tf27Shimmer {
            0%, 62% { left: -120%; }
            100% { left: 160%; }
        }

        .tf27-btn-primary:hover {
            transform: translateY(-2.5px) scale(1.03);
            box-shadow: 0 14px 30px -4px rgba(251, 191, 36, 0.45);
        }

        .tf27-btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1.5px solid rgba(255, 255, 255, 0.68);
            color: #FFFFFF !important;
            font-weight: 700;
            text-decoration: none !important;
            padding: clamp(7px, 0.76vw, 12.5px) clamp(15px, 1.7vw, 28px);
            font-size: clamp(10.5px, 0.88vw, 14.5px);
            transition: all 0.25s ease;
        }

        .tf27-btn-secondary:hover {
            background: #FFFFFF;
            color: #7F1D1D !important;
            border-color: #FFFFFF;
            transform: translateY(-2px);
        }

        /* Smooth slide transition (pure opacity + transform, zero abrupt display:none snap) */
        .tf27-slide {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            visibility: hidden;
            transform: translate3d(28px, 0, 0) scale(1.015);
            transition: opacity 0.85s cubic-bezier(0.22, 1, 0.36, 1), transform 0.9s cubic-bezier(0.22, 1, 0.36, 1), visibility 0s linear 0.85s;
            pointer-events: none;
            z-index: 5;
            will-change: opacity, transform;
        }
        .tf27-slide.tf27-slide-active {
            opacity: 1;
            visibility: visible;
            transform: translate3d(0, 0, 0) scale(1);
            transition: opacity 0.85s cubic-bezier(0.22, 1, 0.36, 1), transform 0.9s cubic-bezier(0.22, 1, 0.36, 1), visibility 0s linear 0s;
            pointer-events: auto;
            z-index: 10;
        }

        /* Dots */
        .tf27-dots {
            position: absolute;
            bottom: clamp(10px, 1.4vw, 20px);
            left: 50%;
            transform: translateX(-50%);
            z-index: 35;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 10px;
            border-radius: 9999px;
            background: rgba(28, 4, 4, 0.66);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(253, 224, 71, 0.28);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.28);
        }
        .tf27-dot {
            height: 7px;
            border-radius: 9999px;
            border: none;
            padding: 0;
            cursor: pointer;
            transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .tf27-dot-active {
            position: relative;
            overflow: hidden;
            width: 36px;
            background: rgba(253, 224, 71, 0.32);
            box-shadow: 0 0 10px rgba(253, 224, 71, 0.45);
        }
        .tf27-dot-active::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, #fde047 0%, #f59e0b 100%);
            transform-origin: left center;
            animation: tf27Progress 5.5s linear infinite;
        }
        @keyframes tf27Progress {
            0% { transform: scaleX(0); }
            100% { transform: scaleX(1); }
        }
        .tf27-dot-inactive {
            width: 8px;
            background: rgba(255, 255, 255, 0.55);
        }
        .tf27-dot-inactive:hover { background: #FFFFFF; }

        /* Thanh 5 tính năng liền mạch dưới đáy ảnh */
        .tf27-bottom-bar {
            width: 100%;
            background: linear-gradient(90deg, #3D0404 0%, #580606 50%, #3D0404 100%);
            border-top: 1px solid rgba(253, 224, 71, 0.28);
            padding: clamp(8px, 0.7vw, 12px) clamp(16px, 3vw, 48px);
        }

        .tf27-bottom-grid {
            max-width: 1380px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: clamp(6px, 0.8vw, 14px);
            align-items: center;
        }

        .tf27-bottom-item {
            display: flex;
            align-items: center;
            gap: clamp(8px, 0.8vw, 12px);
            padding: 6px 10px;
            border-right: 1px solid rgba(253, 224, 71, 0.14);
            border-radius: 10px;
            text-decoration: none !important;
            transition: background-color 0.22s ease, transform 0.22s ease;
            min-width: 0;
        }

        .tf27-bottom-item:last-child { border-right: none; }
        .tf27-bottom-item:hover {
            background: rgba(253, 224, 71, 0.1);
            transform: translateY(-1.5px);
        }

        .tf27-bottom-icon {
            width: clamp(28px, 2.3vw, 38px);
            height: clamp(28px, 2.3vw, 38px);
            min-width: clamp(28px, 2.3vw, 38px);
            border-radius: 9999px;
            background: linear-gradient(135deg, #FDE047 0%, #F59E0B 100%);
            color: #450A0A;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.28);
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .tf27-bottom-item:hover .tf27-bottom-icon { transform: scale(1.1); }

        .tf27-bottom-title {
            font-size: clamp(10px, 0.8vw, 13px);
            font-weight: 800;
            color: #FFFFFF;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.25;
        }

        .tf27-bottom-item:hover .tf27-bottom-title { color: #FDE047; }

        .tf27-bottom-sub {
            font-size: clamp(8.5px, 0.65vw, 11px);
            font-weight: 500;
            color: rgba(254, 243, 199, 0.72);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-top: 1px;
        }

        .tf27-enter {
            animation: tf27FadeUp 0.65s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .tf27-slide-active .tf27-tag     { animation: tf27FadeUp 0.65s cubic-bezier(0.16, 1, 0.3, 1) 0.06s both; }
        .tf27-slide-active .tf27-h1      { animation: tf27FadeUp 0.75s cubic-bezier(0.16, 1, 0.3, 1) 0.14s both; }
        .tf27-slide-active .tf27-desc    { animation: tf27FadeUp 0.75s cubic-bezier(0.16, 1, 0.3, 1) 0.22s both; }
        .tf27-slide-active .tf27-wish    { animation: tf27FadeUp 0.75s cubic-bezier(0.16, 1, 0.3, 1) 0.30s both; }
        .tf27-slide-active .tf27-btn-row { animation: tf27FadeUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.38s both; }

        @keyframes tf27FadeUp {
            0% { opacity: 0; transform: translateY(14px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        /* ================= 6 NÚT KÍNH 3D CHUYỂN ĐỘNG (TỪ BANNER CŨ SLIDE 1) ================= */
        .tf27-glass-tile {
            position: absolute;
            z-index: 25;
            border-radius: clamp(14px, 1.35cqw, 22px);
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.72) 0%, rgba(255, 255, 255, 0.35) 55%, rgba(255, 255, 255, 0.62) 100%);
            backdrop-filter: blur(16px) saturate(190%);
            -webkit-backdrop-filter: blur(16px) saturate(190%);
            border: 1.5px solid rgba(255, 255, 255, 0.95);
            box-shadow:
                0 18px 36px -6px rgba(15, 23, 42, 0.28),
                0 4px 14px rgba(255, 255, 255, 0.55),
                inset 0 2px 2px rgba(255, 255, 255, 1),
                inset 0 -2px 3px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none !important;
            user-select: none;
            will-change: transform;
            transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.35s ease, border-color 0.35s ease, background 0.35s ease;
            width: clamp(42px, 4.4cqw, 78px);
            height: clamp(42px, 4.4cqw, 78px);
            padding: clamp(5px, 0.48cqw, 9px);
        }

        .tf27-glass-tile:hover {
            animation-play-state: paused !important;
            transform: scale(1.15) translateY(-6px) !important;
            border-color: #fde047 !important;
            background: rgba(255, 255, 255, 0.92) !important;
            box-shadow:
                0 24px 48px -4px rgba(253, 224, 71, 0.38),
                0 0 28px rgba(255, 94, 0, 0.32),
                inset 0 2px 2px #fff !important;
            z-index: 40 !important;
        }

        .tf27-glass-tile svg {
            width: 100%;
            height: 100%;
            display: block;
            transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .tf27-glass-tile:hover svg { transform: scale(1.08) rotate(3deg); }

        .tf27-tile-float-1 { animation: tf27Float1 7.5s cubic-bezier(0.45, 0.05, 0.55, 0.95) infinite; }
        .tf27-tile-float-2 { animation: tf27Float2 8.8s cubic-bezier(0.42, 0, 0.58, 1) 0.5s infinite; }
        .tf27-tile-float-3 { animation: tf27Float3 7.0s cubic-bezier(0.45, 0.05, 0.55, 0.95) 1.0s infinite; }
        .tf27-tile-float-4 { animation: tf27Float4 9.2s cubic-bezier(0.42, 0, 0.58, 1) 1.4s infinite; }
        .tf27-tile-float-5 { animation: tf27Float5 8.0s cubic-bezier(0.45, 0.05, 0.55, 0.95) 0.8s infinite; }
        .tf27-tile-float-6 { animation: tf27Float6 8.5s cubic-bezier(0.42, 0, 0.58, 1) 1.2s infinite; }

        @keyframes tf27Float1 {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(6px, -12px) rotate(2deg); }
            50% { transform: translate(12px, 6px) rotate(-1.5deg); }
            75% { transform: translate(-6px, 10px) rotate(1deg); }
        }
        @keyframes tf27Float2 {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(-10px, 12px) rotate(-2deg); }
            50% { transform: translate(8px, 10px) rotate(1.5deg); }
            75% { transform: translate(10px, -10px) rotate(-1deg); }
        }
        @keyframes tf27Float3 {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(10px, -10px) rotate(1.8deg); }
            50% { transform: translate(-8px, -12px) rotate(-1.2deg); }
            75% { transform: translate(-10px, 8px) rotate(1.5deg); }
        }
        @keyframes tf27Float4 {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(-12px, -8px) rotate(-2deg); }
            50% { transform: translate(10px, -12px) rotate(2deg); }
            75% { transform: translate(8px, 10px) rotate(-1.5deg); }
        }
        @keyframes tf27Float5 {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(8px, 12px) rotate(1.5deg); }
            50% { transform: translate(-10px, 8px) rotate(-1.8deg); }
            75% { transform: translate(-8px, -10px) rotate(1.2deg); }
        }
        @keyframes tf27Float6 {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(-10px, -10px) rotate(-1.5deg); }
            50% { transform: translate(8px, -12px) rotate(1.8deg); }
            75% { transform: translate(12px, 8px) rotate(-1deg); }
        }
    </style>

    {{-- ==================== DESKTOP & TABLET ==================== --}}
    <div class="hidden md:block">
        <div class="tf27-stage @container">
            {{-- Viền chỉ vàng champagne trên/dưới --}}
            <div class="tf27-gold-rule-top" aria-hidden="true"></div>
            <div class="tf27-gold-rule-bottom" aria-hidden="true"></div>

            {{-- Định nghĩa SVG dùng chung cho Hoa Mai, Hoa Đào & Cánh hoa rời --}}
            <svg width="0" height="0" style="position: absolute; pointer-events: none;" aria-hidden="true">
                <defs>
                    <radialGradient id="tf27MaiGrad" cx="50%" cy="40%" r="60%">
                        <stop offset="0%" stop-color="#FFF7B2"/>
                        <stop offset="55%" stop-color="#FACC15"/>
                        <stop offset="100%" stop-color="#EAB308"/>
                    </radialGradient>
                    <radialGradient id="tf27DaoGrad" cx="50%" cy="35%" r="65%">
                        <stop offset="0%" stop-color="#FFF1F5"/>
                        <stop offset="52%" stop-color="#F9A8D4"/>
                        <stop offset="100%" stop-color="#F472B6"/>
                    </radialGradient>
                    <symbol id="tf27-mai-flower" viewBox="0 0 32 32">
                        <g fill="url(#tf27MaiGrad)">
                            <ellipse cx="16" cy="8" rx="4.6" ry="5.6"/>
                            <ellipse cx="16" cy="8" rx="4.6" ry="5.6" transform="rotate(72 16 16)"/>
                            <ellipse cx="16" cy="8" rx="4.6" ry="5.6" transform="rotate(144 16 16)"/>
                            <ellipse cx="16" cy="8" rx="4.6" ry="5.6" transform="rotate(216 16 16)"/>
                            <ellipse cx="16" cy="8" rx="4.6" ry="5.6" transform="rotate(288 16 16)"/>
                        </g>
                        <circle cx="16" cy="16" r="2.8" fill="#B45309"/>
                        <g fill="#FEF08A">
                            <circle cx="16" cy="12.2" r="0.9"/><circle cx="19.6" cy="14.8" r="0.9"/>
                            <circle cx="18.2" cy="19.1" r="0.9"/><circle cx="13.8" cy="19.1" r="0.9"/>
                            <circle cx="12.4" cy="14.8" r="0.9"/>
                        </g>
                    </symbol>
                    <symbol id="tf27-dao-flower" viewBox="0 0 32 32">
                        <g fill="url(#tf27DaoGrad)">
                            <path d="M16 14 C12.5 11.5 10.5 7.5 13.8 4.8 C14.9 3.9 15.6 5.2 16 6.2 C16.4 5.2 17.1 3.9 18.2 4.8 C21.5 7.5 19.5 11.5 16 14 Z"/>
                            <path d="M16 14 C12.5 11.5 10.5 7.5 13.8 4.8 C14.9 3.9 15.6 5.2 16 6.2 C16.4 5.2 17.1 3.9 18.2 4.8 C21.5 7.5 19.5 11.5 16 14 Z" transform="rotate(72 16 16)"/>
                            <path d="M16 14 C12.5 11.5 10.5 7.5 13.8 4.8 C14.9 3.9 15.6 5.2 16 6.2 C16.4 5.2 17.1 3.9 18.2 4.8 C21.5 7.5 19.5 11.5 16 14 Z" transform="rotate(144 16 16)"/>
                            <path d="M16 14 C12.5 11.5 10.5 7.5 13.8 4.8 C14.9 3.9 15.6 5.2 16 6.2 C16.4 5.2 17.1 3.9 18.2 4.8 C21.5 7.5 19.5 11.5 16 14 Z" transform="rotate(216 16 16)"/>
                            <path d="M16 14 C12.5 11.5 10.5 7.5 13.8 4.8 C14.9 3.9 15.6 5.2 16 6.2 C16.4 5.2 17.1 3.9 18.2 4.8 C21.5 7.5 19.5 11.5 16 14 Z" transform="rotate(288 16 16)"/>
                        </g>
                        <circle cx="16" cy="16" r="2.4" fill="#BE185D"/>
                        <g fill="#FDE68A">
                            <circle cx="16" cy="12.5" r="0.8"/><circle cx="19.3" cy="15" r="0.8"/>
                            <circle cx="18" cy="18.8" r="0.8"/><circle cx="14" cy="18.8" r="0.8"/>
                            <circle cx="12.7" cy="15" r="0.8"/>
                        </g>
                    </symbol>
                    <symbol id="tf27-mai-petal" viewBox="0 0 24 24">
                        <path d="M12 2 C17 5 19 11 16.2 17 C14.8 19.8 12.6 21.5 12 22 C11.4 21.5 9.2 19.8 7.8 17 C5 11 7 5 12 2 Z" fill="url(#tf27MaiGrad)"/>
                        <path d="M12 5 C11.5 11 11.7 16 12 20" stroke="#FEF9C3" stroke-width="0.8" stroke-linecap="round" opacity="0.65"/>
                    </symbol>
                    <symbol id="tf27-dao-petal" viewBox="0 0 24 24">
                        <path d="M12 21 C8.5 17 5.5 12 7.5 6.8 C8.6 4 10.6 3.5 12 6 C13.4 3.5 15.4 4 16.5 6.8 C18.5 12 15.5 17 12 21 Z" fill="url(#tf27DaoGrad)"/>
                        <path d="M12 8 C12 12 12 16 12 19" stroke="#FFFFFF" stroke-width="0.8" stroke-linecap="round" opacity="0.6"/>
                    </symbol>
                </defs>
            </svg>

            {{-- Chỉ cánh hoa mai vàng & cánh hoa đào hồng rơi nhẹ tự nhiên --}}
            <div class="tf27-petals" aria-hidden="true">
                <span class="tf27-petal tf27-fall-a tf27-p1"><svg><use href="#tf27-mai-petal"/></svg></span>
                <span class="tf27-petal tf27-fall-b tf27-p2"><svg><use href="#tf27-dao-petal"/></svg></span>
                <span class="tf27-petal tf27-fall-a tf27-p3"><svg><use href="#tf27-dao-petal"/></svg></span>
                <span class="tf27-petal tf27-fall-b tf27-p4"><svg><use href="#tf27-mai-petal"/></svg></span>
                <span class="tf27-petal tf27-fall-a tf27-p5"><svg><use href="#tf27-mai-petal"/></svg></span>
                <span class="tf27-petal tf27-fall-b tf27-p6"><svg><use href="#tf27-dao-petal"/></svg></span>
                <span class="tf27-petal tf27-fall-a tf27-p7"><svg><use href="#tf27-mai-petal"/></svg></span>
                <span class="tf27-petal tf27-fall-b tf27-p8"><svg><use href="#tf27-dao-petal"/></svg></span>
                <span class="tf27-petal tf27-fall-a tf27-p9"><svg><use href="#tf27-dao-petal"/></svg></span>
                <span class="tf27-petal tf27-fall-b tf27-p10"><svg><use href="#tf27-mai-petal"/></svg></span>
                <span class="tf27-petal tf27-fall-a tf27-p11"><svg><use href="#tf27-mai-petal"/></svg></span>
                <span class="tf27-petal tf27-fall-b tf27-p12"><svg><use href="#tf27-mai-petal"/></svg></span>
                <span class="tf27-petal tf27-fall-a tf27-p13"><svg><use href="#tf27-dao-petal"/></svg></span>
                <span class="tf27-petal tf27-fall-b tf27-p14"><svg><use href="#tf27-mai-petal"/></svg></span>
            </div>

            {{-- Mũi tên chuyển slide tinh tế (hiện khi hover) --}}
            <button type="button" @click="prevSlide(); startAutoplay()" class="tf27-nav-btn tf27-nav-prev" aria-label="Slide trước">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
            </button>
            <button type="button" @click="nextSlide(); startAutoplay()" class="tf27-nav-btn tf27-nav-next" aria-label="Slide tiếp theo">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
            </button>

            <div class="relative w-full h-full">

                {{-- ==================== SLIDE 1: PHÁT TRIỂN PHẦN MỀM VỚI TƯ DUY CHIẾN LƯỢC ==================== --}}
                <div class="tf27-slide"
                     :class="currentSlide === 0 ? 'tf27-slide-active' : ''"
                     :aria-hidden="currentSlide !== 0">

                    <img src="{{ webp_asset('images/banner_tet_2027_final.jpg') }}"
                         alt="Phát triển phần mềm với tư duy chiến lược • Tết 2027 - Truyền Thông Cửu Long"
                         class="tf27-bg"
                         loading="eager"
                         fetchpriority="high"
                         decoding="async"
                         width="1600"
                         height="639">

                    <div class="tf27-scrim" aria-hidden="true"></div>

                    {{-- 6 Nút Kính 3D Chuyển Động Giữ Nguyên Từ Banner Cũ (Slide 1) --}}
                    <a href="{{ route('services.web-app') }}" title="Lập trình Web & Web App chuyên nghiệp" class="tf27-glass-tile tf27-tile-float-1" style="left: 43%; top: 20%;">
                        <svg class="select-none" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="t27s1t1-base" x1="8" y1="8" x2="56" y2="56" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#3B82F6"/><stop offset="50%" stop-color="#2563EB"/><stop offset="100%" stop-color="#1D4ED8"/></linearGradient>
                                <linearGradient id="t27s1t1-gloss" x1="32" y1="8" x2="32" y2="34" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.45"/><stop offset="100%" stop-color="#FFFFFF" stop-opacity="0"/></linearGradient>
                                <filter id="t27s1t1-shadow" x="0" y="0" width="64" height="64" filterUnits="userSpaceOnUse"><feDropShadow dx="0" dy="4" stdDeviation="3" flood-color="#1E3A8A" flood-opacity="0.45"/></filter>
                                <filter id="t27s1t1-glow" x="10" y="10" width="44" height="44" filterUnits="userSpaceOnUse"><feDropShadow dx="0" dy="2" stdDeviation="1.5" flood-color="#000000" flood-opacity="0.25"/></filter>
                            </defs>
                            <rect x="6" y="6" width="52" height="52" rx="15" fill="url(#t27s1t1-base)" filter="url(#t27s1t1-shadow)"/>
                            <rect x="6.75" y="6.75" width="50.5" height="50.5" rx="14.25" stroke="rgba(255,255,255,0.45)" stroke-width="1.5"/>
                            <path d="M 9 20 C 9 13.5 13.5 9 20 9 L 44 9 C 50.5 9 55 13.5 55 20 C 44 26 20 26 9 20 Z" fill="url(#t27s1t1-gloss)"/>
                            <g filter="url(#t27s1t1-glow)">
                                <path d="M 23 23 L 15 32 L 23 41" stroke="#FFFFFF" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M 35 20 L 29 44" stroke="#FFFFFF" stroke-width="4.2" stroke-linecap="round"/>
                                <path d="M 41 23 L 49 32 L 41 41" stroke="#FFFFFF" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/>
                            </g>
                        </svg>
                    </a>

                    <a href="{{ route('services.web-app') }}" title="Điện toán đám mây & Hạ tầng Cloud" class="tf27-glass-tile tf27-tile-float-2" style="left: 51%; top: 10%;">
                        <svg class="select-none" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="t27s1t2-base" x1="8" y1="8" x2="56" y2="56" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#FBBF24"/><stop offset="40%" stop-color="#F97316"/><stop offset="100%" stop-color="#EA580C"/></linearGradient>
                                <linearGradient id="t27s1t2-gloss" x1="32" y1="8" x2="32" y2="34" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.45"/><stop offset="100%" stop-color="#FFFFFF" stop-opacity="0"/></linearGradient>
                                <linearGradient id="t27s1t2-cloud" x1="32" y1="18" x2="32" y2="46" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#FFFFFF"/><stop offset="85%" stop-color="#F8FAFC"/><stop offset="100%" stop-color="#E2E8F0"/></linearGradient>
                                <filter id="t27s1t2-shadow" x="0" y="0" width="64" height="64" filterUnits="userSpaceOnUse"><feDropShadow dx="0" dy="4" stdDeviation="3" flood-color="#C2410C" flood-opacity="0.4"/></filter>
                                <filter id="t27s1t2-cloudshadow" x="10" y="14" width="44" height="38" filterUnits="userSpaceOnUse"><feDropShadow dx="0" dy="3" stdDeviation="2.5" flood-color="#7C2D12" flood-opacity="0.35"/></filter>
                            </defs>
                            <rect x="6" y="6" width="52" height="52" rx="15" fill="url(#t27s1t2-base)" filter="url(#t27s1t2-shadow)"/>
                            <rect x="6.75" y="6.75" width="50.5" height="50.5" rx="14.25" stroke="rgba(255,255,255,0.45)" stroke-width="1.5"/>
                            <path d="M 9 20 C 9 13.5 13.5 9 20 9 L 44 9 C 50.5 9 55 13.5 55 20 C 44 26 20 26 9 20 Z" fill="url(#t27s1t2-gloss)"/>
                            <g filter="url(#t27s1t2-cloudshadow)">
                                <path d="M 23 43 C 18.5 43 15 39.5 15 35 C 15 31.2 17.6 28 21.2 27.2 C 22.4 22.6 26.6 19 31.5 19 C 37 19 41.5 23.2 42.2 28.5 C 45.5 29 48 31.8 48 35.2 C 48 39.5 44.5 43 40.2 43 Z" fill="url(#t27s1t2-cloud)"/>
                                <path d="M 23 27 C 26 22 35 21 39 25 C 36 23 29 23 23 27 Z" fill="#FFFFFF" opacity="0.8"/>
                            </g>
                        </svg>
                    </a>

                    <a href="{{ route('services.media') }}" title="Sản xuất Media, Phim TVC & Video Doanh Nghiệp" class="tf27-glass-tile tf27-tile-float-3" style="left: 60%; top: 6%;">
                        <svg class="select-none" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="t27s1t3-base" x1="8" y1="8" x2="56" y2="56" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#38BDF8"/><stop offset="40%" stop-color="#2563EB"/><stop offset="100%" stop-color="#1D4ED8"/></linearGradient>
                                <linearGradient id="t27s1t3-gloss" x1="32" y1="8" x2="32" y2="34" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.45"/><stop offset="100%" stop-color="#FFFFFF" stop-opacity="0"/></linearGradient>
                                <linearGradient id="t27s1t3-play" x1="24" y1="18" x2="48" y2="44" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#FFFFFF"/><stop offset="100%" stop-color="#F0F9FF"/></linearGradient>
                                <filter id="t27s1t3-shadow" x="0" y="0" width="64" height="64" filterUnits="userSpaceOnUse"><feDropShadow dx="0" dy="4" stdDeviation="3" flood-color="#1E3A8A" flood-opacity="0.45"/></filter>
                                <filter id="t27s1t3-playglow" x="18" y="14" width="34" height="36" filterUnits="userSpaceOnUse"><feDropShadow dx="0" dy="2.5" stdDeviation="2" flood-color="#0F172A" flood-opacity="0.35"/></filter>
                            </defs>
                            <rect x="6" y="6" width="52" height="52" rx="15" fill="url(#t27s1t3-base)" filter="url(#t27s1t3-shadow)"/>
                            <rect x="6.75" y="6.75" width="50.5" height="50.5" rx="14.25" stroke="rgba(255,255,255,0.45)" stroke-width="1.5"/>
                            <path d="M 9 20 C 9 13.5 13.5 9 20 9 L 44 9 C 50.5 9 55 13.5 55 20 C 44 26 20 26 9 20 Z" fill="url(#t27s1t3-gloss)"/>
                            <g filter="url(#t27s1t3-playglow)">
                                <path d="M 26 20.8 C 26 18.8 28.2 17.6 29.9 18.7 L 44.8 28.4 C 46.4 29.5 46.4 31.9 44.8 33 L 29.9 42.7 C 28.2 43.8 26 42.6 26 40.6 Z" fill="url(#t27s1t3-play)"/>
                                <path d="M 27 21.5 L 43.5 31.5 L 27 23.5 Z" fill="#FFFFFF" opacity="0.6"/>
                            </g>
                        </svg>
                    </a>

                    <a href="{{ route('services.index') }}" title="Giải pháp Ứng dụng Trí tuệ nhân tạo (AI)" class="tf27-glass-tile tf27-tile-float-4" style="left: 69.5%; top: 7%;">
                        <svg class="select-none" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="t27s1t4-base" x1="8" y1="8" x2="56" y2="56" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#F59E0B"/><stop offset="45%" stop-color="#EA580C"/><stop offset="100%" stop-color="#C2410C"/></linearGradient>
                                <linearGradient id="t27s1t4-gloss" x1="32" y1="8" x2="32" y2="34" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.45"/><stop offset="100%" stop-color="#FFFFFF" stop-opacity="0"/></linearGradient>
                                <linearGradient id="t27s1t4-gold" x1="16" y1="16" x2="48" y2="48" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#FEF08A"/><stop offset="50%" stop-color="#FBBF24"/><stop offset="100%" stop-color="#D97706"/></linearGradient>
                                <filter id="t27s1t4-shadow" x="0" y="0" width="64" height="64" filterUnits="userSpaceOnUse"><feDropShadow dx="0" dy="4" stdDeviation="3" flood-color="#7C2D12" flood-opacity="0.45"/></filter>
                                <filter id="t27s1t4-chipglow" x="12" y="12" width="40" height="40" filterUnits="userSpaceOnUse"><feDropShadow dx="0" dy="2.5" stdDeviation="2" flood-color="#451A03" flood-opacity="0.4"/></filter>
                            </defs>
                            <rect x="6" y="6" width="52" height="52" rx="15" fill="url(#t27s1t4-base)" filter="url(#t27s1t4-shadow)"/>
                            <rect x="6.75" y="6.75" width="50.5" height="50.5" rx="14.25" stroke="rgba(255,255,255,0.45)" stroke-width="1.5"/>
                            <path d="M 9 20 C 9 13.5 13.5 9 20 9 L 44 9 C 50.5 9 55 13.5 55 20 C 44 26 20 26 9 20 Z" fill="url(#t27s1t4-gloss)"/>
                            <g filter="url(#t27s1t4-chipglow)">
                                <path d="M 26 13 L 26 19 M 38 13 L 38 19" stroke="url(#t27s1t4-gold)" stroke-width="2.6" stroke-linecap="round"/>
                                <path d="M 26 45 L 26 51 M 38 45 L 38 51" stroke="url(#t27s1t4-gold)" stroke-width="2.6" stroke-linecap="round"/>
                                <path d="M 13 26 L 19 26 M 13 38 L 19 38" stroke="url(#t27s1t4-gold)" stroke-width="2.6" stroke-linecap="round"/>
                                <path d="M 45 26 L 51 26 M 45 38 L 51 38" stroke="url(#t27s1t4-gold)" stroke-width="2.6" stroke-linecap="round"/>
                                <rect x="18" y="18" width="28" height="28" rx="6" fill="#7C2D12" stroke="url(#t27s1t4-gold)" stroke-width="1.8"/>
                                <circle cx="22" cy="22" r="1.2" fill="#FDE047"/><circle cx="42" cy="22" r="1.2" fill="#FDE047"/><circle cx="22" cy="42" r="1.2" fill="#FDE047"/><circle cx="42" cy="42" r="1.2" fill="#FDE047"/>
                                <text x="32" y="36.5" font-family="system-ui, -apple-system, sans-serif" font-size="13" font-weight="900" fill="#FFFFFF" text-anchor="middle" letter-spacing="1">AI</text>
                            </g>
                        </svg>
                    </a>

                    <a href="{{ route('services.web-app') }}" title="Bảo mật dữ liệu & An toàn hệ thống" class="tf27-glass-tile tf27-tile-float-5" style="left: 78.5%; top: 12%;">
                        <svg class="select-none" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="t27s1t5-base" x1="8" y1="8" x2="56" y2="56" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#38BDF8"/><stop offset="40%" stop-color="#0284C7"/><stop offset="100%" stop-color="#0369A1"/></linearGradient>
                                <linearGradient id="t27s1t5-gloss" x1="32" y1="8" x2="32" y2="34" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.45"/><stop offset="100%" stop-color="#FFFFFF" stop-opacity="0"/></linearGradient>
                                <linearGradient id="t27s1t5-shield" x1="32" y1="15" x2="32" y2="47" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#FFFFFF"/><stop offset="100%" stop-color="#E0F2FE"/></linearGradient>
                                <filter id="t27s1t5-shadow" x="0" y="0" width="64" height="64" filterUnits="userSpaceOnUse"><feDropShadow dx="0" dy="4" stdDeviation="3" flood-color="#0C4A6E" flood-opacity="0.45"/></filter>
                                <filter id="t27s1t5-shieldglow" x="14" y="14" width="36" height="38" filterUnits="userSpaceOnUse"><feDropShadow dx="0" dy="2.5" stdDeviation="2" flood-color="#082F49" flood-opacity="0.35"/></filter>
                            </defs>
                            <rect x="6" y="6" width="52" height="52" rx="15" fill="url(#t27s1t5-base)" filter="url(#t27s1t5-shadow)"/>
                            <rect x="6.75" y="6.75" width="50.5" height="50.5" rx="14.25" stroke="rgba(255,255,255,0.45)" stroke-width="1.5"/>
                            <path d="M 9 20 C 9 13.5 13.5 9 20 9 L 44 9 C 50.5 9 55 13.5 55 20 C 44 26 20 26 9 20 Z" fill="url(#t27s1t5-gloss)"/>
                            <g filter="url(#t27s1t5-shieldglow)">
                                <path d="M 32 16 C 39 16 44 18 44 18 C 44 31 38 40.5 32 46 C 26 40.5 20 31 20 18 C 20 18 25 16 32 16 Z" fill="url(#t27s1t5-shield)"/>
                                <path d="M 32 18 C 38 18 42 19.5 42 19.5 C 42 30 36.8 38.5 32 43 C 27.2 38.5 22 30 22 19.5 C 22 19.5 26 18 32 18 Z" stroke="#38BDF8" stroke-width="1.2" opacity="0.6"/>
                                <path d="M 28 27 C 28 24.8 29.8 23 32 23 C 34.2 23 36 24.8 36 27 L 36 29 L 28 29 Z" stroke="#0284C7" stroke-width="2" stroke-linecap="round"/>
                                <rect x="27" y="29" width="10" height="8" rx="2" fill="#0284C7"/>
                                <circle cx="32" cy="32.5" r="1.1" fill="#FFFFFF"/>
                                <path d="M 32 33.6 L 32 35.2" stroke="#FFFFFF" stroke-width="1.1" stroke-linecap="round"/>
                            </g>
                        </svg>
                    </a>

                    <a href="{{ route('services.web-app') }}" title="Thiết kế chuẩn Responsive & Đa thiết bị" class="tf27-glass-tile tf27-tile-float-6" style="left: 87%; top: 22%;">
                        <svg class="select-none" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="t27s1t6-base" x1="8" y1="8" x2="56" y2="56" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#38BDF8"/><stop offset="40%" stop-color="#0284C7"/><stop offset="100%" stop-color="#0369A1"/></linearGradient>
                                <linearGradient id="t27s1t6-gloss" x1="32" y1="8" x2="32" y2="34" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.45"/><stop offset="100%" stop-color="#FFFFFF" stop-opacity="0"/></linearGradient>
                                <filter id="t27s1t6-shadow" x="0" y="0" width="64" height="64" filterUnits="userSpaceOnUse"><feDropShadow dx="0" dy="4" stdDeviation="3" flood-color="#0C4A6E" flood-opacity="0.45"/></filter>
                                <filter id="t27s1t6-devglow" x="12" y="16" width="40" height="34" filterUnits="userSpaceOnUse"><feDropShadow dx="0" dy="2.5" stdDeviation="2" flood-color="#082F49" flood-opacity="0.35"/></filter>
                            </defs>
                            <rect x="6" y="6" width="52" height="52" rx="15" fill="url(#t27s1t6-base)" filter="url(#t27s1t6-shadow)"/>
                            <rect x="6.75" y="6.75" width="50.5" height="50.5" rx="14.25" stroke="rgba(255,255,255,0.45)" stroke-width="1.5"/>
                            <path d="M 9 20 C 9 13.5 13.5 9 20 9 L 44 9 C 50.5 9 55 13.5 55 20 C 44 26 20 26 9 20 Z" fill="url(#t27s1t6-gloss)"/>
                            <g filter="url(#t27s1t6-devglow)">
                                <rect x="17" y="19" width="24" height="16" rx="2.5" stroke="#FFFFFF" stroke-width="2.2" fill="#0369A1" fill-opacity="0.3"/>
                                <path d="M 25 35 L 23 41 L 35 41 L 33 35" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <rect x="33" y="24" width="13" height="20" rx="2.5" fill="#FFFFFF"/>
                                <rect x="35" y="26.5" width="9" height="13.5" rx="1" fill="#0284C7"/>
                                <circle cx="39.5" cy="42" r="0.75" fill="#0369A1"/>
                            </g>
                        </svg>
                    </a>

                    <div class="tf27-overlay">
                        <div class="tf27-col tf27-enter">
                            <div class="tf27-tag">
                                <span class="tf27-tag-dot" aria-hidden="true"></span>
                                <span style="font-family: monospace; font-weight: 900; color: #fde047; font-size: clamp(9px, 0.78vw, 12px);">&lt;/&gt;</span>
                                <span class="tf27-tag-text">Phát triển phần mềm &amp; giải pháp số</span>
                            </div>

                            <h1 class="tf27-h1">
                                <span class="tf27-h1-white">Phát triển phần mềm</span>
                                <span class="tf27-h1-gold">với tư duy chiến lược</span>
                            </h1>

                            <p class="tf27-desc">
                                Thiết kế và xây dựng website, Web App cùng hệ thống quản trị theo nhu cầu thực tế, giúp doanh nghiệp số hóa quy trình và kiểm soát hoạt động hiệu quả hơn.
                            </p>

                            <p class="tf27-wish">
                                Xuân 2027 — Kính chúc Quý khách hàng &amp; Đối tác An khang, Thịnh vượng!
                            </p>

                            <div class="tf27-btn-row">
                                <a href="{{ route('contact') }}" class="tf27-btn-primary" title="Bắt đầu dự án">
                                    <span>Bắt đầu dự án</span>
                                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                    </svg>
                                </a>

                                <a href="{{ route('services.index') }}" class="tf27-btn-secondary" title="Xem giải pháp">
                                    <span>Xem giải pháp</span>
                                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ==================== SLIDE 2: BIẾN Ý TƯỞNG THÀNH SẢN PHẨM THỰC TẾ ==================== --}}
                <div class="tf27-slide"
                     :class="currentSlide === 1 ? 'tf27-slide-active' : ''"
                     :aria-hidden="currentSlide !== 1">

                    <img src="{{ webp_asset('images/banner_tet_2027_slide2_red.jpg') }}"
                         alt="Biến Ý Tưởng Thành Sản Phẩm Thực Tế • Tết 2027 - Truyền Thông Cửu Long"
                         class="tf27-bg"
                         loading="lazy"
                         decoding="async"
                         width="1983"
                         height="793">

                    <div class="tf27-scrim" aria-hidden="true"></div>

                    {{-- 5 Nút Kính 3D Chuyển Động Giữ Nguyên Từ Banner Cũ (Slide 2) --}}
                    <a href="{{ route('services.web-app') }}" title="Phát triển Web & Ứng dụng theo yêu cầu" class="tf27-glass-tile tf27-tile-float-1" style="left: 52.5%; top: 14%;">
                        <svg class="select-none" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="t27s2t1-base" x1="8" y1="8" x2="56" y2="56" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#FFA14A"/><stop offset="45%" stop-color="#FF5E00"/><stop offset="100%" stop-color="#C2410C"/></linearGradient>
                                <linearGradient id="t27s2t1-gloss" x1="32" y1="8" x2="32" y2="34" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.45"/><stop offset="100%" stop-color="#FFFFFF" stop-opacity="0"/></linearGradient>
                                <filter id="t27s2t1-shadow" x="0" y="0" width="64" height="64" filterUnits="userSpaceOnUse"><feDropShadow dx="0" dy="4" stdDeviation="3" flood-color="#7C2D12" flood-opacity="0.45"/></filter>
                                <filter id="t27s2t1-glow" x="10" y="10" width="44" height="44" filterUnits="userSpaceOnUse"><feDropShadow dx="0" dy="2" stdDeviation="1.5" flood-color="#000000" flood-opacity="0.25"/></filter>
                            </defs>
                            <rect x="6" y="6" width="52" height="52" rx="15" fill="url(#t27s2t1-base)" filter="url(#t27s2t1-shadow)"/>
                            <rect x="6.75" y="6.75" width="50.5" height="50.5" rx="14.25" stroke="rgba(255,255,255,0.45)" stroke-width="1.5"/>
                            <path d="M 9 20 C 9 13.5 13.5 9 20 9 L 44 9 C 50.5 9 55 13.5 55 20 C 44 26 20 26 9 20 Z" fill="url(#t27s2t1-gloss)"/>
                            <g filter="url(#t27s2t1-glow)">
                                <path d="M 23 23 L 15 32 L 23 41" stroke="#FFFFFF" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M 35 20 L 29 44" stroke="#FFFFFF" stroke-width="4.2" stroke-linecap="round"/>
                                <path d="M 41 23 L 49 32 L 41 41" stroke="#FFFFFF" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round"/>
                            </g>
                        </svg>
                    </a>

                    <a href="{{ route('services.web-app') }}" title="Điện toán đám mây & Lưu trữ an toàn" class="tf27-glass-tile tf27-tile-float-2" style="left: 60.5%; top: 7%;">
                        <svg class="select-none" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="t27s2t2-base" x1="8" y1="8" x2="56" y2="56" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#FDE047"/><stop offset="40%" stop-color="#F59E0B"/><stop offset="100%" stop-color="#EA580C"/></linearGradient>
                                <linearGradient id="t27s2t2-gloss" x1="32" y1="8" x2="32" y2="34" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.45"/><stop offset="100%" stop-color="#FFFFFF" stop-opacity="0"/></linearGradient>
                                <linearGradient id="t27s2t2-cloud" x1="32" y1="18" x2="32" y2="46" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#FFFFFF"/><stop offset="85%" stop-color="#FFFBEB"/><stop offset="100%" stop-color="#FEF3C7"/></linearGradient>
                                <filter id="t27s2t2-shadow" x="0" y="0" width="64" height="64" filterUnits="userSpaceOnUse"><feDropShadow dx="0" dy="4" stdDeviation="3" flood-color="#7C2D12" flood-opacity="0.4"/></filter>
                                <filter id="t27s2t2-cloudshadow" x="10" y="14" width="44" height="38" filterUnits="userSpaceOnUse"><feDropShadow dx="0" dy="3" stdDeviation="2.5" flood-color="#451A03" flood-opacity="0.35"/></filter>
                            </defs>
                            <rect x="6" y="6" width="52" height="52" rx="15" fill="url(#t27s2t2-base)" filter="url(#t27s2t2-shadow)"/>
                            <rect x="6.75" y="6.75" width="50.5" height="50.5" rx="14.25" stroke="rgba(255,255,255,0.45)" stroke-width="1.5"/>
                            <path d="M 9 20 C 9 13.5 13.5 9 20 9 L 44 9 C 50.5 9 55 13.5 55 20 C 44 26 20 26 9 20 Z" fill="url(#t27s2t2-gloss)"/>
                            <g filter="url(#t27s2t2-cloudshadow)">
                                <path d="M 23 43 C 18.5 43 15 39.5 15 35 C 15 31.2 17.6 28 21.2 27.2 C 22.4 22.6 26.6 19 31.5 19 C 37 19 41.5 23.2 42.2 28.5 C 45.5 29 48 31.8 48 35.2 C 48 39.5 44.5 43 40.2 43 Z" fill="url(#t27s2t2-cloud)"/>
                                <path d="M 23 27 C 26 22 35 21 39 25 C 36 23 29 23 23 27 Z" fill="#FFFFFF" opacity="0.8"/>
                            </g>
                        </svg>
                    </a>

                    <a href="{{ route('services.index') }}" title="Tích hợp AI thông minh vào hệ thống" class="tf27-glass-tile tf27-tile-float-4" style="left: 69%; top: 6%;">
                        <svg class="select-none" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="t27s2t3-base" x1="8" y1="8" x2="56" y2="56" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#334155"/><stop offset="50%" stop-color="#1E293B"/><stop offset="100%" stop-color="#0F172A"/></linearGradient>
                                <linearGradient id="t27s2t3-gloss" x1="32" y1="8" x2="32" y2="34" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.35"/><stop offset="100%" stop-color="#FFFFFF" stop-opacity="0"/></linearGradient>
                                <linearGradient id="t27s2t3-gold" x1="16" y1="16" x2="48" y2="48" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#FEF08A"/><stop offset="50%" stop-color="#FBBF24"/><stop offset="100%" stop-color="#D97706"/></linearGradient>
                                <filter id="t27s2t3-shadow" x="0" y="0" width="64" height="64" filterUnits="userSpaceOnUse"><feDropShadow dx="0" dy="4" stdDeviation="3" flood-color="#020617" flood-opacity="0.6"/></filter>
                                <filter id="t27s2t3-chipglow" x="12" y="12" width="40" height="40" filterUnits="userSpaceOnUse"><feDropShadow dx="0" dy="2.5" stdDeviation="2" flood-color="#000000" flood-opacity="0.5"/></filter>
                            </defs>
                            <rect x="6" y="6" width="52" height="52" rx="15" fill="url(#t27s2t3-base)" filter="url(#t27s2t3-shadow)"/>
                            <rect x="6.75" y="6.75" width="50.5" height="50.5" rx="14.25" stroke="url(#t27s2t3-gold)" stroke-width="1.2" stroke-opacity="0.8"/>
                            <path d="M 9 20 C 9 13.5 13.5 9 20 9 L 44 9 C 50.5 9 55 13.5 55 20 C 44 26 20 26 9 20 Z" fill="url(#t27s2t3-gloss)"/>
                            <g filter="url(#t27s2t3-chipglow)">
                                <path d="M 26 13 L 26 19 M 38 13 L 38 19" stroke="url(#t27s2t3-gold)" stroke-width="2.6" stroke-linecap="round"/>
                                <path d="M 26 45 L 26 51 M 38 45 L 38 51" stroke="url(#t27s2t3-gold)" stroke-width="2.6" stroke-linecap="round"/>
                                <path d="M 13 26 L 19 26 M 13 38 L 19 38" stroke="url(#t27s2t3-gold)" stroke-width="2.6" stroke-linecap="round"/>
                                <path d="M 45 26 L 51 26 M 45 38 L 51 38" stroke="url(#t27s2t3-gold)" stroke-width="2.6" stroke-linecap="round"/>
                                <rect x="18" y="18" width="28" height="28" rx="6" fill="#0F172A" stroke="url(#t27s2t3-gold)" stroke-width="1.8"/>
                                <circle cx="22" cy="22" r="1.2" fill="#FDE047"/><circle cx="42" cy="22" r="1.2" fill="#FDE047"/><circle cx="22" cy="42" r="1.2" fill="#FDE047"/><circle cx="42" cy="42" r="1.2" fill="#FDE047"/>
                                <text x="32" y="36.5" font-family="system-ui, -apple-system, sans-serif" font-size="13" font-weight="900" fill="url(#t27s2t3-gold)" text-anchor="middle" letter-spacing="1">AI</text>
                            </g>
                        </svg>
                    </a>

                    <a href="{{ route('services.web-app') }}" title="Bảo mật dữ liệu tuyệt đối" class="tf27-glass-tile tf27-tile-float-5" style="left: 77.5%; top: 10%;">
                        <svg class="select-none" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="t27s2t4-base" x1="8" y1="8" x2="56" y2="56" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#FF8C38"/><stop offset="40%" stop-color="#FF5E00"/><stop offset="100%" stop-color="#C2410C"/></linearGradient>
                                <linearGradient id="t27s2t4-gloss" x1="32" y1="8" x2="32" y2="34" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.45"/><stop offset="100%" stop-color="#FFFFFF" stop-opacity="0"/></linearGradient>
                                <linearGradient id="t27s2t4-shield" x1="32" y1="15" x2="32" y2="47" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#FFFFFF"/><stop offset="100%" stop-color="#FFF7ED"/></linearGradient>
                                <filter id="t27s2t4-shadow" x="0" y="0" width="64" height="64" filterUnits="userSpaceOnUse"><feDropShadow dx="0" dy="4" stdDeviation="3" flood-color="#7C2D12" flood-opacity="0.45"/></filter>
                                <filter id="t27s2t4-shieldglow" x="14" y="14" width="36" height="38" filterUnits="userSpaceOnUse"><feDropShadow dx="0" dy="2.5" stdDeviation="2" flood-color="#451A03" flood-opacity="0.35"/></filter>
                            </defs>
                            <rect x="6" y="6" width="52" height="52" rx="15" fill="url(#t27s2t4-base)" filter="url(#t27s2t4-shadow)"/>
                            <rect x="6.75" y="6.75" width="50.5" height="50.5" rx="14.25" stroke="rgba(255,255,255,0.45)" stroke-width="1.5"/>
                            <path d="M 9 20 C 9 13.5 13.5 9 20 9 L 44 9 C 50.5 9 55 13.5 55 20 C 44 26 20 26 9 20 Z" fill="url(#t27s2t4-gloss)"/>
                            <g filter="url(#t27s2t4-shieldglow)">
                                <path d="M 32 16 C 39 16 44 18 44 18 C 44 31 38 40.5 32 46 C 26 40.5 20 31 20 18 C 20 18 25 16 32 16 Z" fill="url(#t27s2t4-shield)"/>
                                <path d="M 32 18 C 38 18 42 19.5 42 19.5 C 42 30 36.8 38.5 32 43 C 27.2 38.5 22 30 22 19.5 C 22 19.5 26 18 32 18 Z" stroke="#FB923C" stroke-width="1.2" opacity="0.6"/>
                                <path d="M 28 27 C 28 24.8 29.8 23 32 23 C 34.2 23 36 24.8 36 27 L 36 29 L 28 29 Z" stroke="#EA580C" stroke-width="2" stroke-linecap="round"/>
                                <rect x="27" y="29" width="10" height="8" rx="2" fill="#EA580C"/>
                                <circle cx="32" cy="32.5" r="1.1" fill="#FFFFFF"/>
                                <path d="M 32 33.6 L 32 35.2" stroke="#FFFFFF" stroke-width="1.1" stroke-linecap="round"/>
                            </g>
                        </svg>
                    </a>

                    <a href="{{ route('services.web-app') }}" title="Ứng dụng di động iOS & Android" class="tf27-glass-tile tf27-tile-float-6" style="left: 86%; top: 16%;">
                        <svg class="select-none" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="t27s2t5-base" x1="8" y1="8" x2="56" y2="56" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#FBBF24"/><stop offset="40%" stop-color="#FF7A18"/><stop offset="100%" stop-color="#EA580C"/></linearGradient>
                                <linearGradient id="t27s2t5-gloss" x1="32" y1="8" x2="32" y2="34" gradientUnits="userSpaceOnUse"><stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.45"/><stop offset="100%" stop-color="#FFFFFF" stop-opacity="0"/></linearGradient>
                                <filter id="t27s2t5-shadow" x="0" y="0" width="64" height="64" filterUnits="userSpaceOnUse"><feDropShadow dx="0" dy="4" stdDeviation="3" flood-color="#7C2D12" flood-opacity="0.45"/></filter>
                                <filter id="t27s2t5-phoneglow" x="18" y="12" width="28" height="40" filterUnits="userSpaceOnUse"><feDropShadow dx="0" dy="2.5" stdDeviation="2" flood-color="#451A03" flood-opacity="0.35"/></filter>
                            </defs>
                            <rect x="6" y="6" width="52" height="52" rx="15" fill="url(#t27s2t5-base)" filter="url(#t27s2t5-shadow)"/>
                            <rect x="6.75" y="6.75" width="50.5" height="50.5" rx="14.25" stroke="rgba(255,255,255,0.45)" stroke-width="1.5"/>
                            <path d="M 9 20 C 9 13.5 13.5 9 20 9 L 44 9 C 50.5 9 55 13.5 55 20 C 44 26 20 26 9 20 Z" fill="url(#t27s2t5-gloss)"/>
                            <g filter="url(#t27s2t5-phoneglow)">
                                <rect x="23" y="15" width="18" height="34" rx="4" fill="#FFFFFF"/>
                                <rect x="24.5" y="17.5" width="15" height="29" rx="2.5" fill="#C2410C"/>
                                <rect x="29" y="19" width="6" height="1.8" rx="0.9" fill="#FFFFFF"/>
                                <rect x="28.5" y="44" width="7" height="1" rx="0.5" fill="#FFFFFF" opacity="0.8"/>
                            </g>
                        </svg>
                    </a>

                    <div class="tf27-overlay tf27-overlay-s2">
                        <div class="tf27-col tf27-enter">
                            <div class="tf27-tag">
                                <span class="tf27-tag-dot" aria-hidden="true"></span>
                                <span style="font-family: monospace; font-weight: 900; color: #fde047; font-size: clamp(9px, 0.78vw, 12px);">&lt;/&gt;</span>
                                <span class="tf27-tag-text">Lập trình • Phát triển phần mềm • Ứng dụng</span>
                            </div>

                            <h2 class="tf27-h1">
                                <span class="tf27-h1-white">Biến Ý Tưởng Thành</span>
                                <span class="tf27-h1-gold">Sản Phẩm Thực Tế</span>
                            </h2>

                            <p class="tf27-desc">
                                Chúng tôi cung cấp giải pháp lập trình web, mobile app và hệ thống phần mềm theo yêu cầu, giúp doanh nghiệp tối ưu quy trình, nâng cao hiệu suất và bứt phá trong kỷ nguyên số.
                            </p>

                            <p class="tf27-wish">
                                Chúc Mừng Năm Mới 2027 — Vạn sự hanh thông, bứt phá thành công!
                            </p>

                            <div class="tf27-btn-row">
                                <a href="{{ route('contact') }}" class="tf27-btn-primary" title="Bắt đầu dự án">
                                    <span>Bắt đầu dự án</span>
                                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                    </svg>
                                </a>

                                <a href="{{ route('services.index') }}" class="tf27-btn-secondary" title="Xem giải pháp công nghệ">
                                    <span>Xem giải pháp công nghệ</span>
                                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Nút chấm chuyển slide --}}
            <div class="tf27-dots" aria-label="Chuyển slide banner Tết 2027">
                <button type="button" @click="goToSlide(0)" class="tf27-dot" :class="currentSlide === 0 ? 'tf27-dot-active' : 'tf27-dot-inactive'" aria-label="Xem Slide 1"></button>
                <button type="button" @click="goToSlide(1)" class="tf27-dot" :class="currentSlide === 1 ? 'tf27-dot-active' : 'tf27-dot-inactive'" aria-label="Xem Slide 2"></button>
            </div>
        </div>

        {{-- Thanh 5 tính năng liền mạch sát đáy banner (khớp đúng nội dung banner cũ theo từng slide) --}}
        <div class="tf27-bottom-bar">
            <div x-show="currentSlide === 0" class="tf27-bottom-grid">
                <a href="{{ route('services.index') }}" class="tf27-bottom-item" title="Xem giải pháp Tư duy chiến lược">
                    <div class="tf27-bottom-icon"><span style="font-family: monospace; font-weight: 900; font-size: clamp(9px, 0.78vw, 12.5px);">&lt;/&gt;</span></div>
                    <div class="min-w-0">
                        <div class="tf27-bottom-title">Tư duy chiến lược</div>
                        <div class="tf27-bottom-sub">Số hóa quy trình thực tế</div>
                    </div>
                </a>
                <a href="{{ route('services.web-app') }}" class="tf27-bottom-item" title="Xem giải pháp Website & Web App">
                    <div class="tf27-bottom-icon">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                    </div>
                    <div class="min-w-0">
                        <div class="tf27-bottom-title">Website &amp; Web App</div>
                        <div class="tf27-bottom-sub">Kiến trúc mở, chuẩn SEO</div>
                    </div>
                </a>
                <a href="{{ route('services.media') }}" class="tf27-bottom-item" title="Xem dịch vụ Media In-House">
                    <div class="tf27-bottom-icon">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9A2.25 2.25 0 002.25 7.5v9a2.25 2.25 0 002.25 2.25z" /></svg>
                    </div>
                    <div class="min-w-0">
                        <div class="tf27-bottom-title">Media In-House</div>
                        <div class="tf27-bottom-sub">Sản xuất visual chuẩn mực</div>
                    </div>
                </a>
                <a href="{{ route('services.index') }}" class="tf27-bottom-item" title="Xem giải pháp Tích hợp AI">
                    <div class="tf27-bottom-icon">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 16.5V21m3.75-18v1.5m0 16.5V21m-9-1.5h10.5a2.25 2.25 0 002.25-2.25V5.25a2.25 2.25 0 00-2.25-2.25H6.75A2.25 2.25 0 004.5 5.25v13.5A2.25 2.25 0 006.75 21z" /></svg>
                    </div>
                    <div class="min-w-0">
                        <div class="tf27-bottom-title">Tích hợp AI</div>
                        <div class="tf27-bottom-sub">Tự động hóa thông minh</div>
                    </div>
                </a>
                <a href="{{ route('contact') }}" class="tf27-bottom-item" title="Tư vấn bảo hành & hỗ trợ 24/7">
                    <div class="tf27-bottom-icon">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" /></svg>
                    </div>
                    <div class="min-w-0">
                        <div class="tf27-bottom-title">Đồng hành bền vững</div>
                        <div class="tf27-bottom-sub">Bảo hành &amp; hỗ trợ 24/7</div>
                    </div>
                </a>
            </div>

            <div x-show="currentSlide === 1" x-cloak class="tf27-bottom-grid">
                <a href="{{ route('services.web-app') }}" class="tf27-bottom-item" title="Xem giải pháp Website & Web App">
                    <div class="tf27-bottom-icon"><span style="font-family: monospace; font-weight: 900; font-size: clamp(9px, 0.78vw, 12.5px);">&lt;/&gt;</span></div>
                    <div class="min-w-0">
                        <div class="tf27-bottom-title">Website &amp; Web App</div>
                        <div class="tf27-bottom-sub">Hiệu năng cao, chuẩn SEO</div>
                    </div>
                </a>
                <a href="{{ route('services.web-app') }}" class="tf27-bottom-item" title="Xem giải pháp Mobile App">
                    <div class="tf27-bottom-icon">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" /></svg>
                    </div>
                    <div class="min-w-0">
                        <div class="tf27-bottom-title">Mobile App</div>
                        <div class="tf27-bottom-sub">iOS &amp; Android hiện đại</div>
                    </div>
                </a>
                <a href="{{ route('services.web-app') }}" class="tf27-bottom-item" title="Xem dịch vụ Hệ thống phần mềm">
                    <div class="tf27-bottom-icon">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15a4.5 4.5 0 004.5 4.5H18a3.75 3.75 0 001.332-7.257 3 3 0 00-3.758-3.848 5.25 5.25 0 00-10.233 2.33A4.502 4.502 0 002.25 15z" /></svg>
                    </div>
                    <div class="min-w-0">
                        <div class="tf27-bottom-title">Hệ thống phần mềm</div>
                        <div class="tf27-bottom-sub">Tùy chỉnh theo yêu cầu</div>
                    </div>
                </a>
                <a href="{{ route('services.index') }}" class="tf27-bottom-item" title="Xem giải pháp Tích hợp AI">
                    <div class="tf27-bottom-icon">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 16.5V21m3.75-18v1.5m0 16.5V21m-9-1.5h10.5a2.25 2.25 0 002.25-2.25V5.25a2.25 2.25 0 00-2.25-2.25H6.75A2.25 2.25 0 004.5 5.25v13.5A2.25 2.25 0 006.75 21z" /></svg>
                    </div>
                    <div class="min-w-0">
                        <div class="tf27-bottom-title">Tích hợp AI</div>
                        <div class="tf27-bottom-sub">Tự động hóa thông minh</div>
                    </div>
                </a>
                <a href="{{ route('services.web-app') }}" class="tf27-bottom-item" title="Xem giải pháp Bảo mật dữ liệu">
                    <div class="tf27-bottom-icon">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" /></svg>
                    </div>
                    <div class="min-w-0">
                        <div class="tf27-bottom-title">Bảo mật dữ liệu</div>
                        <div class="tf27-bottom-sub">An toàn &amp; ổn định</div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    {{-- ==================== MOBILE (< 768px) ==================== --}}
    <div class="md:hidden w-full" style="background: linear-gradient(180deg, #6B0505 0%, #3F0303 100%); font-family: 'Mulish', sans-serif;">
        {{-- Khung ảnh banner dùng inline style tránh thiếu class Tailwind ở production --}}
        <div style="position: relative; width: 100%; aspect-ratio: 1983 / 793; overflow: hidden; background-color: #6B0505;">
            <div class="tf27-slide" :class="currentSlide === 0 ? 'tf27-slide-active' : ''" :aria-hidden="currentSlide !== 0">
                <img src="{{ webp_asset('images/banner_tet_2027_final.jpg') }}"
                     alt="Phát triển phần mềm với tư duy chiến lược • Tết 2027"
                     style="width: 100%; height: 100%; object-fit: cover; object-position: right center; display: block;"
                     loading="eager" fetchpriority="high" decoding="async" width="1600" height="639">
            </div>
            <div class="tf27-slide" :class="currentSlide === 1 ? 'tf27-slide-active' : ''" :aria-hidden="currentSlide !== 1">
                <img src="{{ webp_asset('images/banner_tet_2027_slide2_red.jpg') }}"
                     alt="Biến Ý Tưởng Thành Sản Phẩm Thực Tế • Tết 2027"
                     style="width: 100%; height: 100%; object-fit: cover; object-position: right center; display: block;"
                     loading="lazy" decoding="async" width="1983" height="793">
            </div>

            {{-- Chấm chuyển slide mobile (inline style đảm bảo hiển thị đúng màu vàng) --}}
            <div style="position: absolute; bottom: 8px; left: 50%; transform: translateX(-50%); display: flex; align-items: center; gap: 6px; z-index: 20; background: rgba(28, 4, 4, 0.65); padding: 4px 8px; border-radius: 9999px; border: 1px solid rgba(253, 224, 71, 0.3);">
                <button type="button" @click="goToSlide(0)" aria-label="Slide 1"
                        style="height: 6px; border-radius: 9999px; border: none; padding: 0; transition: all 0.3s ease;"
                        :style="currentSlide === 0 ? 'width: 22px; background: #fde047;' : 'width: 6px; background: rgba(255,255,255,0.6);'"></button>
                <button type="button" @click="goToSlide(1)" aria-label="Slide 2"
                        style="height: 6px; border-radius: 9999px; border: none; padding: 0; transition: all 0.3s ease;"
                        :style="currentSlide === 1 ? 'width: 22px; background: #fde047;' : 'width: 6px; background: rgba(255,255,255,0.6);'"></button>
            </div>
        </div>

        {{-- Viền chỉ vàng mảnh ngăn ảnh và nội dung --}}
        <div style="height: 2px; background: linear-gradient(90deg, rgba(253,224,71,0.1) 0%, rgba(253,224,71,0.8) 50%, rgba(253,224,71,0.1) 100%);"></div>

        <div style="padding: 18px 16px 20px;">
            <div x-show="currentSlide === 0" style="display: flex; flex-direction: column; gap: 10px;">
                <div style="display: inline-flex; align-items: center; gap: 7px; padding: 5px 12px; border-radius: 9999px; background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(253, 224, 71, 0.65); align-self: flex-start;">
                    <span style="width: 6px; height: 6px; border-radius: 9999px; background: #fde047; flex-shrink: 0; box-shadow: 0 0 6px #fde047;"></span>
                    <span style="font-size: 10px; font-weight: 800; color: #fef08a; text-transform: uppercase; letter-spacing: 0.05em; line-height: 1.2;">&lt;/&gt; Phát triển phần mềm &amp; giải pháp số</span>
                </div>

                <h2 style="margin: 0; font-size: 25px; font-weight: 900; line-height: 1.2; color: #ffffff; letter-spacing: -0.02em;">
                    Phát triển phần mềm
                    <span style="display: block; margin-top: 2px; color: #fde047;">với tư duy chiến lược</span>
                </h2>

                <p style="margin: 0; font-size: 13px; line-height: 1.6; color: rgba(255, 248, 235, 0.92); font-weight: 500;">
                    Thiết kế và xây dựng website, Web App cùng hệ thống quản trị theo nhu cầu thực tế, giúp doanh nghiệp số hóa quy trình và kiểm soát hoạt động hiệu quả hơn.
                </p>

                <p style="margin: 0; padding-left: 10px; border-left: 2.5px solid #fde047; font-size: 12px; font-weight: 700; font-style: italic; line-height: 1.45; color: #fef08a;">
                    Xuân 2027 — Kính chúc Quý khách hàng &amp; Đối tác An khang, Thịnh vượng!
                </p>
            </div>

            <div x-show="currentSlide === 1" x-cloak style="display: flex; flex-direction: column; gap: 10px;">
                <div style="display: inline-flex; align-items: center; gap: 7px; padding: 5px 12px; border-radius: 9999px; background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(253, 224, 71, 0.65); align-self: flex-start;">
                    <span style="width: 6px; height: 6px; border-radius: 9999px; background: #fde047; flex-shrink: 0; box-shadow: 0 0 6px #fde047;"></span>
                    <span style="font-size: 10px; font-weight: 800; color: #fef08a; text-transform: uppercase; letter-spacing: 0.05em; line-height: 1.2;">&lt;/&gt; Lập trình • Phát triển phần mềm • Ứng dụng</span>
                </div>

                <h2 style="margin: 0; font-size: 25px; font-weight: 900; line-height: 1.2; color: #ffffff; letter-spacing: -0.02em;">
                    Biến Ý Tưởng Thành
                    <span style="display: block; margin-top: 2px; color: #fde047;">Sản Phẩm Thực Tế</span>
                </h2>

                <p style="margin: 0; font-size: 13px; line-height: 1.6; color: rgba(255, 248, 235, 0.92); font-weight: 500;">
                    Chúng tôi cung cấp giải pháp lập trình web, mobile app và hệ thống phần mềm theo yêu cầu, giúp doanh nghiệp tối ưu quy trình, nâng cao hiệu suất và bứt phá trong kỷ nguyên số.
                </p>

                <p style="margin: 0; padding-left: 10px; border-left: 2.5px solid #fde047; font-size: 12px; font-weight: 700; font-style: italic; line-height: 1.45; color: #fef08a;">
                    Chúc Mừng Năm Mới 2027 — Vạn sự hanh thông, bứt phá thành công!
                </p>
            </div>

            <div style="display: flex; align-items: center; gap: 10px; margin-top: 14px;">
                <a href="{{ route('contact') }}"
                   style="flex: 1; padding: 12px 14px; border-radius: 12px; background: linear-gradient(135deg, #FEF08A 0%, #FBBF24 55%, #F59E0B 100%); color: #450A0A; font-weight: 900; font-size: 12.5px; display: flex; align-items: center; justify-content: center; gap: 6px; text-decoration: none; box-shadow: 0 6px 16px rgba(0,0,0,0.3);">
                    <span>Bắt đầu dự án</span>
                    <svg style="width: 15px; height: 15px; flex-shrink: 0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
                <a href="{{ route('services.index') }}"
                   style="flex: 1; padding: 11px 14px; border-radius: 12px; background: rgba(255, 255, 255, 0.14); border: 1.5px solid rgba(255, 255, 255, 0.65); color: #FFFFFF; font-weight: 700; font-size: 12.5px; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                    <span>Xem giải pháp</span>
                </a>
            </div>
        </div>
    </div>
</section>
