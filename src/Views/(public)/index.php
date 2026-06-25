<?php
$public = true;
require_once __DIR__ . '/../../Templates/header.php';
?>

<section class="px-4 gap-8">
  <div class="container mx-auto h-screen text-center flex flex-col items-center justify-center">

    <?php require_once(__DIR__ . "/../../Templates/success.php") ?>

    <?php require_once(__DIR__ . "/../../Templates/errors.php") ?>

    <h1 class="font-display text-5xl md:text-7xl font-extrabold uppercase leading-[0.95] tracking-tight">
      Some people <br>
      <span class="text-primary text-shadow-sm">deserve</span> to be <br>
      <span class="text-accent">roasted.</span>
    </h1>
    <div class="flex gap-4 mt-4">
      <a href="/sign-up" class="btn-brutal-pink px-6 py-3 text-sm uppercase">Start the burn</a>
      <a href="/sign-in" class="btn-brutal-white px-6 py-3 text-sm uppercase">View the carnage</a>
    </div>
  </div>
</section>

<?php
require_once __DIR__ . '/../../Templates/footer.php';
?>