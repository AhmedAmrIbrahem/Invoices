<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Invoices;
use App\Models\Section;
use Illuminate\Http\Request;

class CustomersReportController extends Controller
{
    public function index(){
        $sections = Section::all();
        return view('reports.customers_report', compact('sections'));
    }


    public function customers_report(Request $request)
    {
        if($request->section && $request->product && $request->start_at =='' && $request->end_at == ''){
            $invoices = Invoices::select('*')->where('section_id', $request->section)->where('product', $request->product)->get();
            $sections = Section::all();

            return view('reports.customers_report',compact('sections'))->withDetails($invoices);
        }
            else{
                $start_at =date($request->start_at);
                $end_at =date($request->end_at);
                $sections = Section::all();

                $invoices = Invoices::whereBetween('invoice_Date',[$start_at,$end_at])->where('section_id', $request->section)->where('product', $request->product)->get();
                return view('reports.customers_report',compact('sections','start_at','end_at'))->withDetails($invoices);

            }
    }
}
