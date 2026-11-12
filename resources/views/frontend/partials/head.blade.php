<meta charset="utf-8">
<title>@yield('title', 'Hotelier Pacific — Hệ Thống Đặt Phòng Khách Sạn Trực Tuyến')</title>
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#0F172B">
<meta content="Khách sạn, Đặt phòng trực tuyến, Hotelier, Pacific Hotel" name="keywords">
<meta content="Hệ thống đặt phòng khách sạn và khu nghỉ dưỡng trực tuyến theo thời gian thực" name="description">
<script>document.documentElement.classList.add('js');</script>

<!-- Favicon -->
<link href="{{ asset('hotelier/img/carousel-1.jpg') }}" rel="icon">

<!-- Google Web Fonts (Pinned from New folder (8): Heebo & Montserrat) -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Icon Font Stylesheet -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/v4-shims.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

<!-- Libraries Stylesheet -->
<link href="{{ asset('hotelier/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
<link href="{{ asset('hotelier/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}" rel="stylesheet" />

<!-- Customized Bootstrap Stylesheet (Hotelier) -->
<link href="{{ asset('hotelier/css/bootstrap.min.css') }}" rel="stylesheet">

<!-- Template Stylesheet (Hotelier) -->
<link href="{{ asset('hotelier/css/style.css') }}" rel="stylesheet">

