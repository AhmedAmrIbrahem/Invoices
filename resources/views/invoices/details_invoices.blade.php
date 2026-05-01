@extends('layouts.master')

@section('css')
    <link href="{{URL::asset('assets/plugins/prism/prism.css')}}" rel="stylesheet">
    <link href="{{URL::asset('assets/plugins/inputtags/inputtags.css')}}" rel="stylesheet">
    <link href="{{URL::asset('assets/plugins/custom-scroll/jquery.mCustomScrollbar.css')}}" rel="stylesheet">

    <link href="{{ URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('assets/plugins/datatable/css/buttons.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/plugins/datatable/css/responsive.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('assets/plugins/datatable/css/jquery.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/plugins/datatable/css/responsive.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet">
@endsection


@section('content')

    @if(session()->has('Delete'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>{{session()->get('Delete')}}</strong>
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if(session()->has('Add'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>{{session()->get('Add')}}</strong>
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif


    <div class="card mg-b-20">
        <div class="card-body">

            <div class="panel panel-primary tabs-style-3">

                <div class="tab-menu-heading">
                    <div class="tabs-menu">
                        <ul class="nav panel-tabs">
                            <li><a href="#tab11" class="active" data-toggle="tab">الفاتورة</a></li>
                            <li><a href="#tab12" data-toggle="tab">حالات الدفع</a></li>
                            <li><a href="#tab13" data-toggle="tab">المرفقات</a></li>
                        </ul>
                    </div>
                </div>


                <div class="panel-body tabs-menu-body">
                    <div class="tab-content">


                        {{-- tab1 --}}
                        <div class="tab-pane active" id="tab11">

                            <table id="example3" class="table key-buttons text-md-nowrap">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>رقم الفاتورة</th>
                                    <th>تاريخ الفاتورة</th>
                                    <th>تاريخ الاستحقاق</th>
                                    <th>المنتج</th>
                                    <th>القسم</th>
                                    <th>الخصم</th>
                                    <th>نسبة الضريبة</th>
                                    <th>قيمة الضريبة</th>
                                    <th>الاجمالي</th>
                                    <th>الحالة</th>
                                    <th>الملاحظات</th>
                                </tr>
                                </thead>

                                <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>{{$invoice->invoice_number}}</td>
                                    <td>{{$invoice->invoice_date}}</td>
                                    <td>{{$invoice->due_date}}</td>
                                    <td>{{$invoice->product}}</td>
                                    <td>{{$invoice->sections->section_name}}</td>
                                    <td>{{$invoice->discount}}</td>
                                    <td>{{$invoice->rate_vat}}</td>
                                    <td>{{$invoice->value_vat}}</td>
                                    <td>{{$invoice->total}}</td>
                                    <td>
                                        @if($invoice->value_status ==1)
                                            <span class="text-success">{{$invoice->status}}</span>
                                        @elseif($invoice->value_status ==2)
                                            <span class="text-danger">{{$invoice->status}}</span>
                                        @else
                                            <span class="text-warning">{{$invoice->status}}</span>
                                        @endif
                                    </td>
                                    <td>{{$invoice->note}}</td>
                                </tr>
                                </tbody>
                            </table>

                        </div>



                        {{-- tab2 --}}
                        <div class="tab-pane" id="tab12">

                            <table id="example1" class="table key-buttons text-md-nowrap">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>رقم الفاتورة</th>
                                    <th>المنتج</th>
                                    <th>القسم</th>
                                    <th>الحالة</th>
                                    <th>تم التعديل بواسطة</th>
                                    <th>الملاحظات</th>
                                </tr>
                                </thead>

                                <tbody>
                                <?php $i=0;?>
                                @foreach($invoices_details as $in_d)
                                        <?php $i++;?>
                                    <tr>
                                        <td>{{$i}}</td>
                                        <td>{{$in_d->invoice_number}}</td>
                                        <td>{{$in_d->product}}</td>
                                        <td>{{$invoice->sections->section_name}}</td>

                                        <td>
                                            @if($in_d->value_status ==1)
                                                <span class="text-success">{{$in_d->status}}</span>
                                            @elseif($in_d->value_status ==2)
                                                <span class="text-danger">{{$in_d->status}}</span>
                                            @else
                                                <span class="text-warning">{{$in_d->status}}</span>
                                            @endif
                                        </td>

                                        <td>{{$in_d->user}}</td>
                                        <td>{{$in_d->note}}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                        </div>



                        {{-- tab3 --}}
                        <div class="tab-pane" id="tab13">


                            {{-- إضافة المرفق فوق --}}
                            @can('اضافة مرفق')
                            <div class="card card-statistics mb-4">
                                <div class="card-body">

                                    <p class="text-danger">صيغة المرفق pdf jpeg jpg png</p>
                                    <form  action="{{ route('invoices_attachments.store') }}" method="post" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">

                                            <div class="col-md-8">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="customFile" name="file_name" required>
                                                    <label class="custom-file-label" for="customFile">حدد المرفق</label>
                                                </div>

                                                <input type="hidden" name="invoice_number" value="{{$invoice->invoice_number}}">
                                                <input type="hidden" name="invoice_id" value="{{$invoice->id}}">
                                            </div>


                                            <div class="col-md-4 text-right">
                                                <button type="submit" class="btn btn-primary btn-sm">تاكيد</button>
                                            </div>

                                        </div>

                                    </form>
                                </div>
                            </div>
                            @endcan


                            {{-- الجدول تحت --}}
                            <div class="table-responsive">
                                <table id="attachments_table" class="table key-buttons text-md-nowrap">

                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>رقم الفاتورة</th>
                                        <th>المرفقات</th>
                                        <th>العمليات</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                    <?php $i=0;?>
                                    @foreach($invoices_attachments as $in_a)
                                            <?php $i++;?>
                                        <tr>
                                            <td>{{$i}}</td>
                                            <td>{{$in_a->invoice_number}}</td>
                                            <td>{{$in_a->file_name}}</td>

                                            <td>

                                                <a target="_blank" class="btn btn-outline-success btn-sm"
                                                   href="{{ route('view_file',[$invoice->invoice_number,$in_a->file_name]) }}">
                                                    عرض
                                                </a>

                                                <a class="btn btn-outline-info btn-sm"
                                                   href="{{ route('download', [$invoice->invoice_number, $in_a->file_name]) }}">
                                                    تحميل
                                                </a>
                                                @can('حذف المرفق')
                                                <button class="btn btn-outline-danger btn-sm"
                                                        data-toggle="modal"
                                                        data-file_name="{{ $in_a->file_name }}"
                                                        data-invoice_number="{{ $in_a->invoice_number }}"
                                                        data-id_file="{{ $in_a->id }}"
                                                        data-target="#delete_file">
                                                    حذف
                                                </button>
                                                    @endcan
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>



    {{-- modal delete --}}
    <div class="modal fade" id="delete_file">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5>حذف المرفق</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <form action="{{ route('invoices.delete',0) }}" method="post">
                    @csrf
                    @method('DELETE')

                    <div class="modal-body">
                        <h6 class="text-center text-danger">هل انت متاكد</h6>

                        <input type="hidden" name="id_file" id="id_file">
                        <input type="hidden" name="file_name" id="file_name">
                        <input type="hidden" name="invoice_number" id="invoice_number">
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">الغاء</button>
                        <button type="submit" class="btn btn-danger">تاكيد</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
    </div>
    </div>
@endsection



@section('js')

    <script src="{{URL::asset('assets/plugins/jquery-ui/ui/widgets/datepicker.js')}}"></script>
    <script src="{{URL::asset('assets/plugins/select2/js/select2.min.js')}}"></script>
    <script src="{{URL::asset('assets/plugins/custom-scroll/jquery.mCustomScrollbar.concat.min.js')}}"></script>

    <script>
        $('#delete_file').on('show.bs.modal', function(event){
            var button = $(event.relatedTarget)
            var id_file = button.data('id_file')
            var file_name = button.data('file_name')
            var invoice_number = button.data('invoice_number')

            var modal = $(this)
            modal.find('#id_file').val(id_file)
            modal.find('#file_name').val(file_name)
            modal.find('#invoice_number').val(invoice_number)
        })
    </script>

    <script>
        $(".custom-file-input").on("change", function() {
            var fileName = $(this).val().split("\\").pop()
            $(this).siblings(".custom-file-label").addClass("selected").html(fileName)
        })
    </script>

@endsection
