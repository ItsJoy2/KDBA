
@extends('layouts.app')

@section('title', 'Create Order')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h1 class="mb-1 fs-4 fw-semibold">Create Order</h1>
                <p class="text-body-secondary small mb-0">
                    Search products and select items for an order.
                </p>
            </div>

            <a href="{{ route('shop.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back to Products
            </a>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        @include('components.global-feedback')

        <div class="row justify-content-center">
            <div class="col-12 col-xl-10 col-xxl-9">

                <form method="POST" action="{{ route('orders.store') }}" id="orderForm">
                    @csrf

                    {{-- ORDER RECIPIENT --}}
                    @if ($canOrderForOthers)
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-header py-2">
                                <h6 class="mb-0 fw-semibold">
                                    <i class="bi bi-person-search me-2 text-primary"></i>
                                    Order Recipient
                                </h6>
                            </div>

                            <div class="card-body p-3">
                                <label for="memberSearch" class="form-label small fw-semibold">
                                    Search Member
                                </label>

                                <input
                                    type="hidden"
                                    name="user_id"
                                    id="selectedUserId"
                                    value="{{ old('user_id') }}"
                                >

                                <div class="position-relative">
                                    <input
                                        type="search"
                                        id="memberSearch"
                                        class="form-control form-control-sm"
                                        placeholder="Search by name, mobile, email or membership number..."
                                        autocomplete="off"
                                    >

                                    <div
                                        id="memberSuggestions"
                                        class="list-group position-absolute w-100 shadow"
                                        style="z-index:1050;display:none;max-height:250px;overflow-y:auto;"
                                    ></div>
                                </div>

                                <div id="selectedMember" class="mt-2" style="display:none;"></div>

                                <small class="text-body-secondary d-block mt-2">
                                    Search at least 2 characters and select a member.
                                    Leave empty to use the default recipient.
                                </small>

                                @error('user_id')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    @endif

                    {{-- PRODUCT SEARCH --}}
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header py-2">
                            <h6 class="mb-0 fw-semibold">
                                <i class="bi bi-search me-2 text-primary"></i>
                                Search Products
                            </h6>
                        </div>

                        <div class="card-body p-3">
                            <div class="position-relative">
                                <input
                                    type="search"
                                    id="productSearch"
                                    class="form-control form-control-sm"
                                    placeholder="Type product name to search..."
                                    autocomplete="off"
                                >

                                <div
                                    id="productSuggestions"
                                    class="list-group position-absolute w-100 shadow"
                                    style="display:none;z-index:1050;max-height:300px;overflow-y:auto;"
                                ></div>
                            </div>

                            <small class="text-body-secondary d-block mt-2">
                                Select products and enter quantity.
                                Book quantities are calculated automatically from total pages.
                            </small>
                        </div>
                    </div>

                    {{-- SELECTED PRODUCTS --}}
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header py-2 d-flex align-items-center">
                            <h6 class="mb-0 fw-semibold">
                                Selected Products
                            </h6>

                            <span class="badge text-bg-primary ms-auto" id="selectedProductCount">
                                0 products
                            </span>
                        </div>

                        <div class="card-body p-3">

                            <div id="selectedProductsEmpty" class="text-center py-4">

                                <p class="text-body-secondary small mt-2 mb-0">
                                    Search and select products to start an order.
                                </p>
                            </div>

                            <div class="table-responsive">
                                <table
                                    class="table table-sm table-hover align-middle mb-0"
                                    id="selectedProductsTable"
                                    style="display:none;"
                                >
                                    <thead>
                                        <tr>
                                            <th style="min-width:150px;">Product</th>
                                            <th style="min-width:125px;">Book / Page</th>
                                            <th class="text-end" style="min-width:100px;">Unit Price</th>
                                            <th style="min-width:100px;">Stock</th>
                                            <th style="min-width:100px;">Quantity</th>
                                            <th style="min-width:230px;">Serial Numbers</th>
                                            <th class="text-end" style="min-width:110px;">Subtotal</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>

                                    <tbody id="selectedProductsBody"></tbody>

                                    <tfoot>
                                        <tr>
                                            <th colspan="6" class="text-end">
                                                Order Total
                                            </th>
                                            <th class="text-end text-nowrap" id="orderTotal">
                                                ৳0.00
                                            </th>
                                            <th></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            @error('items')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror

                        </div>
                    </div>

                    {{-- ACTIONS --}}
                    <div class="d-flex flex-wrap justify-content-end gap-2 mb-4">
                        <a href="{{ route('shop.index') }}" class="btn btn-sm btn-outline-secondary px-3">
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="btn btn-sm btn-primary px-4"
                            id="submitOrder"
                            disabled
                        >
                            <i class="bi bi-check2-circle me-1"></i>
                            Place Order
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    /*
    |--------------------------------------------------------------------------
    | Configuration
    |--------------------------------------------------------------------------
    */

    const searchUrl = @json(route('orders.search'));

    const oldItems = @json(old('items', []));
    const itemErrors = @json($itemErrors ?? []);
    const initialMember = @json($selectedMember ?? null);

    const form = document.getElementById('orderForm');

    const productSearch = document.getElementById('productSearch');
    const productSuggestions = document.getElementById('productSuggestions');

    const selectedProductsBody = document.getElementById('selectedProductsBody');
    const selectedProductsTable = document.getElementById('selectedProductsTable');
    const selectedProductsEmpty = document.getElementById('selectedProductsEmpty');

    const selectedProductCount = document.getElementById('selectedProductCount');
    const orderTotal = document.getElementById('orderTotal');
    const submitOrder = document.getElementById('submitOrder');

    const selectedProducts = new Map();

    let productTimer = null;
    let productController = null;
    let productSequence = 0;

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    function element(tag, className = '', text = null) {
        const node = document.createElement(tag);

        if (className) {
            node.className = className;
        }

        if (text !== null) {
            node.textContent = text;
        }

        return node;
    }

    function formatMoney(value) {
        return '৳' + Number(value || 0).toLocaleString('en-BD', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function errorsFor(key) {
        return Array.isArray(itemErrors[key])
            ? itemErrors[key]
            : [];
    }

    function toBoolean(value) {
        return value === true
            || value === 1
            || value === '1'
            || value === 'true'
            || value === 'yes';
    }

    async function fetchJson(url, signal = undefined) {
        const response = await fetch(url, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            signal
        });

        if (!response.ok) {
            throw new Error('Request failed.');
        }

        return response.json();
    }

    function createSearchUrl(type, term = '') {
        const url = new URL(searchUrl, window.location.origin);

        url.searchParams.set('type', type);

        if (term) {
            url.searchParams.set('q', term);
        }

        return url;
    }

    /*
    |--------------------------------------------------------------------------
    | Product Normalization
    |--------------------------------------------------------------------------
    */

    function normalizeProduct(data) {
        const hasPages = toBoolean(data.has_pages);

        return {
            id: Number(data.id),

            name: String(data.name || ''),

            selling_price: Number(data.selling_price || 0),

            stock_type: data.stock_type === 'unlimited'
                ? 'unlimited'
                : 'limited',

            stock_quantity: Math.max(
                0,
                parseInt(data.stock_quantity || 0, 10) || 0
            ),

            has_pages: hasPages,

            pages_per_book: Math.max(
                0,
                parseInt(data.pages_per_book || 0, 10) || 0
            ),

            track_serials: toBoolean(data.track_serials),

            serial_start: data.serial_start ?? '',
            serial_end: data.serial_end ?? '',
            current_serial: data.current_serial ?? ''
        };
    }

    /*
    |--------------------------------------------------------------------------
    | Book / Page Calculation
    |--------------------------------------------------------------------------
    |
    | Quantity means TOTAL PAGES for book/page products.
    |
    | Example: pages_per_book = 50
    |
    | 49  = 0 Book + 49 Pages
    | 50  = 1 Book  + 0 Pages
    | 51  = 1 Book  + 1 Page
    | 99  = 1 Book  + 49 Pages
    | 100 = 2 Books + 0 Pages
    |
    */

    function getBookBreakdown(product) {
        if (!product.has_pages || product.pages_per_book < 1) {
            return {
                books: 0,
                pages: product.quantity,
                totalPages: product.quantity
            };
        }

        const books = Math.floor(
            product.quantity / product.pages_per_book
        );

        const pages = product.quantity % product.pages_per_book;

        return {
            books,
            pages,
            totalPages: product.quantity
        };
    }

    /*
    |--------------------------------------------------------------------------
    | Pricing and Stock
    |--------------------------------------------------------------------------
    */

    function saleUnitPrice(product) {
        // Book/Page product price is always per page.
        return product.selling_price;
    }

    function requiredStock(product) {
        // Quantity already represents total pages.
        return product.quantity;
    }

    function availableQuantity(product) {
        if (product.stock_type === 'unlimited') {
            return Infinity;
        }

        // Stock quantity is available pages for book/page products.
        return product.stock_quantity;
    }

    function subtotal(product) {
        return saleUnitPrice(product) * product.quantity;
    }

    /*
    |--------------------------------------------------------------------------
    | Product Suggestions
    |--------------------------------------------------------------------------
    */

    function hideProductSuggestions() {
        productSuggestions.replaceChildren();
        productSuggestions.style.display = 'none';
    }

    function showProductMessage(message) {
        productSuggestions.replaceChildren();

        productSuggestions.appendChild(
            element(
                'div',
                'list-group-item small text-body-secondary',
                message
            )
        );

        productSuggestions.style.display = 'block';
    }

    function renderProductSuggestions(products) {
        productSuggestions.replaceChildren();

        if (!Array.isArray(products) || products.length === 0) {
            showProductMessage('No matching products found.');
            return;
        }

        products.forEach(function (data) {
            const product = normalizeProduct(data);

            const button = element(
                'button',
                'list-group-item list-group-item-action d-flex justify-content-between align-items-center gap-3'
            );

            button.type = 'button';

            const details = element('div');

            details.appendChild(
                element('div', 'fw-semibold small', product.name)
            );

            let stockText = product.stock_type === 'unlimited'
                ? 'Unlimited stock'
                : `Stock: ${product.stock_quantity}`;

            if (product.has_pages) {
                stockText += ` pages · ${product.pages_per_book} pages/book`;
            }

            if (product.track_serials) {
                stockText += ' · Serial tracked';
            }

            details.appendChild(
                element('small', 'text-body-secondary d-block', stockText)
            );

            const priceText = formatMoney(product.selling_price)
                + (product.has_pages ? ' / page' : ' / unit');

            button.append(
                details,
                element('span', 'fw-semibold small text-nowrap', priceText)
            );

            button.addEventListener('click', function () {
                addProduct(product);

                hideProductSuggestions();

                productSearch.value = '';
                productSearch.focus();
            });

            productSuggestions.appendChild(button);
        });

        productSuggestions.style.display = 'block';
    }

    /*
    |--------------------------------------------------------------------------
    | Add Product
    |--------------------------------------------------------------------------
    */

    function addProduct(data) {
        const product = normalizeProduct(data);
        const id = String(product.id);

        if (!product.id) {
            return;
        }

        if (product.has_pages && product.pages_per_book < 1) {
            alert(`${product.name}: Pages per book is not configured.`);
            return;
        }

        if (selectedProducts.has(id)) {
            const existing = selectedProducts.get(id);
            const nextQuantity = existing.quantity + 1;

            if (nextQuantity > availableQuantity(existing)) {
                alert(`Available stock for ${existing.name} is insufficient.`);
                return;
            }

            existing.quantity = nextQuantity;
        } else {
            const selected = {
                ...product,

                // Book/page products are always submitted as page.
                sale_unit: product.has_pages ? 'page' : 'unit',

                quantity: 1,

                serial_input: ''
            };

            if (availableQuantity(selected) < 1) {
                alert('This product is out of stock.');
                return;
            }

            selectedProducts.set(id, selected);
        }

        renderSelectedProducts();
    }

    /*
    |--------------------------------------------------------------------------
    | Product Search
    |--------------------------------------------------------------------------
    */

    productSearch.addEventListener('input', function () {
        clearTimeout(productTimer);

        const term = productSearch.value.trim();
        const sequence = ++productSequence;

        if (productController) {
            productController.abort();
        }

        if (term.length < 2) {
            hideProductSuggestions();
            return;
        }

        productTimer = setTimeout(async function () {
            productController = new AbortController();

            try {
                const url = createSearchUrl('product', term);

                const products = await fetchJson(
                    url,
                    productController.signal
                );

                if (sequence === productSequence) {
                    renderProductSuggestions(products);
                }
            } catch (error) {
                if (error.name !== 'AbortError') {
                    showProductMessage(
                        'Unable to search products. Please try again.'
                    );
                }
            }
        }, 250);
    });

    productSearch.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            hideProductSuggestions();
        }
    });

    document.addEventListener('click', function (event) {
        if (
            !productSuggestions.contains(event.target)
            && event.target !== productSearch
        ) {
            hideProductSuggestions();
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Serial Input
    |--------------------------------------------------------------------------
    */

    function createSerialInput(productId, product) {
        const wrapper = element('div');

        const input = document.createElement('input');

        input.type = 'text';
        input.name = `items[${productId}][serial_input]`;
        input.className = 'form-control form-control-sm';
        input.placeholder = '101,102 or 101-103';
        input.autocomplete = 'off';
        input.value = product.serial_input || '';

        const key = `items.${productId}.serial_input`;

        if (errorsFor(key).length) {
            input.classList.add('is-invalid');
        }

        input.addEventListener('input', function () {
            product.serial_input = input.value;

            input.classList.remove('is-invalid');

            wrapper.querySelectorAll('.invalid-feedback').forEach(
                node => node.remove()
            );
        });

        wrapper.appendChild(input);

        wrapper.appendChild(
            element(
                'small',
                'text-body-secondary d-block mt-1',
                ' '
            )
        );

        errorsFor(key).forEach(function (message) {
            wrapper.appendChild(
                element('div', 'invalid-feedback d-block', message)
            );
        });

        return wrapper;
    }

    /*
    |--------------------------------------------------------------------------
    | Render Selected Products
    |--------------------------------------------------------------------------
    */

    function renderSelectedProducts() {
        selectedProductsBody.replaceChildren();

        selectedProducts.forEach(function (product, id) {
            const row = document.createElement('tr');

            row.dataset.productId = id;

            /*
             * Product
             */

            const nameCell = document.createElement('td');

            nameCell.appendChild(
                element('div', 'fw-semibold small', product.name)
            );

            nameCell.appendChild(
                element(
                    'small',
                    'text-body-secondary d-block',
                    product.has_pages
                        ? `${product.pages_per_book} pages per book`
                        : product.track_serials
                            ? 'Serial tracked'
                            : 'Standard product'
                )
            );

            const productIdInput = document.createElement('input');

            productIdInput.type = 'hidden';
            productIdInput.name = `items[${id}][product_id]`;
            productIdInput.value = String(product.id);

            nameCell.appendChild(productIdInput);

            errorsFor(`items.${id}`).forEach(function (message) {
                nameCell.appendChild(
                    element('div', 'text-danger small', message)
                );
            });

            /*
             * Book / Page Breakdown
             */

            const saleCell = document.createElement('td');

            const saleUnitInput = document.createElement('input');

            saleUnitInput.type = 'hidden';
            saleUnitInput.name = `items[${id}][sale_unit]`;
            saleUnitInput.value = product.has_pages ? 'page' : 'unit';

            saleCell.appendChild(saleUnitInput);

            if (product.has_pages) {
                const breakdown = getBookBreakdown(product);

                saleCell.appendChild(
                    element(
                        'span',
                        'badge text-bg-info',
                        `${breakdown.books} Book`
                    )
                );

                if (breakdown.pages > 0) {
                    saleCell.appendChild(
                        element(
                            'span',
                            'badge text-bg-secondary ms-1',
                            `${breakdown.pages} Pages`
                        )
                    );
                }

                saleCell.appendChild(
                    element(
                        'small',
                        'text-body-secondary d-block mt-1',
                        `${product.pages_per_book} pages/book`
                    )
                );
            } else {
                saleCell.appendChild(
                    element('span', 'badge text-bg-secondary', 'Unit')
                );
            }

            /*
             * Unit Price
             */

            const priceCell = element(
                'td',
                'text-end text-nowrap small',
                formatMoney(saleUnitPrice(product))
            );

            if (product.has_pages) {
                priceCell.appendChild(
                    element(
                        'small',
                        'text-body-secondary d-block',
                        'Per page'
                    )
                );
            }

            /*
             * Stock
             */

            const stockCell = document.createElement('td');

            if (product.stock_type === 'unlimited') {
                stockCell.appendChild(
                    element(
                        'span',
                        'text-success small fw-semibold',
                        'Unlimited'
                    )
                );
            } else {
                stockCell.appendChild(
                    element(
                        'span',
                        'small',
                        product.has_pages
                            ? `${product.stock_quantity} pages`
                            : String(product.stock_quantity)
                    )
                );
            }

            /*
             * Quantity
             */

            const quantityCell = document.createElement('td');

            const quantityInput = document.createElement('input');

            quantityInput.type = 'number';
            quantityInput.name = `items[${id}][quantity]`;
            quantityInput.className = 'form-control form-control-sm';
            quantityInput.min = '0';
            quantityInput.max = '100000';
            quantityInput.step = '1';
            quantityInput.required = true;
            quantityInput.value = String(product.quantity);

            const max = availableQuantity(product);

            if (Number.isFinite(max)) {
                quantityInput.max = String(max);
            }

            const quantityKey = `items.${id}.quantity`;

            if (errorsFor(quantityKey).length) {
                quantityInput.classList.add('is-invalid');
            }

            quantityInput.addEventListener('change', function () {
                let quantity = parseInt(quantityInput.value || '0', 10);

                if (!Number.isInteger(quantity) || quantity < 0) {
                    quantity = 0;
                }

                quantity = Math.min(quantity, 100000);

                const maximum = availableQuantity(product);

                if (Number.isFinite(maximum) && quantity > maximum) {
                    alert(
                        product.has_pages
                            ? `Maximum available pages are ${maximum}.`
                            : `Maximum available quantity is ${maximum}.`
                    );

                    quantity = maximum;
                }

                product.quantity = quantity;

                renderSelectedProducts();
            });

            quantityCell.appendChild(quantityInput);

            if (product.has_pages) {
                const breakdown = getBookBreakdown(product);

                quantityCell.appendChild(
                    element(
                        'small',
                        'text-body-secondary d-block mt-1',
                        `${breakdown.totalPages} total pages`
                    )
                );
            }

            errorsFor(quantityKey).forEach(function (message) {
                quantityCell.appendChild(
                    element('div', 'invalid-feedback d-block', message)
                );
            });

            /*
             * Serial Numbers
             */

            const serialCell = document.createElement('td');

            if (product.track_serials) {
                serialCell.appendChild(
                    createSerialInput(id, product)
                );
            } else {
                serialCell.appendChild(
                    element(
                        'span',
                        'text-body-secondary small',
                        'Not required'
                    )
                );
            }

            /*
             * Subtotal
             */

            const subtotalCell = element(
                'td',
                'text-end text-nowrap fw-semibold small',
                formatMoney(subtotal(product))
            );

            /*
             * Remove
             */

            const actionCell = element('td', 'text-center');

            const removeButton = document.createElement('button');

            removeButton.type = 'button';
            removeButton.className = 'btn btn-sm btn-outline-danger';
            removeButton.innerHTML = '<i class="bi bi-trash"></i>';

            removeButton.setAttribute('aria-label', 'Remove product');

            removeButton.addEventListener('click', function () {
                selectedProducts.delete(id);
                renderSelectedProducts();
            });

            actionCell.appendChild(removeButton);

            row.append(
                nameCell,
                saleCell,
                priceCell,
                stockCell,
                quantityCell,
                serialCell,
                subtotalCell,
                actionCell
            );

            selectedProductsBody.appendChild(row);
        });

        updateSummary();
    }

    /*
    |--------------------------------------------------------------------------
    | Summary
    |--------------------------------------------------------------------------
    */

    function updateSummary() {
        let total = 0;

        selectedProducts.forEach(function (product) {
            total += subtotal(product);
        });

        const count = selectedProducts.size;

        selectedProductCount.textContent =
            `${count} ${count === 1 ? 'product' : 'products'}`;

        orderTotal.textContent = formatMoney(total);

        selectedProductsEmpty.style.display = count ? 'none' : 'block';
        selectedProductsTable.style.display = count ? 'table' : 'none';

        submitOrder.disabled = count === 0;
    }

    /*
    |--------------------------------------------------------------------------
    | Member Search
    |--------------------------------------------------------------------------
    */

    const memberSearch = document.getElementById('memberSearch');
    const memberSuggestions = document.getElementById('memberSuggestions');
    const selectedUserId = document.getElementById('selectedUserId');
    const selectedMember = document.getElementById('selectedMember');

    if (
        memberSearch
        && memberSuggestions
        && selectedUserId
        && selectedMember
    ) {
        let memberTimer = null;
        let memberController = null;
        let memberSequence = 0;

        function hideMemberSuggestions() {
            memberSuggestions.replaceChildren();
            memberSuggestions.style.display = 'none';
        }

        function clearMemberSelection() {
            selectedUserId.value = '';
            selectedMember.replaceChildren();
            selectedMember.style.display = 'none';
        }

        function selectMember(member) {
            selectedUserId.value = member.id;
            memberSearch.value = member.full_name;

            hideMemberSuggestions();
            selectedMember.replaceChildren();

            const card = element(
                'div',
                'alert alert-success py-2 px-3 d-flex justify-content-between align-items-center gap-2 mb-0'
            );

            const details = document.createElement('div');

            details.appendChild(
                element('div', 'fw-semibold small', member.full_name)
            );

            details.appendChild(
                element(
                    'small',
                    'd-block',
                    [
                        member.mobile,
                        member.email,
                        member.membership_number
                            ? `Membership: ${member.membership_number}`
                            : null
                    ].filter(Boolean).join(' · ')
                )
            );

            const remove = document.createElement('button');

            remove.type = 'button';
            remove.className = 'btn-close';
            remove.setAttribute('aria-label', 'Remove selected member');

            remove.addEventListener('click', function () {
                clearMemberSelection();
                memberSearch.value = '';
                memberSearch.focus();
            });

            card.append(details, remove);

            selectedMember.appendChild(card);
            selectedMember.style.display = 'block';
        }

        memberSearch.addEventListener('input', function () {
            clearMemberSelection();
            clearTimeout(memberTimer);

            const term = memberSearch.value.trim();
            const sequence = ++memberSequence;

            if (memberController) {
                memberController.abort();
            }

            if (term.length < 2) {
                hideMemberSuggestions();
                return;
            }

            memberTimer = setTimeout(async function () {
                memberController = new AbortController();

                try {
                    const url = createSearchUrl('member', term);

                    const members = await fetchJson(
                        url,
                        memberController.signal
                    );

                    if (sequence !== memberSequence) {
                        return;
                    }

                    memberSuggestions.replaceChildren();

                    if (!Array.isArray(members) || members.length === 0) {
                        memberSuggestions.appendChild(
                            element(
                                'div',
                                'list-group-item small text-body-secondary',
                                'No matching members found.'
                            )
                        );
                    } else {
                        members.forEach(function (member) {
                            const button = document.createElement('button');

                            button.type = 'button';
                            button.className = 'list-group-item list-group-item-action';

                            button.appendChild(
                                element('div', 'fw-semibold small', member.full_name)
                            );

                            button.appendChild(
                                element(
                                    'small',
                                    'text-body-secondary d-block',
                                    [
                                        member.mobile,
                                        member.email,
                                        member.membership_number
                                            ? `Membership: ${member.membership_number}`
                                            : null
                                    ].filter(Boolean).join(' · ')
                                )
                            );

                            button.addEventListener('click', function () {
                                selectMember(member);
                            });

                            memberSuggestions.appendChild(button);
                        });
                    }

                    memberSuggestions.style.display = 'block';
                } catch (error) {
                    if (error.name !== 'AbortError') {
                        hideMemberSuggestions();
                    }
                }
            }, 250);
        });

        document.addEventListener('click', function (event) {
            if (
                !memberSuggestions.contains(event.target)
                && event.target !== memberSearch
            ) {
                hideMemberSuggestions();
            }
        });

        if (initialMember) {
            selectMember(initialMember);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Restore Old Items
    |--------------------------------------------------------------------------
    */

    async function restoreOldItems() {
        if (!oldItems || typeof oldItems !== 'object') {
            return;
        }

        const ids = Object.keys(oldItems);

        if (ids.length === 0) {
            return;
        }

        try {
            const url = createSearchUrl('product');

            ids.forEach(function (id) {
                url.searchParams.append('ids[]', id);
            });

            const products = await fetchJson(url);

            if (!Array.isArray(products)) {
                return;
            }

            ids.forEach(function (id) {
                const data = products.find(
                    product => String(product.id) === String(id)
                );

                if (!data) {
                    return;
                }

                const product = normalizeProduct(data);
                const old = oldItems[id] || {};

                let quantity = parseInt(old.quantity ?? 1, 10);

                if (!Number.isInteger(quantity) || quantity < 0) {
                    quantity = 0;
                }

                const legacySerials = Array.isArray(old.serials)
                    ? old.serials.join(',')
                    : '';

                const selected = {
                    ...product,

                    // Always page for book/page products.
                    sale_unit: product.has_pages ? 'page' : 'unit',

                    quantity,

                    serial_input: old.serial_input ?? legacySerials
                };

                const maximum = availableQuantity(selected);

                if (Number.isFinite(maximum)) {
                    selected.quantity = Math.min(quantity, maximum);
                }

                selectedProducts.set(String(product.id), selected);
            });

            renderSelectedProducts();
        } catch (error) {
            console.error('Unable to restore selected products.', error);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Serial Parser
    |--------------------------------------------------------------------------
    */

    function parseSerialInput(input) {
        const raw = String(input || '').trim();

        if (!raw) {
            return {
                valid: true,
                serials: []
            };
        }

        const serials = [];
        const parts = raw.split(',');

        for (const originalPart of parts) {
            const part = originalPart.trim();

            if (!part) {
                return {
                    valid: false,
                    message: 'Empty serial value found.'
                };
            }

            if (/^\d+$/.test(part)) {
                serials.push(part);
            } else {
                const match = part.match(/^(\d+)-(\d+)$/);

                if (!match) {
                    return {
                        valid: false,
                        message: `Invalid serial format: ${part}`
                    };
                }

                const start = Number(match[1]);
                const end = Number(match[2]);

                if (
                    !Number.isSafeInteger(start)
                    || !Number.isSafeInteger(end)
                    || end < start
                ) {
                    return {
                        valid: false,
                        message: `Invalid serial range: ${part}`
                    };
                }

                const count = end - start + 1;

                if (count > 500 || serials.length + count > 500) {
                    return {
                        valid: false,
                        message: 'Maximum 500 serial numbers are allowed.'
                    };
                }

                for (let number = start; number <= end; number++) {
                    serials.push(String(number));
                }
            }

            if (serials.length > 500) {
                return {
                    valid: false,
                    message: 'Maximum 500 serial numbers are allowed.'
                };
            }
        }

        if (new Set(serials).size !== serials.length) {
            return {
                valid: false,
                message: 'Duplicate serial numbers are not allowed.'
            };
        }

        return {
            valid: true,
            serials
        };
    }

    /*
    |--------------------------------------------------------------------------
    | Submit Validation
    |--------------------------------------------------------------------------
    */

    form.addEventListener('submit', function (event) {
        const messages = [];

        let hasPositiveQuantity = false;

        selectedProducts.forEach(function (product) {
            if (product.quantity > 0) {
                hasPositiveQuantity = true;
            }

            if (
                !Number.isInteger(product.quantity)
                || product.quantity < 0
                || product.quantity > 100000
            ) {
                messages.push(`${product.name}: invalid quantity.`);
            }

            if (
                product.has_pages
                && product.pages_per_book < 1
            ) {
                messages.push(
                    `${product.name}: pages per book is not configured.`
                );
            }

            if (
                product.has_pages
                && product.sale_unit !== 'page'
            ) {
                messages.push(
                    `${product.name}: invalid sale unit.`
                );
            }

            if (
                !product.has_pages
                && product.sale_unit !== 'unit'
            ) {
                messages.push(
                    `${product.name}: invalid sale unit.`
                );
            }

            if (
                product.stock_type === 'limited'
                && requiredStock(product) > product.stock_quantity
            ) {
                messages.push(`${product.name}: insufficient stock.`);
            }

            if (product.track_serials && product.quantity > 0) {
                const parsed = parseSerialInput(product.serial_input);

                if (!parsed.valid) {
                    messages.push(`${product.name}: ${parsed.message}`);
                } else if (parsed.serials.length !== product.quantity) {
                    messages.push(
                        `${product.name}: quantity is ${product.quantity}, `
                        + `but ${parsed.serials.length} serial number(s) were entered.`
                    );
                }
            }

            if (
                !product.track_serials
                && String(product.serial_input || '').trim() !== ''
            ) {
                messages.push(
                    `${product.name}: serial numbers are not required.`
                );
            }
        });

        if (selectedProducts.size === 0) {
            messages.push('Please select at least one product.');
        }

        if (!hasPositiveQuantity) {
            messages.push(
                'At least one product quantity must be greater than zero.'
            );
        }

        if (messages.length > 0) {
            event.preventDefault();
            alert([...new Set(messages)].join('\n'));
            return;
        }

        submitOrder.disabled = true;

        submitOrder.innerHTML =
            '<span class="spinner-border spinner-border-sm me-1"></span> Processing...';
    });

    /*
    |--------------------------------------------------------------------------
    | Initialize
    |--------------------------------------------------------------------------
    */

    renderSelectedProducts();

    restoreOldItems();
});
</script>
@endpush
