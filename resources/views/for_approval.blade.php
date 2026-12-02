@extends('layouts.header')
@section('css')
<link href="{{ asset('login_css/css/plugins/chosen/bootstrap-chosen.css') }}" rel="stylesheet">
@endsection
@section('content')

<div class="wrapper wrapper-content">
    <div class="row">
        <div class="col-lg-3">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>For Approval</h5>
                </div>
                <div class="ibox-content">
                    <h1 class="no-margins">{{ $copy_for_approvals->where('status', 'Pending')->count() + $change_for_approvals->where('status', 'Pending')->count() + $prr->where('status', 'Pending')->count() }}</h1>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Approved</h5>
                </div>
                <div class="ibox-content">
                    <h1 class="no-margins">{{count($copy_for_approvals->where('status','Approved'))+count($change_for_approvals->where('status','Approved')) + $prr->where('status', 'Completed')->count() }}</h1>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Declined</h5>
                </div>
                <div class="ibox-content">
                    <h1 class="no-margins">{{count($copy_for_approvals->where('status','Declined'))+count($change_for_approvals->where('status','Declined')) + $prr->where('status', 'Returned')->count() + $prr->where('status', 'Declined')->count() }}</h1>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Pending</h5>
                </div>
                <div class="ibox-content">
                    <h1 class="no-margins">{{ $pendingLevelZeroCount }}</h1>
                </div>
            </div>
        </div>
    </div>
    <div class='row'>
        <div class="col-lg-6">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Copy Requests</h5>
                </div>
                <div class="ibox-content">

                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover tables" >
                            <thead>
                                <tr>
                                    
                                    <th>Actions</th>
                                    <th>Reference Number</th>
                                    <th>Date Requested</th>
                                    <th>Document</th>
                                    <th>Requested By</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($copy_for_approvals->where('status','Pending') as $copy_approval)
                                @php
                                    $request = $copy_approval->copy_request;
                                @endphp
                                <tr>
                                    
                                    <td><a href="#"  data-target="#view_request_copy{{$copy_approval->copy_request->id}}" data-toggle="modal" class='btn btn-sm btn-info'><i class="fa fa-eye"></i></a></td>
                                    <td>CR-{{str_pad($request->id, 5, '0', STR_PAD_LEFT)}}</td>
                                    <td>{{date('M d Y',strtotime($copy_approval->copy_request->created_at))}}</td>
                                    <td><small>
                                        {{$copy_approval->copy_request->control_code}} Rev. {{$copy_approval->copy_request->revision}}<br>
                                        {{$copy_approval->copy_request->title}} <br>
                                        {{$copy_approval->copy_request->type_of_document}}
                                    </small></td>
                                    <td>{{$copy_approval->copy_request->user->name}}</td>
                                    
                                </tr>
                               
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Change Requests</h5>
                  
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover tables" >
                        <thead>
                        <tr>
                            <th>Actions</th>
                            <th>Reference Number</th>
                            <th>Date Requested</th>
                            <th>Document</th>
                            <th>Requested By</th>
                            <th>Request Type</th>
                        </tr>
                        </thead>
                        <tbody>
                            @foreach($change_for_approvals->where('status', 'Pending') as $change_approval)
                            @php
                                $request = $change_approval->change_request;
                            @endphp
                            <tr>
                                
                                <td>
                                    <a href="#"  data-target="#view_request_change{{$request->id}}" data-toggle="modal" class='btn btn-sm btn-info'><i class="fa fa-eye"></i></a>
                                    @if(auth()->user()->role == "Document Control Officer")
                                    <a href="#"  data-target="#edit_title{{$request->id}}" data-toggle="modal" class='btn btn-sm btn-warning'><i class="fa fa-edit"></i></a>
                                    @endif
                                </td>
                                <td>DICR-{{str_pad($request->id, 5, '0', STR_PAD_LEFT)}}</td>
                                <td>{{date('M d Y',strtotime($request->created_at))}}</td>
                                <td><small>
                                    {{$request->control_code}} Rev. {{$request->revision}}<br>
                                    {{$request->title}} <br>
                                    {{$request->type_of_document}}
                                </small></td>
                                <td>{{$request->user->name}}</td>
                                <td>{{$request->request_type}}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="row">
        @php
            $visiblePrr = $prr->filter(function ($request) {
                return in_array($request->status, ['Pending', 'Returned', 'Declined'])
                    || ($request->status === 'Completed' && $request->user_id == auth()->id());
            });
        @endphp
        <div class="col-lg-6">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5 class="title">Process Review Request</h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover tables">
                            <thead>
                                <tr>
                                    <th>Actions</th>
                                    <th>Reference Number</th>
                                    <th>Date Requested</th>
                                    <th>Document</th>
                                    <th>Request Type</th>
                                    <th>Requested by</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                              @foreach ($visiblePrr as $request)
                                <tr>
                                    <td>
                                        <button type="button btn-sm" data-target="#viewRequest{{ $request->id }}" data-toggle="modal" class="btn btn-sm btn-info">
                                            <i class="fa fa-eye"></i>
                                        </button>
                                        @if (auth()->user()->role === 'Document Control Officer' && $request->status === 'Pending')
                                            <a href="#" data-target="#acceptPRR{{ $request->id }}" data-toggle="modal" class="btn btn-sm btn-warning">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                        @endif
                                    </td>
                                    <td>{{ $request->reference_num ?? 'N/A' }}</td>
                                    <td>{{ $request->created_at ? $request->created_at->format('M d, Y') : 'N/A' }}</td>
                                    <td>
                                        {{ $request->control_code ?? 'N/A' }}<br>
                                        {{ $request->document_title ?? 'N/A' }}<br>
                                        {{ $request->type_of_document ?? 'N/A' }}
                                    </td>
                                    <td>{{ $request->type_of_request }}</td>
                                    <td>{{ optional($request->user)->name ?? 'N/A' }}</td>
                                    <td data-search="{{ $request->status }}">
                                        @if ($request->status == "Pending")
                                            <span class="label label-success">Pending</span>
                                        @elseif ($request->status == "Accepted")
                                            <span class="label label-info">Accepted</span>
                                        @elseif ($request->status == "Draft")
                                            <span class="label label-default">Draft</span>
                                        @elseif ($request->status == "Completed")
                                            <span class="label label-primary">Completed</span>
                                        @elseif ($request->status == "Returned")
                                            <span class="label label-danger">Returned</span>
                                        @elseif($request->status == "Declined")
                                            <span class="label label-danger">Declined</span>
                                        @endif
                                    </td>
                                </tr>
                              @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

         <div class="col-lg-6">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>For Pre-Assessment Requests</h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover tables" >
                            <thead>
                                <tr>
                                    <th>Actions</th>
                                    <th>Reference Number</th>
                                    <th>Date Requested</th>
                                    <th>Document</th>
                                    <th>Requested By</th>
                                    <th>Request Type</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingLevelZeroChangeRequests as $request)
                                    <tr>
                                        <td>
                                            <a href="#" data-target="#view_request{{$request->id}}" data-toggle="modal" class="btn btn-sm btn-info"><i class="fa fa-eye"></i></a>
                                        </td>
                                        <td>DICR-{{str_pad($request->id, 5, '0', STR_PAD_LEFT)}}</td>
                                        <td>{{date('M d Y', strtotime($request->created_at))}}</td>
                                        <td><small>
                                            {{$request->control_code}} Rev. {{$request->revision}}<br>
                                            {{$request->title}} <br>
                                            {{$request->type_of_document}}
                                        </small></td>
                                        <td>{{optional($request->user)->name ?? 'N/A'}}</td>
                                        <td>{{$request->request_type}}</td>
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
@foreach ($visiblePrr as $request)
    @include('process-review.view-details')
    @if (auth()->user()->role === 'Document Control Officer' && $request->status === 'Pending')
        @include('process-review.accept-prr')
    @endif
