<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use App\Entity\Dokumen;

class ChunkTextHelper {
    public function chunkDokumen($idDokumen)
    {
        $doc = Dokumen::where($idDokumen)->first();
    }
  
    public function chunkTextByWords(string $text, int $wordsPerChunk = 100): array {
        $words = explode(" ", $text);
        $chunks = [];
        $currentChunk = [];

        foreach ($words as $word) {
            $currentChunk[] = $word;
            if (count($currentChunk) >= $wordsPerChunk) {
                $chunks[] = implode(" ", $currentChunk);
                $currentChunk = [];
            }
        }

        // Tambahkan chunk terakhir (jika ada kata yang tersisa)
        if (!empty($currentChunk)) {
            $chunks[] = implode(" ", $currentChunk);
        }

        return $chunks;
    }

    public function chunkTextBySentences(string $text): array {
        $sentences = preg_split('/([.?!]+)/', $text, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
        $chunks = [];
        $currentChunk = "";

        for ($i = 0; $i < count($sentences); $i += 2) {
            $sentence = $sentences[$i] . (isset($sentences[$i + 1]) ? $sentences[$i + 1] : ""); // Gabungkan kalimat dan pemisah (., ?, !)
            $currentChunk .= $sentence . " "; // Tambahkan spasi setelah setiap kalimat

            // Anda mungkin ingin membatasi ukuran chunk berdasarkan jumlah karakter atau kata
            // untuk mencegah chunk yang terlalu panjang
            if (strlen($currentChunk) > 500) {
                $chunks[] = trim($currentChunk);
                $currentChunk = "";
            }
        }

        // Tambahkan chunk terakhir
        if (!empty($currentChunk)) {
            $chunks[] = trim($currentChunk);
        }

        return $chunks;
    }

    public function chunkTextByWordsWithOverlap(string $text, int $wordsPerChunk = 100, int $overlapWords = 20): array {
        $words = explode(" ", $text);
        $chunks = [];

        for ($i = 0; $i < count($words); $i += ($wordsPerChunk - $overlapWords)) {
            $chunkWords = array_slice($words, $i, $wordsPerChunk);
            $chunks[] = implode(" ", $chunkWords);
        }

        return $chunks;
    }
   
}