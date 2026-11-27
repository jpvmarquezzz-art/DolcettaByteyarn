(function () {
    'use strict';

    var pubToggle = document.getElementById('public-nav-toggle');
    var pubMenu = document.getElementById('public-mobile-menu');
    if (pubToggle && pubMenu) {
        pubToggle.addEventListener('click', function () {
            var expanded = pubToggle.getAttribute('aria-expanded') === 'true';
            pubToggle.setAttribute('aria-expanded', expanded ? 'false' : 'true');
            pubMenu.classList.toggle('is-open', !expanded);
        });

        pubMenu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                pubToggle.setAttribute('aria-expanded', 'false');
                pubMenu.classList.remove('is-open');
            });
        });
    }

    var sidebar = document.getElementById('staff-sidebar');
    var backdrop = document.getElementById('staff-backdrop');
    var openBtn = document.getElementById('staff-nav-open');
    var closeBtn = document.getElementById('staff-nav-close');

    function setSidebarOpen(open) {
        if (!sidebar || !backdrop) return;
        sidebar.classList.toggle('is-open', open);
        backdrop.classList.toggle('is-open', open);
        if (openBtn) {
            openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
    }

    if (openBtn) {
        openBtn.addEventListener('click', function () {
            setSidebarOpen(true);
        });
    }
    if (closeBtn) {
        closeBtn.addEventListener('click', function () {
            setSidebarOpen(false);
        });
    }
    if (backdrop) {
        backdrop.addEventListener('click', function () {
            setSidebarOpen(false);
        });
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && sidebar && sidebar.classList.contains('is-open')) {
            setSidebarOpen(false);
        }
    });

    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            var message = form.getAttribute('data-confirm') || 'Are you sure you want to continue?';
            if (!window.confirm(message)) {
                e.preventDefault();
            }
        });
    });

    var posForm = document.getElementById('pos-sale-form');
    if (posForm) {
        var searchInput = document.getElementById('pos-product-search');
        var productItems = Array.from(document.querySelectorAll('.pos-item'));
        var emptySearchMsg = document.getElementById('pos-empty-search');
        var radios = Array.from(posForm.querySelectorAll('input[name="product_id"]'));
        var qtyInput = document.getElementById('pos-quantity');
        var decBtn = document.getElementById('qty-dec');
        var incBtn = document.getElementById('qty-inc');
        var sumName = document.getElementById('summary-product-name');
        var sumPrice = document.getElementById('summary-unit-price');
        var sumQty = document.getElementById('summary-qty');
        var sumTotal = document.getElementById('summary-total');
        var submitBtn = document.getElementById('pos-submit-btn');

        function toCentavos(str) {
            var clean = String(str || '0').trim();
            var parts = clean.split('.');
            var whole = parseInt(parts[0] || '0', 10);
            var frac = ((parts[1] || '') + '00').slice(0, 2);
            return (whole * 100) + parseInt(frac, 10);
        }

        function formatPesoCentavos(centavos) {
            var whole = Math.floor(centavos / 100);
            var cents = String(centavos % 100).padStart(2, '0');
            return '₱' + whole.toLocaleString('en-US') + '.' + cents;
        }

        function updatePosSummary() {
            var selected = radios.find(function (r) { return r.checked; });
            var qty = parseInt(qtyInput ? qtyInput.value : '1', 10);
            if (!Number.isFinite(qty) || qty < 1) {
                qty = 1;
            }

            if (!selected) {
                if (sumName) sumName.textContent = 'Select a flavor';
                if (sumPrice) sumPrice.textContent = '₱0.00';
                if (sumQty) sumQty.textContent = String(qty);
                if (sumTotal) sumTotal.textContent = '₱0.00';
                return;
            }

            var name = selected.getAttribute('data-name') || 'Selected Product';
            var priceStr = selected.getAttribute('data-price') || '0.00';
            var stock = parseInt(selected.getAttribute('data-stock') || '0', 10);
            var unitCentavos = toCentavos(priceStr);
            var totalCentavos = unitCentavos * qty;

            if (sumName) sumName.textContent = name + ' (' + stock + ' left)';
            if (sumPrice) sumPrice.textContent = formatPesoCentavos(unitCentavos);
            if (sumQty) sumQty.textContent = String(qty);
            if (sumTotal) sumTotal.textContent = formatPesoCentavos(totalCentavos);
        }

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                var q = searchInput.value.trim().toLowerCase();
                var visibleCount = 0;
                productItems.forEach(function (item) {
                    var name = (item.getAttribute('data-product-name') || '').toLowerCase();
                    var match = q === '' || name.indexOf(q) !== -1;
                    item.style.display = match ? '' : 'none';
                    if (match) visibleCount++;
                });
                if (emptySearchMsg) {
                    emptySearchMsg.style.display = visibleCount === 0 ? 'block' : 'none';
                }
            });
        }

        radios.forEach(function (radio) {
            radio.addEventListener('change', updatePosSummary);
        });

        if (decBtn && qtyInput) {
            decBtn.addEventListener('click', function () {
                var val = parseInt(qtyInput.value || '1', 10);
                qtyInput.value = String(Math.max(1, Number.isFinite(val) ? val - 1 : 1));
                updatePosSummary();
            });
        }

        if (incBtn && qtyInput) {
            incBtn.addEventListener('click', function () {
                var val = parseInt(qtyInput.value || '1', 10);
                qtyInput.value = String(Math.max(1, Number.isFinite(val) ? val + 1 : 1));
                updatePosSummary();
            });
        }

        if (qtyInput) {
            qtyInput.addEventListener('input', updatePosSummary);
        }

        posForm.addEventListener('submit', function () {
            if (submitBtn && !submitBtn.disabled) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Recording Sale...';
            }
        });

        updatePosSummary();
    }
})();
