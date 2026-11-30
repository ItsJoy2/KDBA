@php
    // The logo is embedded once as base64, so it always prints.
    $logoPath = public_path('assets/images/icons/KDBA.png');

    $logoDataUri = is_file($logoPath)
        ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
        : null;

    // $photoDataUri is prepared by the controller (base64 data URI or null).
    $photoDataUri = $photoDataUri ?? null;
@endphp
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

        /* Logo watermark (background image, defined once) */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 36mm;
            height: 36mm;
            transform: translate(-50%, -50%);
            opacity: 0.13;
            z-index: 0;
            pointer-events: none;
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
            @if ($logoDataUri)
            background-image: url('{{ $logoDataUri }}');
            @endif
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
            background-color: #fff;
        }

        /* Member photo (background image, defined once) */
        .member-photo {
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            @if ($photoDataUri)
            background-image: url('{{ $photoDataUri }}');
            @endif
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
            max-height: 19mm;
            overflow: hidden;
        }

        /* Member name: wraps to 2 lines, font shrinks for long names. */
        .details .name {
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 0.8mm;
            overflow-wrap: anywhere;
            word-break: normal;
        }

        .details .name.n-s { font-size: 8pt; }
        .details .name.n-m { font-size: 7.2pt; }
        .details .name.n-l { font-size: 6.6pt; }
        .details .name.n-xl { font-size: 5.8pt; }

        .details .info {
            font-size: 6.2pt;
            line-height: 1.3;
        }

        .details .row {
            display: grid;
            grid-template-columns: 9.5mm 1fr;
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

            <main class="sticker">

                <div class="watermark"></div>

                <div class="header">
                    KHAGRACHARI DISTRICT BAR ASSOCIATION
                    <small>Vakalatnama Sticker</small>
                </div>

                <div class="content">

                    @if ($photoDataUri)
                        <div class="member-photo"></div>
                    @else
                        <div class="photo-placeholder">PHOTO</div>
                    @endif

                    @php
                        $memberName = trim((string) ($sticker->user?->full_name ?? 'N/A'));
                        $nameLength = mb_strlen($memberName);

                        $nameClass = match (true) {
                            $nameLength <= 20 => 'n-s',
                            $nameLength <= 34 => 'n-m',
                            $nameLength <= 50 => 'n-l',
                            default => 'n-xl',
                        };
                    @endphp

                    <div class="details">
                        <div class="name {{ $nameClass }}">{{ $memberName }}</div>

                        <div class="info">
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

            // Photo and logo are embedded as base64 background images,
            // so a short delay is enough for them to be decoded.
            setTimeout(function () {
                window.print();
            }, 500);
        });

        // Close this tab automatically after the print dialog is finished.
        window.addEventListener('afterprint', function () {
            window.close();
        });
    </script>

</body>
</html>