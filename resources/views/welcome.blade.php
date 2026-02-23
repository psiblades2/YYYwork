@extends('layout.index')

@section('main')
<!-- Hero секция -->
<section class="relative bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
    <div class="container mx-auto px-4">
        <div class="max-w-2xl">
            <h1 class="text-5xl font-bold mb-4">Ледовый каток</h1>
            <p class="text-xl mb-8">Почувствуйте магию льда! Профессиональный каток в центре города.</p>
            <div class="flex space-x-4">
                <button onclick="openTicketModal()" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition transform hover:scale-105">
                    Купить билет
                </button>
                <button onclick="openBookingModal()" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition transform hover:scale-105">
                    Забронировать коньки
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Цены -->
<section id="prices" class="py-16">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">Наши цены</h2>
        <div class="grid md:grid-cols-2 gap-8 max-w-3xl mx-auto">
            <div class="bg-white rounded-xl p-8 hover-shadow hover-scale">
                <div class="text-blue-600 mb-4">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-2">Вход на каток</h3>
                <p class="text-3xl font-bold text-blue-600 mb-4">300 ₽</p>
                <p class="text-gray-600 mb-6">Оплачивается один раз. Доступ на весь день</p>
                <button onclick="openTicketModal()" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                    Купить билет
                </button>
            </div>
            
            <div class="bg-white rounded-xl p-8 hover-shadow hover-scale">
                <div class="text-blue-600 mb-4">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 15.536c-1.171 1.952-3.07 1.952-4.242 0-1.172-1.953-1.172-5.119 0-7.072 1.171-1.952 3.07-1.952 4.242 0M8 10.5h8m-8 3h8"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-2">Аренда коньков</h3>
                <p class="text-3xl font-bold text-blue-600 mb-4">150 ₽/час</p>
                <p class="text-gray-600 mb-6">Можно прийти со своими коньками</p>
                <button onclick="openBookingModal()" class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition">
                    Забронировать
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Коньки -->
<section id="skates" class="py-16 bg-gray-100">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">Доступные коньки</h2>
        <div class="grid md:grid-cols-3 gap-6">
            @forelse($skates as $skate)
            <div class="bg-white rounded-lg p-6 hover-shadow">
                <h3 class="text-xl font-semibold mb-2">{{ $skate->model }}</h3>
                <p class="text-gray-600">Размер: {{ $skate->size }}</p>
                <p class="text-gray-600">В наличии: {{ $skate->quantity }}</p>
            </div>
            @empty
            <div class="col-span-3 text-center text-gray-500 py-8">
                <p>Коньки временно отсутствуют</p>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection