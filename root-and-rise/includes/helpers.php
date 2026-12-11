<?php
/**
 * includes/helpers.php
 * --------------------------------------------------------------------------
 * Small shared functions: escaping, redirects, ages and dates.
 * Owner: Member 1.
 */

/**
 * Escape text before printing it into HTML (protects against XSS).
 * Use it for EVERY value that comes from a variable, a form or the database:
 *     <?= e($name) ?>
 */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

// A page may only send the user back to one of the site's own pages, e.g. "library.php?type=video"
function safe_return_to(string $target, string $fallback = 'library.php'): string
{
    return preg_match('/^[a-z\-]+\.php(\?[A-Za-z0-9=&_%.\-]*)?$/', $target) ? $target : $fallback;
}

// A trimmed text value from $_POST (empty string if it is missing)
function post_str(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

// A trimmed text value from $_GET
function get_str(string $key): string
{
    $value = $_GET[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

/* ---------- Dates ---------- */

function today_iso(): string
{
    return date('Y-m-d');
}

// true if $text is a real date written as YYYY-MM-DD
function is_valid_date(string $text): bool
{
    $date = DateTime::createFromFormat('!Y-m-d', $text);
    return $date !== false && $date->format('Y-m-d') === $text;
}

function add_days(string $isoDate, int $days): string
{
    return (new DateTimeImmutable($isoDate))->modify(($days >= 0 ? '+' : '') . $days . ' days')->format('Y-m-d');
}

function days_between(string $fromIso, string $toIso): int
{
    $from = new DateTimeImmutable($fromIso);
    $to = new DateTimeImmutable($toIso);
    return (int) $from->diff($to)->format('%r%a');
}

// "2025-05-10" -> "10 مايو 2025"
function format_date(?string $isoDate): string
{
    if (!$isoDate || !is_valid_date($isoDate)) {
        return '';
    }
    $months = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];
    [$y, $m, $d] = array_map('intval', explode('-', $isoDate));
    return $d . ' ' . $months[$m - 1] . ' ' . $y;
}

/* ---------- Age ---------- */

// Whole months between the birth date and today (never negative)
function age_in_months(string $birthDate, ?string $today = null): int
{
    $birth = new DateTimeImmutable($birthDate);
    $now = new DateTimeImmutable($today ?? today_iso());
    if ($birth > $now) {
        return 0;
    }
    $diff = $birth->diff($now);
    return $diff->y * 12 + $diff->m;
}

// Arabic counting: 1 -> "شهر", 2 -> "شهرين", 3..10 -> "3 شهور", 11+ -> "11 شهر"
function arabic_count(int $n, string $one, string $two, string $few, string $many): string
{
    if ($n === 1) {
        return $one;
    }
    if ($n === 2) {
        return $two;
    }
    return $n . ' ' . ($n <= 10 ? $few : $many);
}

function format_age(int $months): string
{
    if ($months < 1) {
        return 'أقل من شهر';
    }
    if ($months < 24) {
        return arabic_count($months, 'شهر', 'شهرين', 'شهور', 'شهر');
    }
    $years = intdiv($months, 12);
    $rest = $months % 12;
    $yearText = arabic_count($years, 'سنة', 'سنتين', 'سنين', 'سنة');
    return $rest === 0 ? $yearText : $yearText . ' و ' . arabic_count($rest, 'شهر', 'شهرين', 'شهور', 'شهر');
}

// The age groups used by the library (ids match article_age_groups.age_group)
function age_groups(): array
{
    return [
        ['id' => '0-1',   'label' => 'من الولادة لسنة',  'min' => 0,   'max' => 12],
        ['id' => '1-3',   'label' => 'من سنة لـ 3 سنين',  'min' => 12,  'max' => 36],
        ['id' => '3-6',   'label' => 'من 3 لـ 6 سنين',    'min' => 36,  'max' => 72],
        ['id' => '6-9',   'label' => 'من 6 لـ 9 سنين',    'min' => 72,  'max' => 108],
        ['id' => '9-12',  'label' => 'من 9 لـ 12 سنة',    'min' => 108, 'max' => 144],
        ['id' => '12-15', 'label' => 'من 12 لـ 15 سنة',   'min' => 144, 'max' => 180],
        ['id' => '15-18', 'label' => 'من 15 لـ 18 سنة',   'min' => 180, 'max' => 216],
    ];
}

function age_group_of(int $months): array
{
    $groups = age_groups();
    foreach ($groups as $group) {
        if ($months >= $group['min'] && $months < $group['max']) {
            return $group;
        }
    }
    return $groups[count($groups) - 1];
}

// The 3 guidance age bands
function guidance_bands(): array
{
    return [
        ['id' => '0-1',  'label' => 'من الولادة إلى سنة', 'min' => 0,  'max' => 12],
        ['id' => '1-6',  'label' => 'من سنة إلى 6 سنوات', 'min' => 12, 'max' => 72],
        ['id' => '6-18', 'label' => 'من 6 إلى 18 سنة',    'min' => 72, 'max' => 1000],
    ];
}

function guidance_band_of(int $months): string
{
    foreach (guidance_bands() as $band) {
        if ($months >= $band['min'] && $months < $band['max']) {
            return $band['id'];
        }
    }
    return '1-6';
}

/* ---------- Age rules that make the site adapt to the child ---------- */

// Head circumference is only measured for young children
const HEAD_MEASURE_MAX_MONTHS = 36;

/* ---------- Form messages ---------- */

// The <p class="form-error"> under a field (nothing if there is no error)
function field_error(string $inputId, ?string $message): string
{
    return $message ? '<p class="form-error" id="' . e($inputId) . '-error" role="alert">' . e($message) . '</p>' : '';
}

// The class of an input: adds the red border when it has an error
function input_class(?string $message, string $base = 'form-input'): string
{
    return $base . ($message ? ' ' . $base . '--error' : '');
}

// aria-invalid + aria-describedby for an input with an error
function error_attrs(string $inputId, ?string $message): string
{
    return $message ? ' aria-invalid="true" aria-describedby="' . e($inputId) . '-error"' : '';
}
