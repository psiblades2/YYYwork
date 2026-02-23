<!-- Модальное окно для билета -->
<div id="ticketModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 modal">
    <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
        <h3 class="text-2xl font-bold mb-6">Покупка билета</h3>
        <form id="ticketForm">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">ФИО</label>
                <input type="text" name="full_name" required class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-blue-600">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Телефон</label>
                <input type="tel" name="phone" id="phone" required class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-blue-600" placeholder="+7 (___) ___-__-__">
            </div>
            <div class="mb-6">
                <p class="text-lg font-semibold">Сумма: 300 ₽</p>
            </div>
            <div class="flex space-x-3">
                <button type="submit" class="flex-1 bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">Оплатить</button>
                <button type="button" onclick="closeTicketModal()" class="flex-1 bg-gray-300 text-gray-700 py-2 rounded-lg hover:bg-gray-400 transition">Отмена</button>
            </div>
        </form>
    </div>
</div>

<!-- Модальное окно для бронирования -->
<div id="bookingModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 modal">
    <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
        <h3 class="text-2xl font-bold mb-6">Бронирование коньков</h3>
        <form id="bookingForm">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">ФИО</label>
                <input type="text" name="full_name" required class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-blue-600">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Телефон</label>
                <input type="tel" name="phone" id="bookingPhone" required class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-blue-600" placeholder="+7 (___) ___-__-__">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Часы аренды</label>
                <select name="hours" required class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-blue-600">
                    <option value="1">1 час</option>
                    <option value="2">2 часа</option>
                    <option value="3">3 часа</option>
                    <option value="4">4 часа</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="flex items-center">
                    <input type="checkbox" name="with_skates" value="1" class="mr-2">
                    <span>Нужны коньки</span>
                </label>
            </div>
            <div class="mb-4" id="skatesSelect" style="display: none;">
                <label class="block text-gray-700 mb-2">Выберите коньки</label>
                <select name="skate_id" class="w-full border rounded-lg px-4 py-2">
                    @foreach($skates as $skate)
                    <option value="{{ $skate->id }}">{{ $skate->model }} (размер {{ $skate->size }}) - в наличии: {{ $skate->quantity }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-6">
                <p class="text-lg font-semibold">Итого: <span id="totalPrice">300</span> ₽</p>
            </div>
            <div class="flex space-x-3">
                <button type="submit" class="flex-1 bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">Забронировать</button>
                <button type="button" onclick="closeBookingModal()" class="flex-1 bg-gray-300 text-gray-700 py-2 rounded-lg hover:bg-gray-400 transition">Отмена</button>
            </div>
        </form>
    </div>
</div>

<!-- Тостер уведомления -->
<div id="toast" class="fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg transform transition-transform duration-300 translate-y-full"></div>

<script>
    // Маска для телефона
    function phoneMask(phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            let x = e.target.value.replace(/\D/g, '').match(/(\d{0,1})(\d{0,3})(\d{0,3})(\d{0,2})(\d{0,2})/);
            e.target.value = !x[2] ? '+7' : '+7 (' + x[2] + (x[3] ? ') ' + x[3] : '') + (x[4] ? '-' + x[4] : '') + (x[5] ? '-' + x[5] : '');
        });
    }

    // Модальные окна
    function openTicketModal() {
        document.getElementById('ticketModal').classList.remove('hidden');
        document.getElementById('ticketModal').classList.add('flex');
    }
    function closeTicketModal() {
        document.getElementById('ticketModal').classList.add('hidden');
        document.getElementById('ticketModal').classList.remove('flex');
    }
    function openBookingModal() {
        document.getElementById('bookingModal').classList.remove('hidden');
        document.getElementById('bookingModal').classList.add('flex');
    }
    function closeBookingModal() {
        document.getElementById('bookingModal').classList.add('hidden');
        document.getElementById('bookingModal').classList.remove('flex');
    }

    // Показ/скрытие выбора коньков
    document.querySelector('input[name="with_skates"]')?.addEventListener('change', function(e) {
        document.getElementById('skatesSelect').style.display = e.target.checked ? 'block' : 'none';
        updateTotalPrice();
    });

    // Обновление цены
    document.querySelector('select[name="hours"]')?.addEventListener('change', updateTotalPrice);
    
    function updateTotalPrice() {
        const hours = document.querySelector('select[name="hours"]')?.value || 1;
        const withSkates = document.querySelector('input[name="with_skates"]')?.checked || false;
        const skatePrice = withSkates ? hours * 150 : 0;
        document.getElementById('totalPrice').textContent = 300 + skatePrice;
    }

    // Инициализация
    document.addEventListener('DOMContentLoaded', function() {
        phoneMask(document.getElementById('phone'));
        phoneMask(document.getElementById('bookingPhone'));
    });

    // Отправка форм
    document.getElementById('ticketForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        fetch('/ticket/buy', {
            method: 'POST',
            body: new FormData(this),
            headers: {'X-Requested-With': 'XMLHttpRequest'}
        })
        .then(r => r.json())
        .then(d => { if(d.success) { alert(d.message); closeTicketModal(); this.reset(); } });
    });

    document.getElementById('bookingForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        fetch('/booking/create', {
            method: 'POST',
            body: new FormData(this),
            headers: {'X-Requested-With': 'XMLHttpRequest'}
        })
        .then(r => r.json())
        .then(d => { if(d.success) { alert(d.message); closeBookingModal(); this.reset(); } });
    });
</script>