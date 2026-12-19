<?php

namespace App\Services;

use RuntimeException;
use SimpleXMLElement;
use ZipArchive;

/** Minimal XLSX reader/writer for the flat BPK LHP import workbook. */
class LhpExcelWorkbook
{
    public function read($path)
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) throw new RuntimeException('File Excel tidak dapat dibuka. Pastikan file berformat .xlsx.');
        try {
            $workbook = $this->xml($zip, 'xl/workbook.xml');
            $sheetPath = 'xl/worksheets/sheet1.xml';
            if (isset($workbook->sheets->sheet[0])) {
                $relationshipId = (string) $workbook->sheets->sheet[0]->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships')->id;
                $rels = $this->xml($zip, 'xl/_rels/workbook.xml.rels');
                foreach ($rels->Relationship as $rel) {
                    if ((string) $rel['Id'] === $relationshipId) {
                        $target = ltrim((string) $rel['Target'], '/');
                        $sheetPath = strpos($target, 'xl/') === 0 ? $target : 'xl/'.$target;
                        break;
                    }
                }
            }
            $shared = [];
            if ($zip->locateName('xl/sharedStrings.xml') !== false) {
                $strings = $this->xml($zip, 'xl/sharedStrings.xml');
                foreach ($strings->si as $item) $shared[] = $this->allText($item);
            }
            $sheet = $this->xml($zip, $sheetPath);
            $rows = [];
            foreach ($sheet->sheetData->row as $xmlRow) {
                $cells = [];
                foreach ($xmlRow->c as $cell) {
                    $reference = (string) $cell['r'];
                    preg_match('/^[A-Z]+/', $reference, $match);
                    if (!$match) continue;
                    $column = $this->columnIndex($match[0]);
                    $type = (string) $cell['t'];
                    if ($type === 'inlineStr') $value = $this->allText($cell->is);
                    else {
                        $value = isset($cell->v) ? (string) $cell->v : '';
                        if ($type === 's') $value = isset($shared[(int) $value]) ? $shared[(int) $value] : '';
                        elseif ($type === 'b') $value = $value === '1' ? 'TRUE' : 'FALSE';
                    }
                    $cells[$column] = $value;
                }
                if ($cells) {
                    $max = max(array_keys($cells));
                    $row = array_fill(0, $max + 1, '');
                    foreach ($cells as $column => $value) $row[$column] = $value;
                    $rows[] = $row;
                } else $rows[] = [];
            }
            if (!$rows) throw new RuntimeException('Workbook tidak memiliki baris header.');
            $headers = array_map(function ($value) { return trim((string) $value); }, $rows[0]);
            $data = [];
            foreach (array_slice($rows, 1) as $row) {
                $row = array_pad($row, count($headers), '');
                $hasValue = false;
                foreach ($row as $value) if (trim((string) $value) !== '') { $hasValue = true; break; }
                if ($hasValue) $data[] = array_slice($row, 0, count($headers));
            }
            return ['headers' => $headers, 'rows' => $data];
        } finally { $zip->close(); }
    }

    public function template(array $headers)
    {
        if (!$headers) throw new RuntimeException('Template kolom impor kosong.');
        $headers = array_map(function ($header) { return trim(preg_replace('/\s+/', ' ', preg_replace('/^\xEF\xBB\xBF/', '', (string) $header))); }, $headers);

        $sheetRows = '<row r="1">';
        foreach ($headers as $index => $header) $sheetRows .= $this->cell($this->columnName($index + 1).'1', $header, 1);
        $sheetRows .= '</row>';
        $lastColumn = $this->columnName(count($headers));
        $moneyHeaders = [];
        foreach ($headers as $index => $header) if (preg_match('/NILAI|\(IDR\)|\(USD\)|\(EURO\)|\(KRW\)/i', $header)) $moneyHeaders[] = $this->columnName($index + 1);
        $cols = $this->emptyCols($headers);
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><dimension ref="A1:'.$lastColumn.'1"/><sheetViews><sheetView showGridLines="1" workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews><cols>'.$cols.'</cols><sheetData>'.$sheetRows.'</sheetData><autoFilter ref="A1:'.$lastColumn.'1"/><pageMargins left="0.25" right="0.25" top="0.5" bottom="0.5" header="0.2" footer="0.2"/></worksheet>';

        $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><numFmts count="2"><numFmt numFmtId="164" formatCode="#,##0.00;[Red](#,##0.00);-"/><numFmt numFmtId="49" formatCode="@"/></numFmts><fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><color rgb="FFFFFFFF"/><sz val="10"/><name val="Calibri"/></font></fonts><fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF176B5B"/><bgColor indexed="64"/></patternFill></fill></fills><borders count="2"><border/><border><left style="thin"><color rgb="FFD9E2E7"/></left><right style="thin"><color rgb="FFD9E2E7"/></right><top style="thin"><color rgb="FFD9E2E7"/></top><bottom style="thin"><color rgb="FFD9E2E7"/></bottom></border></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="4"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyAlignment="1"><alignment wrapText="1" vertical="center"/></xf><xf numFmtId="164" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/><xf numFmtId="49" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/></cellXfs><cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>';
        // Row 1 contains only labels. Blank body cells inherit Excel's normal input format;
        // the column map below tags currency columns with an explicit numeric format.
        $cols = '';
        foreach ($headers as $index => $header) {
            $column = $this->columnName($index + 1);
            $width = max(14, min(38, strlen($header) + 3));
            $style = in_array($column, $moneyHeaders, true) ? ' style="2"' : ' style="3"';
            $cols .= '<col min="'.($index + 1).'" max="'.($index + 1).'" width="'.$width.'" customWidth="1"'.$style.'/>';
        }
        $xml = str_replace('<cols>'.$this->emptyCols($headers).'</cols>', '<cols>'.$cols.'</cols>', $xml);
        $tmp = tempnam(sys_get_temp_dir(), 'lhp-template-');
        $zip = new ZipArchive();
        if ($zip->open($tmp, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) throw new RuntimeException('Template Excel gagal dibuat.');
        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Data LHP" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>');
        $zip->addFromString('xl/styles.xml', $styles);
        $zip->addFromString('xl/worksheets/sheet1.xml', $xml);
        $zip->close();
        return $tmp;
    }

    private function emptyCols($headers)
    {
        $xml = '';
        foreach ($headers as $index => $header) {
            $column = $this->columnName($index + 1);
            $width = max(14, min(38, strlen($header) + 3));
            $xml .= '<col min="'.($index + 1).'" max="'.($index + 1).'" width="'.$width.'" customWidth="1"/>';
        }
        return $xml;
    }

    private function cell($reference, $value, $style)
    {
        return '<c r="'.$reference.'" s="'.$style.'" t="inlineStr"><is><t xml:space="preserve">'.htmlspecialchars((string) $value, ENT_XML1 | ENT_COMPAT, 'UTF-8').'</t></is></c>';
    }

    private function xml(ZipArchive $zip, $path)
    {
        $contents = $zip->getFromName($path);
        if ($contents === false) throw new RuntimeException('Struktur Excel tidak valid: '.$path.' tidak ditemukan.');
        $xml = simplexml_load_string($contents, SimpleXMLElement::class, LIBXML_NONET | LIBXML_COMPACT);
        if (!$xml) throw new RuntimeException('Workbook Excel rusak atau tidak dapat dibaca.');
        return $xml;
    }

    private function allText($node)
    {
        $text = '';
        if (isset($node->t)) return (string) $node->t;
        foreach ($node->r as $run) $text .= isset($run->t) ? (string) $run->t : '';
        return $text;
    }

    private function columnIndex($letters)
    {
        $index = 0;
        foreach (str_split($letters) as $letter) $index = $index * 26 + ord($letter) - 64;
        return $index - 1;
    }

    private function columnName($number)
    {
        $name = '';
        while ($number > 0) { $remainder = ($number - 1) % 26; $name = chr(65 + $remainder).$name; $number = (int) (($number - 1) / 26); }
        return $name;
    }
}
