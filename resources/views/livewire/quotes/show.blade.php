@php
  $q = $quote;
@endphp

<div class="mx-auto max-w-5xl p-6 space-y-6">
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold">{{ $q->title }}</h1>
            <p class="text-sm text-slate-500">
                Cliente: <span class="font-medium">{{ $q->client?->name ?? '—' }}</span>
                • Status: <span class="font-medium">{{ $q->status }}</span>
            </p>
        </div>

        <div class="text-right">
            <div class="text-sm text-slate-500">Total</div>
            <div class="text-2xl font-bold">R$ {{ number_format($q->total_cents/100, 2, ',', '.') }}</div>
            <div class="text-xs text-slate-500">Taxa/h: R$ {{ number_format($q->hour_rate/100, 2, ',', '.') }}</div>
        </div>
    </div>

    <section class="rounded-xl border border-slate-200 bg-white p-5 space-y-2">
        <h2 class="text-lg font-semibold">Briefing</h2>
        <div class="text-sm whitespace-pre-wrap text-slate-700">{{ $q->briefing }}</div>
    </section>

    <section class="rounded-xl border border-slate-200 bg-white p-5 space-y-3">
        <h2 class="text-lg font-semibold">Itens</h2>

        <div class="overflow-auto">
            <table class="w-full text-sm">
                <thead class="text-left text-slate-500">
                <tr class="border-b">
                    <th class="py-2 pr-2">Item</th>
                    <th class="py-2 pr-2 w-[80px]">Qtd</th>
                    <th class="py-2 pr-2 w-[100px]">Horas</th>
                    <th class="py-2 pr-2 w-[160px]">Preço fixo</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($q->items as $it)
                    <tr class="border-b">
                        <td class="py-2 pr-2 font-medium">{{ $it->name }}</td>
                        <td class="py-2 pr-2">{{ $it->qty }}</td>
                        <td class="py-2 pr-2">{{ $it->hours }}h</td>
                        <td class="py-2 pr-2">
                            @if ($it->unit_price_cents > 0)
                                R$ {{ number_format($it->unit_price_cents/100, 2, ',', '.') }}
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="text-sm text-slate-700">
            Subtotal: <b>R$ {{ number_format($q->subtotal_cents/100, 2, ',', '.') }}</b><br>
            Desconto: <b>R$ {{ number_format($q->discount_cents/100, 2, ',', '.') }}</b><br>
            Total: <b>R$ {{ number_format($q->total_cents/100, 2, ',', '.') }}</b>
        </div>
    </section>
</div>