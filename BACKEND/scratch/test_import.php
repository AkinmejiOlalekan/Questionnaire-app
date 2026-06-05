<?php

// Manually test the XLSX and CSV parsing logic we just added.

// 1. Helper functions from web.php
$normalizeType = function ($type) {
    $allowedQuestionTypes = ['single_choice', 'multiple_choice', 'free_text'];
    if (! is_string($type) || trim($type) === '') {
        return null;
    }
    $value = strtolower(trim($type));
    $value = preg_replace('/[\s\-]+/', '_', $value);
    $value = trim($value, '_');
    $aliases = [
        'singlechoice' => 'single_choice',
        'single_choice' => 'single_choice',
        'single-choice' => 'single_choice',
        'single choice' => 'single_choice',
        'multiplechoice' => 'multiple_choice',
        'multiple_choice' => 'multiple_choice',
        'multiple-choice' => 'multiple_choice',
        'multiple choice' => 'multiple_choice',
        'freetext' => 'free_text',
        'free_text' => 'free_text',
        'free-text' => 'free_text',
        'free text' => 'free_text',
    ];
    if (isset($aliases[$value])) {
        return $aliases[$value];
    }
    return in_array($value, $allowedQuestionTypes, true) ? $value : null;
};

$normalizeNumber = function ($value, $default = null, $integer = false) {
    if (is_numeric($value)) {
        return $integer ? (int) $value : (float) $value;
    }
    if (is_string($value)) {
        $value = trim($value);
        if ($integer && preg_match('/^-?\d+$/', $value)) {
            return (int) $value;
        }
        if (preg_match('/^-?\d+(?:\.\d+)?$/', $value)) {
            return $integer ? (int) $value : (float) $value;
        }
    }
    return $default;
};

$normalizeOptions = function ($options) {
    if (is_array($options)) {
        return array_values(array_filter(array_map(function ($option) {
            if (is_string($option)) {
                $o = preg_replace('/^\s*\d+\.\s*/', '', $option);
                $o = preg_replace('/^[A-Z]\)\s*/', '', $o);
                $o = preg_replace('/^[A-Z]\.\s*/', '', $o);
                return trim($o);
            }
            return null;
        }, $options), fn ($value) => $value !== null && $value !== ''));
    }

    if (is_string($options)) {
        $options = trim($options);
        if ($options === '') {
            return [];
        }

        if (str_contains($options, '|')) {
            $parts = explode('|', $options);
        } elseif (preg_match('/[\r\n]/', $options)) {
            $parts = preg_split('/[\r\n]+/', $options);
        } elseif (str_contains($options, ';')) {
            $parts = explode(';', $options);
        } elseif (str_contains($options, ',')) {
            $parts = explode(',', $options);
        } else {
            $parts = [$options];
        }

        return array_values(array_filter(array_map(function($o) {
            $o = preg_replace('/^\s*\d+\.\s*/', '', $o);
            $o = preg_replace('/^[A-Z]\)\s*/', '', $o);
            $o = preg_replace('/^[A-Z]\.\s*/', '', $o);
            return trim($o);
        }, $parts), fn ($value) => $value !== null && $value !== ''));
    }
    return [];
};

$normalizeCorrectOptions = function ($correctOptions) {
    if (is_array($correctOptions)) {
        return array_values(array_filter(array_map('trim', $correctOptions), fn ($value) => $value !== ''));
    }
    if (is_string($correctOptions)) {
        $correctOptions = trim($correctOptions);
        if ($correctOptions === '') {
            return [];
        }
        return array_values(array_filter(array_map('trim', preg_split('/[,|;]+/', $correctOptions)), fn ($value) => $value !== ''));
    }
    return [];
};

