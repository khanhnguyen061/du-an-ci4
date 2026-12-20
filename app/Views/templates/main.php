<main class="container pb-5">
    <?= view('templates/stats', [
        'allRoom'      => $allRoom ?? [],
        'bookings'     => $bookings ?? [],
        'pendingCount' => $pendingCount ?? 0,
        'allUser'      => $allUser ?? [],
    ]) ?>

    <?= view('templates/booking', [
        'bookings'     => $bookings ?? [],
        'pendingCount' => $pendingCount ?? 0,
    ]) ?>

    <div class="row g-4">
        <?= view('templates/room', [
            'rooms'   => $rooms ?? [],
            'allRoom' => $allRoom ?? [],
        ]) ?>

        <?= view('templates/user', [
            'allUser' => $allUser ?? [],
        ]) ?>
    </div>
</main>

<?= view('templates/scripts', [
    'alertScript' => $alertScript ?? '',
]) ?>