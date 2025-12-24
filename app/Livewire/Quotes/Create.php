<?php

namespace App\Livewire\Quotes;

use App\Models\Client;
use App\Models\Quote;
use App\Models\QuoteItem;
use App\Services\QuoteDraftAI;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Novo Orçamento')]
class Create extends Component
{
    // Cliente
    public array $client = [
        'name' => '',
        'email' => '',
        'phone' => '',
        'company' => '',
        'document' => '',
    ];

    // Briefing
    public string $product_type = 'saas';
    public string $urgency = 'normal';
    public ?int $target_deadline_days = null;
    public string $stack_notes = 'Laravel 11 + Livewire + Postgres (Sail)';

    public string $briefing = '';

    // Orçamento
    public string $title = '';
    public int $timeline_days = 0;

    public int $hour_rate = 15000; // R$150/h em centavos
    public int $markup_bps = 0; // 1000 = 10%
    public int $discount_cents = 0;

    public array $scope = [];
    public array $deliverables = [];
    public array $assumptions = [];
    public array $questions_to_confirm = [];

    // Itens
    public array $items = [];

    // UI
    public bool $loading_ai = false;
    public bool $saving = false;

    public function mount(): void
    {
        $this->items = [
            [
                'name' => 'Discovery / Planejamento',
                'unit' => 'pacote',
                'qty' => 1,
                'hours' => 6,
                'unit_price_cents' => 0,
                'notes' => '',
            ],
        ];
    }

    public function rules(): array
    {
        return [
            'client.name' => ['required','string','min:2'],
            'client.email' => ['nullable','email'],
            'title' => ['required','string','min:3'],
            'briefing' => ['required','string','min:10'],
            'hour_rate' => ['required','integer','min:1'],
            'items' => ['array','min:1'],
        ];
    }

    public function addItem(): void
    {
        $this->items[] = [
            'name' => 'Novo item',
            'unit' => 'pacote',
            'qty' => 1,
            'hours' => 0,
            'unit_price_cents' => 0,
            'notes' => '',
        ];
    }

    public function removeItem(int $index): void
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
    }

    public function getTotalsProperty(): array
    {
        $itemsSubtotal = 0;
        $totalHours = 0;

        foreach ($this->items as $it) {
            $qty = max(1, (int)($it['qty'] ?? 1));
            $hours = max(0, (int)($it['hours'] ?? 0));
            $unitPrice = max(0, (int)($it['unit_price_cents'] ?? 0));

            $totalHours += ($hours * $qty);

            if ($unitPrice > 0) {
                $itemsSubtotal += ($unitPrice * $qty);
            } else {
                $itemsSubtotal += ($hours * $this->hour_rate * $qty);
            }
        }

        $markup = (int) round($itemsSubtotal * ($this->markup_bps / 10000));
        $subtotal = $itemsSubtotal + $markup;
        $total = max(0, $subtotal - $this->discount_cents);

        return [
            'itemsSubtotal' => $itemsSubtotal,
            'markup' => $markup,
            'subtotal' => $subtotal,
            'discount' => $this->discount_cents,
            'total' => $total,
            'totalHours' => $totalHours,
        ];
    }

    public function generateAi(QuoteDraftAI $ai): void
    {
        $this->resetErrorBag();

        if (trim($this->briefing) === '') {
            $this->addError('briefing', 'Preencha o briefing.');
            return;
        }

        $this->loading_ai = true;

        try {
            $draft = $ai->draft([
                'briefing' => $this->briefing,
                'productType' => $this->product_type,
                'urgency' => $this->urgency,
                'targetDeadlineDays' => $this->target_deadline_days,
                'stackNotes' => $this->stack_notes,
            ]);

            $this->title = $draft['title'] ?? $this->title;
            $this->timeline_days = (int)($draft['timeline_days'] ?? $this->timeline_days);

            $this->scope = array_values(array_filter($draft['scope'] ?? []));
            $this->deliverables = array_values(array_filter($draft['deliverables'] ?? []));
            $this->assumptions = array_values(array_filter($draft['assumptions'] ?? []));
            $this->questions_to_confirm = array_values(array_filter($draft['questions_to_confirm'] ?? []));

            $draftItems = $draft['items'] ?? [];
            if (is_array($draftItems) && count($draftItems) > 0) {
                $this->items = [];
                foreach ($draftItems as $idx => $it) {
                    $this->items[] = [
                        'name' => (string)($it['name'] ?? 'Item'),
                        'unit' => (string)($it['unit'] ?? 'pacote'),
                        'qty' => max(1, (int)($it['qty'] ?? 1)),
                        'hours' => max(0, (int)($it['hours'] ?? 0)),
                        'unit_price_cents' => 0,
                        'notes' => (string)($it['notes'] ?? ''),
                    ];
                }
            }
        } catch (\Throwable $e) {
            $this->addError('ai', $e->getMessage());
        } finally {
            $this->loading_ai = false;
        }
    }

    public function save(): void
    {
        $this->resetErrorBag();
        $this->validate();

        $this->saving = true;

        try {
            $totals = $this->totals;

            $quote = DB::transaction(function () use ($totals) {
                $client = Client::create([
                    'name' => trim($this->client['name']),
                    'email' => trim($this->client['email'] ?? '') ?: null,
                    'phone' => trim($this->client['phone'] ?? '') ?: null,
                    'company' => trim($this->client['company'] ?? '') ?: null,
                    'document' => trim($this->client['document'] ?? '') ?: null,
                ]);

                $quote = Quote::create([
                    'client_id' => $client->id,
                    'title' => trim($this->title),
                    'briefing' => trim($this->briefing),

                    'product_type' => $this->product_type,
                    'urgency' => $this->urgency,
                    'status' => 'draft',
                    'currency' => 'BRL',

                    'hour_rate' => $this->hour_rate,
                    'markup_bps' => $this->markup_bps,
                    'discount_cents' => $this->discount_cents,

                    'subtotal_cents' => $totals['subtotal'],
                    'taxes_cents' => 0,
                    'total_cents' => $totals['total'],

                    'timeline_days' => (int)$this->timeline_days,

                    'scope' => $this->scope ?: null,
                    'deliverables' => $this->deliverables ?: null,
                    'assumptions' => $this->assumptions ?: null,
                    'questions_to_confirm' => $this->questions_to_confirm ?: null,
                ]);

                foreach ($this->items as $i => $it) {
                    QuoteItem::create([
                        'quote_id' => $quote->id,
                        'name' => trim((string)($it['name'] ?? 'Item')),
                        'unit' => (string)($it['unit'] ?? 'pacote'),
                        'qty' => max(1, (int)($it['qty'] ?? 1)),
                        'hours' => max(0, (int)($it['hours'] ?? 0)),
                        'unit_price_cents' => max(0, (int)($it['unit_price_cents'] ?? 0)),
                        'sort_order' => $i,
                    ]);
                }

                return $quote;
            });

            $this->redirectRoute('quotes.show', ['quote' => $quote->id]);
        } catch (\Throwable $e) {
            $this->addError('save', $e->getMessage());
        } finally {
            $this->saving = false;
        }
    }

    public function render()
    {
        return view('livewire.quotes.create');
    }
}