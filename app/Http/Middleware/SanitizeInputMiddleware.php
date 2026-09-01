<?php
// app/Http/Middleware/SanitizeInputMiddleware.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SanitizeInputMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $input = $request->all();
        
        if (!empty($input)) {
            $sanitized = $this->sanitizeArray($input);
            $request->merge($sanitized);
        }

        return $next($request);
    }

    protected function sanitizeArray(array $data): array
    {
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $data[$key] = $this->sanitizeString($value);
            } elseif (is_array($value)) {
                $data[$key] = $this->sanitizeArray($value);
            }
        }
        return $data;
    }

    protected function sanitizeString(string $value): string
    {
        // Remove XSS
        $value = strip_tags($value);
        // Trim whitespace
        $value = trim($value);
        // Remove excessive whitespace
        $value = preg_replace('/\s+/', ' ', $value);
        return $value;
    }
}