$extractOptionColumns = function ($item) {
    $options = [];
    $optionKeys = [];
    foreach ($item as $key => $value) {
        $cleanKey = trim(strtolower((string) $key));
        if (in_array($cleanKey, ['options', 'choices', 'selects', 'option', 'choice', 'select'], true)) {
            continue;
        }
        if (preg_match('/^(option|choice|select)[\s_-]?([a-z0-9]+)$/i', $cleanKey, $matches)) {
            $suffix = $matches[2];
            $optionKeys[] = [
                'key' => $key,
                'value' => $value,
                'suffix' => $suffix
            ];
        }
    }

    if (!empty($optionKeys)) {
        usort($optionKeys, function ($a, $b) {
            $sa = $a['suffix'];
            $sb = $b['suffix'];
            if (is_numeric($sa) && is_numeric($sb)) {
                return (int)$sa - (int)$sb;
            }
            return strcmp($sa, $sb);
        });

        foreach ($optionKeys as $opt) {
            $val = trim((string)$opt['value']);
            if ($val !== '') {
                $options[] = $val;
            }
        }
    }
    return $options;
};

$normalizeImportedQuestion = function ($item) use ($normalizeType, $normalizeNumber, $normalizeOptions, $normalizeCorrectOptions, $extractOptionColumns) {
    $type = $normalizeType($item['type'] ?? $item['question_type'] ?? '') ?? 'single_choice';
    $text = trim((string) ($item['text'] ?? $item['question_text'] ?? $item['question'] ?? ''));

    $optionsList = $extractOptionColumns($item);
    if (empty($optionsList)) {
        $optionsRaw = $item['options'] ?? $item['option'] ?? $item['choices'] ?? '';
        $optionsList = $normalizeOptions($optionsRaw);
    }

    $correctOptionsRaw = $item['correct_options'] ?? $item['correct_option'] ?? $item['answer'] ?? $item['correct_answer'] ?? '';
    $correctOptionsList = $normalizeCorrectOptions($correctOptionsRaw);

    return [
        'type' => $type,
        'text' => $text !== '' ? $text : 'Imported question',
        'options' => $optionsList,
        'correct_options' => $correctOptionsList,
    ];
};

$parseXlsx = function ($filePath) {
    $zip = new \ZipArchive();
    if ($zip->open($filePath) !== true) {
        return [];
    }

    $sharedStrings = [];
    $sharedStringsXml = $zip->getFromName('xl/sharedStrings.xml');
    if ($sharedStringsXml !== false) {
        $xml = @simplexml_load_string($sharedStringsXml);
        if ($xml) {
            foreach ($xml->si as $si) {
                if (isset($si->t)) {
                    $sharedStrings[] = (string)$si->t;
                } else {
                    $text = '';
                    if (isset($si->r)) {
                        foreach ($si->r as $r) {
                            $text .= (string)$r->t;
                        }
                    }
                    $sharedStrings[] = $text;
                }
            }
        }
    }

    $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
    if ($sheetXml === false) {
        $zip->close();
        return [];
    }

    $xml = @simplexml_load_string($sheetXml);
    $zip->close();
    if (!$xml) {
        return [];
    }

    $rows = [];
    $colLetterToIndex = function ($col) {
        $len = strlen($col);
        $idx = 0;
        for ($i = 0; $i < $len; $i++) {
            $idx = $idx * 26 + (ord($col[$i]) - 64);
        }
        return $idx - 1;
    };

    foreach ($xml->sheetData->row as $rowXml) {
        $rowIdx = (int)$rowXml['r'] - 1;
        $rowData = [];
        $maxColIdx = -1;
        foreach ($rowXml->c as $cellXml) {
            $rAttr = (string)$cellXml['r'];
            if (preg_match('/^([A-Z]+)([0-9]+)$/', $rAttr, $matches)) {
                $colLetter = $matches[1];
                $colIdx = $colLetterToIndex($colLetter);
                $maxColIdx = max($maxColIdx, $colIdx);

                $val = (string)$cellXml->v;
                $t = (string)$cellXml['t'];
                if ($t === 's') {
                    $rowData[$colIdx] = $sharedStrings[(int)$val] ?? '';
                } else {
                    $rowData[$colIdx] = $val;
                }
            }
        }

        for ($i = 0; $i <= $maxColIdx; $i++) {
            if (!isset($rowData[$i])) {
                $rowData[$i] = '';
            }
        }
        ksort($rowData);
        $rows[$rowIdx] = $rowData;
    }

    ksort($rows);
    return array_values($rows);
};

