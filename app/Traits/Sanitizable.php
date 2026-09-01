<?php

namespace App\Traits;

trait Sanitizable
{
    /**
     * Boot the sanitizable trait.
     * Automatically sanitize attributes on saving.
     */
    protected static function bootSanitizable()
    {

    }

    /**
     * Sanitize all attributes that have rules defined in $sanitize.
     *
     * @return void
     */
    public function sanitizeAttributes()
    {
        if (!property_exists($this, 'sanitize') || empty($this->sanitize)) {
            return;
        }

        foreach ($this->sanitize as $attribute => $rules) {
            if (array_key_exists($attribute, $this->attributes)) {
                $this->attributes[$attribute] = $this->applySanitization(
                    $this->attributes[$attribute],
                    $rules
                );
            }
        }
    }

    /**
     * Apply sanitization rules to a given value.
     *
     * @param mixed $value
     * @param string|array $rules
     * @return mixed
     */
    protected function applySanitization($value, $rules)
    {
        if (!is_string($value) && !is_numeric($value)) {
            return $value;
        }

        // Convert rules to array if string
        if (is_string($rules)) {
            $rules = explode('|', $rules);
        }

        foreach ($rules as $rule) {
            $value = $this->applySingleRule($value, trim($rule));
        }

        return $value;
    }

    /**
     * Apply a single sanitization rule.
     *
     * @param mixed $value
     * @param string $rule
     * @return mixed
     */
    protected function applySingleRule($value, $rule)
    {
        switch ($rule) {
            case 'trim':
                return is_string($value) ? trim($value) : $value;

            case 'strip_tags':
                return is_string($value) ? strip_tags($value) : $value;

            case 'lowercase':
                return is_string($value) ? strtolower($value) : $value;

            case 'uppercase':
                return is_string($value) ? strtoupper($value) : $value;

            case 'escape':
                return is_string($value) ? htmlspecialchars($value, ENT_QUOTES, 'UTF-8') : $value;

            case 'null_if_empty':
                return (is_string($value) && trim($value) === '') ? null : $value;

            case 'strip_whitespace':
                return is_string($value) ? preg_replace('/\s+/', ' ', $value) : $value;

            case 'alphanumeric':
                return is_string($value) ? preg_replace('/[^a-zA-Z0-9]/', '', $value) : $value;

            case 'email':
                return is_string($value) ? filter_var($value, FILTER_SANITIZE_EMAIL) : $value;

            case 'url':
                return is_string($value) ? filter_var($value, FILTER_SANITIZE_URL) : $value;

            default:
                // If the rule is a custom method, call it if it exists
                if (method_exists($this, $rule)) {
                    return $this->$rule($value);
                }
                return $value;
        }
    }

    /**
     * Manually sanitize a single attribute.
     *
     * @param string $attribute
     * @param mixed $value
     * @return mixed
     */
    public function sanitizeAttribute($attribute, $value)
    {
        if (!property_exists($this, 'sanitize') || !isset($this->sanitize[$attribute])) {
            return $value;
        }

        return $this->applySanitization($value, $this->sanitize[$attribute]);
    }

    /**
     * Get the sanitized value of an attribute (accessor).
     *
     * @param string $key
     * @param mixed $value
     * @return mixed
     */
    public function getSanitizedAttribute($key, $value = null)
    {
        if ($value === null && isset($this->attributes[$key])) {
            $value = $this->attributes[$key];
        }

        if (!property_exists($this, 'sanitize') || !isset($this->sanitize[$key])) {
            return $value;
        }

        return $this->applySanitization($value, $this->sanitize[$key]);
    }
}