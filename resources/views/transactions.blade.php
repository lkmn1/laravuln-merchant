<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transactions - Arsa Merchant</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html, body {
            height: 100%;
            width: 100%;
            overflow-x: hidden;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .slide-in {
            animation: slideIn 0.6s ease-out forwards;
        }
        
        .delay-100 {
            animation-delay: 0.1s;
            opacity: 0;
        }
        
        .delay-200 {
            animation-delay: 0.2s;
            opacity: 0;
        }
        
        .delay-300 {
            animation-delay: 0.3s;
            opacity: 0;
        }
    </style>
</head>
<body class="h-full w-full m-0 p-0 bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900">

<!-- Animated Background Orbs -->
<div class="fixed inset-0 overflow-hidden pointer-events-none">
    <div class="absolute top-0 -left-4 w-96 h-96 bg-purple-500 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-pulse"></div>
    <div class="absolute top-0 -right-4 w-96 h-96 bg-yellow-500 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-pulse" style="animation-delay: 2s;"></div>
    <div class="absolute -bottom-8 left-20 w-96 h-96 bg-pink-500 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-pulse" style="animation-delay: 4s;"></div>
</div>

<div class="relative z-10 min-h-screen">
    <!-- Navbar -->
    <nav class="bg-white bg-opacity-10 backdrop-blur-xl border-b border-white border-opacity-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="h-10 w-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <span class="text-xl font-bold text-white">Arsa Merchant</span>
                </div>

                <!-- Navigation -->
                <div class="flex items-center space-x-4">
                    <a href="/dashboard" class="text-gray-300 hover:text-white transition-colors px-3 py-2 rounded-lg hover:bg-white hover:bg-opacity-10">
                        Dashboard
                    </a>
                    <form method="POST" action="/logout">
                        @csrf
                        <button type="submit" class="flex items-center space-x-2 px-4 py-2 bg-red-500 bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl transition-all duration-200 border border-red-400 border-opacity-30">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span class="hidden sm:inline">Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8 slide-in">
            <h1 class="text-4xl sm:text-5xl font-bold text-white mb-2">
                Transactions
            </h1>
            <p class="text-gray-300 text-lg">View and manage all your transaction history</p>
        </div>

        <!-- Filter Card -->
        <div class="bg-white bg-opacity-10 backdrop-blur-xl rounded-2xl p-6 border border-white border-opacity-20 shadow-xl mb-6 slide-in delay-100">
            <div class="flex items-center mb-4">
                <svg class="w-6 h-6 text-indigo-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                </svg>
                <h2 class="text-xl font-bold text-white">Filter Transactions</h2>
            </div>

            <form method="GET" action="/transactions">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <!-- From Date -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-300 mb-2">From Date</label>
                        <input 
                            type="date" 
                            name="from" 
                            value="{{ $from ?? '' }}"
                            class="w-full px-4 py-3 bg-white bg-opacity-10 border-2 border-gray-600 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:ring-opacity-50 transition-all"
                        >
                    </div>

                    <!-- To Date -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-300 mb-2">To Date</label>
                        <input 
                            type="date" 
                            name="to" 
                            value="{{ $to ?? '' }}"
                            class="w-full px-4 py-3 bg-white bg-opacity-10 border-2 border-gray-600 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:ring-opacity-50 transition-all"
                        >
                    </div>

                    <!-- RRN -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-300 mb-2">RRN</label>
                        <input 
                            type="text" 
                            name="rrn" 
                            placeholder="Enter RRN" 
                            value="{{ $rrn ?? '' }}"
                            class="w-full px-4 py-3 bg-white bg-opacity-10 border-2 border-gray-600 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:ring-opacity-50 transition-all"
                        >
                    </div>
                </div>

                <button 
                    type="submit" 
                    class="w-full md:w-auto px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold rounded-xl hover:from-indigo-700 hover:to-purple-700 focus:outline-none focus:ring-4 focus:ring-indigo-300 transition-all duration-200 shadow-lg hover:shadow-xl flex items-center justify-center"
                >
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Apply Filter
                </button>
            </form>
        </div>

        <!-- Export Card -->
        <div class="bg-white bg-opacity-10 backdrop-blur-xl rounded-2xl p-6 border border-white border-opacity-20 shadow-xl mb-6 slide-in delay-200">
            <div class="flex items-center mb-4">
                <svg class="w-6 h-6 text-green-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <h2 class="text-xl font-bold text-white">Export to CSV</h2>
            </div>

            <form method="POST" action="/transactions/export/csv">
                @csrf
                <input type="hidden" name="from" value="{{ $from ?? '' }}">
                <input type="hidden" name="to" value="{{ $to ?? '' }}">
                <input type="hidden" name="rrn" value="{{ $rrn ?? '' }}">
                <input type="hidden" name="export_state" value="{{ base64_encode(serialize(['columns' => ['id', 'rrn', 'amount']])) }}">
                
                <p class="text-sm font-semibold text-gray-300 mb-3">Select columns to export:</p>
                
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 mb-4">
                    <label class="flex items-center space-x-2 cursor-pointer group">
                        <input type="checkbox" name="columns[]" value="id" checked class="w-5 h-5 text-indigo-600 bg-gray-700 border-gray-600 rounded focus:ring-indigo-500 focus:ring-2">
                        <span class="text-gray-300 group-hover:text-white transition-colors">ID</span>
                    </label>
                    
                    <label class="flex items-center space-x-2 cursor-pointer group">
                        <input type="checkbox" name="columns[]" value="rrn" checked class="w-5 h-5 text-indigo-600 bg-gray-700 border-gray-600 rounded focus:ring-indigo-500 focus:ring-2">
                        <span class="text-gray-300 group-hover:text-white transition-colors">RRN</span>
                    </label>
                    
                    <label class="flex items-center space-x-2 cursor-pointer group">
                        <input type="checkbox" name="columns[]" value="amount" checked class="w-5 h-5 text-indigo-600 bg-gray-700 border-gray-600 rounded focus:ring-indigo-500 focus:ring-2">
                        <span class="text-gray-300 group-hover:text-white transition-colors">Amount</span>
                    </label>
                    
                    <label class="flex items-center space-x-2 cursor-pointer group">
                        <input type="checkbox" name="columns[]" value="card_mask" class="w-5 h-5 text-indigo-600 bg-gray-700 border-gray-600 rounded focus:ring-indigo-500 focus:ring-2">
                        <span class="text-gray-300 group-hover:text-white transition-colors">Card Mask</span>
                    </label>
                    
                    <label class="flex items-center space-x-2 cursor-pointer group">
                        <input type="checkbox" name="columns[]" value="transaction_time" class="w-5 h-5 text-indigo-600 bg-gray-700 border-gray-600 rounded focus:ring-indigo-500 focus:ring-2">
                        <span class="text-gray-300 group-hover:text-white transition-colors">Time</span>
                    </label>
                    
                    <label class="flex items-center space-x-2 cursor-pointer group">
                        <input type="checkbox" name="columns[]" value="status" class="w-5 h-5 text-indigo-600 bg-gray-700 border-gray-600 rounded focus:ring-indigo-500 focus:ring-2">
                        <span class="text-gray-300 group-hover:text-white transition-colors">Status</span>
                    </label>
                </div>

                <button 
                    type="submit" 
                    class="w-full md:w-auto px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white font-bold rounded-xl hover:from-green-700 hover:to-emerald-700 focus:outline-none focus:ring-4 focus:ring-green-300 transition-all duration-200 shadow-lg hover:shadow-xl flex items-center justify-center"
                >
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Export to CSV
                </button>
            </form>
        </div>

        <!-- Transactions Table -->
        <div class="bg-white bg-opacity-10 backdrop-blur-xl rounded-2xl border border-white border-opacity-20 shadow-xl slide-in delay-300 overflow-hidden">
            <div class="p-6 border-b border-white border-opacity-20">
                <div class="flex items-center justify-between">
                    <h2 class="text-2xl font-bold text-white flex items-center">
                        <svg class="w-6 h-6 mr-2 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Transaction List
                    </h2>
                    <span class="px-4 py-2 bg-indigo-500 bg-opacity-20 text-indigo-300 rounded-lg text-sm font-semibold">
                        {{ count($rows) }} Transactions
                    </span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-white bg-opacity-5">
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">RRN</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Amount</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Card</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Time</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white divide-opacity-10">
                        @forelse($rows as $r)
                        <tr class="hover:bg-white hover:bg-opacity-5 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $r->id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ $r->rrn }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-green-400">Rp {{ number_format($r->amount, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300 font-mono">{{ $r->card_mask }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ $r->transaction_time }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($r->status === 'SETTLED')
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-500 bg-opacity-20 text-green-400 border border-green-500 border-opacity-30">
                                        SETTLED
                                    </span>
                                @elseif($r->status === 'pending')
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-500 bg-opacity-20 text-yellow-400 border border-yellow-500 border-opacity-30">
                                        Pending
                                    </span>
                                @else
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-500 bg-opacity-20 text-red-400 border border-red-500 border-opacity-30">
                                        Failed
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <a href="/transactions/{{ $r->id }}" class="text-indigo-400 hover:text-indigo-300 font-semibold flex items-center group">
                                    Detail
                                    <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="inline-flex p-4 bg-white bg-opacity-10 rounded-full mb-4">
                                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                        </svg>
                                    </div>
                                    <p class="text-gray-400 text-lg mb-2">No transactions found</p>
                                    <p class="text-gray-500 text-sm">Try adjusting your filters</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="mt-12 py-6 text-center text-gray-400 text-sm">
        <p>© 2024 Arsa Merchant. All rights reserved.</p>
    </footer>
</div>

<script>
function updateExportState() {
    const checkboxes = document.querySelectorAll('input[name="columns[]"]:checked');
    const selectedColumns = Array.from(checkboxes).map(cb => cb.value);
    
    // Buat dummy base64 data (attacker bisa replace ini)
    const state = btoa(JSON.stringify({columns: selectedColumns}));
    document.getElementById('export_state').value = state;
}

// Update on checkbox change
document.querySelectorAll('input[name="columns[]"]').forEach(cb => {
    cb.addEventListener('change', updateExportState);
});

// Initialize
updateExportState();
</script>
</body>
</html>