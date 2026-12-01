<div class="modal" id="view_request{{ $request->id }}" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="col-md-10">
                    <h5 class="modal-title">Edit Change Request ({{ $request->status }})</h5>
                </div>
                <div class="col-md-2">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
            <form method="POST" action="{{ url('change-request-edit/'.$request->id) }}" enctype="multipart/form-data" onsubmit="show();">
                {{ csrf_field() }}
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            Reference Number: <b>DICR-{{ str_pad($request->id, 5, '0', STR_PAD_LEFT) }}</b>
                        </div>
                        <div class="col-md-6">
                            QPRR Reference Number: <b>{{ $request->process_review_id }}</b>
                        </div>
                        <div class="col-md-6">
                            Type of Document:
                            <input type="text" name="type_of_document" class="form-control" value="{{ $request->type_of_document }}" required>
                        </div>
                        <div class="col-md-6">
                            Classification:
                            <input type="text" name="classification" class="form-control" value="{{ $request->classification }}">
                        </div>
                        <div class="col-md-6">
                            Effective Date:
                            <input type="date" name="effective_date" class="form-control" value="{{ $request->effective_date ? date('Y-m-d', strtotime($request->effective_date)) : '' }}">
                        </div>
                        <div class="col-md-6">
                            Request Type:
                            <select name="request_type" id="requestType{{ $request->id }}" class="form-control" required
                                onchange="document.getElementById('revisionFields{{ $request->id }}').style.display = this.value === 'Revision' ? '' : 'none';">
                                @foreach(['New', 'Revision', 'Obsolete'] as $requestType)
                                    <option value="{{ $requestType }}" {{ $request->request_type === $requestType ? 'selected' : '' }}>{{ $requestType }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            Control Code:
                            <input type="text" name="control_code" class="form-control" value="{{ $request->control_code }}">
                        </div>
                        <div class="col-md-6">
                            Revision:
                            <input type="text" name="revision" class="form-control" value="{{ $request->revision }}">
                        </div>
                        <div class="col-md-12">
                            Title:
                            <input type="text" name="title" class="form-control" value="{{ $request->title }}" required>
                        </div>
                        <div class="col-md-6">
                            Requested By: {{ optional($request->user)->name }}
                        </div>
                        <div class="col-md-6">
                            Date Requested: {{ $request->created_at ? date('M d, Y', strtotime($request->created_at)) : 'N/A' }}
                        </div>
                    </div>

                    <div class="row m-t-sm">
                        <div class="col-md-12">
                            Draft Link:
                            <input type="text" name="link_draft" class="form-control" value="{{ $request->link_draft }}">
                        </div>
                    </div>

                    <div class="row m-t-sm">
                        <div class="col-md-12">
                            Reason for Changes:
                            <textarea name="reason_for_changes" rows="2" class="form-control">{{ $request->reason_for_changes }}</textarea>
                        </div>
                        <div class="col-md-12 m-t-sm">
                            @if($request->request_type == 'Revision')
                                Description / Reason for Change:
                            @else
                                Description / Remarks:
                            @endif
                            <textarea name="description" rows="5" class="form-control" required>{{ $request->change_request }}</textarea>
                        </div>
                    </div>

                    <div id="revisionFields{{ $request->id }}" style="{{ $request->request_type === 'Revision' ? '' : 'display: none;' }}">
                        <div class="row m-t-sm">
                            <div class="col-md-6">
                                From (Indicate clause):
                                <textarea name="from_clause" rows="6" class="form-control">{{ $request->indicate_clause }}</textarea>
                            </div>
                            <div class="col-md-6">
                                To (Indicate the changes):
                                <textarea name="to_changes" rows="6" class="form-control">{{ $request->indicate_changes }}</textarea>
                            </div>
                        </div>
                    </div>

                    <hr>
                    <div class="panel panel-default">
                        <div class="panel-heading">Current Attachments and Replacements</div>
                        <div class="panel-body">
                            @if($request->original_attachment_pdf)
                                <p>Original PDF: <a href="{{ url($request->original_attachment_pdf) }}" target="_blank">Open current file</a></p>
                            @endif
                            <label>Replace Original PDF</label>
                            <input type="file" name="original_attachment_pdf" accept="application/pdf" class="form-control">

                            @if($request->original_attachment_soft_copy)
                                <p>Original Soft Copy: <a href="{{ url($request->original_attachment_soft_copy) }}" target="_blank">Open current file</a></p>
                            @endif
                            <label>Replace Original Soft Copy</label>
                            <input type="file" name="original_attachment_soft_copy" class="form-control">

                            @if($request->supporting_documents)
                                <p>Supporting Document: <a href="{{ url($request->supporting_documents) }}" target="_blank">Open current file</a></p>
                            @endif
                            <label>Replace Supporting Document</label>
                            <input type="file" name="supporting_document" accept="application/pdf" class="form-control">

                            @if($request->soft_copy)
                                <p>Soft Copy: <a href="{{ url($request->soft_copy) }}" target="_blank">Open current file</a></p>
                            @endif
                            <label>Replace Soft Copy</label>
                            <input type="file" name="soft_copy" class="form-control">

                            @if($request->pdf_copy)
                                <p>PDF Copy: <a href="{{ url($request->pdf_copy) }}" target="_blank">Open current file</a></p>
                            @endif
                            <label>Replace PDF Copy</label>
                            <input type="file" name="pdf_copy" accept="application/pdf" class="form-control">

                            @if($request->fillable_copy)
                                <p>Fillable Copy: <a href="{{ url($request->fillable_copy) }}" target="_blank">Open current file</a></p>
                            @endif
                            <label>Replace Fillable Copy</label>
                            <input type="file" name="fillable_copy" accept="application/pdf" class="form-control">
                        </div>
                    </div>

                    <div class="panel panel-primary">
                        <div class="panel-heading">Approval History (read-only)</div>
                        <div class="panel-body">
                            @foreach($request->approvers as $approver)
                                <div class="row">
                                    <div class="col-md-3">{{ optional($approver->user)->name }}</div>
                                    <div class="col-md-3">{{ $approver->status }}</div>
                                    <div class="col-md-2">{{ $approver->start_date }}</div>
                                    <div class="col-md-2">
                                        @if($approver->status != 'Waiting' && $approver->status != 'Pending')
                                            {{ date('Y-m-d', strtotime($approver->updated_at)) }}
                                        @endif
                                    </div>
                                    <div class="col-md-2">{{ $approver->remarks }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
