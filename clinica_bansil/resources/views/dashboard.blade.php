<link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    .font-serif-medical { font-family: 'Lora', serif; }
    .btn-shadow { box-shadow: 0 10px 15px -3px rgba(77, 121, 255, 0.3); }
</style>

<x-app-layout>
    <div class="py-12 bg-white min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <h1 class="text-3xl font-serif-medical text-[#2d5a71] mb-8 tracking-tight">Patient Dashboard</h1>

            <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-8 flex flex-col md:flex-row justify-between items-center mb-12">
                <div class="flex items-center space-x-6 mb-6 md:mb-0">
                    <div class="w-20 h-20 bg-gray-900 rounded-full flex items-center justify-center overflow-hidden text-white border-4 border-gray-50">
                         <i class="fa-solid fa-user text-4xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 tracking-tight">{{ Auth::user()->name }}</h2>
                        <p class="text-blue-500 text-sm font-medium hover:underline cursor-pointer">{{ Auth::user()->email }}</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-8">
                    <a href="{{ route('appointments.index') }}" title="Appointment History" class="text-gray-400 hover:text-blue-500 transition-colors duration-200">
                        <i class="fa-solid fa-clock-rotate-left text-2xl"></i>
                    </a>
                    <button title="Notifications" class="text-gray-400 hover:text-blue-500 transition-colors duration-200 relative">
                        <i class="fa-regular fa-bell text-2xl"></i>
                        <span class="absolute -top-1 -right-1 bg-red-500 h-3 w-3 rounded-full border-2 border-white"></span>
                    </button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Logout" class="text-gray-400 hover:text-red-500 transition-colors duration-200">
                             <i class="fa-solid fa-arrow-right-from-bracket text-2xl"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <a href="{{ route('appointments.create') }}" 
                   class="group flex flex-col items-center justify-center bg-[#4d79ff] text-white py-16 px-6 rounded-3xl shadow-lg hover:bg-blue-600 transition-all duration-300 transform hover:-translate-y-1 btn-shadow">
                    <i class="fa-solid fa-calendar-plus text-4xl mb-4 opacity-80 group-hover:scale-110 transition-transform"></i>
                    <span class="text-4xl font-serif-medical">Book Appointment</span>
                    <p class="text-blue-100 text-sm mt-2 opacity-70">Schedule your visit in seconds</p>
                </a>
                
                <a href="{{ route('appointments.index') }}" 
                   class="group flex flex-col items-center justify-center bg-[#f7f7f7] text-gray-800 py-16 px-6 rounded-3xl border border-gray-100 shadow-md hover:bg-gray-100 transition-all duration-300 transform hover:-translate-y-1">
                    <i class="fa-solid fa-users-viewfinder text-4xl mb-4 text-gray-400 group-hover:text-blue-500 transition-colors"></i>
                    <span class="text-4xl font-serif-medical">Check Queue Status</span>
                    <p class="text-gray-400 text-sm mt-2">View live clinic queue updates</p>
                </a>
            </div>

            @php
                $activeAppointment = \App\Models\Appointment::where('user_id', Auth::id())
                                    ->whereDate('appointment_date', today())
                                    ->whereIn('status', ['pending', 'checked-in'])
                                    ->first();
            @endphp

            @if($activeAppointment)
            <div class="mt-10 p-6 bg-blue-50 border border-blue-100 rounded-2xl flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="bg-blue-500 p-3 rounded-xl text-white">
                        <i class="fa-solid fa-hospital-user text-xl"></i>
                    </div>
                    <div>
                        <p class="text-blue-900 font-bold italic">You have an appointment today!</p>
                        <p class="text-blue-700 text-sm">Queue No: <span class="font-black text-lg">#{{ $activeAppointment->queue_number }}</span> • Status: {{ ucfirst($activeAppointment->status) }}</p>
                    </div>
                </div>
                <a href="{{ route('appointments.index') }}" class="text-blue-600 font-bold hover:underline">View Details →</a>
            </div>
            @endif

        </div>
    </div>
</x-app-layout>