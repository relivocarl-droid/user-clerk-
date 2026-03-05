<x-app-layout>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Karma:wght@300;400;500;600;700&display=swap');
        .font-karma { font-family: 'Karma', serif; color: #003366; }
        .dashboard-text { color: #003366; }
        .sidebar-link:hover { background-color: rgba(31,111,139,0.6); color: white; }
    </style>

    <div class="flex min-h-screen bg-gray-100">
        {{-- SIDEBAR --}}
        <div class="w-64 p-5 space-y-6" style="background-color: rgba(13,152,186,0.20); color:#003366;">
            <h2 class="text-2xl font-bold text-center mb-6">Clinic Panel</h2>
            <nav class="space-y-2 text-sm font-medium">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2 rounded transition sidebar-link bg-white shadow-sm">
                    <img src="https://cdn-icons-png.flaticon.com/128/9070/9070895.png" class="w-5 h-5" alt="icon">
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('appointments.create') }}" class="flex items-center gap-3 px-4 py-2 rounded transition sidebar-link bg-[#003366] text-white hover:bg-opacity-80 mt-4">
                    <img src="https://cdn-icons-png.flaticon.com/128/2693/2693507.png" class="w-5 h-5 invert" alt="icon">
                    <span>Book Appointment</span>
                </a>
                <a href="{{ route('appointments.index') }}" class="flex items-center gap-3 px-4 py-2 rounded transition sidebar-link">
                    <img src="https://cdn-icons-png.flaticon.com/128/2912/2912773.png" class="w-5 h-5" alt="icon">
                    <span>My Appointments</span>
                </a>
            </nav>
        </div>

        {{-- MAIN CONTENT --}}
        <div class="flex-1 p-8 dashboard-text">
            <header class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="font-karma text-3xl font-bold text-[#003366]">Dashboard</h1>
                    <p class="font-karma text-lg opacity-70">Welcome back, {{ Auth::user()->name }}</p>
                </div>
            </header>

            {{-- DYNAMIC STATS CARDS --}}
            <div class="grid md:grid-cols-3 gap-6">
                <div class="bg-white shadow-sm border border-gray-100 rounded-xl p-6 flex justify-between items-center">
                    <div>
                        <h2 class="text-xs uppercase tracking-wider opacity-60 font-bold">Total Visits</h2>
                        {{-- Shows the actual count from database --}}
                        <p class="text-3xl font-bold text-[#003366]">{{ $history->count() + $upcoming->count() }}</p>
                    </div>
                    <img src="https://cdn-icons-png.flaticon.com/128/2912/2912773.png" class="w-12 h-12 opacity-20" alt="icon">
                </div>

                <div class="bg-white shadow-sm border border-gray-100 rounded-xl p-6 flex justify-between items-center">
                    <div>
                        <h2 class="text-xs uppercase tracking-wider opacity-60 font-bold">Current Queue No.</h2>
                        <p class="text-3xl font-bold text-[#0d98ba]">
                            {{ $upcoming->first()->queue_number ?? 'None' }}
                        </p>
                    </div>
                    <img src="https://cdn-icons-png.flaticon.com/128/18558/18558018.png" class="w-12 h-12 opacity-20" alt="icon">
                </div>

                <div class="bg-white shadow-sm border border-gray-100 rounded-xl p-6 flex justify-between items-center">
                    <div>
                        <h2 class="text-xs uppercase tracking-wider opacity-60 font-bold">Completed Visits</h2>
                        <p class="text-3xl font-bold text-green-600">{{ $history->count() }}</p>
                    </div>
                    <img src="https://cdn-icons-png.flaticon.com/128/809/809957.png" class="w-12 h-12 opacity-20" alt="icon">
                </div>
            </div>

            <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
                {{-- MEDICAL HISTORY TABLE --}}
                <div class="lg:col-span-2 bg-white shadow-sm border border-gray-100 rounded-xl p-8">
                    <h2 class="font-karma font-bold text-[#003366] mb-6 text-xl">Recent Medical History</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-gray-100 text-gray-400 uppercase text-[10px] tracking-widest">
                                    <th class="pb-3">Doctor</th>
                                    <th class="pb-3">Date</th>
                                    <th class="pb-3 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($history as $record)
                                    <tr>
                                        <td class="py-4 font-bold text-[#003366]">{{ $record->doctor_name }}</td>
                                        <td class="py-4 text-gray-500">{{ $record->created_at->format('M d, Y') }}</td>
                                        <td class="py-4 text-right">
                                            <span class="px-2 py-1 rounded-full text-[9px] font-black uppercase {{ $record->status == 'completed' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                                                {{ $record->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="py-10 text-center text-gray-400 italic">No history found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- NOTIFICATIONS / UPCOMING --}}
                <div class="bg-white shadow-sm border border-gray-100 rounded-xl p-6">
                    <h2 class="font-karma font-bold text-[#003366] mb-6 text-xl">Upcoming Appointments</h2>
                    <div class="space-y-4">
                        @forelse($upcoming as $up)
                            <div class="p-3 bg-[#E1F1F6] rounded-lg border-l-4 border-[#0d98ba]">
                                <p class="text-xs font-bold text-[#003366]">{{ $up->doctor_name }}</p>
                                <p class="text-[10px] text-gray-500">{{ $up->appointment_time }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-gray-400 italic text-center py-10">No upcoming appointments.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>