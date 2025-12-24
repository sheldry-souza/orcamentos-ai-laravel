<div class="mx-auto max-w-5xl p-6 space-y-6">
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold">Novo Orçamento</h1>
            <p class="text-sm text-slate-500">Sem login • preencher, gerar com IA, revisar e salvar.</p>
        </div>

        <div class="flex gap-2">
            <button
                wire:click="generateAi"
                wire:loading.attr="disabled"
                class="px-4 py-2 rounded-lg bg-slate-900 text-white disabled:opacity-60"
            >
                <span wire:loading.remove>Gerar com IA</span>
                <span wire:loading>Gerando...</span>
            </button>

            <button
                wire:click="save"
                wire:loading.attr="disabled"
                class="px-4 py-2 rounded-lg border border-slate-200 bg-white disabled:opacity-60"
            >
                <span wire:loading.remove>Salvar</span>
                <span wire:loading>Salvando...</span>
            </button>
        </div>
    </div>

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700 space-y-1">
            @foreach ($errors->all() as $e)
                <div>• {{ $e }}</div>
            @endforeach
        </div>
    @endif

    {{-- Cliente --}}
    <section class="rounded-xl border border-slate-200 bg-white p-5 space-y-4">
        <h2 class="text-lg font-semibold">Cliente</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
                <label class="text-sm text-slate-600">Nome *</label>
                <input class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2"
                       wire:model.defer="client.name" placeholder="Ex: João Silva" />
            </div>

            <div>
                <label class="text-sm text-slate-600">Empresa</label>
                <input class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2"
                       wire:model.defer="client.company" placeholder="Ex: ACME LTDA" />
            </div>

            <div>
                <label class="text-sm text-slate-600">E-mail</label>
                <input class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2"
                       wire:model.defer="client.email" placeholder="email@cliente.com" />
            </div>

            <div>
                <label class="text-sm text-slate-600">Telefone</label>
                <input 
                    class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2"
                    placeholder="(11) 99999-9999"
                    maxlength="15"
                    x-data="{ value: @entangle('client.phone') }"
                    x-model="value"
                    x-on:input="value = masks.phone($event.target.value)"
                />
            </div>

            <div>
                <label class="text-sm text-slate-600">CPF/CNPJ</label>
                <input 
                    class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2"
                    placeholder="00.000.000/0000-00"
                    maxlength="18"
                    x-data="{ value: @entangle('client.document') }"
                    x-model="value"
                    x-on:input="value = masks.document($event.target.value)"
                />
            </div>
        </div>
    </section>

    {{-- Briefing --}}
    <section class="rounded-xl border border-slate-200 bg-white p-5 space-y-4">
        <h2 class="text-lg font-semibold">Briefing</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <div>
                <label class="text-sm text-slate-600">Tipo</label>
                <select class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2"
                        wire:model="product_type">
                    <option value="site">Site</option>
                    <option value="app">App</option>
                    <option value="saas">SaaS</option>
                    <option value="outro">Outro</option>
                </select>
            </div>

            <div>
                <label class="text-sm text-slate-600">Urgência</label>
                <select class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2"
                        wire:model="urgency">
                    <option value="low">Baixa</option>
                    <option value="normal">Normal</option>
                    <option value="high">Alta</option>
                </select>
            </div>

            <div>
                <label class="text-sm text-slate-600">Prazo desejado (dias)</label>
                <input class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2"
                       wire:model.defer="target_deadline_days" placeholder="Ex: 30" />
            </div>
        </div>

        <div>
            <label class="text-sm text-slate-600">Stack / Observações</label>
            <input class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2"
                   wire:model.defer="stack_notes" placeholder="Ex: Laravel + Livewire + Postgres" />
        </div>

        <div>
            <label class="text-sm text-slate-600">Descrição do que o cliente quer *</label>
            <textarea class="mt-1 w-full min-h-[140px] rounded-lg border border-slate-200 px-3 py-2"
                      wire:model.defer="briefing"
                      placeholder="Descreva telas, fluxos, integrações, etc..."></textarea>
        </div>
    </section>

    {{-- Precificação --}}
    <section class="rounded-xl border border-slate-200 bg-white p-5 space-y-4">
        <h2 class="text-lg font-semibold">Precificação</h2>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <div>
                <label class="text-sm text-slate-600">Taxa/hora (R$)</label>
                <input 
                    class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2"
                    placeholder="R$ 150,00"
                    x-data="{ rawValue: @entangle('hour_rate').live }"
                    :value="masks.formatCurrency(rawValue)"
                    x-on:input="
                        $event.target.value = masks.currency($event.target.value);
                        rawValue = masks.parseCurrency($event.target.value);
                    "
                />
                <p class="mt-1 text-xs text-slate-500">Ex: R$ 150,00/h</p>
            </div>

            <div>
                <label class="text-sm text-slate-600">Markup (bps)</label>
                <input class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2"
                       wire:model.live="markup_bps" placeholder="0" />
                <p class="mt-1 text-xs text-slate-500">1000 = 10%</p>
            </div>

            <div>
                <label class="text-sm text-slate-600">Desconto</label>
                <input 
                    class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2"
                    placeholder="R$ 0,00"
                    x-data="{ rawValue: @entangle('discount_cents').live }"
                    :value="masks.formatCurrency(rawValue)"
                    x-on:input="
                        $event.target.value = masks.currency($event.target.value);
                        rawValue = masks.parseCurrency($event.target.value);
                    "
                />
            </div>

            <div>
                <label class="text-sm text-slate-600">Prazo estimado (dias)</label>
                <input class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2"
                       wire:model.live="timeline_days" placeholder="0" />
            </div>
        </div>

        @php($t = $this->totals)
        <div class="grid grid-cols-2 md:grid-cols-5 gap-3 text-sm">
            <div class="rounded-lg border border-slate-200 p-3">
                <div class="text-slate-500">Horas</div>
                <div class="font-semibold">{{ $t['totalHours'] }}h</div>
            </div>
            <div class="rounded-lg border border-slate-200 p-3">
                <div class="text-slate-500">Subtotal itens</div>
                <div class="font-semibold">R$ {{ number_format($t['itemsSubtotal']/100, 2, ',', '.') }}</div>
            </div>
            <div class="rounded-lg border border-slate-200 p-3">
                <div class="text-slate-500">Markup</div>
                <div class="font-semibold">R$ {{ number_format($t['markup']/100, 2, ',', '.') }}</div>
            </div>
            <div class="rounded-lg border border-slate-200 p-3">
                <div class="text-slate-500">Desconto</div>
                <div class="font-semibold">R$ {{ number_format($t['discount']/100, 2, ',', '.') }}</div>
            </div>
            <div class="rounded-lg border border-slate-200 p-3">
                <div class="text-slate-500">Total</div>
                <div class="font-semibold">R$ {{ number_format($t['total']/100, 2, ',', '.') }}</div>
            </div>
        </div>
    </section>

    {{-- Orçamento --}}
    <section class="rounded-xl border border-slate-200 bg-white p-5 space-y-4">
        <div class="flex items-center justify-between gap-3">
            <h2 class="text-lg font-semibold">Orçamento</h2>
            @if (!empty($questions_to_confirm))
                <div class="text-xs text-amber-700">Há perguntas para confirmar</div>
            @endif
        </div>

        <div>
            <label class="text-sm text-slate-600">Título *</label>
            <input class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2"
                   wire:model.defer="title" placeholder="Ex: Orçamento - Plataforma SaaS" />
        </div>

        @if (!empty($questions_to_confirm))
            <div class="rounded-lg border border-amber-200 bg-amber-50 p-3">
                <div class="text-sm font-semibold text-amber-900">Perguntas para confirmar</div>
                <ul class="mt-2 list-disc pl-5 text-sm text-amber-900 space-y-1">
                    @foreach ($questions_to_confirm as $q)
                        <li>{{ $q }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </section>

    {{-- Itens --}}
    <section class="rounded-xl border border-slate-200 bg-white p-5 space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold">Itens</h2>
            <button wire:click="addItem" class="px-3 py-2 rounded-lg border border-slate-200 bg-white">+ Adicionar item</button>
        </div>

        <div class="overflow-auto">
            <table class="w-full text-sm">
                <thead class="text-left text-slate-500">
                <tr class="border-b">
                    <th class="py-2 pr-2 min-w-[260px]">Item</th>
                    <th class="py-2 pr-2 w-[120px]">Unidade</th>
                    <th class="py-2 pr-2 w-[80px]">Qtd</th>
                    <th class="py-2 pr-2 w-[110px]">Horas</th>
                    <th class="py-2 pr-2 w-[170px]">Preço fixo (centavos)</th>
                    <th class="py-2 pr-2 w-[60px]"></th>
                </tr>
                </thead>
                <tbody>
                @foreach ($items as $idx => $it)
                    <tr class="border-b align-top">
                        <td class="py-2 pr-2">
                            <input class="w-full rounded-lg border border-slate-200 px-3 py-2"
                                   wire:model.live="items.{{ $idx }}.name" />
                            <textarea class="mt-2 w-full min-h-[70px] rounded-lg border border-slate-200 px-3 py-2 text-xs"
                                      wire:model.defer="items.{{ $idx }}.notes"
                                      placeholder="Notas (o que inclui / detalhes)"></textarea>
                        </td>

                        <td class="py-2 pr-2">
                            <input class="w-full rounded-lg border border-slate-200 px-3 py-2"
                                   wire:model.live="items.{{ $idx }}.unit" />
                        </td>

                        <td class="py-2 pr-2">
                            <input class="w-full rounded-lg border border-slate-200 px-3 py-2"
                                   wire:model.live="items.{{ $idx }}.qty" />
                        </td>

                        <td class="py-2 pr-2">
                            <input class="w-full rounded-lg border border-slate-200 px-3 py-2"
                                   wire:model.live="items.{{ $idx }}.hours" />
                        </td>

                        <td class="py-2 pr-2">
                            @php($currentValue = $items[$idx]['unit_price_cents'] ?? 0)
                            <input 
                                class="w-full rounded-lg border border-slate-200 px-3 py-2"
                                placeholder="R$ 0,00 = usa horas"
                                data-initial-value="{{ $currentValue }}"
                                x-data="{
                                    init() {
                                        const cents = parseInt(this.$el.dataset.initialValue) || 0;
                                        this.$el.value = masks.formatCurrency(cents);
                                    }
                                }"
                                x-on:input="
                                    $event.target.value = masks.currency($event.target.value);
                                    $wire.set('items.{{ $idx }}.unit_price_cents', masks.parseCurrency($event.target.value));
                                "
                            />
                            <p class="mt-1 text-[11px] text-slate-500">Se &gt; 0, ignora horas.</p>
                        </td>

                        <td class="py-2">
                            <button wire:click="removeItem({{ $idx }})"
                                    class="px-2 py-1 rounded-lg border border-slate-200 text-slate-600"
                                    title="Remover">✕</button>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>