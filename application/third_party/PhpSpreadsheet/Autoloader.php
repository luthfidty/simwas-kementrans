<?php
spl_autoload_register(function ($class_name) {
	$preg_match = preg_match('/^PhpSpreadsheet\\\/', $class_name);

	if (1 === $preg_match) {
		$class_name = preg_replace('/\\\/', '/', $class_name);
		$class_name = preg_replace('/^PhpSpreadsheet\\//', '', $class_name);
		require_once(__DIR__ . '/third_party/PhpSpreadsheet/' . $class_name . '.php');
	}
});