<div class="modal change-request-modal" id="view_request{{$request->id}}" tabindex="-1" role="dialog"  >
    @php
        $displayValue = function ($value) {
            $value = trim((string) ($value ?? ''));
            return $value !== '' ? $value : 'N/A';
        };

        $canEditProcessReviewRequest = in_array($request->request_type, ['New', 'Revision'])
            && $request->process_review_id != null
            && isset($editableProcessReviewFields)
            && $editableProcessReviewFields;
    @endphp
    <div class="modal-dialog modal-lg " role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class='col-md-10'>
                    <h5 class="modal-title" id="exampleModalLabel">Change Request 
                        @if(optional($request->preAssessment)->status == "Pending") 
                            (Pre-Assessment) 
                        @else 
                            ({{ $displayValue($request->status) }})
                        @endif
                    </h5>
                </div>
                <div class='col-md-2'>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" >
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>

                <div class="modal-body" style="max-height: calc(100vh - 200px); overflow-y: auto;">
                    @if($canEditProcessReviewRequest)
                        <form id="edit-change-request-{{ $request->id }}" method="POST" action="{{ url('change-request-edit/'.$request->id) }}" enctype="multipart/form-data" onsubmit="show();">
                            {{ csrf_field() }}
                    @endif
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">Reference Number</label>
                                <p class="form-control-static">
                                    @if(optional($request->preAssessment)->status != "Pending")
                                        <b>DICR-{{ str_pad($request->id, 5, '0', STR_PAD_LEFT) }}</b>
                                    @else
                                        N/A
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">Type of Document</label>
                                @if($canEditProcessReviewRequest)
                                    <input type="text" name="type_of_document" class="form-control" value="{{ $request->type_of_document }}" required>
                                @else
                                    <p class="form-control-static">{{ $displayValue($request->type_of_document) }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">QPRR Reference Number</label>
                                <p class="form-control-static">
                                    @if($request->process_review_id)
                                        <a href="{{ route('process-review', ['reference_num' => $request->process_review_id]) }}">
                                            <b>{{ $request->process_review_id }}</b>
                                        </a>
                                    @else
                                        N/A
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">Classification</label>
                                @if($canEditProcessReviewRequest)
                                    <input type="text" name="classification" class="form-control" value="{{ $request->classification }}" required>
                                @else
                                    <p class="form-control-static">{{ $displayValue($request->classification) }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            @if($request->request_type != "Obsolete")
                                <div class="form-group">
                                    <label class="control-label">Draft Link</label>
                                    @if($canEditProcessReviewRequest)
                                        <input type="text" id="draft-link-{{ $request->id }}" name="link_draft" class="form-control" value="{{ $request->link_draft }}" required>
                                    @elseif($request->link_draft)
                                        <p class="form-control-static"><a href="{{ $request->link_draft }}" target="_blank">Draft Link</a></p>
                                    @else
                                        <p class="form-control-static">N/A</p>
                                    @endif
                                </div>
                            @endif
                            @if($request->original_attachment_pdf != null)
                                <p class="help-block">
                                    Original PDF:
                                    <a href="{{ url($request->original_attachment_pdf.'?page=hsn#toolbar=0') }}" target="_blank">Open PDF</a>
                                </p>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">Supporting Document</label>
                                @if($canEditProcessReviewRequest)
                                    <input type="file" name="supporting_document" class="form-control" accept="application/pdf">
                                    @if($request->supporting_documents != null)
                                        <p class="help-block">
                                            Current file:
                                            <a href="{{ url($request->supporting_documents) }}" target="_blank">Open document</a>
                                        </p>
                                    @else
                                        <p class="help-block">PDF only. Leave empty to keep the current file.</p>
                                    @endif
                                @elseif($request->supporting_documents != null)
                                    <p class="form-control-static">
                                        <a href="{{ url($request->supporting_documents) }}" target="_blank">Open document</a>
                                    </p>
                                @else
                                    <p class="form-control-static">N/A</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class='row '>
                        @if($request->request_type != "New" || $canEditProcessReviewRequest)
                            <div class='col-md-6' @if($canEditProcessReviewRequest) id="control-code-fields-{{ $request->id }}" style="{{ $request->request_type == 'New' ? 'display: none;' : '' }}" @endif>
                                <div class="form-group">
                                    <label class="control-label">Control Code / Revision</label>
                                    <p class="form-control-static">{{ $displayValue($request->control_code) }} / {{ $displayValue($request->revision) }}</p>
                                </div>
                            </div>
                        @endif
                        <div class='col-md-6'>
                            <div class="form-group">
                                <label class="control-label">Title</label>
                                @if($canEditProcessReviewRequest)
                                    <input type="text" name="title" class="form-control" value="{{ $request->title }}" required>
                                @else
                                    <p class="form-control-static">{{ $displayValue($request->title) }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class='row '>
                        <div class='col-md-6'>
                            <div class="form-group">
                                <label class="control-label">Requested By</label>
                                <p class="form-control-static">{{ $displayValue(optional($request->user)->name) }}</p>
                            </div>
                        </div>
                        <div class='col-md-6'>
                            <div class="form-group">
                                <label class="control-label">Date Requested</label>
                                <p class="form-control-static">{{ $displayValue($request->created_at ? date('M d, Y', strtotime($request->created_at)) : null) }}</p>
                            </div>
                        </div>
                    </div>
                    <hr>
                    @php
                        $reasonForChangesOptions = [
                            'Updated Regulations or Standards' => 'Updated Regulations or Standards (Legal Compliance and ISO standards)',
                            'Process Improvement' => 'Process Improvement (Technological Advancements & Operational Processes)',
                            'Nonconformities' => 'Nonconformities (External and Internal Findings)',
                            'Document Modification' => 'Document Modification (error correction, change in scope and objective, revision and new forms, minimal modifications such as adding columns, changes in formats, etc.)',
                            'Top Management Directive' => 'Top Management Directive',
                        ];
                    @endphp
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">Request Type</label>
                                @if($canEditProcessReviewRequest)
                                    <select name="request_type" id="request-type-{{ $request->id }}" class="form-control" required onchange="document.getElementById('revision-fields-{{ $request->id }}').style.display = this.value === 'Revision' ? '' : 'none'; document.getElementById('control-code-fields-{{ $request->id }}').style.display = this.value === 'Revision' ? '' : 'none'; document.getElementById('draft-link-{{ $request->id }}').required = this.value !== 'Obsolete'; document.getElementById('from-clause-{{ $request->id }}').required = this.value === 'Revision'; document.getElementById('to-changes-{{ $request->id }}').required = this.value === 'Revision';">
                                        @foreach(['New', 'Revision', 'Obsolete'] as $requestType)
                                            <option value="{{ $requestType }}" {{ $request->request_type === $requestType ? 'selected' : '' }}>{{ $requestType }}</option>
                                        @endforeach
                                    </select>
                                @else
                                    <p class="form-control-static">{{ $displayValue($request->request_type) }}</p>
                                @endif
                            </div>
                        </div>
                        @if($request->request_type != 'Obsolete')
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Reason for Changes</label>
                                    @if($canEditProcessReviewRequest)
                                        <select name="reason_for_changes" class="form-control" required>
                                            <option value=""></option>
                                            @if($request->reason_for_changes && !isset($reasonForChangesOptions[$request->reason_for_changes]))
                                                <option value="{{ $request->reason_for_changes }}" selected>
                                                    Current reason: {{ $request->reason_for_changes }}
                                                </option>
                                            @endif
                                            @foreach($reasonForChangesOptions as $reasonValue => $reasonLabel)
                                                <option value="{{ $reasonValue }}" {{ $request->reason_for_changes === $reasonValue ? 'selected' : '' }}>
                                                    {{ $reasonLabel }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @else
                                        @php
                                            $reasonForChanges = $reasonForChangesOptions[$request->reason_for_changes]
                                                ?? $request->reason_for_changes;
                                        @endphp
                                        <p class="form-control-static">{{ $displayValue($reasonForChanges) }}</p>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class='row'>
                        <div class='col-md-12 '>
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    @if($request->request_type != "Revision")
                                        Descriptions/Remarks
                                    @else
                                    Reason/s for Change
                                    @endif
                                </div>
                                <div class="panel-body">
                                    @if($canEditProcessReviewRequest)
                                        <textarea name="description" rows="5" class="form-control" required>{{ $request->change_request }}</textarea>
                                    @else
                                        {!! nl2br(e($displayValue($request->change_request))) !!}
                                    @endif
                                </div>
                            </div>
                            
                            
                        </div>
                    </div>
                 
                    @if($canEditProcessReviewRequest)
                                <input type="hidden" name="effective_date" value="{{ $request->effective_date ? date('Y-m-d', strtotime($request->effective_date)) : '' }}">
                                <div id="revision-fields-{{ $request->id }}" style="{{ $request->request_type == 'Revision' ? '' : 'display: none;' }}">
                                <div class="row m-t-sm">
                                    <div class="col-md-6">
                                        <div class="panel panel-primary">
                                            <div class="panel-heading">
                                                From (Indicate clause)
                                            </div>
                                            <div class="panel-body">
                                                <textarea class="form-control" rows="8" id="from-clause-{{ $request->id }}" name="from_clause" {{ $request->request_type === 'Revision' ? 'required' : '' }}>{{ $request->indicate_clause }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="panel panel-primary">
                                            <div class="panel-heading">
                                                To (Indicate the changes)
                                            </div>
                                            <div class="panel-body">
                                                <textarea class="form-control" rows="8" id="to-changes-{{ $request->id }}" name="to_changes" {{ $request->request_type === 'Revision' ? 'required' : '' }}>{{ $request->indicate_changes }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                </div>
                                <button type="submit" form="edit-change-request-{{ $request->id }}" name="submission_action" value="submit" class="change-request-form-submit" tabindex="-1" aria-hidden="true" style="display: none;"></button>
                        </form>
                    @elseif($request->request_type == "Revision")
                        <div class='row '>
                            <div class='col-md-6 '>
                                <div class="panel panel-primary">
                                    <div class="panel-heading">
                                        From (Indicate clause)
                                    </div>
                                    <div class="panel-body">
                                        {!! nl2br(e($displayValue($request->indicate_clause))) !!}
                                    </div>
                                </div>
                            </div>
                            <div class='col-md-6'>
                                <div class="panel panel-primary">
                                    <div class="panel-heading">
                                        To (Indicate the changes)
                                    </div>
                                    <div class="panel-body">
                                    {!! nl2br(e($displayValue($request->indicate_changes))) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    <hr>
                    Action : @if(optional($request->preAssessment)->status == "Pending") <b>Pre-Assessment</b> @else <b>Change Request</b> @endif
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            Approvers
                        </div>
                        <div class="panel-body">
                            <div class='row'>
                                <div class='col-md-3  border border-primary border-top-bottom border-left-right'>
                                    Name
                                </div>
                                <div class='col-md-3  border border-primary border-top-bottom border-left-right'>
                                    Status
                                </div>
                                <div class='col-md-2 border border-primary border-top-bottom border-left-right'>
                                    Start Date
                                </div>
                                <div class='col-md-2  border border-primary border-top-bottom border-left-right'>
                                   Action Date
                                </div>
                                <div class='col-md-2 border border-primary border-top-bottom border-left-right'>
                                    Remarks
                                </div>
                            </div>
                            @if(optional($request->preAssessment)->status == "Pending")
                                <div class='row'>
                                    <div class='col-md-3 border border-primary border-top-bottom border-left-right'>
                                        {{ $displayValue(optional(optional($request->preAssessment->approvers)->user)->name) }}
                                    </div>
                                    <div class='col-md-3 border border-primary border-top-bottom border-left-right'>
                                        {{ $displayValue(optional($request->preAssessment->approvers)->status) }}
                                    </div>
                                    <div class='col-md-2 border border-primary border-top-bottom border-left-right'>
                                        {{ $displayValue(optional($request->preAssessment->approvers)->start_date) }}
                                    </div>
                                    <div class='col-md-2 border border-primary border-top-bottom border-left-right'>
                                        N/A
                                    </div>
                                    <div class='col-md-2 border border-primary border-top-bottom border-left-right'>
                                        N/A
                                    </div>
                                </div>
                            @else 
                                @foreach($request->approvers as $approver)
                                
                            
                                            <div class='row'>
                                                <div class='col-md-3 border border-primary border-top-bottom border-left-right'>
                                                    {{ $displayValue(optional($approver->user)->name) }}
                                                </div>
                                                <div class='col-md-3 border border-primary border-top-bottom border-left-right'>
                                                    {{ $displayValue($approver->status) }}
                                                </div>
                                                <div class='col-md-2 border border-primary border-top-bottom border-left-right'>
                                                    {{ $displayValue($approver->start_date) }}
                                                </div>
                                                <div class='col-md-2 border border-primary border-top-bottom border-left-right'>
                                                    {{-- @if($approver->status != "Waiting"){{date('Y-m-d',strtotime($approver->updated_at))}}@endif &nbsp; --}}
                                                    @if($approver->status != "Waiting" && $approver->status != "Pending")
                                                        {{ $displayValue($approver->updated_at ? date('Y-m-d', strtotime($approver->updated_at)) : null) }}
                                                    @else
                                                        N/A
                                                    @endif
                                                </div>
                                                <div class='col-md-2 border border-primary border-top-bottom border-left-right'>
                                                    {!! nl2br(e($displayValue($approver->remarks))) !!}
                                                </div>
                                            </div>
                                
                                @endforeach
                            @endif
                            
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    @if(in_array($request->request_type, ['New', 'Revision']) && $request->process_review_id != null && isset($editableProcessReviewFields) && $editableProcessReviewFields)
                        <button type="submit" form="edit-change-request-{{ $request->id }}" name="submission_action" value="save" class="btn btn-success">Save Changes</button>
                    @endif
                </div>
        </div>
    </div>
</div>
@if(in_array($request->request_type, ['New', 'Revision']) && $request->process_review_id != null && isset($editableProcessReviewFields) && $editableProcessReviewFields)
    @php
        $missingSubmitFields = trim((string) $request->link_draft) === '';

        if ($request->request_type === 'Revision') {
            $missingSubmitFields = $missingSubmitFields
                || trim((string) $request->indicate_clause) === ''
                || trim((string) $request->indicate_changes) === '';
        }
    @endphp
    <div class="modal" id="change-request-submit-{{ $request->id }}" tabindex="-1" role="dialog" aria-labelledby="change-request-submit-title-{{ $request->id }}">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h5 class="modal-title" id="change-request-submit-title-{{ $request->id }}">Submit Change Request</h5>
                </div>
                <div class="modal-body">
                    Are you sure you want to submit this change request for approval?
                    @if($missingSubmitFields)
                        <div class="text-danger m-t-sm" role="alert">Please fill out the required fields before submitting.</div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary confirm-change-request-submit" @if($missingSubmitFields) disabled aria-disabled="true" @endif>Submit</button>
                </div>
            </div>
        </div>
    </div>
@endif
