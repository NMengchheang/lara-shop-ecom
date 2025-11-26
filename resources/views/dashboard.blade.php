<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="flex justify-center items-center gap-4" style="height: 384px;">

                    <!-- Back Button -->
                    <a href="{{ url()->previous() }}"
                        style="display: inline-block; padding: 12px 24px; background-color: #3490dc; color: white; font-weight: bold; border-radius: 8px; text-decoration: none; transition: background-color 0.3s;"
                        onmouseover="this.style.backgroundColor='#2779bd'"
                        onmouseout="this.style.backgroundColor='#3490dc'">
                        Back
                    </a>

                    <!-- Profile Button -->
                    <a href="{{ url('/user/profile') }}"
                        style="display: inline-block; padding: 12px 24px; background-color: #38c172; color: white; font-weight: bold; border-radius: 8px; text-decoration: none; transition: background-color 0.3s;"
                        onmouseover="this.style.backgroundColor='#2f9e63'"
                        onmouseout="this.style.backgroundColor='#38c172'">
                        Profile Sitting
                    </a>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
