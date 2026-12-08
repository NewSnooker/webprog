<?php
// Teacher-provided mock API; no database, no persistence.
header('Content-Type: application/json; charset=utf-8');
function reply($status, $data) { http_response_code($status); echo json_encode($data, JSON_UNESCAPED_UNICODE); exit; }
if (isset($_GET['error'])) reply(404, ['message'=>'Mock not found']);
if ($_SERVER['REQUEST_METHOD'] === 'GET') { echo file_get_contents(__DIR__.'/../data/products.json'); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') reply(405, ['message'=>'Method not allowed']);
$p = json_decode(file_get_contents('php://input'), true);
if (!is_array($p) || !isset($p['title'],$p['price'],$p['stock']) || !is_string($p['title']) || trim($p['title']) === '' || !is_numeric($p['price']) || $p['price'] <= 0 || !is_int($p['stock']) || $p['stock'] < 0) reply(400, ['message'=>'Invalid product']);
reply(201, ['id'=>999,'title'=>trim($p['title']),'price'=>$p['price'],'stock'=>$p['stock']]);
