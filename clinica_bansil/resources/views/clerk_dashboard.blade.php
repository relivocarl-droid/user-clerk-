<x-app-layout>
    <div class="min-h-screen bg-white p-4 font-sans text-[#2D5A71]">
        <div class="max-w-[1400px] mx-auto">
            
            {{-- HEADER: Dynamically shows logged-in user --}}
            <div class="flex justify-between items-center mb-6 px-4">
                <div>
                    <h1 class="text-3xl font-bold text-[#1a4358]">Clinical Clerk Dashboard</h1>
                    <p class="text-gray-400 text-xs font-medium">{{ now()->format('l, F d, Y') }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <p class="font-bold text-[#1a4358] border-b-2 border-[#7BA7B4] leading-tight">
                            {{ Auth::user()->name }}
                        </p>
                        <p class="text-[#7BA7B4] text-[10px] font-bold uppercase">
                            {{ Auth::user()->role }}
                        </p>
                    </div>
                    <div class="bg-gray-100 p-2 rounded-full shadow-sm">
                        <i class="fa-solid fa-user text-xl text-gray-400"></i>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-12 gap-6">
                
                {{-- LEFT SIDEBAR: DOCTOR LIST --}}
                <div class="col-span-3 bg-[#F8FAFC] p-4 rounded-2xl shadow-sm border border-gray-100 h-[750px] overflow-y-auto custom-scrollbar">
                    <h3 class="flex items-center gap-2 font-bold text-[#1a4358] text-sm mb-4 sticky top-0 bg-[#F8FAFC] py-2 z-10 rounded-lg px-2">
                        <i class="fa-solid fa-stethoscope"></i> Filter by Doctor
                    </h3>
                    
                    <div class="space-y-3">
                        @foreach($doctors as $doc)
                            <a href="?doctor_id={{ $doc->id }}" 
                               class="flex items-center gap-3 p-3 rounded-xl cursor-pointer shadow-sm transition-all border {{ request('doctor_id') == $doc->id ? 'bg-[#7BA7B4] text-white' : 'bg-white text-[#1a4358] border-gray-100 hover:border-[#7BA7B4]/50' }}">
                                
                                <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-white flex-shrink-0 bg-gray-50 flex items-center justify-center">
                                    <i class="fa-solid fa-user-doctor {{ request('doctor_id') == $doc->id ? 'text-white' : 'text-[#7BA7B4]' }}"></i>
                                </div>
                                <div class="flex-1 overflow-hidden">
                                    <p class="font-bold text-[13px] truncate">{{ $doc->name }}</p>
                                    <div class="flex justify-between items-center">
                                        <p class="text-[9px] opacity-70 uppercase font-black tracking-tighter">{{ $doc->specialization }}</p>
                                        <p class="text-[9px] font-bold px-2 py-0.5 rounded-full bg-black/10">
                                            {{ $doc->appointments_count ?? 0 }} Patients
                                        </p>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- MIDDLE: QUEUE AREA --}}
                <div class="col-span-6">
                    <div class="grid grid-cols-4 gap-3 mb-4">
                        <div class="bg-white p-3 rounded-xl text-center border-2 border-[#E1F1F6]">
                            <p class="text-[10px] font-bold text-gray-400 mb-1 uppercase">Total Today</p>
                            <p class="text-2xl font-black text-[#1a4358]">{{ $totalToday }}</p>
                        </div>
                        <div class="bg-white p-3 rounded-xl text-center border-2 border-[#E1F1F6]">
                            <p class="text-[10px] font-bold text-gray-400 mb-1 uppercase">Pending</p>
                            <p class="text-2xl font-black text-orange-500">{{ $pending }}</p>
                        </div>
                        <div class="bg-white p-3 rounded-xl text-center border-2 border-[#E1F1F6]">
                            <p class="text-[10px] font-bold text-gray-400 mb-1 uppercase">Checked In</p>
                            <p class="text-2xl font-black text-green-500">{{ $checkedIn }}</p>
                        </div>
                        <div class="bg-white p-3 rounded-xl text-center border-2 border-[#E1F1F6]">
                            <p class="text-[10px] font-bold text-gray-400 mb-1 uppercase">Called</p>
                            <p class="text-2xl font-black text-blue-500">{{ $called }}</p>
                        </div>
                    </div>

                    <div class="bg-[#F8FAFC] p-6 rounded-[2.5rem] shadow-sm border border-gray-100 min-h-[615px]">
                        <h2 class="text-xl font-bold text-[#1a4358] mb-6 px-2">
                            Today's Queue <span class="text-sm font-normal text-gray-400">| {{ request('doctor_id') ? 'Filtered View' : 'All Doctors' }}</span>
                        </h2>

                        <div class="space-y-4">
                            @forelse($queue as $item)
                                <div class="flex items-center justify-between p-4 bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 bg-[#E1F1F6] rounded-xl flex items-center justify-center font-black text-[#1a4358]">
                                            #{{ $item->queue_number }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-[#1a4358]">{{ $item->patient_name }}</p>
                                            <p class="text-[10px] text-gray-400 uppercase font-bold">
                                                {{ \Carbon\Carbon::parse($item->appointment_time)->format('h:i A') }} • 
                                                Dr. {{ $item->doctor->name ?? 'Not Assigned' }} {{-- Safety check added --}}
                                            </p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center gap-2">
                                        @if($item->status == 'pending')
                                            <form action="{{ route('clerk.appointments.checkin', $item->id) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <button class="px-4 py-2 bg-green-500 text-white rounded-lg text-[10px] font-black uppercase hover:bg-green-600 transition">Check In</button>
                                            </form>
                                        @else
                                            <span class="px-3 py-1 bg-gray-100 text-gray-500 rounded-lg text-[10px] font-black uppercase">{{ $item->status }}</span>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="flex flex-col items-center justify-center py-20 text-center">
                                    <div class="opacity-10 mb-4">
                                        <i class="fa-solid fa-users-viewfinder text-8xl text-gray-900"></i>
                                    </div>
                                    <p class="text-gray-400 text-sm italic">Currently showing 0 registered patient(s).</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- RIGHT: WALK-IN REGISTRATION --}}
                <div class="col-span-3">
                    <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 sticky top-4">
                        <h3 class="font-bold text-[#1a4358] mb-1">Walk-in Registration</h3>
                        <p class="text-[10px] text-gray-400 font-bold mb-4 uppercase tracking-widest">Next Queue: #{{ $totalToday + 1 }}</p>

                        <form action="{{ route('clerk.appointments.walkin') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Patient Name:</label>
                                <input type="text" name="patient_name" required class="w-full mt-1 px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl text-xs focus:ring-1 focus:ring-[#7BA7B4]">
                            </div>

                            <div>
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Assign Doctor:</label>
                                <select name="doctor_id" required class="w-full mt-1 px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl text-xs focus:ring-1 focus:ring-[#7BA7B4]">
                                    @foreach($doctors as $d)
                                        <option value="{{ $d->id }}">{{ $d->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="w-full py-4 bg-[#7BA7B4] hover:bg-[#1a4358] text-white rounded-xl font-black text-[11px] uppercase tracking-[0.1em] shadow-lg transition-all mt-4">
                                Register Walk-in
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>