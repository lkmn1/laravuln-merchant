<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Detail - Arsa Merchant</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        html,body{height:100%;width:100%;overflow-x:hidden}
        @keyframes slideIn{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
        .slide-in{animation:slideIn 0.6s ease-out forwards}
        .delay-100{animation-delay:0.1s;opacity:0}
        .delay-200{animation-delay:0.2s;opacity:0}
        .delay-300{animation-delay:0.3s;opacity:0}
    </style>
</head>
<body class="h-full w-full m-0 p-0 bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900">

<div class="fixed inset-0 overflow-hidden pointer-events-none">
    <div class="absolute top-0 -left-4 w-96 h-96 bg-purple-500 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-pulse"></div>
    <div class="absolute top-0 -right-4 w-96 h-96 bg-yellow-500 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-pulse" style="animation-delay:2s"></div>
    <div class="absolute -bottom-8 left-20 w-96 h-96 bg-pink-500 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-pulse" style="animation-delay:4s"></div>
</div>

<div class="relative z-10 min-h-screen">
    <nav class="bg-white bg-opacity-10 backdrop-blur-xl border-b border-white border-opacity-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-3">
                    <div class="h-10 w-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <span class="text-xl font-bold text-white">Arsa Merchant</span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="/dashboard" class="text-gray-300 hover:text-white transition-colors px-3 py-2 rounded-lg hover:bg-white hover:bg-opacity-10">Dashboard</a>
                    <a href="/transactions" class="text-gray-300 hover:text-white transition-colors px-3 py-2 rounded-lg hover:bg-white hover:bg-opacity-10">Transactions</a>
                    <form method="POST" action="/logout">
                        @csrf
                        <button type="submit" class="flex items-center space-x-2 px-4 py-2 bg-red-500 bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl transition-all duration-200 border border-red-400 border-opacity-30">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            <span class="hidden sm:inline">Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="/transactions" class="inline-flex items-center text-indigo-400 hover:text-indigo-300 mb-6 group">
            <svg class="w-5 h-5 mr-2 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Transactions
        </a>

        <div class="mb-6 slide-in">
            <h1 class="text-4xl font-bold text-white mb-2">Transaction #{{ $t->id }}</h1>
            <p class="text-gray-300">View and manage transaction details</p>
        </div>

        @if(session('ok'))
        <div class="mb-6 bg-green-500 bg-opacity-20 border border-green-500 border-opacity-30 rounded-xl p-4 slide-in">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-green-400 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                <p class="text-green-400 font-medium">{{ session('ok') }}</p>
            </div>
        </div>
        @endif

        @if(session('err'))
        <div class="mb-6 bg-red-500 bg-opacity-20 border border-red-500 border-opacity-30 rounded-xl p-4 slide-in">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-red-400 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                <p class="text-red-400 font-medium">{{ session('err') }}</p>
            </div>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white bg-opacity-10 backdrop-blur-xl rounded-2xl p-6 border border-white border-opacity-20 shadow-xl slide-in delay-100">
                <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Details
                </h2>
                <div class="space-y-3">
                    <div class="flex justify-between py-3 border-b border-white border-opacity-10">
                        <span class="text-gray-400">RRN</span>
                        <span class="text-white font-semibold">{{ $t->rrn }}</span>
                    </div>
                    <div class="flex justify-between py-3 border-b border-white border-opacity-10">
                        <span class="text-gray-400">Amount</span>
                        <span class="text-green-400 font-bold text-lg">Rp {{ number_format($t->amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between py-3 border-b border-white border-opacity-10">
                        <span class="text-gray-400">Time</span>
                        <span class="text-white font-semibold">{{ $t->transaction_time }}</span>
                    </div>
                    <div class="flex justify-between py-3">
                        <span class="text-gray-400">Status</span>
                        @if($t->status === 'SETTLED')
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-500 bg-opacity-20 text-green-400 border border-green-500 border-opacity-30">SETTLED</span>
                        @elseif($t->status === 'pending')
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-500 bg-opacity-20 text-yellow-400 border border-yellow-500 border-opacity-30">Pending</span>
                        @else
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-500 bg-opacity-20 text-red-400 border border-red-500 border-opacity-30">Failed</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="bg-white bg-opacity-10 backdrop-blur-xl rounded-2xl p-6 border border-white border-opacity-20 shadow-xl slide-in delay-200">
                <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Proof Document
                </h2>
                @if($t->proof_path)
                    @php
                    $url=asset('storage/'.$t->proof_path);
                    $ext=strtolower(pathinfo($t->proof_path,PATHINFO_EXTENSION));
                    $isImage=in_array($ext,['jpg','jpeg','png']);
                    $isPdf=($ext==='pdf');
                    @endphp
                    <div class="mb-4 p-4 bg-white bg-opacity-5 rounded-lg">
                        <p class="text-gray-300 mb-2"><span class="font-semibold text-white">File:</span> {{ basename($t->proof_path) }}</p>
                        <div class="flex space-x-2">
                            <a href="{{ $url }}" target="_blank" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold transition-all">Open</a>
                            <a href="{{ $url }}" download class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg text-sm font-semibold transition-all">Download</a>
                        </div>
                    </div>
                    @if($isImage)
                    <div class="mt-4"><img src="{{ $url }}" alt="proof" class="w-full rounded-lg border-2 border-white border-opacity-20"></div>
                    @elseif($isPdf)
                    <div class="mt-4"><iframe src="{{ $url }}" class="w-full h-96 rounded-lg border-2 border-white border-opacity-20"></iframe></div>
                    @else
                    <p class="text-gray-500 text-sm mt-4">Preview not available for this file type.</p>
                    @endif
                @else
                <p class="text-gray-500">No document uploaded yet.</p>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
            <div class="bg-white bg-opacity-10 backdrop-blur-xl rounded-2xl p-6 border border-white border-opacity-20 shadow-xl slide-in delay-300">
                <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                    Upload Proof
                </h2>
                <form method="POST" action="/transactions/{{ $t->id }}/upload-proof" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-gray-300 mb-2">Select File</label>
                        <input type="file" name="proof" required class="w-full px-4 py-3 bg-white bg-opacity-10 border-2 border-gray-600 rounded-xl text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 cursor-pointer">
                    </div>
                    <button type="submit" class="w-full px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white font-bold rounded-xl hover:from-green-700 hover:to-emerald-700 focus:outline-none focus:ring-4 focus:ring-green-300 transition-all shadow-lg">Upload Document</button>
                </form>
            </div>

            <div class="bg-white bg-opacity-10 backdrop-blur-xl rounded-2xl p-6 border border-white border-opacity-20 shadow-xl slide-in delay-300">
                <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    Submit Dispute
                </h2>
                <form method="POST" action="/transactions/{{ $t->id }}/dispute" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-gray-300 mb-2">Reason / Description</label>
                        <textarea name="comment" rows="4" required class="w-full px-4 py-3 bg-white bg-opacity-10 border-2 border-gray-600 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-500 focus:ring-opacity-50" placeholder="Explain the reason for dispute..."></textarea>
                    </div>
                    <button type="submit" class="w-full px-6 py-3 bg-gradient-to-r from-red-600 to-pink-600 text-white font-bold rounded-xl hover:from-red-700 hover:to-pink-700 focus:outline-none focus:ring-4 focus:ring-red-300 transition-all shadow-lg">Submit Dispute</button>
                </form>
            </div>
        </div>

        <div class="bg-white bg-opacity-10 backdrop-blur-xl rounded-2xl p-6 border border-white border-opacity-20 shadow-xl mt-6 slide-in delay-300">
            <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
                <svg class="w-6 h-6 mr-2 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Dispute History
            </h2>
            @forelse($disputes as $d)
            <div class="p-4 bg-white bg-opacity-5 rounded-lg mb-3 border-l-4 border-yellow-500">
                <div class="text-gray-300">{!! $d->comment_html !!}</div>
                <p class="text-sm text-gray-500 mt-2">{{ $d->created_at }}</p>
            </div>
            @empty
            <div class="text-center py-8">
                <div class="inline-flex p-4 bg-white bg-opacity-10 rounded-full mb-4">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <p class="text-gray-400">No disputes recorded</p>
            </div>
            @endforelse
        </div>
    </div>

    <footer class="mt-12 py-6 text-center text-gray-400 text-sm">
        <p>© 2024 Arsa Merchant. All rights reserved.</p>
    </footer>
</div>

</body>
</html>