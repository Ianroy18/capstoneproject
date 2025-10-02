<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Technician Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- Optional: Add a custom CSS file for specific styles if needed --}}
    {{-- <link rel="stylesheet" href="{{ asset('css/app.css') }}"> --}}
    <style>
        /* Add any custom styles here if needed */
        .max-w-xs.truncate {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>
</head>
<div class="fixed top-4 right-4 z-50 space-y-2">
    @if(session('success'))
        <div id="successToast" 
             class="bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg flex items-center gap-2 animate-fade-in-down">
            <span class="font-medium">{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="ml-2 text-white font-bold">&times;</button>
        </div>
    @endif
    @if(session('error'))
        <div id="errorToast" 
             class="bg-red-500 text-white px-4 py-2 rounded-lg shadow-lg flex items-center gap-2 animate-fade-in-down">
            <span class="font-medium">{{ session('error') }}</span>
            <button onclick="this.parentElement.remove()" class="ml-2 text-white font-bold">&times;</button>
        </div>
    @endif
</div>
<body class="bg-gray-100 text-gray-800">

    <!-- Navbar -->
    <nav class="fixed top-0 left-0 right-0 bg-white shadow-md z-30">
        <div class="max-w-full mx-auto px-6 py-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10 w-50 object-cover shadow">
            </div>

            <div class="flex items-center gap-6">
                <!-- Home -->
                <a href="{{ route('technician.dashboard') }}" class="text-gray-600 hover:text-[#189ab4] transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M3 12l9-9 9 9M4 10v10h5v-6h6v6h5V10" />
                    </svg>
                </a>

                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-gray-600 hover:text-red-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H7a2 2 0 01-2-2V7a2 2 0 012-2h4a2 2 0 012 2v1" />
                        </svg>
                    </button>
                </form>

                <!-- Profile -->
                <div class="flex items-center gap-3">
                    <img src="{{ Auth::user()->photo ? asset('storage/' . Auth::user()->photo) : asset('images/logo.png') }}"
                         alt="{{ Auth::user()->name }}"
                         class="h-9 w-9 rounded-full border-2 border-gray-300 shadow">
                    <span class="font-semibold text-gray-700">{{ Auth::user()->name }}</span>
                </div>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="container mx-auto mt-20 px-4">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h1 class="text-2xl font-bold mb-6 text-center text-[#189ab4]">My Appointments</h1>

            @if($appointments->isEmpty())
                <p class="text-gray-600 text-center">No appointments assigned to you.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm divide-y divide-gray-200">
                        <thead class="bg-[#189ab4] text-white">
                            <tr>
                                <th class="px-4 py-3 text-center">Appointment #</th>
                                <th class="px-4 py-3 text-center">Clinic</th>
                                <th class="px-4 py-3 text-center">Case Type</th>
                                <th class="px-4 py-3 text-center">Note</th>
                                <th class="px-4 py-3 text-center">Work Status</th>
                                <th class="px-4 py-3 text-center">Material</th>
                                <th class="px-4 py-3 text-center">Actions</th> {{-- Changed to plural for clarity --}}
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($appointments as $appointment)
                            @php
                                $isFinished = $appointment->work_status === 'finished';
                                $materialName = $appointment->material ? $appointment->material->name : 'Not Selected'; // Use material->name consistently
                            @endphp
                            <tr class="border-b hover:bg-gray-50">
                                <!-- Appointment # -->
                                <td class="px-4 py-2 text-center font-medium">
                                    {{ $appointment->appointment_id }}
                                </td>

                                <!-- Clinic -->
                                <td class="px-4 py-2 text-center">
                                    {{ $appointment->caseOrder?->clinic?->clinic_name ?? 'N/A' }}
                                </td>

                                <!-- Case Type -->
                                <td class="px-4 py-2 text-center">
                                    {{ $appointment->caseOrder?->case_type ?? 'N/A' }}
                                </td>

                                <!-- Note -->
                                <td class="px-4 py-2 text-center">
                                    <div class="max-w-xs truncate" title="{{ $appointment->caseOrder?->notes ?? 'N/A' }}">
                                        {{ Str::limit($appointment->caseOrder?->notes ?? 'N/A', 30) }}
                                    </div>
                                </td>

                                <!-- Work Status Column -->
                                <td class="px-4 py-2 text-center">
                                    <form id="workStatusForm_{{ $appointment->appointment_id }}" 
                                          action="{{ route('technician.appointment.update', $appointment->appointment_id) }}" 
                                          method="POST" class="inline-block">
                                        @csrf
                                        {{-- We only need to send the field being updated --}}
                                        <input type="hidden" name="appointment_id" value="{{ $appointment->appointment_id }}"> 
                                       <select name="work_status"
        class="border border-gray-300 rounded px-2 py-1 text-xs focus:ring-[#189ab4] focus:border-[#189ab4] bg-white {{ $isFinished ? 'bg-gray-200 text-gray-500 cursor-not-allowed' : '' }}"
        {{ $isFinished ? 'disabled' : '' }}
        data-previous-value="{{ $appointment->work_status }}"> {{-- Removed onchange --}}
    <option value="in progress" {{ $appointment->work_status == 'in progress' ? 'selected' : '' }}>
        In Progress
    </option>
    <option value="finished" {{ $appointment->work_status == 'finished' ? 'selected' : '' }}>
        Finished
    </option>
</select>

                                    </form>
                                </td>

                                <!-- Material Column -->
                                <td class="px-4 py-2 text-center">
                                    <form id="materialForm_{{ $appointment->appointment_id }}" 
                                          action="{{ route('technician.appointment.update', $appointment->appointment_id) }}" 
                                          method="POST" class="inline-block">
                                        @csrf
                                        {{-- We only need to send the field being updated --}}
                                        <input type="hidden" name="appointment_id" value="{{ $appointment->appointment_id }}">
                                        <select name="material_id"
                                                class="border border-gray-300 rounded px-2 py-1 text-xs focus:ring-[#189ab4] focus:border-[#189ab4] bg-white w-32 {{ $isFinished ? 'bg-gray-200 text-gray-500 cursor-not-allowed' : '' }}"
                                                onchange="this.form.submit()"
                                                {{ $isFinished ? 'disabled' : '' }}
                                        >
                                            <option value="">Select Material</option>
                                            @foreach($materials as $material)
                                                <option value="{{ $material->material_id }}" 
                                                        {{ $appointment->material_id == $material->material_id ? 'selected' : '' }}>
                                                    {{ $material->name }} {{-- Use material->name consistently --}}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>

                                <!-- Actions Column -->
                                <td class="px-4 py-2 text-center">
                                    @if($isFinished)
                                        <span class="text-gray-500 text-xs font-semibold">✓ Completed</span>
                                    @else
                                        {{-- No separate update button needed if dropdowns auto-submit --}}
                                        <span class="text-gray-500 text-xs">Awaiting Updates</span> 
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- Finish Confirmation Modal -->
<div id="finishModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-white rounded-lg shadow-lg w-96 p-6">
        <h2 class="text-lg font-semibold text-gray-700 mb-4">Confirm Finish</h2>
        <p class="text-gray-600 mb-6">Are you sure you want to mark this appointment as finished?</p>
        <div class="flex justify-end gap-3">
            <button id="cancelFinishBtn" class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400">Cancel</button>
            <button id="confirmFinishBtn" class="px-4 py-2 rounded bg-blue-500 text-white hover:bg-blue-600">Confirm</button>
        </div>
    </div>
</div>

   <script>
document.addEventListener('DOMContentLoaded', function() {
    // Toast auto-hide
    const toastSuccess = document.getElementById('successToast');
    if (toastSuccess) setTimeout(() => { toastSuccess.style.opacity = '0'; setTimeout(()=>toastSuccess.remove(), 500); }, 3000);

    const toastError = document.getElementById('errorToast');
    if (toastError) setTimeout(() => { toastError.style.opacity = '0'; setTimeout(()=>toastError.remove(), 500); }, 3000);

    // Modal elements
    const finishModal = document.getElementById('finishModal');
    const confirmBtn = document.getElementById('confirmFinishBtn');
    const cancelBtn = document.getElementById('cancelFinishBtn');

    let currentForm = null; // To store which form triggered the modal

    // Attach event to work_status selects
    const workStatusSelects = document.querySelectorAll('select[name="work_status"]');
    workStatusSelects.forEach(select => {
        select.addEventListener('change', function(event) {
            if (this.value === 'finished') {
                // Prevent immediate form submit
                event.preventDefault();

                // Save form reference
                currentForm = this.form;

                // Show modal
                finishModal.classList.remove('hidden');
            } else {
                // normal submit for other statuses
                this.form.submit();
            }
        });
    });

    // Modal confirm
    confirmBtn.addEventListener('click', function() {
        if (currentForm) currentForm.submit();
        finishModal.classList.add('hidden');
    });

    // Modal cancel
    cancelBtn.addEventListener('click', function() {
        if (currentForm) {
            // revert selection
            const previousValue = currentForm.querySelector('select[name="work_status"]').dataset.previousValue;
            currentForm.querySelector('select[name="work_status"]').value = previousValue;
        }
        finishModal.classList.add('hidden');
        currentForm = null;
    });
});
</script>

</body>
</html>