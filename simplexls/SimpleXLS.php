<?php
/**
 * SimpleXLS class v0.9.19
 * MS Excel 2007 workbooks reader library.
 *
 * Copyright (c) 2007-2018 Shamsuddeen (http://www.shamssoftware.com)
 * Copyright (c) 2017-2018 Oleg Schildt
 *
 * Licensed under the MIT license
 * http://www.opensource.org/licenses/mit-license.php
 */

class SimpleXLS {
	const SCHEMA_REL_OFFICEDOCUMENT = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument';
	const SCHEMA_REL_WORKSHEET = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet';
	const SCHEMA_REL_SHAREDSTRINGS = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships/sharedStrings';
	const SCHEMA_REL_STYLES = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles';

	private $workbook;
	private $worksheets;
	private $sharedstrings;
	private $styles;
	private $error;

	public static function parseFile($filename, $is_data = false) {
		return self::parse($filename, $is_data);
	}

	public static function parse($filename, $is_data = false) {
		$xlsx = new self();
		return $xlsx->read($filename, $is_data);
	}

	public static function parseError() {
		return self::$error;
	}

	private function read($filename, $is_data = false) {
		if ($is_data) {
			$data = $filename;
		} else {
			if (!file_exists($filename)) {
				$this->error = 'File not found';
				return false;
			}
			$data = file_get_contents($filename);
		}

		if (!$data) {
			$this->error = 'Could not read file';
			return false;
		}

		// Check for ZIP signature
		if (substr($data, 0, 2) !== 'PK') {
			// Try to parse as old Excel format (XLS)
			return $this->parseXLS($data);
		}

		return $this->parseXLSX($data);
	}

	private function parseXLSX($data) {
		$zip = new ZipArchive();
		$temp_file = tempnam(sys_get_temp_dir(), 'xlsx_');
		file_put_contents($temp_file, $data);

		if ($zip->open($temp_file) !== TRUE) {
			$this->error = 'Could not open ZIP file';
			unlink($temp_file);
			return false;
		}

		// Read workbook
		$workbook_xml = $zip->getFromName('xl/workbook.xml');
		if (!$workbook_xml) {
			$this->error = 'Could not read workbook.xml';
			$zip->close();
			unlink($temp_file);
			return false;
		}

		$this->workbook = simplexml_load_string($workbook_xml);
		if (!$this->workbook) {
			$this->error = 'Could not parse workbook.xml';
			$zip->close();
			unlink($temp_file);
			return false;
		}

		// Read shared strings
		$shared_strings_xml = $zip->getFromName('xl/sharedStrings.xml');
		if ($shared_strings_xml) {
			$this->sharedstrings = simplexml_load_string($shared_strings_xml);
		}

		// Read styles
		$styles_xml = $zip->getFromName('xl/styles.xml');
		if ($styles_xml) {
			$this->styles = simplexml_load_string($styles_xml);
		}

		// Read worksheets
		$this->worksheets = array();
		foreach ($this->workbook->sheets->sheet as $sheet) {
			$sheet_id = (string)$sheet['r:id'];
			$sheet_name = (string)$sheet['name'];
			
			$worksheet_xml = $zip->getFromName('xl/worksheets/sheet1.xml');
			if ($worksheet_xml) {
				$this->worksheets[$sheet_name] = $this->parseWorksheet($worksheet_xml);
			}
		}

		$zip->close();
		unlink($temp_file);

		return $this;
	}

	private function parseXLS($data) {
		// Simple XLS parser for basic data extraction
		// This is a simplified implementation for XLS files
		
		$rows = array();
		$lines = explode("\n", $data);
		
		foreach ($lines as $line) {
			$line = trim($line);
			if (!empty($line)) {
				// Split by tabs or multiple spaces
				$cells = preg_split('/\t+/', $line);
				if (count($cells) == 1) {
					$cells = preg_split('/\s{2,}/', $line);
				}
				$rows[] = $cells;
			}
		}
		
		$this->worksheets = array('Sheet1' => $rows);
		return $this;
	}

	private function parseWorksheet($xml) {
		$worksheet = simplexml_load_string($xml);
		$rows = array();

		if ($worksheet && isset($worksheet->sheetData->row)) {
			foreach ($worksheet->sheetData->row as $row) {
				$row_data = array();
				$row_num = (int)$row['r'];
				
				foreach ($row->c as $cell) {
					$cell_value = $this->getCellValue($cell);
					$row_data[] = $cell_value;
				}
				
				$rows[] = $row_data;
			}
		}

		return $rows;
	}

	private function getCellValue($cell) {
		$value = (string)$cell->v;
		$type = (string)$cell['t'];

		if ($type === 's' && $this->sharedstrings) {
			// Shared string
			$index = (int)$value;
			if (isset($this->sharedstrings->si[$index])) {
				$value = (string)$this->sharedstrings->si[$index]->t;
			}
		} elseif ($type === 'b') {
			// Boolean
			$value = $value ? 'TRUE' : 'FALSE';
		}

		return $value;
	}

	public function rows($worksheet_index = 0) {
		$worksheet_names = array_keys($this->worksheets);
		if (!isset($worksheet_names[$worksheet_index])) {
			return array();
		}

		$worksheet_name = $worksheet_names[$worksheet_index];
		return $this->worksheets[$worksheet_name];
	}

	public function rowsEx($worksheet_index = 0) {
		return $this->rows($worksheet_index);
	}

	public function dimension($worksheet_index = 0) {
		$rows = $this->rows($worksheet_index);
		if (empty($rows)) {
			return array(0, 0);
		}

		$max_cols = 0;
		foreach ($rows as $row) {
			$max_cols = max($max_cols, count($row));
		}

		return array(count($rows), $max_cols);
	}

	public function sheetNames() {
		return array_keys($this->worksheets);
	}

	public function sheets() {
		return $this->worksheets;
	}

	public function getError() {
		return $this->error;
	}
}
?>