<style>
    /* ==========================================================================
       HOTELIER TEMPLATE + TASTESKILL v2 + IMPECCABLE + HALLMARK CRAFT LAYER
       Pinned Palette: --primary: #FEA116 | --light: #F1F8FF | --dark: #0F172B
       Pinned Typefaces: 'Heebo' (body/UI) & 'Montserrat' (display/headings)
       Zero-Slop House Rules: Tone-stepped surfaces, >= 4.5:1 WCAG contrast,
       5-step type scale, >= 14px minimum text size, choreographed motion.
       ========================================================================== */
    :root {
        --primary: #FEA116;
        --primary-hover: #e58e0d;
        --primary-on-light: #B45309;
        --primary-icon: #D97706;
        --light: #F1F8FF;
        --dark: #0F172B;
        --field-1: #0F172B;
        --surface: #E2EEF9;
        --surface-light: #FFFFFF;
        --ink: #0F172B;
        --body-ink: #1E293B;
        --muted: #475569;
        --success-ink: #15803d;
        --danger-ink: #b91c1c;

        /* 5-Step Type Scale (Taste-Skill type.md) */
        --step-small: 14px;
        --step-body: 16px;
        --step-lead: 20px;
        --step-head: 32px;
        --step-display: 48px;

        /* Emil Kowalski (animate) + Taste-Skill Motion Tokens */
        --ease-out: cubic-bezier(0.23, 1, 0.32, 1);
        --ease-expo: cubic-bezier(0.16, 1, 0.3, 1);
        --ease-in-out: cubic-bezier(0.77, 0, 0.175, 1);
        --ease-drawer: cubic-bezier(0.32, 0.72, 0, 1);
        --ease-soft: cubic-bezier(0.33, 1, 0.68, 1);
        --t-press: 140ms;
        --t-hover: 200ms;
        --t-reveal: 750ms;
    }

    @media (max-width: 991.98px) {
        :root {
            --step-head: 28px;
            --step-display: 36px;
        }
    }

    @media (max-width: 575.98px) {
        :root {
            --step-head: 24px;
            --step-display: 28px;
        }
    }

    /* Impeccable Craft Floor: Browser Surfaces */
    ::selection {
        background-color: var(--primary);
        color: var(--dark);
    }

    html {
        scroll-behavior: smooth;
        accent-color: var(--primary);
    }

    :focus-visible {
        outline: 2px solid var(--primary) !important;
        outline-offset: 2px !important;
    }

    body {
        font-family: 'Heebo', sans-serif;
        font-size: var(--step-body) !important;
        background-color: var(--light);
        color: var(--body-ink);
        line-height: 1.6;
        -webkit-font-smoothing: antialiased;
        text-rendering: optimizeLegibility;
    }

    /* Typography Polish (Taste-Skill type.md + Impeccable craft-floor.md) */
    h1, .h1, h2, .h2, h3, .h3, h4, .h4, h5, .h5, h6, .h6 {
        font-family: 'Montserrat', sans-serif;
        color: var(--dark);
        letter-spacing: -0.02em;
        line-height: 1.15;
        hyphens: none;
    }

    h1, .h1, .display-3 {
        font-size: var(--step-display) !important;
        font-weight: 700 !important;
        line-height: 1.1 !important;
        letter-spacing: -0.025em !important;
    }

    h2, .h2 {
        font-size: var(--step-head) !important;
        font-weight: 700 !important;
        line-height: 1.18 !important;
    }

    h3, .h3, h4, .h4, h5, .h5, h6, .h6 {
        font-size: var(--step-lead) !important;
        font-weight: 600 !important;
        line-height: 1.3 !important;
    }

    p, li, td, th {
        font-size: var(--step-body) !important;
        line-height: 1.6 !important;
    }

    /* Enforce >= 14px minimum readable font size everywhere */
    small, .small, .badge, label, .form-label, .nav-link, .dropdown-item, .btn, .btn-sm, .facility-pill, .breadcrumb-item, .footer .btn.btn-link, .footer .copyright {
        font-size: var(--step-small) !important;
        line-height: 1.45 !important;
    }

    a {
        text-decoration: none;
        transition: color var(--t-hover) ease;
    }

    .tabular-nums {
        font-variant-numeric: tabular-nums;
    }

    /* Taste-Skill House Rules: Zero shadows at rest, zero gradients, zero 1px outlines/hairlines */
    *, *::before, *::after,
    .shadow, .shadow-sm, .shadow-lg { /* taste-skill-ignore */
        box-shadow: none !important; /* taste-skill-ignore */
        text-shadow: none !important; /* taste-skill-ignore */
    }

    .border, .border-top, .border-bottom, .border-start, .border-end,
    .card, .card-header, .card-footer, .room-item, .room-card, .service-item, .service-icon,
    .newsletter, .newsletter div, .footer .copyright, .footer .footer-menu a, .footer .btn.btn-social,
    .hotelier-double-frame, .hotelier-double-frame-inner, .booking-stepper, .live-estimate-strip, .live-estimate-pill,
    .facility-pill, .calendar-cell, hr, .dropdown-divider {
        border: 0 !important;
        background-image: none !important;
    }

    hr, .dropdown-divider {
        height: 0 !important;
        margin: 8px 0 !important;
    }

    /* Remove CSS pseudo-element hairlines from Hotelier .section-title */
    .section-title::before,
    .section-title::after {
        display: none !important;
        content: none !important;
    }

    /* Replace gradients on .video and .testimonial with flat scrim + real image */
    .video {
        background: url("{{ asset('hotelier/img/video.jpg') }}") center center / cover no-repeat !important;
    }

    .testimonial {
        background: #0F172B !important;
    }

    /* High-Contrast Colour Roles (WCAG >= 4.5:1 everywhere) */
    .text-primary {
        color: var(--primary-on-light) !important;
    }

    i.text-primary,
    .fa.text-primary,
    .fas.text-primary,
    .far.text-primary,
    .fab.text-primary,
    .bi.text-primary {
        color: var(--primary-icon) !important;
    }

    .bg-dark .text-primary,
    .navbar-dark .text-primary,
    .footer .text-primary,
    .carousel-caption .text-primary,
    .page-header .text-primary,
    .page-header .breadcrumb-item a,
    .editorial-hero .text-primary,
    .hero-corner-card-bar .text-primary,
    .bg-dark i.text-primary,
    .navbar-dark i.text-primary,
    .footer i.text-primary,
    .editorial-hero i.text-primary {
        color: var(--primary) !important;
    }

    .page-header .breadcrumb-item + .breadcrumb-item::before {
        color: #CBD5E1 !important;
    }

    .booking {
        margin-top: 0 !important;
    }

    /* Prevent flex-wrap rows from sticking together when wrapping */
    .d-flex.flex-wrap {
        gap: 10px 16px;
    }

    /* Spacious Two-Tier Hospitality Header (Utility Topbar + Airy 4-Link Main Navbar) */
    .header-utility-bar {
        background-color: #FFFFFF;
        color: var(--dark);
        padding: 8px 0;
    }

    .header-utility-link {
        color: var(--dark) !important;
        font-weight: 500;
        padding: 4px 10px;
        border-radius: 3px;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
    }

    .header-utility-link:hover,
    .header-utility-link.active {
        background-color: var(--light);
        color: var(--primary-on-light) !important;
    }

    @media (min-width: 992px) {
        .navbar-dark .navbar-nav {
            align-items: center;
            gap: 28px;
        }
        .navbar-dark .navbar-nav .nav-link {
            margin-right: 0 !important;
            padding: 22px 4px !important;
            white-space: nowrap !important;
            font-weight: 600 !important;
            text-transform: none !important;
            font-size: var(--step-body) !important;
            letter-spacing: 0 !important;
        }
    }

    .header-cta-btn {
        white-space: nowrap !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 12px 24px !important;
        border-radius: 3px !important;
        text-transform: none !important;
    }

    .bg-primary {
        background-color: var(--primary) !important;
        color: var(--dark) !important;
    }

    .bg-primary h1, .bg-primary h2, .bg-primary h3, .bg-primary h4, .bg-primary h5, .bg-primary h6,
    .bg-primary p, .bg-primary a, .bg-primary span, .bg-primary small, .bg-primary .text-white {
        color: var(--dark) !important;
    }

    /* Differentiate category/status badges from primary CTA buttons */
    .badge.bg-primary,
    .badge-primary {
        background-color: #FEF3C7 !important;
        color: #78350F !important;
        font-weight: 700 !important;
        letter-spacing: 0;
    }

    .badge.bg-primary i,
    .badge-primary i {
        color: #B45309 !important;
    }

    .text-muted, .text-body, .text-secondary {
        color: var(--muted) !important;
    }

    .bg-dark .text-white-50 {
        color: #CBD5E1 !important;
    }

    /* Tactile Controls & Button Feedback (High contrast #0F172B on #FEA116 = 9.1:1) */
    .btn {
        font-family: 'Montserrat', sans-serif;
        font-weight: 600 !important;
        text-transform: none !important;
        letter-spacing: 0 !important;
        border: 0 !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: transform var(--t-press) var(--ease-out),
                    background-color var(--t-hover) ease,
                    color var(--t-hover) ease !important;
    }

    .btn:active:not(:disabled) {
        transform: scale(0.97);
    }

    .btn-primary {
        background-color: var(--primary) !important;
        color: var(--dark) !important;
        font-weight: 700 !important;
    }

    .btn-primary:hover, .btn-primary:focus {
        background-color: var(--dark) !important;
        color: var(--primary) !important;
    }

    .btn-primary:hover i, .btn-primary:focus i {
        color: var(--primary) !important;
    }

    .bg-dark .btn-primary:hover,
    .bg-dark .btn-primary:focus,
    .navbar-dark .btn-primary:hover,
    .navbar-dark .btn-primary:focus,
    .editorial-hero .btn-primary:hover,
    .editorial-hero .btn-primary:focus {
        background-color: var(--primary-hover) !important;
        color: var(--dark) !important;
    }

    .bg-dark .btn-primary:hover i,
    .navbar-dark .btn-primary:hover i,
    .editorial-hero .btn-primary:hover i {
        color: var(--dark) !important;
    }

    .btn-dark {
        background-color: var(--dark) !important;
        color: #FFFFFF !important;
    }

    .btn-dark:hover, .btn-dark:focus {
        background-color: #1E293B !important;
        color: var(--primary) !important;
    }

    .btn-secondary {
        background-color: #475569 !important;
        color: #FFFFFF !important;
    }

    .btn-light, .btn-outline-dark, .btn-outline-secondary {
        background-color: var(--surface) !important;
        color: var(--dark) !important;
        border: 0 !important;
    }

    .btn-light:hover, .btn-outline-dark:hover, .btn-outline-secondary:hover {
        background-color: var(--dark) !important;
        color: #FFFFFF !important;
    }

    .bg-dark .btn-light,
    .editorial-hero .btn-light {
        background-color: #FFFFFF !important;
        color: var(--dark) !important;
    }

    .bg-dark .btn-light:hover,
    .editorial-hero .btn-light:hover {
        background-color: var(--primary) !important;
        color: var(--dark) !important;
    }

    .btn-outline-primary {
        background-color: #FEF3C7 !important;
        color: #78350F !important;
        border: 0 !important;
    }

    .btn-outline-primary:hover, .btn-outline-primary:focus {
        background-color: var(--primary) !important;
        color: var(--dark) !important;
    }

    .footer .btn.btn-social {
        background-color: #1E293B !important;
        color: #FFFFFF !important;
    }

    .footer .btn.btn-social:hover {
        background-color: var(--primary) !important;
        color: var(--dark) !important;
    }

    .footer .btn.btn-link {
        display: flex !important;
        justify-content: flex-start !important;
        align-items: center !important;
        width: 100% !important;
        margin-bottom: 10px !important;
        padding: 0 !important;
        color: #CBD5E1 !important;
        font-weight: 400 !important;
        text-align: left !important;
    }

    .footer .btn.btn-link:hover {
        color: var(--primary) !important;
        letter-spacing: 0 !important;
    }

    .newsletter {
        position: relative;
        z-index: 2;
        margin-top: 40px !important;
        margin-bottom: 40px !important;
    }

    .footer {
        margin-top: 0 !important;
        padding-top: 64px !important;
    }

    .app-shell {
        min-height: 100svh;
        background-color: var(--light);
    }

    /* Permitted Form Control Borders (Taste-Skill SKILL.md line 400) */
    input.form-control,
    select.form-select,
    select.form-control,
    textarea.form-control {
        min-height: 46px;
        border: 1px solid #94A3B8 !important;
        background-color: #FFFFFF !important;
        color: var(--dark) !important;
        font-size: var(--step-small) !important;
    }

    textarea.form-control {
        min-height: auto;
    }

    input.form-control:focus,
    select.form-select:focus,
    select.form-control:focus,
    textarea.form-control:focus {
        border-color: var(--dark) !important;
        outline: 2px solid var(--primary) !important;
        outline-offset: 0 !important;
    }

    /* Tone-Stepped Surfaces (No 1px outlines, no shadows) */
    .room-item, .room-card {
        background-color: #FFFFFF !important;
        transition: transform 350ms var(--ease-out);
    }

    @media (min-width: 768px) {
        .room-list-mode .room-item {
            flex-direction: row !important;
            align-items: stretch !important;
        }
        .room-list-mode .room-item > div:first-child {
            display: flex;
            flex-direction: row;
            flex: 1 1 auto;
            min-width: 0;
        }
        .room-list-mode .room-item > div:first-child > .position-relative {
            width: 280px;
            min-width: 280px;
            height: auto !important;
            min-height: 220px;
        }
        .room-list-mode .room-item > div:first-child > .p-4 {
            flex: 1 1 auto;
            padding-bottom: 1rem !important;
        }
        .room-list-mode .room-item > div:last-child {
            width: 220px;
            min-width: 220px;
            background-color: var(--light);
            display: flex !important;
            flex-direction: column !important;
            justify-content: center !important;
            align-items: stretch !important;
            gap: 10px;
            padding: 1.25rem !important;
        }
        .room-list-mode .room-item > div:last-child .d-flex {
            flex-direction: column;
            width: 100%;
        }
        .room-list-mode .room-item > div:last-child .btn {
            width: 100%;
            text-align: center;
        }
    }

    .service-item {
        background-color: #FFFFFF !important;
        color: var(--body-ink) !important;
        transition: transform 350ms var(--ease-out), background-color 250ms ease;
    }

    .service-item .service-icon {
        background-color: var(--light) !important;
    }

    .service-item:hover {
        background-color: var(--dark) !important;
        color: #FFFFFF !important;
    }

    .service-item:hover h5,
    .service-item:hover p,
    .service-item:hover i {
        color: #FFFFFF !important;
    }

    .hotelier-double-frame {
        background-color: var(--surface) !important;
        padding: 8px;
        border-radius: 4px;
    }

    .hotelier-double-frame-inner {
        background-color: #FFFFFF !important;
        padding: 28px;
        border-radius: 3px;
        height: 100%;
    }

    .booking-stepper {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px 16px;
        background-color: #FFFFFF !important;
        padding: 16px 24px;
        border-radius: 4px;
        margin-bottom: 28px;
    }

    .booking-step-item {
        display: inline-flex;
        align-items: center;
        color: var(--muted);
        font-family: 'Montserrat', sans-serif;
        font-size: var(--step-small);
        font-weight: 600;
        padding: 4px 6px;
        white-space: nowrap;
    }

    .booking-step-item .step-num {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: var(--surface);
        color: var(--dark);
        font-weight: 700;
        margin-right: 10px;
        flex-shrink: 0;
    }

    .booking-step-item.active {
        color: var(--dark);
    }

    .booking-step-item.active .step-num {
        background-color: var(--primary);
        color: var(--dark);
    }

    .booking-step-item.completed {
        color: var(--success-ink);
    }

    .booking-step-item.completed .step-num {
        background-color: #15803d;
        color: #FFFFFF;
    }

    .live-estimate-strip {
        margin-top: 16px;
        padding: 14px 18px;
        background-color: var(--light);
        border-radius: 4px;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        color: var(--dark);
    }

    .live-estimate-pill {
        display: inline-flex;
        align-items: center;
        background-color: #FFFFFF;
        color: var(--dark);
        padding: 6px 14px;
        border-radius: 3px;
        font-weight: 600;
    }

    /* Hallmark Floating Feedback Toast (injected dynamically on click) */
    .hallmark-toast {
        position: fixed;
        bottom: 28px;
        left: 50%;
        transform: translateX(-50%);
        background-color: var(--dark);
        color: #FFFFFF;
        padding: 12px 22px;
        border-radius: 4px;
        font-family: 'Montserrat', sans-serif;
        font-size: var(--step-small);
        font-weight: 600;
        z-index: 9999;
    }

    /* Bootstrap 4 -> Bootstrap 5 utility aliases */
    .mr-1 { margin-right: 0.25rem !important; }
    .mr-2 { margin-right: 0.5rem !important; }
    .mr-3 { margin-right: 1rem !important; }
    .mr-4 { margin-right: 1.5rem !important; }
    .ml-1 { margin-left: 0.25rem !important; }
    .ml-2 { margin-left: 0.5rem !important; }
    .ml-3 { margin-left: 1rem !important; }
    .ml-auto { margin-left: auto !important; }
    .mr-auto { margin-right: auto !important; }
    .pl-2 { padding-left: 0.5rem !important; }
    .pl-3 { padding-left: 1rem !important; }
    .pl-4 { padding-left: 1.5rem !important; }
    .pr-2 { padding-right: 0.5rem !important; }
    .pr-3 { padding-right: 1rem !important; }
    .text-right { text-align: right !important; }
    .text-left { text-align: left !important; }
    .font-weight-bold { font-weight: 700 !important; }
    .font-weight-normal { font-weight: 400 !important; }
    .btn-block { display: block; width: 100%; }
    .rounded-lg { border-radius: 0.3rem !important; }

    .form-row {
        display: flex;
        flex-wrap: wrap;
        margin-right: -6px;
        margin-left: -6px;
    }
    .form-row > .col,
    .form-row > [class*="col-"] {
        padding-right: 6px;
        padding-left: 6px;
    }
    .form-group {
        margin-bottom: 1rem;
    }

    /* High-contrast Badges (WCAG >= 4.5:1) */
    .badge-primary { background-color: #FEF3C7 !important; color: #78350F !important; font-weight: 700 !important; }
    .badge-dark { background-color: var(--dark) !important; color: #FFFFFF !important; }
    .badge-success, .bg-success { background-color: #15803d !important; color: #FFFFFF !important; }
    .badge-danger, .bg-danger { background-color: #b91c1c !important; color: #FFFFFF !important; }
    .badge-warning { background-color: #FEF3C7 !important; color: #78350F !important; font-weight: 700 !important; }
    .badge-info { background-color: #0369a1 !important; color: #FFFFFF !important; }
    .badge-secondary { background-color: #334155 !important; color: #FFFFFF !important; }
    .badge-light { background-color: var(--surface) !important; color: var(--dark) !important; }
    .badge-pill { border-radius: 50rem !important; }

    .room-card-img {
        height: 230px;
        background-size: cover;
        background-position: center;
        position: relative;
    }
    .room-badge-price {
        position: absolute;
        bottom: 12px;
        left: 16px;
        background-color: var(--primary);
        color: var(--dark);
        padding: 6px 14px;
        border-radius: 3px;
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }
    .room-badge-avail {
        position: absolute;
        top: 12px;
        right: 12px;
        padding: 5px 11px;
        border-radius: 3px;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }
    .badge-avail-ok {
        background-color: #15803d;
        color: #FFFFFF;
    }
    .badge-avail-out {
        background-color: #b91c1c;
        color: #FFFFFF;
    }
    .facility-pill {
        display: inline-block;
        background-color: var(--light);
        color: var(--dark);
        padding: 5px 12px;
        border-radius: 3px;
        font-weight: 500;
        margin: 0 8px 8px 0;
    }

    .calendar-cell {
        padding: 9px 6px;
        text-align: center;
        font-variant-numeric: tabular-nums;
        border-radius: 3px;
        transition: transform var(--t-press) var(--ease-out), background-color var(--t-hover) ease;
    }
    .calendar-cell.available {
        background-color: var(--light);
        color: var(--dark);
        cursor: pointer;
    }
    .calendar-cell.available:hover,
    .calendar-cell.selected-date {
        background-color: var(--primary);
        color: var(--dark);
        font-weight: 700;
    }
    .calendar-cell.full {
        background-color: #fee2e2;
        color: #991b1b;
    }

    .gallery-thumb-item {
        height: 72px;
        background-size: cover;
        background-position: center;
        cursor: pointer;
        border-radius: 3px;
        opacity: 0.75;
        transition: opacity var(--t-hover) ease;
    }
    .gallery-thumb-item:hover,
    .gallery-thumb-item.active-thumb {
        opacity: 1;
    }

    /* Taste-Skill Choreographed Motion Layer (motion.md Step 9) */
    .page-header {
        min-height: 220px !important;
        margin-bottom: 32px !important;
        background-position: center center !important;
        background-repeat: no-repeat !important;
        background-size: cover !important;
    }

    .page-header-inner {
        min-height: 220px !important;
        padding: 36px 0 !important;
        display: flex;
        align-items: center;
        background: rgba(15, 23, 43, 0.74) !important;
    }

    .page-header .container.pb-5,
    .page-header .container.pb-4 {
        padding-bottom: 0 !important;
    }

    @media (max-width: 767.98px) {
        .container-xxl,
        .container-fluid {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        .container,
        .container-xxl > .container,
        .navbar {
            padding-left: 20px !important;
            padding-right: 20px !important;
        }
    }

    /* Editorial Architectural Components (Direction: The place carries it · hospitality) */
    .editorial-hero {
        position: relative;
        min-height: 560px;
        background-color: var(--dark);
        overflow: clip;
        display: flex;
        align-items: flex-end;
        padding: 64px 0 48px;
    }

    .editorial-hero-media {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0.38;
        z-index: 0;
    }

    .editorial-hero-content {
        position: relative;
        z-index: 2;
        width: 100%;
    }

    .hero-corner-card {
        display: block;
        background-color: var(--dark);
        color: #FFFFFF;
        border-radius: 4px;
        overflow: hidden;
        transition: transform 280ms var(--ease-out);
    }

    .hero-corner-card img {
        width: 100%;
        height: 136px;
        object-fit: cover;
        display: block;
    }

    .hero-corner-card-bar {
        padding: 12px 14px;
        background-color: #16223B;
        color: #FFFFFF;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
    }

    /* Masked Line Rise (references/motion.md) */
    .lines .line {
        display: block;
        overflow: clip;
        padding-bottom: 0.08em;
        margin-bottom: -0.08em;
    }

    /* Touch-safe hover gating (emilkowalski/skills@animate) */
    @media (hover: hover) and (pointer: fine) {
        .room-item:hover,
        .hero-corner-card:hover {
            transform: translateY(-3px);
        }
    }

    @media (prefers-reduced-motion: no-preference) {
        .js [data-line] {
            display: block;
            transform: translateY(20px);
            animation: ts-line-rise 680ms var(--ease-out) var(--d, 0ms) forwards;
        }
        .js [data-load] {
            opacity: 0.01;
            transform: translateY(16px);
            animation: ts-load-rise 560ms var(--ease-out) var(--d, 0ms) forwards;
        }
        .js [data-reveal] {
            opacity: 0.01;
            transform: translateY(18px);
            transition: opacity 520ms var(--ease-out) var(--delay, 0ms), transform 520ms var(--ease-out) var(--delay, 0ms);
        }
        .js [data-reveal].is-in {
            opacity: 1 !important;
            transform: translateY(0) !important;
        }
    }

    @keyframes ts-line-rise {
        from { transform: translateY(20px); }
        to { transform: translateY(0); }
    }

    @keyframes ts-load-rise {
        from { opacity: 0.01; transform: translateY(16px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
            scroll-behavior: auto !important;
        }
    }

    /* Professional Print Voucher Rules (@media print) */
    @media print {
        header,
        nav,
        .navbar,
        .page-header,
        .booking-stepper,
        .newsletter,
        .footer,
        .back-to-top,
        .no-print,
        button.btn,
        a.btn {
            display: none !important;
        }
        body,
        .container-xxl,
        .container {
            background: #FFFFFF !important;
            color: #0F172B !important;
            max-width: 100% !important;
            width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        .js [data-load],
        .js [data-reveal] {
            opacity: 1 !important;
            transform: none !important;
            animation: none !important;
        }
    }
</style>
