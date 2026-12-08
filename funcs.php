<?php

function load_data($file_name) {
	if(!file_exists($file_name)) {
        return false;
    }

    $json_data = file_get_contents($file_name);

	return json_decode($json_data, true);
}

function scoredump($input, $qna) {
	for($i = 0; $i < count($qna); $i++) {
		similar_text($input, $qna[$i]["input"], $simscore);
		echo $input." <> ".$qna[$i]["response"]."\t".$simscore."\n";
	}
}


function normalize($input) {
    $clean = mb_strtolower(trim($input), 'UTF-8');

    // Menghapus tanda baca dan merapikan spasi
    $clean = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $clean);
    $clean = preg_replace('/\s+/', ' ', $clean);

    return trim($clean);
}

function get_response($input, $qna) {
    $idxmax = -1;
    $scoremax = 0;

    $normalizedInput = normalize($input);

    if ($normalizedInput === '' || empty($qna)) {
        return "Maaf, saya belum memahami pesanmu. Bisa dijelaskan dengan cara lain?";
    }

    // Mencari pertanyaan yang paling mirip
    foreach ($qna as $i => $item) {
        $pattern = normalize($item["input"] ?? "");

        similar_text(
            $normalizedInput,
            $pattern,
            $simscore
        );

        if ($simscore > $scoremax) {
            $scoremax = $simscore;
            $idxmax = $i;
        }
    }

    // Jika tingkat kemiripan terlalu rendah
    if ($idxmax === -1 || $scoremax < 35) {
        return "Maaf, saya belum memahami maksud pertanyaanmu. Bisa ceritakan lebih detail?";
    }

    // Mengambil jawaban dari data.json
    $responses = $qna[$idxmax]["response"] ?? [];

    if (empty($responses)) {
        return "Maaf, saya belum memiliki jawaban untuk pertanyaan tersebut.";
    }

    // Memilih jawaban secara acak
    $selidxresp = random_int(0, count($responses) - 1);

    return $responses[$selidxresp];
}
