<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    private function requireAdmin()
    {
        if (!session('admin_uid')) {
            return redirect('/admin/login');
        }
        return null;
    }

    public function dashboard()
    {
        if ($resp = $this->requireAdmin()) return $resp;

        $merchantCount = DB::table('merchants')->count();
        $txnCount      = DB::table('transactions')->count();
        $disputeCount  = DB::table('disputes')->count();

        return view('admin/dashboard', [
            'merchantCount' => $merchantCount,
            'txnCount' => $txnCount,
            'disputeCount' => $disputeCount,
        ]);
    }

    public function merchants()
    {
        if ($resp = $this->requireAdmin()) return $resp;

        $rows = DB::table('merchants')->orderByDesc('id')->limit(200)->get();
        return view('admin/merchants', ['rows' => $rows]);
    }

    public function transactions(Request $r)
    {
        if ($resp = $this->requireAdmin()) return $resp;

        $from = $r->query('from');
        $to   = $r->query('to');
        $mid  = $r->query('merchant_id');

        $q = DB::table('transactions')
            ->join('merchants', 'transactions.merchant_id', '=', 'merchants.id')
            ->select('transactions.*', 'merchants.name as merchant_name')
            ->orderByDesc('transactions.transaction_time');

        if ($mid)  $q->where('transactions.merchant_id', $mid);
        if ($from) $q->whereDate('transactions.transaction_time', '>=', $from);
        if ($to)   $q->whereDate('transactions.transaction_time', '<=', $to);

        $rows = $q->limit(300)->get();

        return view('admin/transactions', [
            'rows' => $rows,
            'from' => $from,
            'to' => $to,
            'merchant_id' => $mid,
        ]);
    }

    public function disputes()
    {
        if ($resp = $this->requireAdmin()) return $resp;

        $rows = DB::table('disputes')
            ->join('merchants', 'disputes.merchant_id', '=', 'merchants.id')
            ->join('transactions', 'disputes.transaction_id', '=', 'transactions.id')
            ->select(
                'disputes.*',
                'merchants.name as merchant_name',
                'transactions.rrn as rrn',
                'transactions.amount as amount'
            )
            ->orderByDesc('disputes.id')
            ->limit(300)
            ->get();

        return view('admin/disputes', ['rows' => $rows]);
    }
}
