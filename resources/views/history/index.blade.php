@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-6" id="transaction-container">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mt-6 mb-4 p-4 bg-green-50">
            <div class="flex items-center gap-8">
                <h1 class="text-2xl font-bold text-green-800">Daftar Riwayat @if (Auth::user()->role === 'admin')
                        Keseluruhan
                    @else
                        {{ Auth::user()->name }}
                    @endif
                </h1>

                <form action="">
                    <div class="flex flex-col sm:flex-row gap-4">
                        <div class="flex flex-col">
                            <label for="monthInput" class="block text-sm font-medium text-green-700">
                                Bulan
                            </label>
                            <input type="month" name="month" id="monthInput"
                                value="{{ request('month', $month ?? now()->format('Y-m')) }}" onchange="this.form.submit()"
                                class="mt-1 w-40 rounded-md border border-green-300 bg-white text-green-800 shadow-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                        </div>

                        <div class="flex flex-col">
                            <label for="weekInput" class="block text-sm font-medium text-green-700">
                                Minggu
                            </label>
                            <input type="week" name="week" id="weekInput" value="{{ request('week', $week ?? '') }}"
                                onchange="this.form.submit()"
                                class="mt-1 w-40 rounded-md border border-green-300 bg-white text-green-800 shadow-sm focus:ring-2 focus:ring-green-500 focus:outline-none">
                        </div>
                </form>
            </div>
        </div>

        <a onclick="downloadPDF()"
            class="cursor-pointer inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-md shadow hover:bg-green-700 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
            </svg>
            Unduh Riwayat
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
            <div class="flex items-center">
                {{ session('error') }}
            </div>
        </div>
    @endif

    @if (isset($startDate) && isset($endDate))
        <p class="text-sm text-green-600 font-medium mb-4">
            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}
        </p>
    @endif

    <div class="bg-white overflow-hidden shadow sm:rounded-lg">
        <div class="p-6">
            <div class="overflow-x-auto rounded-lg border border-green-200">
                <table class="min-w-full text-sm">
                    <thead class="bg-green-600 text-white uppercase tracking-wider text-xs">
                        <tr>
                            <th class="px-4 py-3 border border-green-500">No</th>
                            <th class="px-4 py-3 border border-green-500">Invoice</th>
                            <th class="px-4 py-3 border border-green-500">DateTime</th>
                            <th class="px-4 py-3 border border-green-500">Cashier</th>
                            <th class="px-4 py-3 border border-green-500">Total</th>
                            <th class="px-4 py-3 border border-green-500">Modal</th>
                            <th class="px-4 py-3 border border-green-500">Profit</th>
                            <th class="px-4 py-3 border border-green-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-green-200">
                        @forelse ($transactions as $transaction)
                            <tr class="hover:bg-green-50 transition-colors">
                                <td class="px-4 py-2 border border-green-200">{{ $loop->iteration }}</td>
                                <td class="px-4 py-2 border border-green-200">{{ $transaction->invoice ?? 'N/A' }}</td>
                                <td class="px-4 py-2 border border-green-200">
                                    {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y H:i') }}
                                </td>
                                <td class="px-4 py-2 border border-green-200">
                                    <span
                                        class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-medium">
                                        {{ $transaction->user_id }} - {{ $transaction->user->name }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 border border-green-200 font-medium">Rp
                                    {{ number_format($transaction->total_price_after, 0, ',', '.') }}</td>
                                <td class="px-4 py-2 border border-green-200">Rp
                                    {{ number_format($transaction->total_modal, 0, ',', '.') }}</td>
                                <td class="px-4 py-2 border border-green-200 font-medium">Rp
                                    {{ number_format($transaction->net_profit, 0, ',', '.') }}</td>
                                <td class="px-4 py-2 border border-green-200">
                                    <div class="flex gap-2">
                                        <a href="{{ route('history.show', $transaction->id) }}"
                                            class="inline-flex items-center px-3 py-1 bg-yellow-600 hover:bg-yellow-700 text-white rounded text-xs font-medium transition-colors">
                                            Show
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-4 text-center text-gray-500">No transactions found.
                                </td>
                            </tr>
                        @endforelse
                        <tr class="bg-green-50 font-semibold">
                            <td class="px-4 py-2 border border-green-200">{{ $totalTransactions }}</td>
                            <td colspan="3" class="px-4 py-2 border border-green-200 text-center">Jumlah</td>
                            <td class="px-4 py-2 border border-green-200 bg-green-100">Rp
                                {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                            <td class="px-4 py-2 border border-green-200 bg-green-100">Rp
                                {{ number_format($totalModal, 0, ',', '.') }}</td>
                            <td class="px-4 py-2 border border-green-200 bg-green-100">Rp
                                {{ number_format($totalProfit, 0, ',', '.') }}</td>
                            <td class="px-4 py-2 border border-green-200"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        function downloadPDF() {
            const element = document.getElementById('transaction-container');

            // Store original states of elements we'll modify
            const originalStates = [];

            // Hide the month and week inputs
            const monthInputContainer = element.querySelector('div.flex.flex-col.sm\\:flex-row.gap-4');
            if (monthInputContainer) {
                originalStates.push({
                    el: monthInputContainer,
                    className: monthInputContainer.className,
                    style: monthInputContainer.getAttribute('style')
                });
                monthInputContainer.style.display = 'none';
            }

            // Hide the download button
            const downloadButton = element.querySelector('a[onclick="downloadPDF()"]');
            if (downloadButton) {
                originalStates.push({
                    el: downloadButton,
                    className: downloadButton.className,
                    style: downloadButton.getAttribute('style')
                });
                downloadButton.style.display = 'none';
            }

            // Hide the Actions column header
            const headerRow = element.querySelector('thead tr');
            const actionsTh = headerRow?.querySelector('th:last-child');
            if (actionsTh) {
                originalStates.push({
                    el: actionsTh,
                    className: actionsTh.className,
                    style: actionsTh.getAttribute('style')
                });
                actionsTh.style.display = 'none';
            }

            // Hide all Actions cells in the table body
            const tbodyRows = element.querySelectorAll('tbody tr');
            tbodyRows.forEach(row => {
                const actionsCell = row.querySelector('td:last-child');
                if (actionsCell) {
                    originalStates.push({
                        el: actionsCell,
                        className: actionsCell.className,
                        style: actionsCell.getAttribute('style')
                    });
                    actionsCell.style.display = 'none';
                }
            });

            const datePeriod =
                "{{ isset($startDate) && isset($endDate) ? $startDate->format('d-M-Y') . '-' . $endDate->format('d-M-Y') : 'report' }}";

            const options = {
                margin: [0.1, 0.1, 0.1, 0.1],
                filename: `Transaction-History-${datePeriod}.pdf`,
                html2canvas: {
                    scale: 4,
                    useCORS: true
                },
                jsPDF: {
                    unit: 'in',
                    format: 'a4',
                    orientation: 'portrait'
                }
            };

            // Generate PDF
            html2pdf().set(options).from(element).save().then(() => {
                // Restore all modified elements to their original state
                originalStates.forEach(({
                    el,
                    className,
                    style
                }) => {
                    el.className = className;
                    if (style !== null) {
                        el.setAttribute('style', style);
                    } else {
                        el.removeAttribute('style');
                    }
                });
            });
        }
    </script>
@endpush
