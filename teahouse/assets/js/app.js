/* TeaHouse – JavaScript phía khách hàng */
(function () {
    'use strict';
    document.documentElement.classList.add('js');

    const money = (n) => new Intl.NumberFormat('vi-VN').format(n) + 'đ';
    const toInt = (v, d = 0) => {
        const n = parseInt(v, 10);
        return Number.isFinite(n) ? n : d;
    };

    /* ---------- Thông báo nhỏ (toast) ---------- */
    function toast(message, ok, link) {
        const area = document.getElementById('toastArea');
        if (!area || !window.bootstrap) {
            window.alert(message);
            return;
        }
        const el = document.createElement('div');
        el.className = 'toast ' + (ok ? 'toast-success' : 'toast-error');
        el.setAttribute('role', 'status');
        el.setAttribute('aria-live', 'polite');
        el.innerHTML = '<div class="d-flex"><div class="toast-body"></div>'
            + '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Đóng"></button></div>';
        const body = el.querySelector('.toast-body');
        body.textContent = message;
        if (link) {
            const a = document.createElement('a');
            a.href = link;
            a.className = 'd-inline-block fw-semibold mt-1';
            a.textContent = 'Xem giỏ hàng';
            body.appendChild(document.createElement('br'));
            body.appendChild(a);
        }
        area.appendChild(el);
        el.addEventListener('hidden.bs.toast', () => el.remove());
        new window.bootstrap.Toast(el, { delay: 4000 }).show();
    }

    function updateCartBadge(count) {
        const badge = document.getElementById('cartBadge');
        if (!badge) return;
        badge.textContent = count;
        badge.classList.toggle('d-none', count <= 0);
        badge.classList.remove('bump');
        void badge.offsetWidth;
        badge.classList.add('bump');
    }

    /* ---------- Xác nhận trước khi gửi form / mở link ---------- */
    document.addEventListener('submit', (e) => {
        const message = e.target.dataset ? e.target.dataset.confirm : null;
        if (message && !window.confirm(message)) {
            e.preventDefault();
            e.stopImmediatePropagation();
        }
    }, true);
    document.addEventListener('click', (e) => {
        const link = e.target.closest('a[data-confirm]');
        if (link && !window.confirm(link.dataset.confirm)) e.preventDefault();
    });

    /* ---------- Tự gửi form khi đổi bộ lọc / sắp xếp ---------- */
    document.querySelectorAll('.js-auto-submit').forEach((input) => {
        input.addEventListener('change', () => input.form && input.form.submit());
    });

    /* ---------- Bộ tăng giảm số lượng ---------- */
    document.querySelectorAll('[data-stepper]').forEach((stepper) => {
        const input = stepper.querySelector('input');
        const clamp = () => {
            const min = toInt(input.min, 1);
            const max = toInt(input.max, 99);
            input.value = Math.min(max, Math.max(min, toInt(input.value, min)));
        };
        stepper.querySelectorAll('[data-step]').forEach((btn) => {
            btn.addEventListener('click', () => {
                input.value = toInt(input.value, 1) + toInt(btn.dataset.step);
                clamp();
                input.dispatchEvent(new Event('input', { bubbles: true }));
            });
        });
        input.addEventListener('blur', () => {
            clamp();
            input.dispatchEvent(new Event('input', { bubbles: true }));
        });
    });

    /* ---------- Tính giá đồ uống theo size + topping (trang chi tiết) ---------- */
    const drinkForm = document.getElementById('drinkForm');
    if (drinkForm) {
        const base = toInt(drinkForm.dataset.base);
        const qtyInput = drinkForm.querySelector('#qtyInput');
        const unitEl = document.getElementById('unitPrice');
        const totalEl = document.getElementById('totalPrice');
        const breakdownEl = document.getElementById('priceBreakdown');

        const recalc = () => {
            const size = drinkForm.querySelector('input[name="size_id"]:checked');
            const sizeExtra = size ? toInt(size.dataset.price) : 0;
            let toppingSum = 0;
            drinkForm.querySelectorAll('input[name="toppings[]"]:checked').forEach((t) => {
                toppingSum += toInt(t.dataset.price);
            });
            const qty = Math.min(99, Math.max(1, toInt(qtyInput.value, 1)));
            const unit = base + sizeExtra + toppingSum;

            unitEl.textContent = money(unit);
            if (totalEl) totalEl.textContent = money(unit * qty);
            let text = 'Giá gốc ' + money(base);
            if (size && sizeExtra > 0) text += ' + size ' + size.dataset.name + ' ' + money(sizeExtra);
            if (toppingSum > 0) text += ' + topping ' + money(toppingSum);
            breakdownEl.textContent = text;
        };
        drinkForm.addEventListener('change', recalc);
        qtyInput.addEventListener('input', recalc);
        recalc();
    }

    /* ---------- Nút "+" thêm nhanh vào giỏ (không tải lại trang) ---------- */
    document.addEventListener('submit', async (e) => {
        const form = e.target;
        if (!form.classList.contains('js-quick-add') || !window.fetch) return;
        e.preventDefault();
        const button = form.querySelector('button');
        button.disabled = true;
        try {
            const res = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
                credentials: 'same-origin',
            });
            const data = await res.json();
            if (data.redirect) {
                window.location.href = data.redirect;
                return;
            }
            if (data.ok) {
                updateCartBadge(data.count);
                toast(data.message, true, data.cartUrl);
            } else {
                toast(data.message || 'Có lỗi xảy ra, vui lòng thử lại.', false);
            }
        } catch (err) {
            form.submit();
        } finally {
            button.disabled = false;
        }
    });

    /* ---------- Trang đặt hàng ---------- */
    const checkoutForm = document.getElementById('checkoutForm');
    if (checkoutForm) {
        const voucherInput = document.getElementById('voucherCode');
        if (voucherInput) {
            // Nhấn Enter trong ô mã giảm giá = bấm "Áp dụng" (không đặt hàng)
            voucherInput.addEventListener('keydown', (e) => {
                if (e.key !== 'Enter') return;
                e.preventDefault();
                const apply = voucherInput.parentElement.querySelector('button[formaction]');
                if (apply) apply.click();
            });
        }
        checkoutForm.addEventListener('submit', (e) => {
            if (e.submitter && e.submitter.hasAttribute('formaction')) return;
            checkoutForm.querySelectorAll('button[type="submit"]:not([formaction])').forEach((b) => {
                b.disabled = true;
            });
        });
    }

    /* ---------- Hiện / ẩn mật khẩu ---------- */
    document.querySelectorAll('.js-toggle-password').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = btn.parentElement.querySelector('input');
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
            btn.setAttribute('aria-label', show ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
        });
    });

    /* ---------- Sao chép mã giảm giá ---------- */
    document.querySelectorAll('.js-copy').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const text = btn.dataset.copy;
            try {
                await navigator.clipboard.writeText(text);
            } catch (err) {
                const area = document.createElement('textarea');
                area.value = text;
                document.body.appendChild(area);
                area.select();
                document.execCommand('copy');
                area.remove();
            }
            const old = btn.textContent;
            btn.textContent = 'Đã sao chép!';
            setTimeout(() => { btn.textContent = old; }, 1500);
        });
    });
})();
