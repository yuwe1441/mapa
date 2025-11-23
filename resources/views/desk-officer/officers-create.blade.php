@extends('layouts.desk-officer')

@section('title', 'Add New Case - WCPU Desk Officer')

@section('content')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Raleway:wght@300;400;500;600;700&display=swap" rel="stylesheet">
@endpush

<div class="px-4 py-6">
    <!-- Form Container -->
    <div class="bg-white shadow-md rounded-xl p-6 border border-gray-200">
        <h1 class="text-2xl font-bold text-gray-800 mb-5 sm:mb-0">Add New Case</h1>
        <div class="text-gray-700 mt-4">
            <strong>Note:</strong> Fields marked with <span class="text-red-500">*</span> are required to fill.
        </div>

        <form id="new-case-form" action="{{ route('desk-officer.cases.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            <!-- Case Information -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Case Information</h3>
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Assigned Barangay</label>
                        <div class="bg-blue-50 border border-blue-200 rounded-md p-3 text-sm text-blue-800">
                            <i class="fas fa-map-marker-alt mr-2"></i>
                            <strong>{{ $userBarangay->name ?? 'Not Assigned' }}</strong> -
                            [{{ strtoupper($userBarangay->code ?? 'N/A') }}]
                            <br>
                            <small class="text-gray-600">All cases will be automatically assigned to {{ $userBarangay->name ?? 'your' }} barangay</small>
                        </div>
                        <input type="hidden" name="case_designation" value="{{ strtolower($userBarangay->code ?? '') }}">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Case Number</label>
                        <div class="bg-green-50 border border-green-200 rounded-md p-3 text-sm text-green-800">
                            <i class="fas fa-hashtag mr-2"></i>
                            <span id="case-number-display">Will be auto-generated for {{ $userBarangay->name ?? 'your barangay' }}</span>
                            <br>
                            <small class="text-gray-600">Format: {{ strtoupper($userBarangay->code ?? 'XXX') }}-MMDDYY-XXX</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Victim Information -->
            <hr class="border-gray-300">
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Victim Information</h3>
                <div class="grid md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" name="victim_name" id="victim_name" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-[#7c3299] focus:border-[#7c3299]" required>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Victim Age <span class="text-red-500">*</span></label>
                        <input type="number" name="victim_age" id="victim_age" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-[#7c3299] focus:border-[#7c3299]" min="1" max="120" required>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Gender <span class="text-red-500">*</span></label>
                        <select name="victim_gender" id="victim_gender" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-[#7c3299] focus:border-[#7c3299]" required>
                            <option value="">Select</option>
                            <option value="Female">Female</option>
                            <option value="Male">Male</option>
                            <option value="LGBTQIA+">LGBTQIA+</option>
                            <option value="Prefer not to say">Prefer not to say</option>
                        </select>
                    </div>
                </div>

                <div class="grid md:grid-cols-1 gap-6 mt-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Contact Number <span class="text-red-500">*</span></label>
                        <input type="text" name="victim_contact" id="victim_contact" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-[#7c3299] focus:border-[#7c3299]">
                    </div>
                </div>

                <div class="mt-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Address <span class="text-red-500">*</span></label>
                        <input type="text" name="victim_address" id="victim_address" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-[#7c3299] focus:border-[#7c3299]" required>
                    </div>
                </div>

                <!-- Guardian Information (shown only for minors) -->
                <div id="guardian-section" class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-md hidden">
                    <h4 class="text-md font-semibold text-gray-800 mb-3 flex items-center">
                        <i class="fas fa-user-shield mr-2 text-yellow-600"></i>
                        Guardian Information (Required for Minor)
                    </h4>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-700 font-medium mb-1">Guardian Name <span class="text-red-500">*</span></label>
                            <input type="text" name="guardian" id="guardian" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-[#7c3299] focus:border-[#7c3299]">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-1">Guardian Contact <span class="text-red-500">*</span></label>
                            <input type="text" name="guardian_contact" id="guardian_contact" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-[#7c3299] focus:border-[#7c3299]">
                        </div>
                    </div>
                    <div class="grid md:grid-cols-2 gap-6 mt-4">
                        <div>
                            <label class="block text-gray-700 font-medium mb-1">Guardian Address <span class="text-red-500">*</span></label>
                            <input type="text" name="guardian_address" id="guardian_address" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-[#7c3299] focus:border-[#7c3299]">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-1">Relationship to Victim <span class="text-red-500">*</span></label>
                            <select name="relationship_to_victim" id="relationship_to_victim" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-[#7c3299] focus:border-[#7c3299]">
                                <option value="">Select Relationship</option>
                                <option value="Parent">Parent</option>
                                <option value="Guardian">Legal Guardian</option>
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
            <hr class="border-gray-300">
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Abuser Information</h3>
                <div class="grid md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Abuser Name <span class="text-red-500">*</span></label>
                        <input type="text" name="perpetrator_name" id="abuser_name" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-[#7c3299] focus:border-[#7c3299]" required>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Abuser Age</label>
                        <input type="number" name="abuser_age" id="abuser_age" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-[#7c3299] focus:border-[#7c3299]" min="1" max="120">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Relationship to Victim <span class="text-red-500">*</span></label>
                        <!-- fixed: this field is for the ABUSER relation and must post as abuse_relationship -->
                        <select name="abuse_relationship" id="abuse_relationship" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-[#7c3299] focus:border-[#7c3299]" required>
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
            <hr class="border-gray-300">
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Incident Details</h3>
                <div class="grid md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Date of Incident <span class="text-red-500">*</span></label>
                        <input type="date" name="incident_date" id="incident_date" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-[#7c3299] focus:border-[#7c3299]" required>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Time of Incident <span class="text-red-500">*</span></label>
                        <input type="time" name="incident_time" id="incident_time" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-[#7c3299] focus:border-[#7c3299]" required>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Date Reported <span class="text-red-500">*</span></label>
                        <input type="date" name="date_reported" id="date_reported" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-[#7c3299] focus:border-[#7c3299]" required>
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-gray-700 font-medium mb-1">Type of Abuse <span class="text-red-500">*</span></label>
                    <select name="abuse_type" id="abuse_type" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-[#7c3299] focus:border-[#7c3299]" required>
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
                        <small class="text-red-500 text-sm">No case types found. Please add case types in the system settings.</small>
                    @endif
                </div>

                <div class="mt-4 space-y-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Incident Location</label>
                        <input type="text" name="incident_location" id="incident_location" placeholder="Where did the incident happen?" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-[#7c3299] focus:border-[#7c3299]" required>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Incident Details</label>
                        <textarea name="incident_details" id="incident_details" rows="4" placeholder="Provide details about the case" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-[#7c3299] focus:border-[#7c3299]" required></textarea>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Witness Name (if any)</label>
                        <input type="text" name="witness_name" id="witness_name" placeholder="Full name of witness" class="w-full border border-gray-300 rounded-md px-3 py-2">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Witness Contact</label>
                        <input type="text" name="witness_contact" id="witness_contact" placeholder="Contact number of witness" class="w-full border border-gray-300 rounded-md px-3 py-2">
                    </div>
                </div>
            </div>

            <input type="hidden" name="status" value="Pending">

            
            <!-- Actions -->
            <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4">
                <a href="{{ route('desk-officer.dashboard') }}" class="border border-gray-400 text-gray-700 px-4 py-2 rounded-md text-center hover:bg-gray-100 transition duration-150">
                    <i class="fas fa-times"></i> Cancel
                </a>
                <button type="submit" class="bg-[#7c3299] text-white px-5 py-2 rounded-md hover:bg-[#692a83] transition duration-200 flex items-center gap-2 justify-center">
                    <i class="fas fa-save"></i> Save Case
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script src="{{ asset('js/case-number.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const victimAgeInput = document.getElementById('victim_age');
    const guardianSection = document.getElementById('guardian-section');
    const guardianFields = ['guardian', 'guardian_contact', 'guardian_address', 'relationship_to_victim'];

    // Function to toggle guardian section
    function toggleGuardianSection() {
        const age = parseInt(victimAgeInput.value);
        
        if (age && age < 18) {
            guardianSection.classList.remove('hidden');
            // Make guardian fields required
            guardianFields.forEach(fieldId => {
                const field = document.getElementById(fieldId);
                if (field) field.required = true;
            });
        } else {
            guardianSection.classList.add('hidden');
            // Remove required attribute
            guardianFields.forEach(fieldId => {
                const field = document.getElementById(fieldId);
                if (field) {
                    field.required = false;
                    field.value = ''; // Clear values
                }
            });
        }
    }

    // Listen to age input changes
    victimAgeInput.addEventListener('input', toggleGuardianSection);
    victimAgeInput.addEventListener('change', toggleGuardianSection);

    // Form submission
    const form = document.getElementById('new-case-form');
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const victimName = document.getElementById('victim_name').value;
        const incidentDate = document.getElementById('incident_date').value;

        Swal.fire({
            title: 'Confirm Case Submission',
            html: `<strong>Victim:</strong> ${victimName}<br><strong>Incident Date:</strong> ${incidentDate}`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, submit it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                const submitBtn = form.querySelector('button[type="submit"]');
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting Case...';
                form.submit();
            }
        });
    });
});
</script>
@endpush

@endsection
