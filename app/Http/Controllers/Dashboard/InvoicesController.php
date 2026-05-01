<?php

namespace App\Http\Controllers\Dashboard;

use App\Exports\InvoicesExport;
use App\Http\Controllers\Controller;
use App\Models\Invoices;
use App\Models\InvoicesAttachments;
use App\Models\InvoicesDetails;
use App\Models\Section;
use App\Models\User;
use App\Notifications\Add_Invoices_New;
use App\Notifications\AddInvoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class InvoicesController extends Controller
{

    public function index()
    {
        $invoices = Invoices::all();
        return view('invoices.invoices', compact( 'invoices'));
    }


    public function create()
    {
        $sections = Section::all();
        return view('invoices.add_invoice', compact('sections'));
    }


    public function store(Request $request)
    {
//        return $request;
        Invoices::create([
            'invoice_number' => $request->invoice_number,
            'invoice_date' => $request->invoice_date,
            'due_date' => $request->due_date,
            'product' => $request->product,
            'section_id' => $request->section,
            'amount_collection' => $request->amount_collection,
            'amount_commission' => $request->amount_commission,
            'discount' => $request->discount,
            'value_vat' => $request->value_vat,
            'rate_vat' => $request->rate_vat,
            'total' => $request->total,
            'status' => 'غير مدفوعة',
            'value_status' => 2,
            'note' => $request->note,
            ]);

        $invoices_id = Invoices::latest()->first()->id;
        InvoicesDetails::create([
            'invoice_id' => $invoices_id,
           'invoice_number' => $request->invoice_number,
            'product' => $request->product,
            'section'=> $request->section,
            'status' => 'غير مدفوعة',
            'value_status' => 2,
            'note' => $request->note,
            'user' => Auth::user()->name,
        ]);

        if ($request->hasFile('pic')){
            $invoice_id = Invoices::latest()->first()->id;
            $image = $request->file('pic');
            $file_name = $image->getClientOriginalName();
            $invoice_number = $request->invoice_number;

            $attachments = new InvoicesAttachments();
            $attachments->file_name = $file_name;
            $attachments->invoice_number = $invoice_number;
            $attachments->created_by = Auth()->user()->name;
            $attachments->invoice_id = $invoice_id;
            $attachments->save();
        }

        $imageName = $request->file('pic')->getClientOriginalName();
        $request->pic->move(public_path('Attachments/' . $invoice_number), $imageName);

//        $user = User::first();
//        Notification::send($user, new AddInvoice($invoices_id));

        $user = User::get();
        $invoices = Invoices::latest()->first();
        Notification::send($user, new Add_Invoices_New($invoices));

        session()->flash('Add','تم اضافة الفاتورة بنجاح');
        return back();

    }


    public function show($id)
    {
        $invoices = Invoices::findorFail($id);
        return view('invoices.status_update', compact('invoices'));
    }


    public function edit($id)
    {
        $invoices = Invoices::findorFail($id);
        $sections = Section::all();
        return view('invoices.edit_invoice', compact('invoices', 'sections'));
    }


    public function update(Request $request)
    {
        $invoice = Invoices::findorFail($request->invoice_id);
        $invoice->update([
            'invoice_number' => $request->invoice_number,
            'invoice_date' => $request->invoice_date,
            'due_date' => $request->due_date,
            'product' => $request->product,
            'section_id' => $request->section,
            'amount_collection' => $request->amount_collection,
            'amount_commission' => $request->amount_commission,
            'discount' => $request->discount,
            'value_vat' => $request->value_vat,
            'rate_vat' => $request->rate_vat,
            'total' => $request->total,
            'note' => $request->note,
        ]);

        session()->flash('edit','تم تعديل بيانات الفاتورة بنجاح');
        return redirect()->route('invoices.index');
    }


    public function destroy(Request $request)
    {
        $id = $request->invoice_id;
        $invoices = Invoices::where('id', $id)->first();
        $attachments = InvoicesAttachments::where('invoice_id', $id)->first();

        $id_page = $request->id_page;
        if (!$id_page == 2){
            if(!empty($attachments->invoice_number)){
                Storage::disk('attachments')->delete($attachments->invoice_number.'/'.$attachments->file_name);
            }
        $invoices->forceDelete();
        session()->flash('delete_invoice');
        return redirect()->route('invoices.index');
        }
        else{
            $invoices->delete();
            session()->flash('archive_invoice');
            return redirect()->route('invoices_archive.index');
        }
        }


    public function getProduct($id){
        $products = DB::table('products')->where('section_id', $id)->pluck('product_name', 'id');
        return json_encode($products);
    }




    public function status_update(Request $request,$id){
        $invoices = Invoices::findorFail($id);
        if($request->status === 'مدفوعة'){{
        $invoices->update([
            'status' => $request->status,
            'value_status' => 1,
            'payment_date' => $request->payment_date,
            'note' => $request->note,
        ]);
        InvoicesDetails::create([
            'invoice_id' => $request->invoice_id,
            'invoice_number' => $request->invoice_number,
            'product' => $request->product,
            'section'=> $request->section,
            'status' => $request->status,
            'payment_date' => $request->payment_date,
            'value_status' => 1,
            'note' => $request->note,
            'user' => Auth::user()->name,
        ]);
        }
        }
        else{
            $invoices->update([
                'status' => $request->status,
                'value_status' => 3,
                'payment_date' => $request->payment_date,
                'note' => $request->note,
            ]);
            InvoicesDetails::create([
                'invoice_id' => $request->invoice_id,
                'invoice_number' => $request->invoice_number,
                'product' => $request->product,
                'section'=> $request->section,
                'status' => $request->status,
                'payment_date' => $request->payment_date,
                'value_status' => 3,
                'note' => $request->note,
                'user' => Auth::user()->name,
            ]);
        }
        session()->flash('status_update_invoice');
        return redirect()->route('invoices.index');

    }

    public function invoicesPaid(){
        $invoices = Invoices::where('value_status',1)->get();
        return view('invoices.invoices_paid',compact('invoices'));
    }


    public function invoicesUnpaid(){
        $invoices = Invoices::where('value_status',2)->get();
        return view('invoices.invoices_unpaid',compact('invoices'));
    }


    public function invoicesPartial(){
        $invoices = Invoices::where('value_status',3)->get();
        return view('invoices.invoices_partial',compact('invoices'));
    }


    public function print_invoices($id){
        $invoices = Invoices::findorFail($id);
        return view('invoices.print_invoice',compact('invoices'));
    }


    public function export()
    {
        return Excel::download(new InvoicesExport, 'Invoices.xlsx');
    }

    public function mark_as_read_all()
    {
        $userUnreadNotification = auth()->user()->unreadNotifications;

        if ($userUnreadNotification) {
            $userUnreadNotification->markAsRead();
            return redirect()->route('invoices.index');
        }
    }

}