// 2. Test dynamic option columns
echo "Test 1: Dynamic Option Columns\n";
$item1 = [
    'type' => 'single_choice',
    'question_text' => 'What is 2+2?',
    'option 1' => '3',
    'option 2' => '4',
    'option 3' => '5',
    'correct_options' => '2'
];
$res1 = $normalizeImportedQuestion($item1);
print_r($res1);
if (count($res1['options']) === 3 && $res1['options'][1] === '4') {
    echo "SUCCESS: Option columns parsed correctly!\n\n";
} else {
    echo "FAILURE: Option columns parsed incorrectly!\n\n";
}

// 3. Test hierarchical options splitting
echo "Test 2: Hierarchical Options Splitting (comma)\n";
$item2 = [
    'type' => 'single_choice',
    'question_text' => 'Colors of the flag?',
    'options' => 'Green, White, Green',
    'correct_options' => 'White'
];
$res2 = $normalizeImportedQuestion($item2);
print_r($res2);
if (count($res2['options']) === 3 && $res2['options'][1] === 'White') {
    echo "SUCCESS: Comma split parsed correctly!\n\n";
} else {
    echo "FAILURE: Comma split parsed incorrectly!\n\n";
}

// 4. Test Excel Parsing
echo "Test 3: Creating and parsing a mock XLSX zip archive\n";
$tempXlsx = tempnam(sys_get_temp_dir(), 'xlsx');

$zip = new ZipArchive();
if ($zip->open($tempXlsx, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
    // Write shared strings
    $sharedStringsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
    <sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" count="6" uniqueCount="6">
        <si><t>type</t></si>
        <si><t>question</t></si>
        <si><t>option A</t></si>
        <si><t>option B</t></si>
        <si><t>single_choice</t></si>
        <si><t>What is PHP?</t></si>
        <si><t>Hypertext Preprocessor</t></si>
        <si><t>Personal Home Page</t></si>
    </sst>';
    $zip->addFromString('xl/sharedStrings.xml', $sharedStringsXml);

    // Write sheetData
    // Row 1 (r="1"): Header (type, question, option A, option B)
    // Row 2 (r="2"): Values (single_choice, What is PHP?, Hypertext Preprocessor, Personal Home Page)
    $sheet1Xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
    <worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
        <sheetData>
            <row r="1">
                <c r="A1" t="s"><v>0</v></c>
                <c r="B1" t="s"><v>1</v></c>
                <c r="C1" t="s"><v>2</v></c>
                <c r="D1" t="s"><v>3</v></c>
            </row>
            <row r="2">
                <c r="A2" t="s"><v>4</v></c>
                <c r="B2" t="s"><v>5</v></c>
                <c r="C2" t="s"><v>6</v></c>
                <c r="D2" t="s"><v>7</v></c>
            </row>
        </sheetData>
    </worksheet>';
    $zip->addFromString('xl/worksheets/sheet1.xml', $sheet1Xml);
    $zip->close();

    $rows = $parseXlsx($tempXlsx);
    @unlink($tempXlsx);

    print_r($rows);
    if (count($rows) === 2 && $rows[1][1] === 'What is PHP?') {
        echo "SUCCESS: XLSX parser worked correctly!\n\n";
    } else {
        echo "FAILURE: XLSX parser did not return expected rows!\n\n";
    }
} else {
    echo "FAILURE: Could not create temporary ZIP archive!\n\n";
}
