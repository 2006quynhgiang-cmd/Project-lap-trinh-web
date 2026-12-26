<?php

namespace Modules\CRM\Database\Seeders;

use DOMDocument;
use DOMXPath;
use RuntimeException;
use ZipArchive;

/** Chỉ đọc workbook nội bộ theo mẫu của nhóm. Không chạy macro hoặc công thức. */
final class CrmMatrixReader
{
    public function read(string $file): array
    {
        $zip = new ZipArchive();
        if ($zip->open($file, ZipArchive::RDONLY) !== true) {
            throw new RuntimeException("Không mở được $file. Kiểm tra tên file và đường dẫn.");
        }
        try {
            $book = $this->xml($zip, 'xl/workbook.xml');
            $sheet = null;
            $names = [];
            foreach ($book->query('//*[local-name()="sheet"]') as $candidate) {
                $name = $candidate->getAttribute('name');
                $names[] = $name;
                if (preg_match('/^02[-_ ]Permissions$/iD', trim($name))) {
                    if ($sheet) throw new RuntimeException('Có nhiều sheet quyền. Kiểm tra lại.');
                    $sheet = $candidate;
                }
            }
            if (!$sheet) {
                throw new RuntimeException('Cần sheet 02_Permissions. Đang có: '.implode(', ', $names));
            }
            $rid = $book->evaluate('string(@*[local-name()="id"])', $sheet);
            $rels = $this->xml($zip, 'xl/_rels/workbook.xml.rels');
            $path = '';
            foreach ($rels->query('//*[local-name()="Relationship"]') as $rel) {
                if ($rel->getAttribute('Id') === $rid) {
                    $target = $rel->getAttribute('Target');
                    $path = str_starts_with($target, '/') ? substr($target, 1) : 'xl/'.$target;
                }
            }
            if (!preg_match('~^xl/worksheets/[^/]+[.]xml$~D', $path)) {
                throw new RuntimeException('Không xác định được trang tính.');
            }
            $strings = [];
            if ($zip->locateName('xl/sharedStrings.xml') !== false) {
                $shared = $this->xml($zip, 'xl/sharedStrings.xml');
                foreach ($shared->query('//*[local-name()="si"]') as $s) {
                    $strings[] = $this->text($shared, $s);
                }
            }
            $x = $this->xml($zip, $path);
            if ($x->query('//*[local-name()="conditionalFormatting"]')->length) {
                throw new RuntimeException('Chỉ hỗ trợ màu tô trực tiếp, không hỗ trợ định dạng có điều kiện.');
            }
            $styles = $this->xml($zip, 'xl/styles.xml');
            $fills = [];
            foreach ($styles->query('//*[local-name()="cellXfs"]/*[local-name()="xf"]') as $style) {
                $fills[] = (int)$style->getAttribute('fillId');
            }
            $colors = [];
            $rows = [];
            foreach ($x->query('//*[local-name()="sheetData"]/*[local-name()="row"]/*[local-name()="c"]') as $cell) {
                $ref = $cell->getAttribute('r');
                if (!preg_match('/^([AC-G])([0-9]+)$/', $ref, $m) || (int)$m[2] < 3) continue;
                if ((int)$m[2] < 6 ? !in_array($m[1], ['A','C'], true) : $m[1] < 'D') continue;
                $colors[$ref] = $fills[(int)$cell->getAttribute('s')] ?? 0;
                if ($x->query('./*[local-name()="f"]', $cell)->length) {
                    throw new RuntimeException("Ô $ref phải là văn bản, không dùng công thức.");
                }
                $v = $x->evaluate('string(./*[local-name()="v"])', $cell);
                $value = match ($cell->getAttribute('t')) {
                    's' => $v === '' ? '' : ($strings[(int)$v] ?? throw new RuntimeException('Sai chỉ mục chuỗi '.$ref)),
                    'inlineStr' => $this->text($x, $cell),
                    default => $v,
                };
                $rows[(int)$m[2]][$m[1]] = trim(str_replace("\u{00A0}", ' ', $value));
            }
            $legend = [];
            foreach ([3=>'có',4=>'không',5=>'chờ duyệt'] as $i=>$label) {
                $fill = $colors["C$i"] ?? 0;
                if (mb_strtolower($rows[$i]['A'] ?? '') !== $label || $fill < 2 || isset($legend[$fill])) {
                    throw new RuntimeException("Kiểm tra chú giải A3:C5, dòng $i.");
                }
                $legend[$fill] = $label;
            }
            foreach ($rows as $i=>$row) {
                if ($i < 7 || !array_filter($row, fn($v) => $v !== '')) continue;
                foreach (['E','F','G'] as $col) {
                    $ref = $col.$i;
                    $state = $legend[$colors[$ref] ?? 0] ?? null;
                    $text = mb_strtolower($row[$col] ?? '');
                    if (!$state || ($text !== '' && $text !== $state)) {
                        throw new RuntimeException("Ô $ref thiếu màu, màu lạ hoặc chữ khác màu chú giải.");
                    }
                    $rows[$i][$col] = $state;
                }
            }
            return $this->validate($rows);
        } finally {
            $zip->close();
        }
    }

