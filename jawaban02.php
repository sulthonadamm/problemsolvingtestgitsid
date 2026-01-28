<?php
function denseRanking($scores, $playerScores) {
    // Hilangkan duplikat dan urutkan desc
    $uniqueScores = array_values(array_unique($scores));
    rsort($uniqueScores);

    $rankings = [];

    foreach ($playerScores as $playerScore) {
        $rank = 1;

        foreach ($uniqueScores as $leaderScore) {
            if ($playerScore < $leaderScore) {
                $rank++;
            } else {
                break;
            }
        }
        $rankings[] = $rank;
    }
    return $rankings;
}
echo "Nomor 2 : Dense Ranking\n";
echo "Masukkan jumlah pemain: ";
$playerCount = (int) trim(fgets(STDIN));
echo "Masukkan skor pemain: ";
$scores = array_map('intval', explode(" ", trim(fgets(STDIN))));
echo "Masukkan jumlah permainan: ";
$gameCount = (int) trim(fgets(STDIN));
echo "Masukkan skor GITS: ";
$gitsScores = array_map('intval', explode(" ", trim(fgets(STDIN))));
$rankings = denseRanking($scores, $gitsScores);
echo "Hasil ranking: " . implode(" ", $rankings) . "\n";
echo "--------------------\n";
?>