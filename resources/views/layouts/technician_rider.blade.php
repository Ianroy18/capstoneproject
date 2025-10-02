<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-screen flex bg-white text-[12px]">

    {{-- Sidebar --}}
    <aside class="w-48 bg-blue-900 text-white flex flex-col fixed top-0 left-0 h-full">
        <div class="h-20 px-3 border-b border-blue-700 flex items-center justify-center">
            <img src="{{ asset('images/logo2.png') }}" alt="Logo" class="h-12 object-contain">
        </div>

        <nav class="mt-4 flex-grow space-y-1">
            @php
                $links = [
                    ['url' => route('case-orders.index'), 'label' => 'Case Orders', 'icon' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/><path d="M16 13H8"/><path d="M16 17H8"/><path d="M10 9H8"/>'],
                    ['url' => route('appointments.index'), 'label' => 'Appointments', 'icon' => '<rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>']
                ];
            @endphp

            @foreach($links as $link)
                <a href="{{ $link['url'] }}" class="flex items-center space-x-2 p-2 rounded-l-lg transition duration-150 hover:bg-gray-100 hover:text-blue-900 {{ request()->url() == $link['url'] ? 'bg-gray-100 text-blue-900 font-semibold' : 'text-indigo-300' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">{!! $link['icon'] !!}</svg>
                    <span>{{ $link['label'] }}</span>
                </a>
            @endforeach
        </nav>
    </aside>

    {{-- Main Content --}}
    <div class="flex-grow flex flex-col h-full ml-48">
        <header class="bg-white p-3 flex items-center justify-between shadow-md z-10">
            <div class="flex items-center gap-2 border border-gray-300 rounded-lg w-96 p-2 bg-white">
                <svg class="w-4 h-4 text-gray-400 mr-2" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5z"/>
                </svg>
                <input type="text" placeholder="Search..." class="outline-none w-full text-[12px]">
            </div>

            <div class="flex items-center gap-2">
                <div class="relative group">
                    <button class="flex items-center gap-1 px-2 py-1 rounded-lg hover:bg-gray-100 text-[12px]">
                        <div class="w-6 h-6 bg-blue-600 text-white flex items-center justify-center rounded-full font-bold text-[10px]"></div>
                        <span>{{ Auth::user()->name }}</span>
                    </button>
                    <div class="absolute right-0 mt-2 w-40 bg-white rounded-md shadow-md border hidden group-hover:block z-50">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left flex items-center px-3 py-2 text-red-500 hover:bg-gray-100 text-[12px]">Sign out</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-grow overflow-y-auto">
            <div>
                @yield('content')
            </div>
        </main>
    </div>

</body>
</html>