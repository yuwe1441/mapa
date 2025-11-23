<style>
    .case-form-container {
        padding: 1.5rem;
    }
    .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .form-group {
        margin-bottom: 1rem;
    }
    .form-label {
        display: block;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #374151;
    }
    .form-control {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 0.375rem;
        font-size: 0.875rem;
    }
    .form-control:focus {
        outline: none;
        border-color: #7c3aed;
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1);
    }
    .section-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1f2937;
        margin: 1.5rem 0 1rem 0;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #e5e7eb;
    }
    .section-divider {
        margin: 2rem 0;
        border: none;
        border-top: 1px solid #e5e7eb;
    }
    .required-field {
        color: #ef4444;
    }
    .alert {
        padding: 0.75rem 1rem;
        border-radius: 0.375rem;
        font-size: 0.875rem;
    }
    .alert-info {
        background-color: #dbeafe;
        border: 1px solid #93c5fd;
        color: #1e40af;
    }
    .alert-success {
        background-color: #dcfce7;
        border: 1px solid #86efac;
        color: #166534;
    }
    .form-actions {
        margin-top: 2rem;
        padding-top: 1rem;
        border-top: 1px solid #e5e7eb;
    }
    .btn {
        padding: 0.75rem 1.5rem;
        border-radius: 0.375rem;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        border: 1px solid transparent;
    }
    .btn-outline-secondary {
        background: white;
        border-color: #6b7280;
        color: #6b7280;
    }
    .btn-outline-secondary:hover {
        background: #f9fafb;
    }
</style>

