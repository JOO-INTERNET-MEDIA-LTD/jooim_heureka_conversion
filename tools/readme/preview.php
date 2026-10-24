<?php
ob_start(); require __DIR__ . '/../../tests/run.php'; ob_end_clean();
Tools::$input=[];Module::$testContext=context(1,'sk-SK','sk');$module=new Jooim_Heureka_Conversion();Configuration::$data[1][$module::RELEASE]=json_encode(['status'=>'none','version'=>'','checked'=>time()]);
$html = $module->getContent();
$html = str_replace('/modules/jooim_heureka_conversion/', 'file://' . realpath(__DIR__ . '/../..') . '/', $html);
file_put_contents(__DIR__ . '/../../docs/manual-admin-preview.html', '<!doctype html><meta charset="utf-8"><style>body{font-family:Arial;margin:20px;background:#f4f8fb}</style>' . $html);
