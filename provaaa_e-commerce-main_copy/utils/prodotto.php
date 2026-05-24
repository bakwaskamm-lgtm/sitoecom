<?php
    function productSlug($nome) {
        $slug = strtolower(trim($nome));
        $slug = str_replace([' ', "'", '’', '(', ')'], ['-', '', '', '', ''], $slug);
        $slug = preg_replace('/[^a-z0-9\-]/', '', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        return trim($slug, '-');
    }

    function productImageSrc($nome) {
        $dir = dirname(__DIR__) . '/assets/';
        $exts = ['png', 'jpg', 'jpeg', 'webp'];
        $targetSlug = productSlug($nome);

        foreach ($exts as $ext) {
            if (file_exists($dir . $targetSlug . '.' . $ext)) {
                return "assets/{$targetSlug}.{$ext}";
            }
        }

        foreach (scandir($dir) ?: [] as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (!in_array($ext, $exts, true)) {
                continue;
            }
            if (productSlug(pathinfo($file, PATHINFO_FILENAME)) === $targetSlug) {
                return 'assets/' . $file;
            }
        }

        return "assets/{$targetSlug}.png";
    }

    function productImagePath($nome) {
        return dirname(__DIR__) . '/' . productImageSrc($nome);
    }

    function getProdotto($conn, $id) {
        $id = (int)$id;
        if ($id <= 0) {
            return null;
        }

        $res = $conn->query("
            SELECT prodotto.*, categoria.tipo AS categoria_nome
            FROM prodotto
            JOIN categoria ON prodotto.categoria = categoria.id
            WHERE prodotto.id = $id
        ");

        return ($res && $res->num_rows === 1) ? $res->fetch_assoc() : null;
    }

    function productDescrizione($row) {
        if (!empty(trim($row['descrizione'] ?? ''))) {
            return $row['descrizione'];
        }
        return $row['nome'] . ' di ' . $row['brand'] . '. Scopri tutti i dettagli nella scheda prodotto.';
    }

    function productDescrizioneBreve($row, $max = 85) {
        $testo = trim(strip_tags(productDescrizione($row)));
        if (mb_strlen($testo) <= $max) {
            return $testo;
        }
        $taglio = mb_substr($testo, 0, $max);
        $spazio = mb_strrpos($taglio, ' ');
        if ($spazio !== false && $spazio > 50) {
            $taglio = mb_substr($taglio, 0, $spazio);
        }
        return rtrim($taglio) . '…';
    }

    function productPrezzi($row) {
        $prezzo = (float)$row['prezzo'];
        $sconto = (int)($row['sconto'] ?? 0);
        $prezzoScontato = $sconto > 0 ? $prezzo * (1 - $sconto / 100) : $prezzo;

        return [
            'prezzo' => number_format($prezzo, 2, ',', '.'),
            'prezzoScontato' => number_format($prezzoScontato, 2, ',', '.'),
            'sconto' => $sconto,
        ];
    }
