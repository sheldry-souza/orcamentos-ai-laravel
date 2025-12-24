<?php

namespace App\Services;

use OpenAI\Laravel\Facades\OpenAI;

class QuoteDraftAI
{
    public function draft(array $payload): array
    {
        $briefing = trim((string)($payload['briefing'] ?? ''));
        if ($briefing === '') {
            throw new \InvalidArgumentException('Briefing é obrigatório.');
        }

        $productType = (string)($payload['productType'] ?? 'saas');
        $urgency = (string)($payload['urgency'] ?? 'normal');

        $targetDeadlineDays = $payload['targetDeadlineDays'] ?? null;
        $stackNotes = $payload['stackNotes'] ?? null;

        $deadlineText = $targetDeadlineDays !== null && $targetDeadlineDays !== ''
            ? (string)$targetDeadlineDays
            : 'não informado';

        $stackText = $stackNotes !== null && trim((string)$stackNotes) !== ''
            ? trim((string)$stackNotes)
            : 'não informado';

        $prompt = <<<TXT
        Gere APENAS um JSON (sem markdown) com a seguinte estrutura:

        {
            "title": "string",
            "timeline_days": number,
            "scope": ["..."],
            "deliverables": ["..."],
            "assumptions": ["..."],
            "questions_to_confirm": ["..."],
            "items": [
                {"name":"string","unit":"pacote","qty":1,"hours":10,"notes":"string"}
            ]
        }

        Regras:
        - Não invente preços, apenas estime HORAS.
        - Se faltar informação, coloque em questions_to_confirm.
        - Texto em PT-BR.

        Contexto:
        - Tipo: {$productType}
        - Urgência: {$urgency}
        - Prazo desejado (dias): {$deadlineText}
        - Stack/obs: {$stackText}

        Briefing:
        {$briefing}
        TXT;

        $resp = OpenAI::responses()->create([
            'model' => 'gpt-4.1-mini',
            'input' => $prompt,
        ]);

        $text = $resp->output[0]->content[0]->text ?? null;
        if (!$text) {
            throw new \RuntimeException('IA não retornou texto.');
        }

        $data = json_decode($text, true);
        if (!is_array($data)) {
            throw new \RuntimeException('IA retornou JSON inválido.');
        }

        $data['scope'] = is_array($data['scope'] ?? null) ? $data['scope'] : [];
        $data['deliverables'] = is_array($data['deliverables'] ?? null) ? $data['deliverables'] : [];
        $data['assumptions'] = is_array($data['assumptions'] ?? null) ? $data['assumptions'] : [];
        $data['questions_to_confirm'] = is_array($data['questions_to_confirm'] ?? null) ? $data['questions_to_confirm'] : [];
        $data['items'] = is_array($data['items'] ?? null) ? $data['items'] : [];

        return $data;
    }
}