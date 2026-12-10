<?php

namespace App\Http\Controllers\Admin\Concerns;

use Closure;
use Illuminate\Http\Request;

trait HandlesSeoFields
{
    protected function seoRules(bool $withSchema = false): array
    {
        $rules = [
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'canonical_url' => ['nullable', 'url', 'max:255'],
            'is_indexable' => ['nullable', 'boolean'],
        ];

        if ($withSchema) {
            $rules['schema_markup'] = ['nullable', 'string', 'max:20000', $this->jsonRule()];
        }

        return $rules;
    }

    protected function jsonRule(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) {
            if (filled($value) && json_decode($value) === null) {
                $fail('The schema markup must be valid JSON-LD (JSON).');
            }
        };
    }

    protected function seoData(Request $request): array
    {
        return [
            'meta_title' => $request->input('meta_title'),
            'meta_description' => $request->input('meta_description'),
            'canonical_url' => $request->input('canonical_url'),
            'is_indexable' => $request->boolean('is_indexable'),
        ] + ($request->has('schema_markup') ? ['schema_markup' => $request->input('schema_markup')] : []);
    }

    /**
     * Build a list of row arrays from repeater inputs, dropping empty rows.
     */
    protected function rows(Request $request, string $field, array $keys): array
    {
        return collect($request->input($field, []))
            ->map(fn ($row) => collect($keys)->mapWithKeys(fn ($k) => [$k => trim((string) ($row[$k] ?? ''))])->all())
            ->filter(fn ($row) => collect($row)->filter(fn ($v) => $v !== '')->isNotEmpty())
            ->values()->all();
    }
}
