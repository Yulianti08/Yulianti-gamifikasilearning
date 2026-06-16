<?php

function check_badges($pdo, $user_id) {

    // Ambil data user
    $user = $pdo->prepare("SELECT level, coins, xp FROM users WHERE id=?");
    $user->execute([$user_id]);
    $u = $user->fetch(PDO::FETCH_ASSOC);

    // Ambil semua badges
    $badges = $pdo->query("SELECT * FROM badges")->fetchAll(PDO::FETCH_ASSOC);

    foreach ($badges as $badge) {
        list($value, $type) = explode("_", $badge['requirement']); // contoh 20_poin

        $qualified = false;
        if ($type == "poin"  && $u['coins'] >= $value)  $qualified = true;
        if ($type == "xp"    && $u['xp']    >= $value)  $qualified = true;
        if ($type == "level" && $u['level'] >= $value)  $qualified = true;

        // Jika memenuhi & belum punya badge
        if ($qualified) {
            $cek = $pdo->prepare("SELECT * FROM user_badges WHERE user_id=? AND badge_id=?");
            $cek->execute([$user_id, $badge['id']]);

            if ($cek->rowCount() == 0) {
                $insert = $pdo->prepare("INSERT INTO user_badges(user_id, badge_id) VALUES (?,?)");
                $insert->execute([$user_id, $badge['id']]);
            }
        }
    }
}
