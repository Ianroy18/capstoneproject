@extends('layouts.app')

@section('content')
<div class="p-6 bg-gray-100 min-h-screen space-y-6">

    {{-- Page Title --}}
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800"> Reports</h1>
    </div>

    {{-- Filter Form --}}
    <form id="reportForm" method="POST" action="{{ route('reports.generate') }}"
          class="bg-white p-6 rounded-xl shadow-md border border-gray-200 space-y-4">
        @csrf
        <h2 class="text-lg font-semibold text-gray-700 mb-2">Filter Reports</h2>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            {{-- Report Type --}}
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Type</label>
                <select name="type" id="reportType"
                        class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="appointments">Appointments</option>
                    <option value="case_orders">Case Orders</option>
                    <option value="billings">Billings</option>
                    <option value="deliveries">Deliveries</option>
                </select>
            </div>

            {{-- Date From --}}
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">From</label>
                <input type="date" id="dateFrom" name="from"
                       class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       required>
            </div>

            {{-- Date To --}}
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">To</label>
                <input type="date" id="dateTo" name="to"
                       class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       required>
            </div>

            {{-- Generate Button --}}
            <div class="flex items-end">
                <button type="submit"
                        class="w-full bg-blue-600 text-white font-medium px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
                    Generate
                </button>
            </div>
        </div>
    </form>

    {{-- Show Reports Table --}}
    @isset($reports)
        <div class="flex gap-2 mb-4">
            {{-- Export Buttons --}}
            <a href="{{ route('reports.export.pdf', ['type' => request('type'), 'from' => request('from'), 'to' => request('to')]) }}"
               target="_blank"
               class="bg-red-600 text-white px-4 py-2 rounded-lg shadow hover:bg-red-700 transition">
               Export PDF
            </a>

            <a href="{{ route('reports.export.excel', ['type' => request('type'), 'from' => request('from'), 'to' => request('to')]) }}"
               class="bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700 transition">
             Export Excel
            </a>
        </div>

        <div class="overflow-x-auto bg-white rounded-xl shadow-md border border-gray-200">
            <table class="min-w-full text-sm border-collapse">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        @if(isset($reports[0]))
                            @foreach(array_keys((array) $reports[0]->toArray()) as $col)
                                <th class="px-4 py-3 text-left font-medium text-gray-700 uppercase tracking-wide border-r">
                                    {{ ucfirst(str_replace('_', ' ', $col)) }}
                                </th>
                            @endforeach
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($reports as $report)
                        @php $row = $report->toArray(); @endphp
                        <tr class="hover:bg-gray-50 transition">
                            @foreach($row as $key => $val)
                                <td class="px-4 py-3 border-t border-gray-200">
                                    @if(is_array($val))
                                        {{-- Handle Case Order JSON --}}
                                        @if(isset($val['case_type']))
                                            <span class="block"><strong>Type:</strong> {{ $val['case_type'] }}</span>
                                        @endif
                                        @if(isset($val['notes']))
                                            <span class="block text-gray-600"><strong>Notes:</strong> {{ $val['notes'] }}</span>
                                        @endif
                                        @if(isset($val['patient']['patient_name']))
                                            <span class="block"><strong>Patient:</strong> {{ $val['patient']['patient_name'] }}</span>
                                            <span class="text-xs text-gray-500">{{ $val['patient']['contact_number'] }}</span>
                                        @endif
                                    @else
                                        {{-- ✅ Format dates/datetimes for readability --}}
                                        @php
                                            try {
                                                $carbonVal = \Carbon\Carbon::parse($val);
                                                if (strlen($val) > 10) {
                                                    // datetime format
                                                    echo $carbonVal->format('F d, Y - h:i A');
                                                } else {
                                                    // date only
                                                    echo $carbonVal->format('F d, Y');
                                                }
                                            } catch (\Exception $e) {
                                                echo $val ?? 'N/A';
                                            }
                                        @endphp
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endisset
</div>
@endsection


<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('reportForm');
    const generateBtn = form.querySelector('button[type="submit"]');
    const reportType = document.getElementById('reportType');
    const dateFrom = document.getElementById('dateFrom');
    const dateTo = document.getElementById('dateTo');

    const today = new Date();
    const thirtyDaysAgo = new Date(today);
    thirtyDaysAgo.setDate(today.getDate() - 30);

    dateFrom.value = thirtyDaysAgo.toISOString().split('T')[0];
    dateTo.value = today.toISOString().split('T')[0];

    function checkFormValidity() {
        const typeSelected = reportType.value !== '';
        const fromValid = dateFrom.value !== '';
        const toValid = dateTo.value !== '';
        const datesValid = fromValid && toValid && new Date(dateFrom.value) <= new Date(dateTo.value);
        generateBtn.disabled = !(typeSelected && datesValid);
    }

    [reportType, dateFrom, dateTo].forEach(element => {
        element.addEventListener('change', checkFormValidity);
    });

    checkFormValidity();
});
</script>
