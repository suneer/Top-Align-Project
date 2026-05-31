<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\CberpCustomer;

class CustomerController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    public function apiIndex(Request $request)
    {
        $query = CberpCustomer::query();

        // Global search
        if ($search = $request->input('search')) {
            $query->where(function($q) use ($search){
                $q->where('name','like','%'.$search.'%')
                  ->orWhere('company','like','%'.$search.'%')
                  ->orWhere('address','like','%'.$search.'%')
                  ->orWhere('postbox','like','%'.$search.'%')
                  ->orWhere('city','like','%'.$search.'%');
            });
        }

        // Return full set (DataTables will handle paging/sorting client-side)
        $rows = $query->get(['customer_id','name','company','address','city','region','postbox','phone','contact_email1','email']);

        return response()->json(['data' => $rows]);
    }

    public function create()
    {
        return view('customers.form', ['customer' => new CberpCustomer()]);
    }

    public function showCopy()
    {
        return view('customers.copy');
    }

    public function showCopy2()
    {
        return view('customers.copy2');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'postbox' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:150',
        ]);

        $customer = CberpCustomer::create($data);

        return redirect()->route('dashboard')->with('status', 'Customer created');
    }

    public function edit($id)
    {
        $customer = CberpCustomer::findOrFail($id);
        return view('customers.form', compact('customer'));
    }

    public function update(Request $request, $id)
    {
        $customer = CberpCustomer::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'postbox' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:150',
        ]);

        $customer->update($data);

        // If opened in a new tab from dashboard, render a small page that will close and refresh opener.
        return view('customers.saved');
    }

    public function copyToCustomer2(Request $request)
    {
        // Copy rows from cberp_customers into cberp_customers2, but only columns that exist in destination.
        $srcRows = \DB::table('cberp_customers')->get();

        if ($srcRows->isEmpty()) {
            return back()->with('status','No records in cberp_customers to copy');
        }

        if (!Schema::hasTable('cberp_customers2')) {
            return back()->with('status','Destination table cberp_customers2 does not exist.');
        }

        $destColumns = Schema::getColumnListing('cberp_customers2');

        \DB::transaction(function() use ($srcRows, $destColumns) {
            // Use DELETE (transactional) instead of TRUNCATE (non-transactional in many DB engines)
            \DB::table('cberp_customers2')->delete();

            $rowsToInsert = [];
            foreach($srcRows as $r) {
                $arr = (array) $r;
                // Keep only keys that are in destination columns
                $filtered = array_intersect_key($arr, array_flip($destColumns));
                // If destination expects integer primary key and it's missing, still include as-is
                $rowsToInsert[] = $filtered;
            }

            // Chunk inserts to avoid heavy single insert
            $chunks = array_chunk($rowsToInsert, 500);
            foreach($chunks as $chunk) {
                if (!empty($chunk)) {
                    \DB::table('cberp_customers2')->insert($chunk);
                }
            }
        });

        return back()->with('status','Copied '.count($srcRows).' records to cberp_customers2');
    }

    public function copyToCustomers2(Request $request)
    {
        $srcRows = DB::table('cberp_customers')->get();

        if ($srcRows->isEmpty()) {
            return back()->with('status','No records in cberp_customers to copy');
        }

        if (!Schema::hasTable('customers2')) {
            return back()->with('status','Destination table customers2 does not exist.');
        }

        $destColumns = Schema::getColumnListing('customers2');

        DB::transaction(function() use ($srcRows, $destColumns) {
            // Delete existing rows transactionally
            DB::table('customers2')->delete();

            $rowsToInsert = [];
            foreach($srcRows as $r) {
                $arr = (array) $r;
                $filtered = array_intersect_key($arr, array_flip($destColumns));
                $rowsToInsert[] = $filtered;
            }

            $chunks = array_chunk($rowsToInsert, 500);
            foreach($chunks as $chunk) {
                if (!empty($chunk)) {
                    DB::table('customers2')->insert($chunk);
                }
            }
        });

        return back()->with('status','Copied '.count($srcRows).' records to customers2');
    }
}
