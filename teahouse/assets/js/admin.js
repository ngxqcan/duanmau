/* TeaHouse – JavaScript trang quản trị */
(function () {
    'use strict';

    /* Menu bên trái trên màn hình nhỏ */
    document.addEventListener('click', function (e) {
        if (e.target.closest('[data-sidebar-toggle]')) {
            document.body.classList.toggle('sidebar-open');
        } else if (e.target.closest('[data-sidebar-close]')) {
            document.body.classList.remove('sidebar-open');
        }
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            document.body.classList.remove('sidebar-open');
        }
    });

    /* Xác nhận trước khi thực hiện thao tác quan trọng (xóa, hủy, khóa...) */
    document.addEventListener('click', function (e) {
        var el = e.target.closest('[data-confirm]');
        if (el && !window.confirm(el.getAttribute('data-confirm'))) {
            e.preventDefault();
            e.stopImmediatePropagation();
        }
    }, true);

    /* Chọn là gửi (vd: đổi vai trò người dùng) */
    document.querySelectorAll('select.js-auto-submit').forEach(function (select) {
        select.dataset.original = select.value;
        select.addEventListener('change', function () {
            var message = select.getAttribute('data-confirm-change');
            if (message && !window.confirm(message)) {
                select.value = select.dataset.original;
                return;
            }
            select.form.submit();
        });
    });

    /* Bấm vào dòng trong bảng để mở chi tiết */
    document.querySelectorAll('tr[data-href]').forEach(function (row) {
        row.addEventListener('click', function (e) {
            if (e.target.closest('a, button, input, select, textarea, label, form')) {
                return;
            }
            window.location.href = row.getAttribute('data-href');
        });
    });

    /* Chọn lý do hủy có sẵn -> điền vào ô lý do */
    document.querySelectorAll('select[data-fill-target]').forEach(function (select) {
        select.addEventListener('change', function () {
            var target = document.querySelector(select.getAttribute('data-fill-target'));
            if (target && select.value) {
                target.value = select.value;
                target.focus();
            }
        });
    });

    /* Đổi đơn vị % / đ theo loại voucher */
    document.querySelectorAll('input[name="type"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            var unit = document.querySelector('[data-type-unit]');
            if (unit) {
                unit.textContent = radio.value === '1' ? '%' : 'đ';
            }
        });
    });

    /* Xem trước ảnh trước khi tải lên + cảnh báo ảnh quá 2MB */
    document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
        var preview = document.querySelector(input.getAttribute('data-preview'));
        var original = preview ? preview.src : '';
        input.addEventListener('change', function () {
            var file = input.files && input.files[0];
            var feedback = input.parentNode.querySelector('.js-size-warning');
            if (feedback) {
                feedback.remove();
            }
            if (!file) {
                if (preview) { preview.src = original; }
                return;
            }
            if (file.size > 2 * 1024 * 1024) {
                var warn = document.createElement('div');
                warn.className = 'invalid-feedback d-block js-size-warning';
                warn.textContent = 'Ảnh vượt quá 2MB, vui lòng chọn ảnh nhỏ hơn.';
                input.insertAdjacentElement('afterend', warn);
            }
            if (preview && /^image\//.test(file.type)) {
                preview.src = URL.createObjectURL(file);
            }
        });
    });

    /* Tooltip biểu đồ: rê chuột hoặc focus bằng bàn phím vào cột / thanh */
    var tip = document.getElementById('chartTip');
    if (tip) {
        var tipValue = tip.querySelector('strong');
        var tipLabel = tip.querySelector('span');
        var show = function (el, x, y) {
            tipValue.textContent = el.getAttribute('data-tip-value') || '';
            tipLabel.textContent = el.getAttribute('data-tip-label') || '';
            tip.hidden = false;
            var w = tip.offsetWidth, h = tip.offsetHeight;
            var left = Math.min(Math.max(8, x - w / 2), window.innerWidth - w - 8);
            var top = y - h - 14;
            if (top < 8) { top = y + 18; }
            tip.style.left = left + 'px';
            tip.style.top = top + 'px';
        };
        var hide = function () { tip.hidden = true; };
        document.querySelectorAll('[data-tip-value]').forEach(function (el) {
            el.addEventListener('pointermove', function (e) { show(el, e.clientX, e.clientY); });
            el.addEventListener('pointerleave', hide);
            el.addEventListener('focus', function () {
                var r = el.getBoundingClientRect();
                show(el, r.left + r.width / 2, r.top + Math.min(r.height / 2, 40));
            });
            el.addEventListener('blur', hide);
        });
        window.addEventListener('scroll', hide, { passive: true });
    }
})();
