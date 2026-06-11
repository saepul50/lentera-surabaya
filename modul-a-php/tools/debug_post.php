<?php
header('Content-Type: application/json');
$out = [
    'POST' => $_POST,
    'FILES' => array_map(function($f){
        return [
            'name'=>$f['name']??null,
            'size'=>$f['size']??null,
            'error'=>$f['error']??null,
            'tmp_name'=>$f['tmp_name']??null
        ];
    }, $_FILES),
    'RAW' => file_get_contents('php://input')
];
echo json_encode($out);
