<h2>{{ $table->name }}</h2>

<hr>

<h3>Производи</h3>

<a href="{{ route('tables.index') }}"
   style="display:inline-block; margin-bottom:15px;">
    🪑 Назад кон маси
</a>

<form method="POST" action="{{ route('pin.logout') }}">
    @csrf
    <button type="submit">🚪 Logout</button>
</form>




@if($order->status === 'open')
    @foreach($products as $product)
        <form
            method="POST"
            action="{{ route('order.addItem', $order) }}"
            style="margin-bottom: 5px;"
        >
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">

            <button type="submit">
                {{ $product->name }} – {{ $product->price }} ден
            </button>
        </form>
    @endforeach
@else
    <p><em>Нарачката е затворена – не може да се додаваат производи</em></p>
@endif

<hr>

<h3>Нарачка</h3>

@if($orderItems->count() > 0)
    <ul>
        @foreach($orderItems as $item)
            <li>
                <strong>{{ $item->product->name }}</strong>
                — {{ $item->price }} ден

                @if($order->status === 'open')
                    {{-- ➖ Намали --}}
                    <form
                        action="{{ route('order-item.decrease', $item) }}"
                        method="POST"
                        style="display:inline"
                    >
                        @csrf
                        <button type="submit">−</button>
                    </form>

                    {{-- Рачно внесување количина --}}
                    <form
                        action="{{ route('order-item.updateQuantity', $item) }}"
                        method="POST"
                        style="display:inline"
                    >
                        @csrf
                        <input
                            type="number"
                            name="quantity"
                            value="{{ $item->quantity }}"
                            min="0"
                            style="width:50px; text-align:center;"
                            onchange="this.form.submit()"
                        >
                    </form>

                    {{-- ➕ Зголеми --}}
                    <form
                        action="{{ route('order-item.increase', $item) }}"
                        method="POST"
                        style="display:inline"
                    >
                        @csrf
                        <button type="submit">+</button>
                    </form>
                @endif

                — <strong>{{ $item->price * $item->quantity }} ден</strong>
            </li>
        @endforeach
    </ul>

    <hr>
    <strong>Вкупно: {{ $total }} ден</strong>
@else
    <p>Нема додадени артикли</p>
@endif

@if($order->status === 'open')
    <form 
        method="POST" 
        action="{{ route('orders.checkout', $order) }}"
        onsubmit="return confirm('Сметката ќе се затвори и нема да може да се менува. Дали сте сигурни дека сакате да ја наплатите оваа нарачка?')"
    >
        @csrf

        <label>
            <input type="radio" name="payment_type" value="cash" checked>
            Готово
        </label>

        <label>
            <input type="radio" name="payment_type" value="card">
            Картичка
        </label>

        <br><br>

        <button type="submit">
            💳 Наплати
        </button>
    </form>
@else
    <p><strong>✔ Нарачката е затворена</strong></p>

    @if($order->user_id === 1)
        <form
            method="POST"
            action="{{ route('orders.reopen', $order) }}"
            onsubmit="return confirm('Дали сигурно сакате повторно да ја отворите оваа нарачка?')"
        >
            @csrf
            <button type="submit">
                🔓 Reopen нарачка (Admin)
            </button>
        </form>
    @else
        <p style="color: gray;">
            🔒 Само администратор може да ја отвори нарачката
        </p>
    @endif
@endif
