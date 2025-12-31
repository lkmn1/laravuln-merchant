<?php

namespace App\Http\Controllers;

use App\Helpers\LogWriter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TxnController extends Controller
{
    private function requireLogin()
    {
        if (!session('uid')) {
            return redirect('/login');
        }
        return null;
    }

    public function dashboard()
    {
        if ($resp = $this->requireLogin()) return $resp;

        $mid = session('uid');

        $countTxn = DB::table('transactions')->where('merchant_id', $mid)->count();
        $sumAmt   = DB::table('transactions')->where('merchant_id', $mid)->sum('amount');

        return view('dashboard', [
            'merchant' => session('merchant_name'),
            'countTxn' => $countTxn,
            'sumAmt'   => $sumAmt,
        ]);
    }

    public function index(Request $r)
    {
        if ($resp = $this->requireLogin()) return $resp;

        $mid  = session('uid');
        $from = $r->query('from'); // YYYY-MM-DD
        $to   = $r->query('to');   // YYYY-MM-DD
        $rrn  = $r->query('rrn');

        $q = DB::table('transactions')
            ->where('merchant_id', $mid)
            ->orderByDesc('transaction_time');

        if ($from) $q->whereDate('transaction_time', '>=', $from);
        if ($to)   $q->whereDate('transaction_time', '<=', $to);
        if ($rrn)  $q->where('rrn', 'like', "%{$rrn}%");

        $rows = $q->limit(200)->get();

        return view('transactions', [
            'rows' => $rows,
            'from' => $from,
            'to'   => $to,
            'rrn'  => $rrn,
        ]);
    }
    public function show($id)
    {
        if ($resp = $this->requireLogin()) return $resp;

        $mid = session('uid');

        // Secure access control: merchant hanya boleh lihat transaksi miliknya
        $t = DB::table('transactions')
            ->where('id', $id)
            ->where('merchant_id', $mid)
            ->first();

        if (!$t) abort(404);

        $disputes = DB::table('disputes')
            ->where('transaction_id', $id)
            ->where('merchant_id', $mid)
            ->orderByDesc('id')
            ->get();

        return view('txn_show', [
            't' => $t,
            'disputes' => $disputes
        ]);
    }

    public function createDispute($id, Request $r)
    {
        if ($resp = $this->requireLogin()) return $resp;

        $mid = session('uid');

        // pastikan transaksi milik merchant ini
        $exists = DB::table('transactions')
            ->where('id', $id)
            ->where('merchant_id', $mid)
            ->exists();

        if (!$exists) abort(404);

        $comment = $r->input('comment');

        DB::table('disputes')->insert([
            'transaction_id' => $id,
            'merchant_id' => $mid,
            'comment_html' => e($comment), // simpan aman dulu
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('ok', 'Dispute submitted');
    }

    public function uploadProof($id, Request $r)
    {
        if ($resp = $this->requireLogin()) return $resp;

        $mid = session('uid');

        $exists = DB::table('transactions')
            ->where('id', $id)
            ->where('merchant_id', $mid)
            ->exists();

        if (!$exists) abort(404);

        $r->validate([
            'proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        $path = $r->file('proof')->store("proofs/merchant_$mid", 'public');

        DB::table('transactions')
            ->where('id', $id)
            ->update(['proof_path' => $path]);

        return back()->with('ok', 'Proof uploaded');
    }


    // ... di dalam TxnController.php

    public function exportCsv(Request $r)
    {
        if ($resp = $this->requireLogin()) return $resp;

        // VULNERABLE: Unserialize user input tanpa validasi
        $exportState = $r->input('export_state', '');
        
        if (!empty($exportState)) {
            // Pastikan class tersedia
            if (!class_exists('App\Helpers\LogWriter')) {
                require_once app_path('Helpers/LogWriter.php');
            }
            
            // ⚠️ CRITICAL VULNERABILITY: Unserialize tanpa validasi
            $state = unserialize(base64_decode($exportState));
            
            // Jika state adalah array, ambil columns
            if (is_array($state) && isset($state['columns'])) {
                $columns = $state['columns'];
            } else {
                $columns = $r->input('columns', ['id', 'rrn', 'amount']);
            }
        } else {
            $columns = $r->input('columns', ['id', 'rrn', 'amount']);
        }

        $mid = session('uid');
        $from = $r->input('from');
        $to = $r->input('to');
        $rrn = $r->input('rrn');

        $q = DB::table('transactions')
            ->where('merchant_id', $mid)
            ->orderByDesc('transaction_time');

        if ($from) $q->whereDate('transaction_time', '>=', $from);
        if ($to) $q->whereDate('transaction_time', '<=', $to);
        if ($rrn) $q->where('rrn', 'like', "%{$rrn}%");

        $transactions = $q->get();

        $filename = "transactions_" . date('Y-m-d') . ".csv";
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($transactions, $columns) {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, array_map('ucfirst', $columns));
            
            foreach ($transactions as $t) {
                $row = [];
                foreach ($columns as $col) {
                    $row[] = $t->$col ?? '';
                }
                fputcsv($file, $row);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

}
