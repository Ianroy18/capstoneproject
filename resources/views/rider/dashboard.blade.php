<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Rider Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom styles for badges and animations */
        .status-badge {
            padding: 0.3rem 0.75rem; /* Slightly larger padding */
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: bold;
            display: inline-flex; /* Use flex to align content if needed */
            align-items: center;
            justify-content: center;
            min-width: 100px; /* Give badges a minimum width for consistency */
            text-align: center;
            white-space: nowrap; /* Prevent text wrapping */
        }

        /* Animation for toasts */
        @keyframes fade-in-down {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-down {
            animation: fade-in-down 0.3s ease-out forwards;
        }

        /* Custom scrollbar for overflow-x-auto */
        .overflow-x-auto::-webkit-scrollbar {
            height: 8px;
        }
        .overflow-x-auto::-webkit-scrollbar-thumb {
            background-color: #a0aec0; /* Tailwind gray-400 */
            border-radius: 4px;
        }
        .overflow-x-auto::-webkit-scrollbar-track {
            background-color: #edf2f7; /* Tailwind gray-200 */
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800">

<!-- NAVBAR -->
<nav class="fixed top-0 left-0 right-0 bg-white shadow-md z-30">
    <div class="max-w-full mx-auto px-6 py-3 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10 w-auto object-cover shadow">
        </div>
        <div class="flex items-center gap-6">
            <!-- Home -->
            <a href="{{ route('rider.dashboard') }}" class="text-gray-600 hover:text-[#189ab4] transition">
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

<!-- Toast Notifications -->
<div class="fixed top-24 right-4 z-50 space-y-2">
    @if(session('success'))
        <div id="successToast"
             class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg shadow-lg flex items-center gap-2 animate-fade-in-down">
            <span class="font-medium">{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="ml-2 text-green-700 font-bold text-lg">&times;</button>
        </div>
    @endif
    @if(session('error'))
        <div id="errorToast"
             class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg shadow-lg flex items-center gap-2 animate-fade-in-down">
            <span class="font-medium">{{ session('error') }}</span>
            <button onclick="this.parentElement.remove()" class="ml-2 text-red-700 font-bold text-lg">&times;</button>
        </div>
    @endif
</div>

<!-- RIDER DELIVERIES -->
<div class="container mx-auto mt-24 px-4">
    <h2 class="text-3xl font-extrabold mb-8 text-gray-800 text-center">My Delivery Schedule</h2>

    <div class="bg-white shadow-xl rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-[#189ab4] text-white">
                    <tr>
                        <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider">Delivery ID</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider">Case Order #</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider">Clinic Name</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider">Material</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider">Working Status</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($deliveries as $delivery)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 text-center">
                                #{{ $delivery->delivery_id }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 text-center">
                                {{ $delivery->appointment?->co_id ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 text-center">
                                {{ $delivery->appointment?->caseOrder?->clinic?->clinic_name ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 text-center">
                                {{ $delivery->appointment?->material?->material_name ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 text-center">
                                @if($delivery->delivery_status == 'delivered')
                                    <span class="status-badge bg-green-100 text-green-800">Delivered</span>
                                @elseif($delivery->delivery_status == 'cancelled')
                                    <span class="status-badge bg-red-100 text-red-800">Cancelled</span>
                                @else
                                    <form action="{{ route('rider.deliveries.updateStatus', $delivery->delivery_id) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('PUT')
                                        <select name="delivery_status"
                                                class="border border-gray-300 rounded-md shadow-sm py-1 px-2 text-xs focus:ring-[#189ab4] focus:border-[#189ab4] w-32"
                                                onchange="this.form.submit()">
                                            <option value="ready to deliver" {{ $delivery->delivery_status == 'ready to deliver' ? 'selected' : '' }}>Ready to Deliver</option>
                                            <option value="in transit" {{ $delivery->delivery_status == 'in transit' ? 'selected' : '' }}>In Transit</option>
                                            <option value="delivered" {{ $delivery->delivery_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                            <option value="cancelled" {{ $delivery->delivery_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                        </select>
                                    </form>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
                                @if($delivery->delivery_status == 'ready to deliver')
                                    <form action="{{ route('rider.deliveries.updateStatus', $delivery->delivery_id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="delivery_status" value="in transit">
                                        <button type="submit"
                                                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg text-xs transition-colors">
                                            Start Delivery
                                        </button>
                                    </form>
                                @elseif($delivery->delivery_status == 'in transit')
                                    <form action="{{ route('rider.deliveries.markDelivered', $delivery->delivery_id) }}" method="POST"
                                          onsubmit="return confirm('Are you sure you want to mark this delivery as DELIVERED?');">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit"
                                                class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg text-xs transition-colors">
                                            Mark as Delivered
                                        </button>
                                    </form>
                                @else
                                    <span class="text-gray-500 text-xs">No active actions</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500 italic">No deliveries assigned to you.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // Auto-hide toast notifications after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        const successToast = document.getElementById('successToast');
        const errorToast = document.getElementById('errorToast');

        if (successToast) {
            setTimeout(() => {
                successToast.style.opacity = '0';
                setTimeout(() => successToast.remove(), 500);
            }, 5000);
        }
        if (errorToast) {
            setTimeout(() => {
                errorToast.style.opacity = '0';
                setTimeout(() => errorToast.remove(), 500);
            }, 5000);
        }
    });
</script>

</body>
</html>