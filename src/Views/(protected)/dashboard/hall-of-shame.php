<?php
$public = false;
require_once __DIR__ . "../../../../Templates/header.php";

/**
 * @var array $savageUsers
 * @var array $fragileUsers
 */
?>

<main class="min-h-screen bg-[#0d0d0d] text-white grid grid-cols-1 md:grid-cols-[280px_1fr] xl:grid-cols-[280px_1fr_360px] gap-6 font-mono items-start">
  <?php require_once __DIR__ . "../../../../Templates/dashboard/sidebar.php"; ?>

  <section class="flex flex-col gap-6 pt-24 pb-8 px-6 md:px-0 md:pr-6 xl:pr-0">
    <div class="flex items-center gap-4 border-b border-zinc-800 pb-4">
      <h1 class="text-xl font-black tracking-widest uppercase text-white">Leaderboard</h1>
      <span class="bg-accent text-black text-xs font-bold px-2 py-0.5">LIVE</span>
      <span class="bg-zinc-800 text-zinc-400 text-xs font-bold px-2 py-0.5 border border-zinc-700">2026</span>
    </div>

    <!-- Podium -->
    <div class="flex items-end justify-center gap-4 mt-12 mb-8">
      <?php if (isset($savageUsers[1])): ?>
        <!-- #2 -->
        <div class="flex flex-col items-center">
          <div class="w-16 h-16 border-2 border-white bg-black relative mb-2">
            <span class="absolute -top-3 -right-3 bg-white text-black text-xs font-black px-1 border border-black shadow-[2px_2px_0px_0px_#000]">#2</span>
            <img src="https://api.dicebear.com/7.x/pixel-art/svg?seed=<?= urlencode($savageUsers[1]['pseudo']) ?>" alt="Avatar" class="w-full h-full object-cover">
          </div>
          <div class="border-2 border-white p-2 text-center bg-black min-w-[120px]">
            <div class="text-sm font-bold text-accent"><?= "@" . $savageUsers[1]['pseudo'] ?></div>
            <div class="text-[10px] text-zinc-400">RATIO: <?= number_format($savageUsers[1]['ratio'], 2) ?></div>
          </div>
          <div class="h-24 w-full bg-[#4a5d23] border-x-2 border-white mt-1"></div>
        </div>
      <?php endif; ?>

      <?php if (isset($savageUsers[0])): ?>
        <!-- #1 -->
        <div class="flex flex-col items-center">
          <div class="w-24 h-24 border-4 border-accent bg-black relative mb-2">
            <span class="absolute -top-4 -right-4 bg-accent text-black text-lg font-black px-2 py-1 rotate-6 border-2 border-black shadow-[3px_3px_0px_0px_#000]">#1</span>
            <img src="https://api.dicebear.com/7.x/pixel-art/svg?seed=<?= urlencode($savageUsers[0]['pseudo']) ?>" alt="Avatar" class="w-full h-full object-cover">
          </div>
          <div class="border-2 border-accent p-3 text-center bg-black min-w-[160px] shadow-[4px_4px_0px_0px_#c5f400]">
            <div class="text-lg font-black text-accent"><?= "@" . $savageUsers[0]['pseudo'] ?></div>
            <div class="text-xs text-zinc-400 font-bold">RATIO: <?= number_format($savageUsers[0]['ratio'], 2) ?></div>
          </div>
          <div class="h-32 w-full bg-accent border-x-2 border-accent mt-1 flex items-center justify-center text-black">
            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
            </svg>
          </div>
        </div>
      <?php endif; ?>

      <?php if (isset($savageUsers[2])): ?>
        <!-- #3 -->
        <div class="flex flex-col items-center">
          <div class="w-16 h-16 border-2 border-pink-400 bg-black relative mb-2">
            <span class="absolute -top-3 -right-3 bg-pink-400 text-black text-xs font-black px-1 border border-black shadow-[2px_2px_0px_0px_#000]">#3</span>
            <img src="https://api.dicebear.com/7.x/pixel-art/svg?seed=<?= urlencode($savageUsers[2]['pseudo']) ?>" alt="Avatar" class="w-full h-full object-cover">
          </div>
          <div class="border-2 border-pink-400 p-2 text-center bg-black min-w-[120px]">
            <div class="text-sm font-bold text-white"><?= "@" . $savageUsers[2]['pseudo'] ?></div>
            <div class="text-[10px] text-accent font-bold">RATIO: <?= number_format($savageUsers[2]['ratio'], 2) ?></div>
          </div>
          <div class="h-16 w-full bg-[#5d404b] border-x-2 border-pink-400 mt-1"></div>
        </div>
      <?php endif; ?>
    </div>

    <!-- MOST FRAGILE USERS -->
    <div class="border border-pink-400 p-6 bg-[#121212] mt-4 relative">
      <div class="absolute -left-2 -bottom-2 w-full h-full border border-pink-400 -z-10 bg-[#1e1416]"></div>
      <div class="flex justify-between items-center mb-6 pb-2 border-b border-zinc-800">
        <h2 class="text-white font-black text-lg flex items-center gap-2"><span class="text-pink-400">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-heart-crack-icon lucide-heart-crack">
              <path d="M12.409 5.824c-.702.792-1.15 1.496-1.415 2.166l2.153 2.156a.5.5 0 0 1 0 .707l-2.293 2.293a.5.5 0 0 0 0 .707L12 15" />
              <path d="M13.508 20.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5a5.5 5.5 0 0 1 9.591-3.677.6.6 0 0 0 .818.001A5.5 5.5 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5z" />
            </svg>
          </span> MOST FRAGILE USERS</h2>
        <span class="text-[10px] text-zinc-500 tracking-widest uppercase">Global Ranking</span>
      </div>

      <div class="flex flex-col gap-3">
        <?php for ($i = 0; $i < count($fragileUsers); $i++): $u = $fragileUsers[$i]; ?>
          <div class="flex items-center justify-between border-b border-zinc-800 pb-3">
            <div class="flex items-center gap-4">
              <span class="text-2xl font-black text-zinc-600 italic">#<?= $i + 1 ?></span>
              <div class="w-10 h-10 border border-zinc-600 bg-black">
                <img src="https://api.dicebear.com/7.x/pixel-art/svg?seed=<?= urlencode($u['pseudo']) ?>" class="w-full h-full">
              </div>
              <div>
                <div class="text-sm font-bold uppercase"><?= $u['pseudo'] ?></div>
              </div>
            </div>
            <div class="text-right">
              <div class="text-xs font-bold">RATIO: <?= number_format($u['ratio'], 2) ?></div>
            </div>
          </div>
        <?php endfor; ?>
      </div>
    </div>
  </section>

  <aside class="fixed top-0 right-0 hidden h-screen xl:flex flex-col gap-6 border-l border-zinc-800 pt-20 xl:w-91">
    <div class="p-4 pr-6 space-y-6">
      <div class="border border-white p-4">
        <h3 class="text-xs font-black uppercase text-white tracking-widest mb-4">RECOVERY TIP</h3>
        <p class="text-xs text-zinc-300 italic mb-4 font-serif leading-relaxed">
          "If someone roasts your profile picture, just tell them it's an ironic homage to their mom's dating history. 100% recovery guaranteed."
        </p>
      </div>
    </div>
  </aside>
</main>

<?php
require_once __DIR__ . "../../../../Templates/footer.php";
?>