@endforeach
@foreach($change_for_approvals->where('status','Pending') as $change_approval)
@php
$request = $change_approval->change_request;
@endphp
@include('view_approval_change')
@include('edit_title')
@endforeach
@foreach($pendingLevelZeroChangeRequests as $request)
    @include('view_change_request', ['editableProcessReviewFields' => (int) $request->user_id === (int) auth()->id()])
@endforeach
@foreach($copy_for_approvals->where('status','Pending') as $copy_approval)
@php
$request = $copy_approval->copy_request;
@endphp
@include('view_approval_copy')
@endforeach
@endsection
@section('js')
<script src="{{ asset('login_css/js/plugins/dataTables/datatables.min.js')}}"></script>
<script src="{{ asset('login_css/js/plugins/chosen/chosen.jquery.js') }}"></script>
<script>
    function remove_required(id,value)
    {
        if(value=="Declined")
        {
            $('#soft_copy_'+id).prop('required',false);
            $('#pdf_copy_'+id).prop('required',false);

            $('.returnOptions'+id).css('display', 'none');
            $("#returned_to"+id).prop('required', false);
        }
        else if(value=="Returned")
        {
            $('#soft_copy_'+id).prop('required',false);
            $('#pdf_copy_'+id).prop('required',false);
            
            $('.returnOptions'+id).css('display', 'block');
            $("#returned_to"+id).prop('required', true);
        }
        else
        {
            $('#soft_copy_'+id).prop('required',true);
            $('#pdf_copy_'+id).prop('required',true);

            $('.returnOptions'+id).css('display', 'none');
            $("#returned_to"+id).prop('required', false);
        }
        
    }
    $(document).ready(function(){
        

        $('.cat').chosen({width: "100%"});
        $('.tables').DataTable({
            pageLength: 25,
            responsive: true,
            sorting: false,
            dom: '<"html5buttons"B>lTfgitp',
            buttons: [
                { extend: 'copy'},
                {extend: 'csv'},
                {extend: 'excel', title: 'ExampleFile'},
                {extend: 'pdf', title: 'ExampleFile'},

                {extend: 'print',
                 customize: function (win){
                        $(win.document.body).addClass('white-bg');
                        $(win.document.body).css('font-size', '10px');

                        $(win.document.body).find('table')
                                .addClass('compact')
                                .css('font-size', 'inherit');
                }
                }
            ]

        });

    });

    $(document).on('click', '.open-change-request-actions', function () {
        var $sourceModal = $(this).closest('.modal');
        var $actionModal = $($(this).data('target'));
        var sourceModalId = $sourceModal.attr('id');

        $actionModal.data('source-modal-id', sourceModalId);
        $actionModal.data('submission-action', null);
        $sourceModal.find('input[name="submission_action"]').val('');
        $sourceModal.one('hidden.bs.modal', function () {
            $actionModal.modal('show');
        });
        $sourceModal.modal('hide');
    });

    $(document).on('click', '.change-request-action-choice', function () {
        var $actionModal = $(this).closest('.modal');
        $actionModal.data('submission-action', $(this).data('submission-action'));
        $actionModal.one('hidden.bs.modal', function () {
            var sourceModalId = $actionModal.data('source-modal-id');
            var submissionAction = $actionModal.data('submission-action');
            var $sourceModal = $('#' + sourceModalId);

            if (submissionAction) {
                $sourceModal.one('shown.bs.modal', function () {
                    var $form = $sourceModal.find('form[id^="edit-change-request-"]');
                    $form.find('input[name="submission_action"]').val(submissionAction);
                    $form.find('.change-request-form-submit').trigger('click');
                    $actionModal.data('submission-action', null);
                });
            }

            $sourceModal.modal('show');
        });
        $actionModal.modal('hide');
    });

</script>
@endsection
