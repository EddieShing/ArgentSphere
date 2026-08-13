<?php
/* Lightweight dependency-free Excel-compatible and PDF exports. */
declare(strict_types=1);

function export_safe_filename(string $name, string $extension): string {
    $name = preg_replace('/[^A-Za-z0-9._-]+/', '_', $name) ?: 'argentsphere_export';
    return trim($name, '._-') . '.' . ltrim($extension, '.');
}


function export_spreadsheet_safe_value(mixed $value): string {
    $text = (string)$value;
    // Prevent spreadsheet formula execution when exported ticket text begins
    // with a formula marker. The leading apostrophe is treated as text by
    // Excel and compatible spreadsheet applications.
    if ($text !== '' && in_array($text[0], ['=', '+', '-', '@'], true)) {
        return "'" . $text;
    }
    return $text;
}

function export_excel_html(string $filename, string $title, array $headers, array $rows): never {
    header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . export_safe_filename($filename, 'xls') . '"');
    header('Cache-Control: no-store, max-age=0');
    echo "\xEF\xBB\xBF";
    echo '<!doctype html><html><head><meta charset="UTF-8"><style>table{border-collapse:collapse;font-family:Arial,sans-serif;font-size:11pt}th,td{border:1px solid #999;padding:5px;vertical-align:top}th{background:#e9eef7;font-weight:bold}h1{font-size:16pt}</style></head><body>';
    echo '<h1>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</h1><table><thead><tr>';
    foreach ($headers as $header) echo '<th>' . htmlspecialchars((string)$header, ENT_QUOTES, 'UTF-8') . '</th>';
    echo '</tr></thead><tbody>';
    foreach ($rows as $row) {
        echo '<tr>';
        foreach ($row as $cell) echo '<td>' . nl2br(htmlspecialchars(export_spreadsheet_safe_value($cell), ENT_QUOTES, 'UTF-8')) . '</td>';
        echo '</tr>';
    }
    echo '</tbody></table></body></html>';
    exit;
}

function export_pdf_escape(string $text): string {
    $text = str_replace(["\\", "(", ")", "\r", "\n"], ["\\\\", "\\(", "\\)", ' ', ' '], $text);
    return preg_replace('/[^\x20-\x7E]/', '?', $text) ?? '';
}

function export_pdf_wrap(string $text, int $max = 92): array {
    $text = preg_replace('/\s+/', ' ', trim($text)) ?? trim($text);
    if ($text === '') return [''];
    return explode("\n", wordwrap($text, $max, "\n", true));
}

function export_simple_pdf(string $filename, string $title, array $headers, array $rows): never {
    $lines = [$title, 'Generated: ' . date('Y-m-d H:i:s'), str_repeat('-', 105)];
    $lines[] = implode(' | ', array_map('strval', $headers));
    $lines[] = str_repeat('-', 105);
    foreach ($rows as $row) {
        $parts = [];
        foreach ($row as $cell) $parts[] = preg_replace('/\s+/', ' ', trim((string)$cell));
        foreach (export_pdf_wrap(implode(' | ', $parts), 105) as $line) $lines[] = $line;
        $lines[] = '';
    }
    if (count($lines) <= 5) $lines[] = 'No records found.';

    $perPage = 48;
    $pages = array_chunk($lines, $perPage);
    $objects = [];
    $pageObjectIds = [];
    $fontId = 3;
    $nextId = 4;
    foreach ($pages as $pageLines) {
        $pageId = $nextId++;
        $contentId = $nextId++;
        $pageObjectIds[] = $pageId;
        $stream = "BT\n/F1 9 Tf\n48 770 Td\n12 TL\n";
        foreach ($pageLines as $index => $line) {
            if ($index > 0) $stream .= "T*\n";
            $stream .= '(' . export_pdf_escape((string)$line) . ") Tj\n";
        }
        $stream .= "ET\n";
        $objects[$contentId] = "<< /Length " . strlen($stream) . " >>\nstream\n{$stream}endstream";
        $objects[$pageId] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 {$fontId} 0 R >> >> /Contents {$contentId} 0 R >>";
    }
    $kids = implode(' ', array_map(static fn($id) => $id . ' 0 R', $pageObjectIds));
    $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
    $objects[2] = '<< /Type /Pages /Kids [' . $kids . '] /Count ' . count($pageObjectIds) . ' >>';
    $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';
    ksort($objects);
    $pdf = "%PDF-1.4\n";
    $offsets = [0];
    foreach ($objects as $id => $body) {
        $offsets[$id] = strlen($pdf);
        $pdf .= $id . " 0 obj\n" . $body . "\nendobj\n";
    }
    $xref = strlen($pdf);
    $maxId = max(array_keys($objects));
    $pdf .= "xref\n0 " . ($maxId + 1) . "\n0000000000 65535 f \n";
    for ($id = 1; $id <= $maxId; $id++) $pdf .= sprintf("%010d 00000 n \n", $offsets[$id] ?? 0);
    $pdf .= "trailer\n<< /Size " . ($maxId + 1) . " /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF";
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . export_safe_filename($filename, 'pdf') . '"');
    header('Content-Length: ' . strlen($pdf));
    header('Cache-Control: no-store, max-age=0');
    echo $pdf;
    exit;
}
?>