<div class="case-form-container">
    <div class="form-card">
        <div class="form-content">
            <div class="form-note" style="background: #fef3c7; padding: 1rem; border-radius: 0.375rem; margin-bottom: 1.5rem; border: 1px solid #fbbf24;">
                <strong>Note:</strong> Fields marked with <span class="required-field">*</span> are required to fill.
            </div>
            @php
                $isReferred = ($case->status ?? '') === 'Case Referred';
            @endphp
            <form id="edit-case-form-modal" action="{{ route('cases.update', $case->id) }}" method="POST" enctype="multipart/form-data"
                  @if(isset($recipients) && $recipients->count())
                      data-recipients='@json($recipients->map(function($r){ return ["id"=>$r->id,"name"=>$r->name,"email"=>$r->email]; }))'
                  @endif
            >
                @csrf
                @method('PUT')
                @if($isReferred)
                    <div class="alert alert-warning" role="alert">
                        <strong>Read-only:</strong> This case has been referred and cannot be edited.
                    </div>
                @endif
                <input type="hidden" name="case_designation" value="{{ $case->case_designation }}">
                <input type="hidden" name="case_number" value="{{ $case->case_number }}">
                <h3 class="section-title">Case Information</h3>
                <fieldset @if($isReferred) disabled @endif>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="case-designation" class="form-label">Assigned Barangay</label>
                            <div class="alert alert-info">
                                <i class="fas fa-map-marker-alt me-2"></i>
                                <strong>{{ is_object($case->barangay) ? $case->barangay->name : ($case->barangay ?? 'Not Assigned') }}</strong> - [{{ is_object($case->barangay) ? strtoupper($case->barangay->code) : 'N/A' }}]
                            </div>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="case-number" class="form-label">Case Number:</label>
                            <div class="alert alert-success">
                                <i class="fas fa-hashtag me-2"></i>
                                <span>{{ $case->case_number }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="status" class="form-label">Case Status <span class="required-field">*</span></label>
                    <select id="status" name="status" class="form-control" required 
                        onchange="(function(el){var r=document.getElementById('recipient-container');var s=document.getElementById('recipient_id'); if(!r||!s) return; if(el.value==='Case Referred'){ r.style.display='block'; s.required=true; } else { r.style.display='none'; s.required=false; s.value=''; } })(this);">
                        <option value="Case Reported" {{ $case->status == 'Case Reported' ? 'selected' : '' }}>Case Reported</option>
                        <option value="Case Referred" {{ $case->status == 'Case Referred' ? 'selected' : '' }}>Case Referred</option>
                        <option value="Case Filed" {{ $case->status == 'Case Filed' ? 'selected' : '' }}>Case Filed</option>
                    </select>
                </div>
                
                {{-- Recipient selector appears only when case is referred --}}
                <div id="recipient-container" class="form-group" style="display: {{ ($case->status ?? '') === 'Case Referred' ? 'block' : 'none' }};">
                      <label for="recipient_id" class="form-label">Referral Recipient <span class="required-field">*</span></label>
                      <select id="recipient_id" name="recipient_id" class="form-control">
                          <option value="">Select recipient</option>
                          @if(!empty($recipients) && $recipients->count())
                              @foreach($recipients as $r)
                                  <option value="{{ $r->id }}" {{ (old('recipient_id') == $r->id) ? 'selected' : '' }}>
                                      {{ $r->name }}
                                  </option>
                              @endforeach
                          @else
                              {{-- fallback: no recipients available --}}
                              <option value="">No recipients available</option>
                          @endif
                      </select>
                  </div>

                <!-- Victim Information -->
                
                <hr class="section-divider">
                <h3 class="section-title">Victim Information</h3>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="victim-name" class="form-label">Full Name <span class="required-field">*</span></label>
                            <input type="text" id="victim_name" name="victim_name" class="form-control" placeholder="Full Name" value="{{ $case->victim_name }}" required>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="victim-age" class="form-label">Victim Age <span class="required-field">*</span>:</label>
                            <input type="number" id="victim_age" name="victim_age" class="form-control" placeholder="Age" min="1" max="120" value="{{ $case->victim_age }}" required>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="victim-type" class="form-label">Gender<span class="required-field">*</span>:</label>
                            <select id="victim_gender" name="victim_gender" class="form-control" required>
                                <option value="">Select</option>
                                <option value="Female" {{ $case->victim_gender == 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="Male" {{ $case->victim_gender == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="LGBTQIA+" {{ $case->victim_gender == 'LGBTQIA+' ? 'selected' : '' }}>LGBTQIA+</option>
                                <option value="Prefer not to say" {{ $case->victim_gender == 'Prefer not to say' ? 'selected' : '' }}>Prefer not to say</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="victim-contact" class="form-label">Contact Number <span class="required-field">*</span>:</label>
                            <input type="text" id="victim_contact" name="victim_contact" class="form-control" placeholder="Contact Number" value="{{ $case->victim_contact }}" required>
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="victim-address" class="form-label">Address <span class="required-field">*</span>:</label>
                            <input type="text" id="victim_address" name="victim_address" class="form-control" placeholder="Current Address" value="{{ $case->victim_address }}" required>
                        </div>
                    </div>
                </div>
                {{-- Hidden fields to satisfy referral insertion that expects client_* names --}}
               <input type="hidden" id="client_name" name="client_name" value="{{ $case->victim_name }}">
               <input type="hidden" id="client_age" name="client_age" value="{{ $case->victim_age }}">
               <input type="hidden" id="client_sex" name="client_sex" value="{{ $case->victim_gender }}">
               <input type="hidden" id="client_contact" name="client_contact" value="{{ $case->victim_contact }}">
               <input type="hidden" id="client_address" name="client_address" value="{{ $case->victim_address }}">

               <script>
                   // keep the hidden client_* fields in sync with the visible victim_* inputs
                   (function(){
                       var map = [
                           {visible: 'victim_name', hidden: 'client_name'},
                           {visible: 'victim_age', hidden: 'client_age'},
                           {visible: 'victim_gender', hidden: 'client_sex'},
                           {visible: 'victim_contact', hidden: 'client_contact'},
                           {visible: 'victim_address', hidden: 'client_address'}
                       ];
                       function syncOne(pair){
                           var v = document.getElementById(pair.visible);
                           var h = document.getElementById(pair.hidden);
                           if(!v || !h) return;
                           h.value = v.value || '';
                           v.addEventListener('input', function(){ h.value = v.value || ''; });
                       }
                       map.forEach(syncOne);
                   })();
               </script>

                <!-- Guardian Information (shown only if victim is under 18) -->
                <div id="guardian-section" style="display: {{ $case->victim_age < 18 ? 'block' : 'none' }};">
                    <hr class="section-divider">
                    <h3 class="section-title">Guardian Information</h3>
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="guardian_name" class="form-label">Guardian Name <span class="required-field">*</span>:</label>
                                <input type="text" id="guardian_name" name="guardian" class="form-control" placeholder="Full Name of Guardian" value="{{ $case->guardian }}">
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="guardian_contact" class="form-label">Guardian Contact <span class="required-field">*</span>:</label>
                                <input type="text" id="guardian_contact" name="guardian_contact" class="form-control" placeholder="Contact Number" value="{{ $case->guardian_contact }}">
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="guardian_address" class="form-label">Guardian Address <span class="required-field">*</span>:</label>
                                <input type="text" id="guardian_address" name="guardian_address" class="form-control" placeholder="Full Address" value="{{ $case->guardian_address }}">
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="guardian_relationship" class="form-label">Relationship to Victim <span class="required-field">*</span>:</label>
                                <select id="guardian_relationship" name="relationship_to_victim" class="form-control">
                                    <option value="">Select Relationship</option>
                                    <option value="Parent" {{ $case->relationship_to_victim == 'Parent' ? 'selected' : '' }}>Parent</option>
                                    <option value="Legal Guardian" {{ $case->relationship_to_victim == 'Legal Guardian' ? 'selected' : '' }}>Legal Guardian</option>
                                    <option value="Grandparent" {{ $case->relationship_to_victim == 'Grandparent' ? 'selected' : '' }}>Grandparent</option>
                                    <option value="Aunt/Uncle" {{ $case->relationship_to_victim == 'Aunt/Uncle' ? 'selected' : '' }}>Aunt/Uncle</option>
                                    <option value="Sibling" {{ $case->relationship_to_victim == 'Sibling' ? 'selected' : '' }}>Sibling</option>
                                    <option value="Other" {{ $case->relationship_to_victim == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Abuser Information -->
                <hr class="section-divider">
                <h3 class="section-title">Abuser Information</h3>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="abuser-name" class="form-label">Abuser Name <span class="required-field">*</span>:</label>
                            <input type="text" id="abuser_name" name="perpetrator_name" class="form-control" placeholder="Full Name" value="{{ $case->abuser_name }}" required>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="abuser-age" class="form-label">Abuser Age:</label>
                            <input type="number" id="abuser_age" name="abuser_age" class="form-control" placeholder="Age" min="1" max="120" value="{{ $case->abuser_age }}">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="relationship" class="form-label">Relationship to Victim <span class="required-field">*</span>:</label>
                            <select id="relationship" name="relationship_to_victim" class="form-control" required>
                                <option value="">Select Relationship</option>
                                <option value="spouse" {{ $case->abuse_relationship == 'spouse' ? 'selected' : '' }}>Spouse</option>
                                <option value="partner" {{ $case->abuse_relationship == 'partner' ? 'selected' : '' }}>Live-in Partner</option>
                                <option value="parent" {{ $case->abuse_relationship == 'parent' ? 'selected' : '' }}>Parent</option>
                                <option value="child" {{ $case->abuse_relationship == 'child' ? 'selected' : '' }}>Child</option>
                                <option value="sibling" {{ $case->abuse_relationship == 'sibling' ? 'selected' : '' }}>Sibling</option>
                                <option value="relative" {{ $case->abuse_relationship == 'relative' ? 'selected' : '' }}>Other Relative</option>
                                <option value="acquaintance" {{ $case->abuse_relationship == 'acquaintance' ? 'selected' : '' }}>Acquaintance</option>
                                <option value="stranger" {{ $case->abuse_relationship == 'stranger' ? 'selected' : '' }}>Stranger</option>
                            </select>
                        </div>
                    </div>
                </div>
                <!-- Incident Details -->
                <hr class="section-divider">
                <h3 class="section-title">Incident Details</h3>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="date-reported" class="form-label">Date of Incident <span class="required-field">*</span></label>
                            <input type="date" id="incident_date" name="incident_date" class="form-control" value="{{ $case->incident_date ? \Carbon\Carbon::parse($case->incident_date)->format('Y-m-d') : '' }}" required>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="time-reported" class="form-label">Time of Incident <span class="required-field">*</span></label>
                            <input type="time" id="incident_time" name="incident_time" class="form-control" value="{{ $case->incident_time ? \Carbon\Carbon::parse($case->incident_time)->format('H:i') : '' }}" required>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="dateReported" class="form-label">Date Reported <span class="required-field">*</span></label>
                            <input type="date" id="date_reported" name="date_reported" class="form-control" value="{{ $case->date_reported ? \Carbon\Carbon::parse($case->date_reported)->format('Y-m-d') : '' }}" required>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="abuse_type">Type of Abuse <span class="required-field">*</span></label>
                    <select class="form-control" id="abuse_type" name="abuse_type" required>
                        <option value="">Select type of abuse</option>
                        @foreach($caseTypes as $caseType)
                            <option value="{{ $caseType->republic_act }}" {{ $case->abuse_type == $caseType->republic_act ? 'selected' : '' }}>
                                @if($caseType->republic_act)
                                    {{ $caseType->republic_act }} - 
                                @endif
                                {{ $caseType->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="incident_location">Incident Location</label>
                    <input type="text" class="form-control" id="incident_location" name="incident_location" placeholder="Where did the incident happen?" value="{{ $case->incident_location }}" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="incident_details">Incident Details</label>
                    <textarea class="form-control" id="incident_details" name="incident_details" rows="4" placeholder="Provide details about the case" required>{{ $case->incident_details }}</textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="witness_name">Witness Name (if any)</label>
                    <input type="text" class="form-control" id="witness_name" name="witness_name" placeholder="Full name of witness" value="{{ $case->witness_name }}">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="witness_contact">Witness Contact</label>
                    <input type="text" class="form-control" id="witness_contact" name="witness_contact" placeholder="Contact number of witness" value="{{ $case->witness_contact }}">
                </div>
                </fieldset>          
               <div class="form-actions d-flex justify-content-end mt-3">
                    <button type="submit" class="btn text-white" style="background-color: #7c3299; padding: 0.75rem 2rem;">
                        <i class="fas fa-save"></i> Update Case
                    </button>
                </div>
                

            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const victimAgeInput = document.getElementById('victim_age');
    const guardianSection = document.getElementById('guardian-section');
    const guardianInputs = guardianSection.querySelectorAll('input, select');

    // Function to toggle guardian section
    function toggleGuardianSection() {
        const age = parseInt(victimAgeInput.value);
        
        if (age && age < 18) {
            // Show guardian section and make fields required
            guardianSection.style.display = 'block';
            guardianInputs.forEach(input => {
                input.required = true;
            });
        } else {
            // Hide guardian section and remove required attribute
            guardianSection.style.display = 'none';
            guardianInputs.forEach(input => {
                input.required = false;
            });
        }
    }

    // Listen for age input changes
    victimAgeInput.addEventListener('input', toggleGuardianSection);
    victimAgeInput.addEventListener('change', toggleGuardianSection);

    // Check on page load
    toggleGuardianSection();
});
</script>
