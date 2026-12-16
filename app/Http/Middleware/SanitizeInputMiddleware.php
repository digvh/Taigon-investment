<?php
// app/Http/Middleware/SanitizeInputMiddleware.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SanitizeInputMiddleware
{
    protected array $exceptKeys = [
        'password',
        'password_confirmation',
        'current_password',
        '_token',
        '_method',
        'g-recaptcha-response',
    ];

    protected array $multilineKeys = [
        'message',
        'description',
        'issue_description',
        'notes',
        'address',
        'address_line',
        'delivery_address',
        'special_requirements',
        'terms_conditions',
        'comment',
        'customer_notes',
        'technician_notes',
        'admin_notes',
    ];

    public function handle(Request $request, Closure $next)
    {
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH'], true)) {
            $input = $request->all();
            if (!empty($input)) {
                $request->merge($this->sanitizeArray($input));
            }
        }

        return $next($request);
    }

    protected function sanitizeArray(array $data): array
    {
        foreach ($data as $key => $value) {
            $keyStr = (string) $key;
            if (in_array($keyStr, $this->exceptKeys, true)) {
                continue;
            }
            if (is_string($value)) {
                $data[$key] = $this->sanitizeString($value, in_array($keyStr, $this->multilineKeys, true));
            } elseif (is_array($value)) {
                $data[$key] = $this->sanitizeArray($value);
            }
        }
        return $data;
    }

    protected function sanitizeString(string $value, bool $allowNewlines = false): string
    {
        // Strip null bytes and dangerous ASCII control characters
        $value = str_replace("\0", '', $value);
        $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? $value;

        // Strip HTML/script tags to mitigate stored/reflected XSS
        $value = strip_tags($value);
        $value = trim($value);

        if ($allowNewlines) {
            $value = preg_replace("/\r\n?/", "\n", $value) ?? $value;
            $value = preg_replace("/[ \t]+/", ' ', $value) ?? $value;
        } else {
            // Prevent CRLF header injection in single-line fields (name, email, subject, etc.)
            $value = preg_replace('/\s+/', ' ', $value) ?? $value;
        }

        return $value;
    }
}