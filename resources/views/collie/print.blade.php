<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Packing List {{ $no_pl }}</title>
    <style>
        @page {
            size: letter portrait;
            margin: 8mm 8mm 12mm 4mm;
            @bottom-left { content: "{{ now()->format('n/j/Y') }}"; font: 11pt "Times New Roman", Times, serif; }
            @bottom-right { content: "Halaman : " counter(page); font: 11pt "Times New Roman", Times, serif; }
        }
        @page :first {
            @bottom-right { content: ""; }
        }
        * { box-sizing: border-box; }
        body { margin: 0; color: #000; font: 11pt/1.22 "Times New Roman", Times, serif; }
        header { display: flex; justify-content: space-between; align-items: flex-start; padding-left: 1mm; padding-right: 12mm; }
        header strong { text-align: center; font-size: 12.65pt; font-weight: bold; line-height: 1.35; }
        header small { font-size: 11pt; white-space: nowrap; }
        .city { display: block; letter-spacing: 1.2mm; }
        .details {
            margin: 1mm 0 .8mm 73mm;
            display: grid;
            grid-template-columns: 18mm auto;
            column-gap: 2mm;
            line-height: 1.28;
        }
        h1 { margin: 0; font: inherit; }
        .sm { margin-top: .5mm; overflow-wrap: anywhere; }
        .page-header-num {
            text-align: right;
            margin-top: 1.5mm;
            padding-right: 2mm;
        }
        td {
            font-size: 10pt;
        }
        .page-header-num span { display: inline-block; min-width: 14mm; text-align: right; }
        table { width: 100%; table-layout: fixed; border-collapse: collapse; margin-top: .5mm; }
        th, td { padding: 1mm 0mm 1mm 0; text-align: left; vertical-align: top; overflow-wrap: anywhere; }
        th {
            font-size: 11pt;
            font-weight: bold;
            padding: 0 1mm 1.2mm 0;
            border-bottom: 1pt solid #000;
            vertical-align: bottom;
        }
        tbody tr:first-child td { padding-top: 2.2mm; }
        tr, .closing { break-inside: avoid; }
        .number { text-align: right; padding-right: 1mm; }
        .calc-cell {
            display: grid;
            grid-template-columns: 1fr 4mm 1fr 4mm;
            column-gap: 1mm;
            align-items: baseline;
        }
        .calc-num { text-align: right; }
        .calc-op { text-align: center; }
        .total-table { width: 100%; table-layout: fixed; border-collapse: collapse; margin-top: 1mm; }
        .total-table td { padding: .5mm 1mm .5mm 0; vertical-align: top; }
        .signatures { display: flex; margin-top: 7mm; padding-left: 22mm; }
        .signatures > div { width: 80mm; text-align: left; }
        .signature-name { margin-top: 15mm; padding-left: 4mm; }
        @media screen {
            body { max-width: 8.5in; padding: 8mm 8mm 12mm 4mm; margin: auto; }
            nav { margin-bottom: 6mm; }
        }
        @media print { nav { display: none; } }
    </style>
</head>
<body>
    <nav><button onclick="window.print()">Cetak dokumen</button></nav>
    <header>
        <strong>PT. OTTO PHARMACEUTICAL INDUSTRIES LTD<span class="city">BANDUNG</span></strong>
        <small>FM.LG.C-P.001.001.01</small>
    </header>
    <div class="details">
        <span></span><h1>PACKING LIST</h1>
        <span></span><span>{{ $no_pl }}</span>
        <span>Cabang</span><span>{{ $items->pluck('cabang')->filter()->unique()->implode(', ') }}</span>
        <span>Tanggal</span><span>{{ $tgl_col ? \Carbon\Carbon::parse($tgl_col)->format('d-m-Y') : '' }}</span>
    </div>
    <div class="sm">Berdasarkan No. SM : {{ $items->pluck('no_sm')->filter()->unique()->implode(', ') }}</div>
    <div>Rincian collie dengan kode sbb :</div>
    <div class="page-header-num">Halaman :<span>1</span></div>
    <table>
        <colgroup>
            <col style="width:10.5%"><col style="width:9%"><col style="width:44.5%">
            <col style="width:9%"><col style="width:15.5%"><col style="width:11.5%">
        </colgroup>
        <thead><tr>
            <th style="padding-left:1mm;">No. Collie</th><th>Kode</th><th>Nama Barang</th>
            <th class="number">Qty<br>(Box)</th><th></th><th class="number">Berat<br>(KG)</th>
        </tr></thead>
        <tbody>
            @foreach($items as $item)
            <tr>
                <td>{{ $item['no_col'] }}</td><td>{{ $item['code'] }}</td><td>{{ $item['nama'] }}</td>
                <td class="number">{{ number_format($item['qty']) }}</td>
                <td>
                    <div class="calc-cell">
                        <span class="calc-num">{{ number_format($item['qty1']) }}</span>
                        <span class="calc-op">X</span>
                        <span class="calc-num">{{ number_format($item['qty2']) }}</span>
                        <span class="calc-op">=</span>
                    </div>
                </td>
                <td class="number">{{ number_format($item['qtyr'], round($item['qtyr'], 1) == $item['qtyr'] ? 1 : 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <section class="closing">
        <table class="total-table">
            <colgroup>
                <col style="width:10.5%"><col style="width:9%"><col style="width:44.5%">
                <col style="width:9%"><col style="width:15.5%"><col style="width:11.5%">
            </colgroup>
            <tr>
                <td colspan="3"></td>
                <td class="number">Jumlah</td>
                <td>
                    <div class="calc-cell">
                        <span class="calc-num">{{ number_format($total_koli) }}</span>
                        <span class="calc-op"></span>
                        <span class="calc-num">Collie</span>
                        <span class="calc-op">=</span>
                    </div>
                </td>
                <td class="number">{{ number_format($items->sum('qtyr'), 2) }}</td>
            </tr>
        </table>
        <div class="signatures">
            <div>Yang Menerima :</div>
            <div>Yang Menyerahkan :<div class="signature-name">{{ auth()->user()->name }}</div></div>
        </div>
    </section>
    <script>window.addEventListener('load', () => window.print(), { once: true });</script>
</body>
</html>
