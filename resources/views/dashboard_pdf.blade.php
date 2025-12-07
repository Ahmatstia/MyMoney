<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 30px; }
        .info { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f4f4f4; }
        .income { color: green; }
        .expense { color: red; }
        .summary { margin-top: 30px; padding: 15px; background: #f9f9f9; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Transaksi Keuangan</h1>
        <p>Periode: 
            @if($periode == 'hari')
                7 Hari Terakhir
            @elseif($periode == 'minggu')
                8 Minggu Terakhir
            @elseif($periode == 'bulan')
                12 Bulan Terakhir
            @elseif($periode == 'tahun')
                5 Tahun Terakhir
            @endif
        </p>
        @if($selectedCategory)
            <p>Kategori: {{ $selectedCategory }}</p>
        @endif
        <p>Tanggal Export: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="info">
        <p><strong>Total Transaksi:</strong> {{ $transactions->count() }}</p>
        <p><strong>Rentang Tanggal:</strong> 
            @if($dateFilter['start'])
                {{ \Carbon\Carbon::parse($dateFilter['start'])->format('d/m/Y') }} - 
                {{ \Carbon\Carbon::parse($dateFilter['end'])->format('d/m/Y') }}
            @else
                Semua Data
            @endif
        </p>
    </div>

    @if($transactions->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Kategori</th>
                    <th>Nominal</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $t)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($t->tanggal)->format('d/m/Y') }}</td>
                        <td class="{{ $t->jenis == 'income' ? 'income' : 'expense' }}">
                            {{ $t->jenis == 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                        </td>
                        <td>{{ $t->kategori }}</td>
                        <td class="{{ $t->jenis == 'income' ? 'income' : 'expense' }}">
                            Rp {{ number_format($t->nominal, 0, ',', '.') }}
                        </td>
                        <td>{{ $t->deskripsi ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="summary">
            <h3>Ringkasan</h3>
            @php
                $totalIncome = $transactions->where('jenis', 'income')->sum('nominal');
                $totalExpense = $transactions->where('jenis', 'expense')->sum('nominal');
                $balance = $totalIncome - $totalExpense;
            @endphp
            <p>Total Pemasukan: <strong class="income">Rp {{ number_format($totalIncome, 0, ',', '.') }}</strong></p>
            <p>Total Pengeluaran: <strong class="expense">Rp {{ number_format($totalExpense, 0, ',', '.') }}</strong></p>
            <p>Saldo: <strong class="{{ $balance >= 0 ? 'income' : 'expense' }}">
                Rp {{ number_format($balance, 0, ',', '.') }}
            </strong></p>
        </div>
    @else
        <p style="text-align: center; color: #666; padding: 40px;">
            Tidak ada transaksi dalam periode ini.
        </p>
    @endif
</body>
</html>