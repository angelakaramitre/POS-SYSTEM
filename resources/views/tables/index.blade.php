<h1>Маси</h1>

@foreach($tables as $table)

    @php
        $isOccupied = $table->orders->count() > 0;
    @endphp
    
    <div
        style="
            padding: 20px;
            margin: 10px;
            border-radius: 10px;
            width: 150px;
            text-align: center;
            background-color: {{ $table->openOrder ? '#f87171' : '#4ade80' }};
        "
    >
        <h3>{{ $table->name }}</h3>

        @if($table->openOrder)
            <p>🟥 Зафатена</p>
            <a href="{{ route('tables.show', $table) }}">
                Отвори
            </a>
        @else
            <p>🟩 Слободна</p>
            <a href="{{ route('tables.show', $table) }}">
                Отвори
            </a>
        @endif
    </div>
@endforeach


