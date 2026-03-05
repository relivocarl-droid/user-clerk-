<x-app-layout>
    <div class="min-h-screen bg-[#E1F1F6] p-6 font-sans">
        <div class="max-w-[1200px] mx-auto">
            
            {{-- Header --}}
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-[#1a4358]">My Appointments</h1>
                <p class="text-gray-500">Track your current queue and history.</p>
            </div>

            <div class="grid grid-cols-12 gap-8">
                
                {{-- LEFT: LIVE QUEUE CARD --}}
                <div class="col-span-12 lg:col-span-4">
                    <div class="bg-white p-8 rounded-[2rem] shadow-lg text-center border-4 border-[#7BA7B4]">
                        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2">Your Queue No.</p>
                        
                        @if($upcoming->isNotEmpty())
                            <h1 class="text-8xl font-black text-[#1a4358] mb-4">#{{ $upcoming->first()->queue_number }}</h1>
                            <div class="inline-block px-4 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold uppercase mb-4">
                                {{ $upcoming->first()->status }}
                            </div>
                            <p class="text-sm text-gray-500 italic">Please wait for your turn at the clinic.</p>
                        @else
                            <h1 class="text-8xl font-black text-gray-200 mb-4">#</h1>
                            <p class="text-sm text-gray-400">No active appointment found.</p>
                        @endif
                    </div>
                    
                    <a href="{{ route('appointments.create') }}" class="mt-6 block w-full py-4 bg-[#7BA7B4] text-white rounded-2xl font-bold text-center shadow-lg hover:bg-[#6a96a3] transition-all">
                        + New Booking
                    </a>
                </div>

                {{-- RIGHT: APPOINTMENT HISTORY TABLE --}}
                <div class="col-span-12 lg:col-span-8">
                    <div class="bg-white rounded-[2rem] shadow-md overflow-hidden">
                        <div class="p-6 border-b border-gray-50">
                            <h3 class="font-bold text-[#1a4358] text-xl">Appointment History</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead class="bg-gray-50 text-[10px] font-black uppercase tracking-widest text-gray-400">
                                    <tr>
                                        <th class="px-6 py-4">Date</th>
                                        <th class="px-6 py-4">Doctor</th>
                                        <th class="px-6 py-4">Specialty</th>
                                        <th class="px-6 py-4">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse($history as $record)
                                        <tr class="hover:bg-gray-50 transition-all">
                                            <td class="px-6 py-4 text-sm font-medium">{{ \Carbon\Carbon::parse($record->appointment_date)->format('M d, Y') }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-600">{{ $record->doctor_name }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-500">{{ $record->department }}</td>
                                            <td class="px-6 py-4">
                                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $record->status == 'completed' ? 'bg-blue-100 text-blue-600' : 'bg-red-100 text-red-600' }}">
                                                    {{ $record->status }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-10 text-center text-gray-400 italic">No past appointments recorded.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>