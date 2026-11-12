<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('hotelier/lib/easing/easing.min.js') }}"></script>
<script src="{{ asset('hotelier/lib/waypoints/waypoints.min.js') }}"></script>
<script src="{{ asset('hotelier/lib/counterup/counterup.min.js') }}"></script>
<script src="{{ asset('hotelier/lib/owlcarousel/owl.carousel.min.js') }}"></script>
<script src="{{ asset('hotelier/lib/tempusdominus/js/moment.min.js') }}"></script>
<script src="{{ asset('hotelier/lib/tempusdominus/js/moment-timezone.min.js') }}"></script>
<script src="{{ asset('hotelier/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js') }}"></script>

<script>
    window.showHallmarkToast = function (message) {
        var toast = document.getElementById('hallmarkToast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'hallmarkToast';
            toast.className = 'hallmark-toast';
            toast.setAttribute('role', 'status');
            toast.setAttribute('aria-live', 'polite');
            document.body.appendChild(toast);
        }
        toast.textContent = message;
        toast.style.display = 'block';
        clearTimeout(window.__hallmarkToastTimer);
        window.__hallmarkToastTimer = setTimeout(function () {
            if (toast && toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 2600);
    };

    window.copyHotelierCoupon = function (code, btnEl) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(code);
        }
        try {
            sessionStorage.setItem('hotelier_saved_coupon', code);
        } catch (e) {}
        if (btnEl) {
            var origHtml = btnEl.getAttribute('data-orig-html') || btnEl.innerHTML;
            btnEl.setAttribute('data-orig-html', origHtml);
            btnEl.innerHTML = '<i class="fa fa-check me-1"></i>Đã lưu: ' + code;
            setTimeout(function () {
                btnEl.innerHTML = origHtml;
            }, 2200);
        }
        window.showHallmarkToast('Đã lưu mã ưu đãi ' + code + ' — Tự động điền khi đặt phòng!');
    };

    (function ($) {
        "use strict";
        if ($.fn.counterUp) {
            $('[data-toggle="counter-up"]').counterUp({
                delay: 10,
                time: 1400
            });
        }
        if ($.fn.owlCarousel) {
            $(".testimonial-carousel").owlCarousel({
                autoplay: true,
                smartSpeed: 900,
                margin: 25,
                dots: false,
                loop: true,
                nav: true,
                navText: [
                    '<i class="bi bi-arrow-left"></i>',
                    '<i class="bi bi-arrow-right"></i>'
                ],
                responsive: {
                    0: { items: 1 },
                    768: { items: 2 }
                }
            });
        }
    })(jQuery);

    // Taste-Skill IntersectionObserver reveal choreography + Bootstrap 4 data-toggle bridge
    document.addEventListener('DOMContentLoaded', function () {
        var autoLoadSelectors = [
            '.page-header h1',
            '.page-header .breadcrumb',
            '.booking-stepper .booking-step-item'
        ];
        var loadIdx = 0;
        autoLoadSelectors.forEach(function (sel) {
            document.querySelectorAll(sel).forEach(function (el) {
                if (!el.hasAttribute('data-load') && !el.hasAttribute('data-reveal')) {
                    el.setAttribute('data-load', '');
                    el.style.setProperty('--d', (80 + (loadIdx % 6) * 65) + 'ms');
                    loadIdx++;
                }
            });
        });

        var autoRevealSelectors = [
            '.room-item',
            '.service-item',
            '.gallery-thumb-item',
            '.facility-pill',
            '.calendar-cell',
            'form .row.g-3 > div',
            'form .mb-3'
        ];
        var revIdx = 0;
        autoRevealSelectors.forEach(function (sel) {
            document.querySelectorAll(sel).forEach(function (el) {
                if (!el.hasAttribute('data-reveal') && !el.hasAttribute('data-load') && revIdx < 28) {
                    el.setAttribute('data-reveal', '');
                    el.style.setProperty('--delay', ((revIdx % 6) * 45) + 'ms');
                    revIdx++;
                }
            });
        });

        var revealEls = document.querySelectorAll('[data-reveal]');
        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.querySelectorAll('video[autoplay]').forEach(function (v) {
                try { v.pause(); } catch (e) {}
            });
        }
        if (revealEls.length) {
            if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-in');
                            io.unobserve(entry.target);
                        }
                    });
                }, { rootMargin: '0px 0px 6000px 0px', threshold: 0.01 });
                revealEls.forEach(function (el) { io.observe(el); });
            } else {
                revealEls.forEach(function (el) { el.classList.add('is-in'); });
            }
        }

        document.querySelectorAll('[data-toggle]').forEach(function (el) {
            var val = el.getAttribute('data-toggle');
            if (val && val !== 'counter-up' && !el.hasAttribute('data-bs-toggle')) {
                el.setAttribute('data-bs-toggle', val);
            }
        });
        document.querySelectorAll('[data-target]').forEach(function (el) {
            if (!el.hasAttribute('data-bs-target')) {
                el.setAttribute('data-bs-target', el.getAttribute('data-target'));
            }
        });
        document.querySelectorAll('[data-dismiss]').forEach(function (el) {
            if (!el.hasAttribute('data-bs-dismiss')) {
                el.setAttribute('data-bs-dismiss', el.getAttribute('data-dismiss'));
            }
        });

        try {
            var savedCoupon = sessionStorage.getItem('hotelier_saved_coupon');
            var couponInput = document.querySelector('input[name="coupon_code"]');
            if (savedCoupon && couponInput && !couponInput.value) {
                couponInput.value = savedCoupon;
            }
        } catch (e) {}

        var newsletterForm = document.getElementById('hotelierNewsletterForm');
        var newsletterInput = document.getElementById('newsletterEmailOrKeyword');
        var newsletterNotice = document.getElementById('newsletterRewardNotice');
        if (newsletterForm && newsletterInput) {
            newsletterForm.addEventListener('submit', function (e) {
                var val = (newsletterInput.value || '').trim();
                if (!val || val.indexOf('@') !== -1) {
                    e.preventDefault();
                    if (newsletterNotice) {
                        newsletterNotice.classList.remove('d-none');
                    }
                    window.copyHotelierCoupon('WELCOME10', null);
                }
            });
        }
    });

    window.saveRecentBookingLookup = function (bookingCode, contact) {
        if (!bookingCode) return;
        try {
            var codeClean = String(bookingCode).trim().toUpperCase();
            var contactClean = contact ? String(contact).trim() : '';
            var raw = localStorage.getItem('hotelier_recent_bookings');
            var list = raw ? JSON.parse(raw) : [];
            if (!Array.isArray(list)) list = [];
            list = list.filter(function (item) {
                return item && item.code !== codeClean;
            });
            list.unshift({
                code: codeClean,
                contact: contactClean,
                ts: Date.now()
            });
            if (list.length > 5) list = list.slice(0, 5);
            localStorage.setItem('hotelier_recent_bookings', JSON.stringify(list));
        } catch (e) {}
    };

    window.getRecentlyViewedRooms = function () {
        try {
            var raw = localStorage.getItem('hotelier_recently_viewed_rooms');
            var list = raw ? JSON.parse(raw) : [];
            return Array.isArray(list) ? list : [];
        } catch (e) {
            return [];
        }
    };

    window.saveRecentlyViewedRoom = function (room) {
        if (!room || !room.id) return;
        try {
            var list = window.getRecentlyViewedRooms().filter(function (item) {
                return item && String(item.id) !== String(room.id);
            });
            list.unshift({
                id: room.id,
                name: room.name || 'Phòng nghỉ Hotelier',
                hotel: room.hotel || 'Hotelier Pacific',
                province: room.province || '',
                price: room.price || 0,
                image: room.image || '',
                url: room.url || ('/room/' + room.id),
                capacity: room.capacity || 2,
                area: room.area || 32,
                ts: Date.now()
            });
            if (list.length > 6) list = list.slice(0, 6);
            localStorage.setItem('hotelier_recently_viewed_rooms', JSON.stringify(list));
            window.renderRecentlyViewedUI();
        } catch (e) {}
    };

    window.clearRecentlyViewedRooms = function () {
        try {
            localStorage.removeItem('hotelier_recently_viewed_rooms');
            window.renderRecentlyViewedUI();
            window.showHallmarkToast('Đã xóa danh sách phòng vừa xem.');
        } catch (e) {}
    };

    window.renderRecentlyViewedUI = function () {
        var list = window.getRecentlyViewedRooms();
        var countBadge = document.getElementById('headerRecentViewedCount');
        var listContainer = document.getElementById('headerRecentViewedList');
        if (countBadge) {
            if (list.length > 0) {
                countBadge.textContent = list.length;
                countBadge.classList.remove('d-none');
            } else {
                countBadge.classList.add('d-none');
            }
        }
        if (listContainer) {
            if (list.length === 0) {
                listContainer.innerHTML = '<div class="px-2 py-2 text-muted small">Chưa có phòng nào được xem gần đây.</div>';
            } else {
                var html = '';
                list.slice(0, 4).forEach(function (r) {
                    var priceStr = Number(r.price || 0).toLocaleString('vi-VN') + 'đ';
                    html += '<a href="' + r.url + '" class="dropdown-item d-flex align-items-center py-2 px-2 mb-1 rounded" style="background-color: var(--light);">' +
                        (r.image ? '<img src="' + r.image + '" alt="" class="rounded me-2 flex-shrink-0" style="width: 44px; height: 36px; object-fit: cover;">' : '') +
                        '<div class="overflow-hidden">' +
                        '<div class="small fw-bold text-dark text-truncate">' + r.name + '</div>' +
                        '<div class="text-muted small">' + r.hotel + ' · <span class="text-primary fw-bold tabular-nums">' + priceStr + '</span></div>' +
                        '</div></a>';
                });
                listContainer.innerHTML = html;
            }
        }

        var homeSec = document.getElementById('homeRecentlyViewedSection');
        var homeGrid = document.getElementById('homeRecentlyViewedGrid');
        if (homeSec && homeGrid) {
            if (list.length === 0) {
                homeSec.classList.add('d-none');
            } else {
                homeSec.classList.remove('d-none');
                var cards = '';
                list.slice(0, 3).forEach(function (r) {
                    var priceStr = Number(r.price || 0).toLocaleString('vi-VN') + 'đ / Đêm';
                    cards += '<div class="col-lg-4 col-md-6">' +
                        '<div class="rounded p-3 h-100 d-flex align-items-center" style="background-color: var(--surface);">' +
                        (r.image ? '<a href="' + r.url + '" class="flex-shrink-0 me-3"><img src="' + r.image + '" alt="' + r.name + '" class="rounded" style="width: 92px; height: 76px; object-fit: cover;"></a>' : '') +
                        '<div class="flex-grow-1 overflow-hidden">' +
                        '<h4 class="h6 mb-1 text-truncate"><a href="' + r.url + '" class="text-dark">' + r.name + '</a></h4>' +
                        '<div class="small text-muted text-truncate mb-1"><i class="fa fa-map-marker-alt text-primary me-1"></i>' + r.hotel + (r.province ? ' — ' + r.province : '') + '</div>' +
                        '<div class="d-flex justify-content-between align-items-center">' +
                        '<span class="small fw-bold text-primary tabular-nums">' + priceStr + '</span>' +
                        '<a href="' + r.url + '" class="btn btn-sm btn-primary py-1 px-3">Xem lại</a>' +
                        '</div></div></div></div>';
                });
                homeGrid.innerHTML = cards;
            }
        }
    };

    window.downloadStayIcs = function (info) {
        if (!info) return;
        var ci = (info.checkin || '').replace(/-/g, '');
        var co = (info.checkout || '').replace(/-/g, '');
        if (!ci || !co) return;
        var summary = 'Lưu trú khách sạn: ' + (info.hotel || 'Hotelier Pacific') + ' (' + (info.code || '') + ')';
        var desc = 'Mã đặt phòng: ' + (info.code || '') + '\\nPhòng: ' + (info.room || '') + '\\nNhận phòng từ 14:00 - Trả phòng trước 12:00.';
        var loc = info.address || info.hotel || 'Hotelier Pacific Vietnam';
        var icsLines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//Hotelier Pacific//Booking System//VI',
            'BEGIN:VEVENT',
            'UID:' + (info.code || Date.now()) + '@pacifichotel.vn',
            'DTSTART;VALUE=DATE:' + ci,
            'DTEND;VALUE=DATE:' + co,
            'SUMMARY:' + summary,
            'DESCRIPTION:' + desc,
            'LOCATION:' + loc,
            'END:VEVENT',
            'END:VCALENDAR'
        ];
        var blob = new Blob([icsLines.join('\r\n')], { type: 'text/calendar;charset=utf-8' });
        var url = URL.createObjectURL(blob);
        var a = document.createElement('a');
        a.href = url;
        a.download = 'Lich-Luu-Tru-' + (info.code || 'Hotelier') + '.ics';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        setTimeout(function () { URL.revokeObjectURL(url); }, 1500);
        window.showHallmarkToast('Đã tải tệp lịch lưu trú (.ics) về thiết bị của bạn!');
    };

    document.addEventListener('DOMContentLoaded', function () {
        window.renderRecentlyViewedUI();

        // Chống bấm đúp (Double-Submit Prevention) & Hiển thị trạng thái đang xử lý trên các Form giao dịch POST
        document.querySelectorAll('form[method="POST"], form[method="post"]').forEach(function (formEl) {
            formEl.addEventListener('submit', function (ev) {
                if (ev.defaultPrevented) return;
                if (typeof formEl.checkValidity === 'function' && !formEl.checkValidity()) return;
                if (formEl.getAttribute('data-submitting') === '1') {
                    ev.preventDefault();
                    return;
                }
                formEl.setAttribute('data-submitting', '1');
                var submitBtn = formEl.querySelector('button[type="submit"]:not([disabled])');
                if (submitBtn) {
                    var origHtml = submitBtn.innerHTML;
                    submitBtn.setAttribute('data-orig-html', origHtml);
                    submitBtn.style.pointerEvents = 'none';
                    submitBtn.style.opacity = '0.85';
                    submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin me-2"></i>Đang xử lý...';
                    setTimeout(function () {
                        formEl.removeAttribute('data-submitting');
                        submitBtn.style.pointerEvents = '';
                        submitBtn.style.opacity = '';
                        if (submitBtn.getAttribute('data-orig-html')) {
                            submitBtn.innerHTML = submitBtn.getAttribute('data-orig-html');
                        }
                    }, 8000);
                }
            });
        });
    });
</script>
