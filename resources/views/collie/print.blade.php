<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Packing List {{ $no_pl }}</title>
    <style>
        @page {
            size: auto; /* Ikuti ukuran kertas di dialog cetak. */
            margin: 6mm 5mm 10mm;
            @bottom-left { content: "{{ now()->format('d/m/Y') }}"; font: 7pt "Times New Roman", serif; }
            @bottom-right { content: "Halaman " counter(page); font: 7pt "Times New Roman", serif; }
        }
        * { box-sizing: border-box; }
        body { margin: 0; color: #000; font: 8pt/1.25 "Times New Roman", serif; }
        header { display: flex; justify-content: space-between; align-items: flex-start; }
        header strong { text-align: center; font-size: 8.6pt; }
        header small { font-size: 7pt; white-space: nowrap; }
        .city { display: block; margin-top: 1mm; letter-spacing: .6mm; }
        .details { width: fit-content; margin: 2mm auto 1mm; display: grid; grid-template-columns: auto auto; column-gap: 3mm; }
        h1 { margin: 0; font: inherit; }
        .sm { overflow-wrap: anywhere; }
        table { width: 100%; table-layout: fixed; border-collapse: collapse; margin-top: 4mm; }
        th, td { padding: 1.1mm .6mm; text-align: left; vertical-align: top; overflow-wrap: anywhere; }
        th { border-bottom: .25mm solid; vertical-align: bottom; }
        tr, .closing { break-inside: avoid; }
        .number { text-align: right; }
        .calc { text-align: center; }
        .total { text-align: right; margin: 1mm 0 6mm; }
        .signatures { display: flex; text-align: center; }
        .signatures > div { width: 45%; }
        .signature-name { margin-top: 12mm; }
        @media screen {
            body { max-width: 8.5in; padding: 6mm 5mm; margin: auto; }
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
    <table>
        <colgroup>
            <col style="width:11%"><col style="width:10%"><col style="width:37%">
            <col style="width:12%"><col style="width:18%"><col style="width:12%">
        </colgroup>
        <thead><tr>
            <th>No. Collie</th><th>Kode</th><th>Nama Barang</th>
            <th class="number">Qty<br>(Box)</th><th></th><th class="number">Berat<br>(KG)</th>
        </tr></thead>
        <tbody>
            @foreach($items as $item)
            <tr>
                <td>{{ $item['no_col'] }}</td><td>{{ $item['code'] }}</td><td>{{ $item['nama'] }}</td>
                <td class="number">{{ number_format($item['qty']) }}</td>
                <td class="calc">{{ number_format($item['qty1']) }} × {{ number_format($item['qty2']) }} =</td>
                <td class="number">{{ number_format($item['qtyr'], round($item['qtyr'], 1) == $item['qtyr'] ? 1 : 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <section class="closing">
        <div class="total">Jumlah &nbsp; {{ number_format($total_koli) }} &nbsp; Collie &nbsp; = &nbsp; {{ number_format($items->sum('qtyr'), 2) }}</div>
        <div class="signatures">
            <div>Yang Menerima :</div>
            <div>Yang Menyerahkan :<div class="signature-name">{{ auth()->user()->name }}</div></div>
        </div>
    </section>
    <script>window.addEventListener('load', () => window.print(), { once: true });</script>
</body>
</html>
