<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Invoices;
use App\Models\InvoicesAttachments;
use App\Models\InvoicesDetails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class InvoicesDetailsController extends Controller
{

    public function index()
    {
    }

    public function create()
    {
        //
    }


    public function store(Request $request)
    {



    }


    public function show(InvoicesDetails $invoicesDetails)
    {
        //
    }


    public function edit($id)
    {
        $invoice = Invoices::findorFail($id);
        $invoices_details = InvoicesDetails::where('invoice_id', $id)->get();
        $invoices_attachments = InvoicesAttachments::where('invoice_id', $id)->get();

        return view('invoices.details_invoices', compact('invoice','invoices_details','invoices_attachments'));
    }


    public function update(Request $request, InvoicesDetails $invoicesDetails)
    {
        //
    }


    public function destroy(Request $request)
    {
        $invoices = InvoicesAttachments::findOrFail($request->id_file);

        Storage::disk('attachments')->delete($request->invoice_number.'/'.$request->file_name);

        $invoices->delete();

        session()->flash('Delete','تم حذف المرفق بنجاح');

        return back();

    }

    public function get_file($invoice_number,$file_name)
    {
        return Storage::disk('attachments')->download($invoice_number.'/'.$file_name);
    }

    public function view_file($invoice_number, $file_name)
    {
        return Storage::disk('attachments')->response($invoice_number.'/'.$file_name);
    }

}
