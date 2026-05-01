<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Archive;
use App\Models\Invoices;
use Illuminate\Http\Request;

class ArchiveController extends Controller
{

    public function index()
    {
        $invoices = Invoices::onlyTrashed()->get();
        return view('invoices.invoices_archive',compact('invoices'));
    }


    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }


    public function show(Archive $archive)
    {
        //
    }


    public function edit( Archive $archive)
    {
        //
    }

    public function update(Request $request)
    {
        $id = $request->invoice_id;
        Invoices::withTrashed()->where('id', $id)->restore();
        session()->flash('restore_invoice');
        return redirect()->route('invoices.index');
    }


    public function destroy(Request $request)
    {
        $id = $request->invoice_id;
        Invoices::withTrashed()->where('id', $id)->forceDelete();
        session()->flash('delete_invoice');
        return redirect()->route('invoices_archive.index');

    }
}