    private function validate(array $rows): array
    {
        $headers = [
            'D' => ['maquyen','permissioncode'],
            'E' => ['salesrep','salesrepresentative','nhanvienkinhdoanh','nvkd'],
            'F' => ['manager','salesmanager','quanlykinhdoanh','qlkd'],
            'G' => ['care','customercarestaff','customercare','nhanvienchamsoc','nhanvienchamsockhachhang','cskh'],
        ];
        foreach ($headers as $col => $allowed) {
            $label = $rows[6][$col] ?? '';
            $key = preg_replace('/[^a-z]/', '', strtolower(\Illuminate\Support\Str::ascii($label)));
            if (!in_array($key, $allowed, true)) {
                throw new RuntimeException("Tiêu đề {$col}6 không đúng mẫu ($label). Kiểm tra thứ tự cột trước khi chạy.");
            }
        }
        $matrix = [];
        foreach ($rows as $i => $row) {
            if ($i <= 6 || !array_filter($row, fn($v) => $v !== '')) continue;
            $code = $row['D'] ?? '';
            if (!preg_match('/^crm(?:[.][a-z][a-z0-9_]*)+$/D', $code) || strlen($code) > 100 || isset($matrix[$code])) {
                throw new RuntimeException("Ô D$i thiếu mã, sai định dạng hoặc trùng mã ($code).");
            }
            foreach (['E','F','G'] as $col) {
                $state = mb_strtolower($row[$col] ?? '');
                if (!in_array($state, ['có','không','chờ duyệt'], true)) {
                    throw new RuntimeException("Kiểm tra $col$i. Chỉ nhận Có, Không, Chờ duyệt.");
                }
                $matrix[$code][$col] = $state;
            }
        }
        if (!$matrix) throw new RuntimeException('Chưa có dòng quyền từ hàng 7.');
        return $matrix;
    }

    private function xml(ZipArchive $zip, string $path): DOMXPath
    {
        $stat = $zip->statName($path);
        if (!$stat || $stat['size'] > 8000000) throw new RuntimeException("Thiếu hoặc quá lớn: $path");
        $data = $zip->getFromName($path);
        $doc = new DOMDocument();
        if (!$data || stripos($data, '<!DOCTYPE') !== false || !$doc->loadXML($data, LIBXML_NONET)) {
            throw new RuntimeException("XML không hợp lệ: $path");
        }
        return new DOMXPath($doc);
    }

    private function text(DOMXPath $x, $node): string
    {
        $text = '';
        foreach ($x->query('.//*[local-name()="t"]', $node) as $t) $text .= $t->textContent;
        return $text;
    }
}
