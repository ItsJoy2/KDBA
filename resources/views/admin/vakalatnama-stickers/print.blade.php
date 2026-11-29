<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Vakalatnama Stickers - {{ $order->order_number }}</title>

    <style>
        @page {
            size: 70mm 45mm;
            margin: 0;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            color: #000;
        }

        /* ---------- Sticker ---------- */
        .sticker {
            width: 70mm;
            height: 45mm;
            padding: 2.5mm 3mm;
            overflow: hidden;
            page-break-after: always;
            break-after: page;
            position: relative;
            background: #fff;
        }

        .sticker:last-of-type {
            page-break-after: auto;
            break-after: auto;
        }

        /* Logo watermark */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 36mm;
            height: 36mm;
            transform: translate(-50%, -50%);
            object-fit: contain;
            opacity: 0.13;
            z-index: 0;
            pointer-events: none;
        }

        .header,
        .content,
        .barcode-area {
            position: relative;
            z-index: 1;
        }

        .header {
            text-align: center;
            font-size: 6.6pt;
            font-weight: 700;
            white-space: nowrap;
            letter-spacing: 0;
            border-bottom: 1px solid #000;
            padding-bottom: 0.6mm;
            margin-bottom: 1.2mm;
            line-height: 1.2;
        }

        .header small {
            display: block;
            font-size: 5.5pt;
            font-weight: 400;
        }

        .content {
            display: flex;
            gap: 2mm;
            align-items: flex-start;
        }

        .member-photo,
        .photo-placeholder {
            width: 16mm;
            height: 19mm;
            border: 1px solid #000;
            flex-shrink: 0;
            background: #fff;
        }

        .member-photo {
            object-fit: cover;
        }

        .photo-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 5pt;
            color: #555;
        }

        .details {
            flex: 1;
            min-width: 0;
            font-size: 7.2pt;
            line-height: 1.45;
        }

        .details .row {
            display: grid;
            grid-template-columns: 11.5mm 1fr;
            column-gap: 1mm;
            white-space: nowrap;
        }

        .details .label {
            font-weight: 700;
        }

        .details .label::after {
            content: ":";
        }

        .details .value {
            min-width: 0;
            overflow: hidden;
            text-overflow: clip;
        }

        .barcode-area {
            margin-top: 1.5mm;
            text-align: center;
        }

        .barcode {
            display: block;
            width: 100%;
            height: 10mm;
        }

        .unique-number {
            font-family: monospace;
            font-size: 8.5pt;
            font-weight: 700;
            letter-spacing: 1.5px;
            line-height: 1.1;
        }

        /* ---------- Screen: only a tiny status box, no sticker page ---------- */
        .screen-status {
            display: none;
        }

        @media screen {
            body {
                background: #f1f3f5;
            }

            .sticker-sheet {
                display: none;
            }

            .screen-status {
                display: block;
                max-width: 360px;
                margin: 18vh auto 0;
                padding: 24px;
                text-align: center;
                background: #fff;
                border-radius: 8px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, .12);
            }

            .screen-status button {
                padding: 8px 18px;
                margin: 4px;
                cursor: pointer;
            }
        }

        @media print {
            .screen-status {
                display: none !important;
            }

            body {
                background: #fff;
            }
        }
    </style>
</head>

<body>

    {{-- Visible on screen only while the print preview is opening. --}}
    <div class="screen-status">
        <strong>{{ $order->order_number }}</strong>
        <div style="margin: 6px 0 14px; font-size: 14px;">
            Opening print preview for {{ $stickers->count() }} sticker(s)...
        </div>

        <button type="button" onclick="window.print()">Open Print Preview</button>
        <button type="button" onclick="window.close()">Close</button>
    </div>

    <div class="sticker-sheet">
        @foreach ($stickers as $sticker)

            @php
                // ---- Resolve the member photo (works with several column names) ----
                $member = $sticker->user;
                $photoUrl = null;

                if ($member) {
                    try {
                        $photoUrl = $member->profile_photo_url ?? null;
                    } catch (\Throwable $e) {
                        $photoUrl = null;
                    }

                    if (! $photoUrl) {
                        $attributes = $member->getAttributes();

                        foreach (['profile_photo_path', 'profile_photo', 'photo', 'avatar', 'image', 'picture', 'profile_image'] as $column) {
                            if (! empty($attributes[$column])) {
                                $path = ltrim($attributes[$column], '/');

                                if (str_starts_with($path, 'http')) {
                                    $photoUrl = $path;
                                } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
                                    $photoUrl = asset('storage/' . $path);
                                } elseif (file_exists(public_path($path))) {
                                    $photoUrl = asset($path);
                                }

                                if ($photoUrl) {
                                    break;
                                }
                            }
                        }
                    }
                }
            @endphp

            <main class="sticker">

                <img class="watermark"
                     src="{{ asset('assets/images/icons/KDBA.png') }}"
                     alt="">

                <div class="header">
                    KHAGRACHARI DISTRICT BAR ASSOCIATION
                    <small>Vakalatnama Sticker</small>
                </div>

                <div class="content">

                    @if ($photoUrl)
                        <img class="member-photo"
                             src="{{ $photoUrl }}"
                             alt="Member photo">
                    @else
                        <div class="photo-placeholder">PHOTO</div>
                    @endif

                    <div class="details">
                        <div class="row">
                            <span class="label">Name</span>
                            <span class="value">{{ $sticker->user?->full_name ?? 'N/A' }}</span>
                        </div>

                        <div class="row">
                            <span class="label">Phone</span>
                            <span class="value">{{ $sticker->user?->mobile ?? 'N/A' }}</span>
                        </div>

                        <div class="row">
                            <span class="label">Record</span>
                            <span class="value">{{ $sticker->record_number ?? 'N/A' }}</span>
                        </div>

                        <div class="row">
                            <span class="label">Price</span>
                            <span class="value">৳{{ number_format((float) ($sticker->order?->unit_price ?? 0), 2) }}</span>
                        </div>

                        <div class="row">
                            <span class="label">Issued</span>
                            <span class="value">{{ $sticker->created_at?->format('d-m-Y h:i A') }}</span>
                        </div>
                    </div>
</div>

                <div class="barcode-area">
                    <svg class="barcode"
                         id="barcode-{{ $sticker->id }}"
                         data-code="{{ $sticker->unique_number }}">
                    </svg>

                    <div class="unique-number">
                        {{ $sticker->unique_number }}
                    </div>
                </div>

            </main>

        @endforeach
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>

    <script>
        window.addEventListener('load', function () {

            if (typeof JsBarcode === 'undefined') {
                alert('Barcode library could not be loaded. Please check your internet connection.');
                return;
            }

            document.querySelectorAll('.barcode').forEach(function (element) {
                JsBarcode(element, element.dataset.code, {
                    format: 'CODE128',
                    displayValue: false,
                    margin: 0,
                    height: 35,
                    width: 1.5
                });
            });

            // Wait until every image (member photos + watermark) is loaded.
            const images = Array.from(document.images);

            Promise.all(images.map(function (img) {
                if (img.complete) {
                    return Promise.resolve();
                }

                return new Promise(function (resolve) {
                    img.addEventListener('load', resolve);
                    img.addEventListener('error', resolve);
                });
            })).then(function () {
                setTimeout(function () {
                    window.print();
                }, 200);
            });
        });

        // Close this tab automatically after the print dialog is finished.
        window.addEventListener('afterprint', function () {
            window.close();
        });
    </script>

</body>
</html>