<x-app-layout>
    <div class="min-h-screen bg-white p-8 font-sans text-[#2D5A71]">
        <div class="max-w-5xl mx-auto">
            
            {{-- Header Section --}}
            <div class="flex justify-between items-end mb-10">
                <div>
                    <h1 class="text-4xl font-black text-[#1a4358]">My Health Portal</h1>
                    <p class="text-gray-400 font-medium">Welcome back, {{ Auth::user()->name }}!</p>
                </div>
                <a href="{{ route('appointments.create') }}" class="px-6 py-3 bg-[#7BA7B4] text-white rounded-2xl font-black uppercase text-xs tracking-widest hover:bg-[#1a4358] transition-all shadow-lg">
                    Book New Appointment
                </a>
            </div>

            <div class="grid grid-cols-12 gap-8">
                
                {{-- Left Side: Upcoming Appointments --}}
                <div class="col-span-12 lg:col-span-4 space-y-6">
                    <h3 class="text-lg font-bold text-[#1a4358] px-2">Upcoming</h3>
                    @forelse($upcoming as $app)
                        <div class="bg-[#E1F1F6] p-5 rounded-[2rem] border border-[#7BA7B4]/20 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 right-0 p-3">
                                <span class="bg-white/50 text-[#7BA7B4] text-[9px] font-black px-2 py-1 rounded-full uppercase">Confirmed</span>
                            </div>
                            <p class="text-[10px] font-black text-[#7BA7B4] uppercase mb-1">{{ $app->appointment_time }}</p>
                            <p class="font-bold text-[#1a4358]">{{ $app->doctor_name }}</p>
                            <p class="text-xs text-gray-500 mt-1 italic">{{ $app->reason }}</p>
                        </div>
                    @empty
                        <div class="bg-gray-50 p-6 rounded-[2rem] border border-dashed border-gray-200 text-center">
                            <p class="text-xs text-gray-400 italic">No upcoming appointments.</p>
                        </div>
                    @endforelse
                </div>

                {{-- Right Side: Medical History (THE RECORD) --}}
                <div class="col-span-12 lg:col-span-8">
                    <h3 class="text-lg font-bold text-[#1a4358] mb-4 px-2">Medical History</h3>
                    <div class="bg-white rounded-[2.5rem] border-2 border-[#E1F1F6] overflow-hidden shadow-sm">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-[#F8FAFC] border-b border-[#E1F1F6]">
                                    <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Doctor</th>
                                    <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Date</th>
                                    <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E1F1F6]">
                                @forelse($history as $record)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <p class="font-bold text-[#1a4358]">{{ $record->doctor_name }}</p>
                                            <p class="text-[9px] text-gray-400 font-bold uppercase">{{ $record->specialty }}</p>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            {{ $record->created_at->format('M d, Y') }}
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <span class="inline-block px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-tighter {{ $record->status == 'completed' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                                                {{ $record->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-20 text-center">
                                            <i class="fa-solid fa-folder-open text-3xl text-gray-100 mb-3 block"></i>
                                            <p class="text-sm text-gray-400 italic">Your medical history is currently empty.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>