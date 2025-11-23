@extends('layouts.main')

@section('title', 'Add New Case - WCPU Admin')

@section('content')

@push('styles')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_add_new_case.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header-behavior.css') }}">
@endpush

@php
    use Carbon\Carbon;
    $nowPst = Carbon::now('Asia/Manila');
    $todayPst = $nowPst->format('Y-m-d');
@endphp

        <!-- Top Header -->
        <header class="top-header">
            <div class="header-left">
                <h2>Add New Case</h2>
            </div>
            <div class="header-right">
                @include('components.admin-notifications')
                <div class="user-menu">
                    {{-- <img src="{{ asset('images/owes.jpg') }}" alt="Admin Avatar"> --}}
                    <div class="user-info" style="margin-top: -25px; ">
                        <span class="user-name">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span>
                        <span class="user-role">{{ Auth::user()->position }}</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <div class="form-card">
            <h3 class="form-header">Add New Case</h3>
            <div class="form-content">
                <div class="form-note">
                    <strong>Note:</strong> Fields marked with <span class="required-field">*</span> are required to fill.
                </div>
                <form id="new-case-form" action="{{ route('cases.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    {{-- Removed victim_email fallback --}}
                    {{-- <input type="hidden" name="victim_email" id="victim_email_fallback" value=""> --}}
                    {{-- Fallback hidden documents field because validation still requires it --}}
                    {{-- <input type="hidden" name="documents[]" value="None"> --}}
                    <h3 class="section-title">Case Information</h3>
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="case-designation" class="form-label">Case Designation <span class="required-field">*</span></label>
                                <select id="case-designation" name="case_designation" class="form-control" required>
                                    <option value="">Select Barangay</option>
                                    @php
                                        use App\Http\Controllers\BarangayController;
                                        $barangays = BarangayController::getBarangays();
                                    @endphp
                                    @foreach($barangays as $barangay)
                                        <option value="{{ $barangay->id }}">{{ $barangay->name }} - [{{ $barangay->code }}] </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="case-number" class="form-label">Case Number <span class="required-field">*</span>:</label>
                                <input type="text" id="case-number" name="case_number" class="form-control" placeholder="Select a barangay to generate case number" readonly disabled>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Victim Information -->
                    
                    <hr class="section-divider">
                    <h3 class="section-title">Victim Information</h3>
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="victim-name" class="form-label">Full Name <span class="required-field">*</span></label>
                                <input type="text" id="victim_name" name="victim_name" class="form-control" placeholder="Full Name" required>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="victim-age" class="form-label">Victim Age <span class="required-field">*</span>:</label>
                                <input type="number" id="victim_age" name="victim_age" class="form-control" placeholder="Age" min="1" max="120" required>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="victim-type" class="form-label">Gender<span class="required-field">*</span>:</label>
                                <select id="victim_gender" name="victim_gender" class="form-control" required>
                                    <option value="">Select</option>
                                    <option value="Female">Female</option>
                                    <option value="Male">Male</option>
                                    <option value="LGBTQIA+">LGBTQIA+</option>
                                    <option value="Prefer not to say">Prefer not to say</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="victim-contact" class="form-label">Contact Number <span class="required-field">*</span>:</label>
                                <input type="text" id="victim_contact" name="victim_contact" class="form-control" placeholder="Contact Number" required>
                            </div>
                        </div>
                        <!-- Removed victim email field -->
                    </div>
                    <div class="form-row">
                        <div class="form-col" style="flex:1 1 100%;">
                            <div class="form-group">
                                <label for="victim-address" class="form-label">Address <span class="required-field">*</span>:</label>
                                <input type="text" id="victim_address" name="victim_address" class="form-control" placeholder="Current Address (Street, Barangay, Municipality, Province)" required>
                            </div>
                        </div>
                    </div>

                    <!-- Guardian Information (shown only if victim is under 18) -->
                    <div id="guardian-section" style="display: none;">
                        <hr class="section-divider">
                        <h3 class="section-title">Guardian Information</h3>
                        <div class="form-row">
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="guardian_name" class="form-label">Guardian Name <span class="required-field">*</span>:</label>
                                    <input type="text" id="guardian_name" name="guardian" class="form-control" placeholder="Full Name of Guardian">
                                </div>
                            </div>
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="guardian_contact" class="form-label">Guardian Contact <span class="required-field">*</span>:</label>
                                    <input type="text" id="guardian_contact" name="guardian_contact" class="form-control" placeholder="Contact Number">
                                </div>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="guardian_address" class="form-label">Guardian Address <span class="required-field">*</span>:</label>
                                    <input type="text" id="guardian_address" name="guardian_address" class="form-control" placeholder="Full Address">
                                </div>
                            </div>
                            <div class="form-col">
                                <div class="form-group">
                                    <label for="relationship_to_victim" class="form-label">Relationship to Victim <span class="required-field">*</span>:</label>
                                    <select id="relationship_to_victim" name="relationship_to_victim" class="form-control">
                                        <option value="">Select Relationship</option>
                                        <option value="Parent">Parent</option>
                                        <option value="Legal Guardian">Legal Guardian</option>
                                        <option value="Grandparent">Grandparent</option>
                                        <option value="Aunt/Uncle">Aunt/Uncle</option>
                                        <option value="Sibling">Sibling</option>
                                        <option value="Other">Other</option>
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
                                <input type="text" id="abuser_name" name="perpetrator_name" class="form-control" placeholder="Full Name" required>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="abuser-age" class="form-label">Abuser Age:</label>
                                <input type="number" id="abuser_age" name="abuser_age" class="form-control" placeholder="Age" min="1" max="120">
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="relationship" class="form-label">Relationship to Victim <span class="required-field">*</span>:</label>
                                <select id="abuse_relationship" name="abuse_relationship" class="form-control" required>
                                    <option value="">Select Relationship</option>
                                    <option value="spouse">Spouse</option>
                                    <option value="partner">Live-in Partner</option>
                                    <option value="parent">Parent</option>
                                    <option value="child">Child</option>
                                    <option value="sibling">Sibling</option>
                                    <option value="relative">Other Relative</option>
                                    <option value="acquaintance">Acquaintance</option>
                                    <option value="stranger">Stranger</option>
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
                                <label for="incident_date" class="form-label">Date of Incident <span class="required-field">*</span></label>
                                <input type="date" id="incident_date" name="incident_date" class="form-control" value="{{ old('incident_date', $todayPst) }}" required>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="incident_time" class="form-label">Time of Incident <span class="required-field">*</span></label>
                                <input type="time" id="incident_time" name="incident_time" class="form-control" value="{{ old('incident_time') }}" required>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="date_reported" class="form-label">Date Reported <span class="required-field">*</span></label>
                                <input type="date" id="date_reported" name="date_reported" class="form-control" value="{{ old('date_reported', $todayPst) }}" required>
                            </div>
                        </div>
                    </div>
                    
                    
                    
                    <div class="form-group">
                        <label class="form-label" for="abuse_type">Type of Abuse <span class="required-field">*</span></label>
                        <select class="form-control" id="abuse_type" name="abuse_type" required>
                            <option value="">Select type of abuse</option>
                            @foreach($caseTypes as $caseType)
                                <option value="{{ $caseType->republic_act }}" @if(isset($case) && $case->abuse_type == $caseType->republic_act) selected @endif>
                                    @if($caseType->republic_act)
                                        {{ $caseType->republic_act }} -
                                    @endif
                                    {{ $caseType->name }}
                                </option>
                            @endforeach
                        </select>
                        @if(isset($caseTypes) && $caseTypes->isEmpty())
                            <small class="text-danger">No case types found. Please add case types in the system settings.</small>
                        @endif
                    </div>
                    
                    
                    
                    <div class="form-group">
                        <label class="form-label" for="incident_location">Incident Location</label>
                        <input type="text" class="form-control" id="incident_location" name="incident_location" placeholder="Where did the incident happen?" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="incident_details">Incident Details</label>
                        <textarea class="form-control" id="incident_details" name="incident_details" rows="4" placeholder="Provide details about the case" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="witness_name">Witness Name (if any)</label>
                        <input type="text" class="form-control" id="witness_name" name="witness_name" placeholder="Full name of witness">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="witness_contact">Witness Contact</label>
                        <input type="text" class="form-control" id="witness_contact" name="witness_contact" placeholder="Contact number of witness">
                    </div>
                    
                    <!-- Status is automatically set to Case Reported for new cases -->
                    <input type="hidden" name="status" value="Case Reported">
                    <input type="hidden" name="timezone_used" value="Asia/Manila">


                    <!-- Form Actions -->
                    <div class="form-actions">
                        <button type="button" class="btn btn-outline">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            Save Case
                        </button>
                    </div>
                </form>


            </div>
        </div>

    <script src="{{ asset('js/case-number.js') }}"></script>
    <script src="{{ asset('js/case-form.js') }}"></script>
    @push('scripts')
    <script src="{{ asset('js/notifications.js') }}"></script>  
    <script src="{{ asset('js/scroll-behavior.js') }}"></script>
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
                    guardianInputs.forEach(input => input.required = true);
                } else {
                    // Hide guardian section and remove required attribute
                    guardianSection.style.display = 'none';
                    guardianInputs.forEach(input => { input.required = false; input.value = ''; });
                }
            }

            // Listen for age input changes
            victimAgeInput.addEventListener('input', toggleGuardianSection);
            victimAgeInput.addEventListener('change', toggleGuardianSection);

            // Check on page load (in case of old values)
            toggleGuardianSection();

            const caseDesignationSelect = document.getElementById('case-designation');
            const caseNumberInput = document.getElementById('case-number');
            
            caseDesignationSelect.addEventListener('change', function() {
                const selectedBarangay = this.value;
                if (selectedBarangay) {
                    caseNumberInput.value = generateCaseNumber(selectedBarangay);
                } else {
                    caseNumberInput.value = '';
                }
            });
            
            function generateCaseNumber(barangayId) {
                // Generate a random case number based on barangay ID
                const randomSuffix = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
                return `CASE-${barangayId}-${randomSuffix}`;
            }
        });
    </script>
    @endpush
@endsection