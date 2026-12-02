<?php
declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

final class SkuIndustrialRule implements ValidationRule
{
    /**
     * Valida se o SKU segue o padrão de produto industrial.
     */
    public function validate(
        string $attribute,
        mixed $value,
        Closure $fail
    ): void {
        if (!preg_match('/^PRD-\d{4}$/', (string) $value)) {
            $fail('O SKU deve seguir o padrão PRD-0000.');
        }
    }
}
