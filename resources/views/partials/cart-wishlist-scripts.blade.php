<script>
    window.toggleWishlist = async function (productId, btn) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        try {
            const res = await fetch("{{ route('wishlist.toggle') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ product_id: productId })
            });

            if (res.status === 401) {
                window.location.href = "{{ route('login') }}";
                return;
            }

            const data = await res.json();
            if (!res.ok || !data.success) {
                throw new Error(data.message || 'Unable to update wishlist.');
            }

            if (btn) {
                btn.dataset.wishlisted = data.added ? '1' : '0';
                const icon = btn.querySelector('i');
                if (icon) {
                    icon.classList.toggle('fa-solid', data.added);
                    icon.classList.toggle('fa-regular', !data.added);
                    icon.classList.toggle('text-rose-500', data.added);
                    icon.classList.toggle('text-slate-500', !data.added);
                }
            }

            document.querySelectorAll('.js-wishlist-badge').forEach(el => {
                el.textContent = data.count;
                el.classList.toggle('hidden', data.count <= 0);
            });

            window.dispatchEvent(new CustomEvent('notify', {
                detail: {
                    message: data.message,
                    type: data.added ? 'success' : 'info',
                    title: data.added ? 'Saved to Wishlist' : 'Removed'
                }
            }));
        } catch (err) {
            window.dispatchEvent(new CustomEvent('notify', {
                detail: { message: err.message || 'Wishlist error.', type: 'error', title: 'Error' }
            }));
        }
    };

    window.addToCart = async function (productId, quantity = 1, btn = null, allowRepeat = false) {
        if (btn && btn.dataset.inCart === '1' && !allowRepeat) {
            window.dispatchEvent(new CustomEvent('notify', {
                detail: {
                    message: 'Already added to your cart. You can keep adding other products or open Cart to checkout.',
                    type: 'info',
                    title: 'Already in Cart'
                }
            }));
            return;
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const qty = Math.max(1, parseInt(quantity || 1, 10));

        if (btn) {
            btn.disabled = true;
            btn.classList.add('opacity-75');
        }

        try {
            const res = await fetch("{{ route('cart.add') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: qty
                })
            });

            if (res.status === 401) {
                window.location.href = "{{ route('login') }}";
                return;
            }

            const data = await res.json();
            if (!res.ok || !data.success) {
                throw new Error(data.message || 'Unable to add product to cart.');
            }

            // Update all Cart count badges across header, mobile bar, sidebar
            document.querySelectorAll('.js-cart-badge').forEach(el => {
                el.textContent = data.count;
                el.classList.toggle('hidden', data.count <= 0);
            });

            // Switch all matching Buy buttons for this product to green "Added"
            document.querySelectorAll('[data-cart-product-btn="' + productId + '"]').forEach(targetBtn => {
                targetBtn.dataset.inCart = '1';
                targetBtn.classList.remove('bg-brand-700', 'hover:bg-brand-800');
                targetBtn.classList.add('bg-emerald-600', 'hover:bg-emerald-700');
                const addedText = targetBtn.dataset.addedLabel || 'Added';
                const iconClass = targetBtn.dataset.iconClass || 'text-[9px] sm:text-[10px]';
                targetBtn.innerHTML = `<i class="fa-solid fa-check ${iconClass}"></i><span>${addedText}</span>`;
            });

            window.dispatchEvent(new CustomEvent('notify', {
                detail: {
                    message: data.message,
                    type: 'success',
                    title: 'Added to Cart'
                }
            }));
        } catch (err) {
            window.dispatchEvent(new CustomEvent('notify', {
                detail: { message: err.message || 'Could not add item to cart.', type: 'error', title: 'Error' }
            }));
        } finally {
            if (btn) {
                btn.disabled = false;
                btn.classList.remove('opacity-75');
            }
        }
    };
</script>
