<?php
declare(strict_types=1);

/** Rules: required, email, mobile, int, min:n, max:n, date, in:a,b, string (max length via max:n), bool */
final class Validator {
    public array $errors = [];
    public array $data = [];

    public static function make(array $input, array $rules): self {
        $v = new self();
        foreach ($rules as $field => $ruleStr) {
            $rs = explode('|', $ruleStr);
            $raw = $input[$field] ?? null;
            $val = is_string($raw) ? trim($raw) : $raw;
            $empty = $val === null || $val === '' || $val === [];
            if ($empty) {
                if (in_array('required', $rs, true)) $v->errors[$field] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
                $v->data[$field] = null;
                continue;
            }
            foreach ($rs as $r) {
                [$name, $arg] = array_pad(explode(':', $r, 2), 2, null);
                $err = match ($name) {
                    'email' => filter_var($val, FILTER_VALIDATE_EMAIL) ? null : 'Enter a valid email address.',
                    'mobile' => preg_match('/^\+?[0-9][0-9\s\-]{7,17}$/', (string) $val) ? null : 'Enter a valid mobile number.',
                    'int' => filter_var($val, FILTER_VALIDATE_INT) !== false ? null : 'Must be a whole number.',
                    'num' => is_numeric($val) ? null : 'Must be a number.',
                    'min' => (is_numeric($val) && (float) $val < (float) $arg) ? "Must be at least $arg." : null,
                    'max' => is_string($val) && !is_numeric($val) ? (mb_strlen($val) > (int) $arg ? "Must be at most $arg characters." : null)
                              : ((is_numeric($val) && (float) $val > (float) $arg) ? "Must be at most $arg." : null),
                    'date' => (($d = DateTime::createFromFormat('Y-m-d', (string) $val)) && $d->format('Y-m-d') === $val) ? null : 'Enter a valid date (YYYY-MM-DD).',
                    'future' => (strtotime((string) $val) >= strtotime('today')) ? null : 'Date cannot be in the past.',
                    'in' => in_array((string) $val, explode(',', (string) $arg), true) ? null : 'Invalid value selected.',
                    default => null,
                };
                if ($err) { $v->errors[$field] = $err; break; }
            }
            $v->data[$field] = is_string($val) ? strip_tags($val) : $val;
        }
        return $v;
    }
    public function fails(): bool { return (bool) $this->errors; }
    public function abort(): void {
        if ($this->errors) Response::error('Please correct the highlighted fields.', 422, $this->errors);
    }
}
