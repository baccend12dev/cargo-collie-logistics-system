<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak SPPB - {{ $header->no_sppb ?? $no_pl }}</title>
    <style>
        /* ============================================================== */
        /* 1. UKURAN KERTAS LETTER (215.9mm x 279.4mm) SESUAI VB6/CR5     */
        /* ============================================================== */
        @page {
            size: letter portrait;
            margin: 0; /* Margin 0 agar koordinat posisi presisi dengan blanko pada kertas Letter */
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        body {
            font-family: "Times New Roman", Times, serif;
            color: #000;
            background: #e2e8f0;
            margin: 0;
            padding: 20px 0;
            font-size: 9pt;
            line-height: 1.25;
        }

        /* Lembar Halaman Letter (Area Blanko 16cm x 20cm berada di kiri atas) */
        .sppb-page {
            width: 215.9mm;
            height: 279.4mm;
            max-height: 279.4mm;
            margin: 0 auto 20px auto;
            padding: 0;
            background: #fff;
            position: relative;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }

        /* ============================================================== */
        /* 2. MODE CETAK: FORMULIR JADI (BLANKO) vs KERTAS POLOS (HVS)   */
        /* ============================================================== */
        /* Default: Mode Blanko (Hanya Data yang dicetak, posisi absolut sesuai VB6) */
        body.mode-blanko .template-static {
            visibility: hidden !important;
        }
        body.mode-blanko .blanko-table-frame,
        body.mode-blanko .blanko-table-frame th,
        body.mode-blanko .blanko-table-frame td {
            border-color: transparent !important;
        }

        /* Mode HVS: Cetak Penuh Semua Garis & Kop */
        body.mode-hvs .template-static {
            visibility: visible !important;
        }
        body.mode-hvs .data-note {
            background: #fff;
            padding: 0.5mm 1mm;
        }

        /* Panduan batas area blanko 16x20cm hanya di layar monitor */
        .blanko-guide {
            position: absolute;
            top: 0;
            left: 0;
            width: 160mm;
            height: 200mm;
            border-right: 1px dashed #cbd5e1;
            border-bottom: 1px dashed #cbd5e1;
            pointer-events: none;
        }

        /* ============================================================== */
        /* 3. ELEMEN TEMPLATE STATIS (HANYA TAMPIL SAAT MODE HVS)         */
        /* ============================================================== */
        .form-code {
            position: absolute;
            top: 6mm;
            left: 118mm;
            width: 34mm;
            text-align: right;
            font-family: Arial, "Helvetica Neue", Helvetica, sans-serif;
            font-size: 8pt;
        }

        .company-kop {
            position: absolute;
            top: 7mm;
            left: 8mm;
            font-family: Arial, "Helvetica Neue", Helvetica, sans-serif;
            font-size: 10pt;
            font-style: italic;
            font-weight: bold;
            line-height: 1.2;
            text-transform: uppercase;
        }
        .company-kop div:last-child {
            letter-spacing: .6mm;
            text-decoration: underline;
        }

        .doc-title {
            position: absolute;
            top: 25mm;
            left: 8mm;
            width: 144mm;
            text-align: center;
            font-family: Arial, "Helvetica Neue", Helvetica, sans-serif;
            font-size: 12pt;
            font-weight: bold;
            text-decoration: underline;
            letter-spacing: 0.5px;
        }

        .lbl-no {
            position: absolute;
            top: 43mm;
            left: 8mm;
            font-weight: bold;
        }
        .lbl-kepada {
            position: absolute;
            top: 51.5mm;
            left: 8mm;
            font-weight: bold;
        }
        .lbl-tanggal {
            position: absolute;
            top: 43mm;
            left: 108mm;
            font-weight: bold;
        }

        /* Bingkai Tabel untuk Mode HVS */
        .blanko-table-frame {
            position: absolute;
            top: 79mm;
            left: 8mm;
            width: 144mm;
            border-collapse: collapse;
            table-layout: fixed;
            font-family: Arial, "Helvetica Neue", Helvetica, sans-serif;
            font-size: 8.5pt;
        }
        .blanko-table-frame th {
            height: 7mm;
            padding: 0 1mm;
            text-align: center;
            font-weight: bold;
            border: 1px solid #000;
        }
        .blanko-table-frame td {
            height: 77mm;
            border-left: 1px solid #000;
            border-right: 1px solid #000;
            border-bottom: 1px solid #000;
        }

        .sig-static-grid {
            position: absolute;
            top: 168mm;
            left: 8mm;
            width: 148mm;
            display: grid;
            grid-template-columns: 52mm 54mm 40mm;
            text-align: center;
            font-family: Arial, "Helvetica Neue", Helvetica, sans-serif;
        }
        .sig-col-title {
            font-weight: bold;
            font-size: 9.5pt;
            margin-bottom: 16mm;
        }
        .sig-line {
            width: 80%;
            margin: 0 auto 1mm auto;
            border-bottom: 1px solid #000;
        }
        .sig-subtext {
            font-size: 7.5pt;
        }

        .copy-note {
            position: absolute;
            top: 192mm;
            left: 8mm;
            font-family: Arial, "Helvetica Neue", Helvetica, sans-serif;
            font-size: 7.5pt;
            color: #111;
        }

        /* ============================================================== */
        /* 4. KOORDINAT DATA PRESISI (MENGIKUTI OUTPUT CRYSTALREPORT5 VB) */
        /* ============================================================== */
        .data-field {
            position: absolute;
            font-family: "Times New Roman", Times, serif;
            font-size: 9pt;
            line-height: 4.23mm; /* 12pt */
            font-weight: normal;
            color: #000;
        }

        .data-no-sppb {
            top: 43mm;
            left: 21.2mm;
            white-space: nowrap;
        }

        .data-tanggal {
            top: 43mm;
            left: 124.9mm;
            white-space: nowrap;
        }

        .data-customer {
            top: 51.5mm;
            left: 27.5mm;
            width: 85mm;
        }
        .data-customer-addr {
            white-space: pre-line;
        }

        .data-via-label {
            top: 64.2mm;
            left: 91mm;
            white-space: nowrap;
        }
        .data-via-val {
            top: 64.2mm;
            left: 99.5mm;
            width: 55mm;
            white-space: nowrap;
        }

        .data-halaman-label {
            top: 70.5mm;
            left: 110.1mm;
            white-space: nowrap;
        }
        .data-halaman-val {
            top: 70.5mm;
            left: 132mm;
            width: 14mm;
            display: flex;
            justify-content: space-between;
            white-space: nowrap;
        }

        /* Baris Surat Muat (10 baris per halaman, jarak per baris 6.10mm / 17.3pt) */
        .sm-row {
            position: absolute;
            left: 0;
            width: 160mm;
            height: 6.1mm;
            font-family: "Times New Roman", Times, serif;
            font-size: 9pt;
            line-height: 4.23mm;
            font-weight: normal;
        }
        .sm-cell {
            position: absolute;
            top: 0;
            white-space: nowrap;
            overflow: hidden;
        }
        .sm-col-no {
            left: 10mm;
            width: 6.8mm;
            text-align: right;
        }
        .sm-col-sm {
            left: 23.3mm;
            width: 54mm;
            text-align: left;
        }
        .sm-col-tgl {
            left: 80.4mm;
            width: 22mm;
            text-align: left;
        }
        .sm-col-qty {
            left: 101mm;
            width: 17.5mm;
            text-align: right;
        }
        .sm-col-berat {
            left: 124mm;
            width: 23.5mm;
            text-align: right;
        }

        /* Catatan Khusus */
        .data-note {
            top: 151.7mm;
            left: 23.3mm;
            width: 124mm;
            line-height: 4.23mm;
            word-break: break-word;
        }

        /* Tanda Tangan Data (Supir / Nopol & Nama Pengirim) */
        .data-angkutan {
            top: 181.4mm;
            left: 60mm;
            width: 54mm;
            text-align: center;
            white-space: nowrap;
        }
        .data-pengirim {
            top: 181.4mm;
            left: 116mm;
            width: 40mm;
            text-align: center;
            white-space: nowrap;
        }

        /* ============================================================== */
        /* 5. TOOLBAR KONTROL DI BROWSER                                  */
        /* ============================================================== */
        .print-toolbar {
            width: 215.9mm;
            margin: 0 auto 15px auto;
            background: #0f172a;
            color: #fff;
            padding: 10px 16px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-family: Arial, "Helvetica Neue", Helvetica, sans-serif;
            font-size: 12px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }

        .btn-action {
            padding: 6px 14px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            border: none;
            transition: 0.15s;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-print { background: #0284c7; color: white; }
        .btn-print:hover { background: #0369a1; }
        .btn-back { background: #475569; color: white; }
        .btn-back:hover { background: #334155; }

        .mode-switch {
            display: inline-flex;
            align-items: center;
            background: #1e293b;
            padding: 4px 8px;
            border-radius: 6px;
            gap: 8px;
            cursor: pointer;
            font-size: 11px;
            color: #cbd5e1;
        }
        .mode-switch input {
            cursor: pointer;
        }

        /* ============================================================== */
        /* 6. ATURAN CETAK (@media print)                                 */
        /* ============================================================== */
        @media print {
            .sppb-page + .sppb-page {
                break-before: page;
            }
            body {
                background: none !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .sppb-page {
                box-shadow: none !important;
                margin: 0 !important;
                width: 215.9mm !important;
                height: 279.4mm !important;
                max-height: 279.4mm !important;
                padding: 0 !important;
            }
        }
    </style>
</head>
<body class="mode-blanko" id="print-body">

    <!-- TOOLBAR CONTROLLER (Hanya tampil di layar monitor) -->
    <div class="print-toolbar no-print">
        <div style="display: flex; align-items: center; gap: 8px;">
            <span style="font-weight: bold; color: #38bdf8;">🖨️ Cetak SPPB</span>
            <span style="color: #64748b;">|</span>
            <span>Kertas: <strong>Letter</strong> (Area blanko 16 x 20 cm, Max 10 Baris/Lembar)</span>
        </div>

        <div style="display: flex; align-items: center; gap: 10px;">
            <!-- Switch Mode Cetak -->
            <label class="mode-switch" title="Aktifkan jika mencetak di kertas HVS putih polos. Nonaktifkan jika mencetak di kertas formulir jadi (pre-printed)">
                <input type="checkbox" id="toggle-mode" onchange="toggleTemplateMode(this.checked)">
                <span>Cetak Garis & Kop (Kertas Polos)</span>
            </label>

            <button onclick="window.close(); window.history.back();" class="btn-action btn-back">
                Kembali
            </button>
            <button onclick="window.print()" class="btn-action btn-print">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/></svg>
                Cetak Sekarang
            </button>
        </div>
    </div>

    @php
        $itemsPerPage = 10;

        // Jika list SM kosong, buat 1 halaman kosong agar blanko tetap terisi
        $pages = $smList->isNotEmpty() ? $smList->chunk($itemsPerPage) : collect([collect([])]);
        $totalPages = $pages->count();

        // Total akumulasi koli dan berat
        $totalCollieAll = number_format($header->jumlah ?: $items->sum('qty1'));
        $totalBeratAll  = number_format($header->berat ?: $items->sum('qtyr'), 1);
        $globalRowIndex = 1;

        // Tanggal SPPB
        $tglSppbRaw = $header->tgl_sppb ?? $header->tgl_col;
        $tglSppbFormatted = !empty($tglSppbRaw)
            ? (\Carbon\Carbon::parse($tglSppbRaw)->format('d F Y'))
            : date('d F Y');
    @endphp

    @foreach($pages as $pageIndex => $pageItems)
    @php
        $isLastPage = ($pageIndex + 1 === $totalPages);
        $hasNote = ($isLastPage && !empty(trim($header->cat ?? '')));
    @endphp

    <!-- ============================================================== -->
    <!-- LEMBAR CETAK HALAMAN KE-{{ $pageIndex + 1 }} DARI {{ $totalPages }}              -->
    <!-- ============================================================== -->
    <div class="sppb-page">
        <div class="blanko-guide no-print"></div>

        <!-- ELEMEN STATIS FORMULIR (TERSEMBUNYI DI MODE BLANKO) -->
        <span class="form-code template-static">FM.LG.C-P.001.003.00</span>
        <div class="company-kop template-static">
            <div>PT. OTTO PHARMACEUTICAL INDUSTRIES</div>
            <div>JL. DR. SETIABUDI Km. 12,1</div>
            <div>BANDUNG</div>
        </div>
        <div class="doc-title template-static">SURAT PENGANTAR PENGIRIMAN BARANG</div>
        <span class="lbl-no template-static">No. :</span>
        <span class="lbl-kepada template-static">Kepada :</span>
        <span class="lbl-tanggal template-static">Tanggal :</span>

        <table class="blanko-table-frame template-static">
            <colgroup>
                <col style="width:11mm"><col style="width:59mm"><col style="width:24mm">
                <col style="width:22mm"><col style="width:28mm">
            </colgroup>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nomor Surat Muat</th>
                    <th>Tanggal SM</th>
                    <th>Jumlah Collie</th>
                    <th>Berat (Kg)</th>
                </tr>
            </thead>
            <tbody>
                <tr><td></td><td></td><td></td><td></td><td></td></tr>
            </tbody>
        </table>

        <div class="sig-static-grid template-static">
            <div>
                <div class="sig-col-title">PENERIMA</div>
                <div class="sig-line"></div>
                <div class="sig-subtext">Tanda Tangan & Cap Perusahaan</div>
            </div>
            <div>
                <div class="sig-col-title">ANGKUTAN</div>
            </div>
            <div>
                <div class="sig-col-title">PENGIRIM</div>
            </div>
        </div>
        <div class="copy-note template-static">
            Putih (2 Lembar) - Ekspedisi, Hijau - Distribusi. Biru - Akutansi Biaya, Kuning - Arsip
        </div>

        <!-- DATA CETAK PRESISI SESUAI CRYSTALREPORT5 (VB6) -->
        <div class="data-field data-no-sppb">{{ $header->no_sppb ?? '' }}</div>
        <div class="data-field data-tanggal">{{ $tglSppbFormatted }}</div>

        <div class="data-field data-customer">
            <div>{{ $header->customer_name ?? 'PT. Mensa Bina Sukses' }}</div>
            <div class="data-customer-addr">{{ $header->customer_address ?? 'Pulo Kambing II/26 Kawasan Industri Pulogadung Jakarta Timur' }}</div>
        </div>

        <div class="data-field data-via-label">Via</div>
        <div class="data-field data-via-val">{{ $header->ekspedisi ?? 'Tunggal Jaya Expressindo' }}</div>

        <div class="data-field data-halaman-label">Halaman :</div>
        <div class="data-field data-halaman-val">
            <span>{{ $pageIndex + 1 }}</span><span>/</span><span>{{ $totalPages }}</span>
        </div>

        <!-- BARIS DATA SURAT MUAT (MAX 10 BARIS PER HALAMAN) -->
        @foreach($pageItems as $rowIdx => $sm)
        @php
            $isDocFirstRow = ($globalRowIndex === 1);
            $rowTopMm = 87.85 + ($loop->index * 6.10);
        @endphp
        <div class="sm-row" style="top: {{ number_format($rowTopMm, 2, '.', '') }}mm;">
            <span class="sm-cell sm-col-no">{{ $globalRowIndex }}</span>
            <span class="sm-cell sm-col-sm">{{ $sm['no_sm'] }}</span>
            <span class="sm-cell sm-col-tgl">{{ $sm['tgl_sm'] }}</span>
            @if($isDocFirstRow)
            <span class="sm-cell sm-col-qty">{{ $totalCollieAll }}</span>
            <span class="sm-cell sm-col-berat">{{ $totalBeratAll }}</span>
            @endif
        </div>
        @php $globalRowIndex++; @endphp
        @endforeach

        <!-- CATATAN KHUSUS -->
        @if($hasNote)
        @php
            $formattedNote = trim($header->cat);
            if (!str_starts_with($formattedNote, '*')) {
                $formattedNote = '* ' . $formattedNote;
            }
        @endphp
        <div class="data-field data-note">{!! nl2br(e($formattedNote)) !!}</div>
        @endif

        <!-- SUPIR / NOPOL & NAMA PENGIRIM -->
        <div class="data-field data-angkutan">{{ $header->supirnopol ?? '' }}</div>
        <div class="data-field data-pengirim">{{ auth()->user()->name ?? 'PENGIRIM' }}</div>

    </div>
    @endforeach

    <script>
        /**
         * Mengalihkan Mode Cetak:
         * - mode-blanko: Hanya data yang tercetak (untuk formulir jadi/bercetak fisik)
         * - mode-hvs: Cetak penuh semua kop dan border garis tabel (untuk kertas kosong polos)
         */
        function toggleTemplateMode(showFullTemplate) {
            const body = document.getElementById('print-body');
            if (showFullTemplate) {
                body.classList.remove('mode-blanko');
                body.classList.add('mode-hvs');
            } else {
                body.classList.remove('mode-hvs');
                body.classList.add('mode-blanko');
            }
        }
    </script>
</body>
</html>
