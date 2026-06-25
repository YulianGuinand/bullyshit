<?php
$public = false;
require_once __DIR__ . "../../../../Templates/header.php";

/**
 * @var array $user
 * @var array $stats
 * @var array $recentVictims
 * @var array $badges
 * @var array $myClashes
 * @var int $count
 */
?>

<main class="min-h-screen bg-[#0d0d0d] text-white grid grid-cols-1 md:grid-cols-[280px_1fr] xl:grid-cols-[280px_1fr_360px] gap-6 font-mono items-start">
  <?php require_once __DIR__ . "../../../../Templates/dashboard/sidebar.php"; ?>

  <section class="flex flex-col gap-6 pt-24 pb-8 px-6 md:px-0 md:pr-6 xl:pr-0">

    <!-- Profile Card -->
    <div class="border-2 border-pink-400 p-6 bg-[#121212] flex flex-col md:flex-row gap-6 items-center shadow-[4px_4px_0px_0px_#ff5167]">
      <div class="w-32 h-32 border-4 border-accent relative shrink-0">
        <span class="absolute -bottom-3 -right-3 bg-accent text-black text-[10px] font-black px-2 py-0.5 border border-black shadow-[2px_2px_0px_0px_#000]">LVL <?= $user['roast_score'] ?? '' ?></span>
        <img src="https://api.dicebear.com/7.x/pixel-art/svg?seed=<?= urlencode($user['pseudo'] ?? '') ?>" alt="Avatar" class="w-full h-full object-cover bg-black">
      </div>
      <div class="flex flex-col flex-1">
        <h1 class="text-3xl font-black italic uppercase tracking-widest text-white"><?= $user['pseudo'] ?? '' ?></h1>
        <div class="text-xs text-accent font-bold uppercase tracking-widest mt-1 mb-4">SAVAGE CLASS: PROFESSIONAL ROASTER</div>
        <div class="flex gap-4">
          <a href="/dashboard/settings" class="bg-pink-400 text-black font-black text-xs px-4 py-2 uppercase tracking-widest border border-black shadow-[2px_2px_0px_0px_#000] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_0px_#000] transition-all">EDIT PROFILE</a>
        </div>
      </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
      <div class="border-2 border-accent p-4 bg-black">
        <div class="text-[10px] text-accent uppercase font-bold tracking-widest mb-1">BURNS GIVEN</div>
        <div class="text-2xl font-black text-white"><?= number_format($stats['totalBurns'] ?? 0) ?></div>
      </div>
      <div class="border-2 border-accent p-4 bg-black">
        <div class="text-[10px] text-accent uppercase font-bold tracking-widest mb-1">RECEIVED</div>
        <div class="text-2xl font-black text-white"><?= number_format($stats['burnsReceived'] ?? 0) ?></div>
      </div>
      <div class="border-2 border-accent p-4 bg-black">
        <div class="text-[10px] text-accent uppercase font-bold tracking-widest mb-1">RATIO</div>
        <div class="text-2xl font-black text-white"><?= number_format($stats['ratio'] ?? 0, 2) ?></div>
      </div>
      <div class="border-2 border-pink-400 p-4 bg-black">
        <div class="text-[10px] text-pink-400 uppercase font-bold tracking-widest mb-1">GLOBAL RANK</div>
        <div class="text-2xl font-black text-white">#<?= number_format($stats['globalRank'] ?? 0) ?></div>
      </div>
    </div>

    <!-- MY SAVAGE HITS -->
    <div class="mt-4">
      <h2 class="text-lg font-black uppercase tracking-widest text-white flex items-center gap-2 mb-6">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-zinc-500">
          <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
          <path d="M3 3v5h5" />
          <path d="M12 7v5l4 2" />
        </svg>
        MY SAVAGE HITS
      </h2>

      <div class="flex flex-col gap-6">
        <?php foreach ($myClashes as $clash): ?>
          <article class="border-2 border-zinc-700 bg-[#121212] p-6 relative group">
            <span class="absolute top-0 right-0 bg-<?= rand(0, 1) ? 'accent' : 'pink-400' ?> text-black text-[10px] font-black px-2 py-0.5 uppercase border-b-2 border-l-2 border-black"><?= rand(0, 1) ? 'SAVAGE' : 'BRUTAL' ?></span>

            <div class="flex items-start gap-4 mb-4">
              <div class="w-12 h-12 border border-zinc-600 bg-black shrink-0">
                <img src="https://api.dicebear.com/7.x/pixel-art/svg?seed=<?= urlencode($clash['victim_pseudo']) ?>" class="w-full h-full">
              </div>
              <div>
                <div class="text-[10px] text-zinc-500 uppercase font-bold tracking-widest">Target: <span class="text-accent">@<?= $clash['victim_pseudo'] ?></span></div>
                <p class="text-sm md:text-base font-bold italic text-zinc-300 mt-2">
                  "<?= $clash['punchline'] ?>"
                </p>
              </div>
            </div>

            <div class="mt-6 flex flex-col gap-2">
              <div class="flex justify-between text-[10px] font-bold uppercase tracking-widest">
                <span class="text-zinc-500">Burn Intensity</span>
                <span class="text-white"><?= ((int)$clash['count'] / $count) * 100 ?>%</span>
              </div>
              <div class="w-full h-2 bg-zinc-800 border border-zinc-700">
                <div class="h-full bg-gradient-to-r from-accent to-pink-400" style="width: <?= ((int)$clash['count'] / $count) * 100 ?>%"></div>
              </div>
            </div>

            <div class="flex items-center justify-between mt-4 pt-4 border-t border-zinc-800 text-xs text-zinc-500 font-bold">
              <div class="flex gap-4">
                <span class="flex items-center gap-1 hover:text-pink-400 cursor-pointer transition-colors"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z" />
                  </svg> <?= $clash['count'] ?></span>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <aside class="fixed top-0 right-0 hidden h-screen xl:flex flex-col gap-6 border-l border-zinc-800 pt-20 xl:w-91">
    <div class="p-4 pr-6 space-y-6">
      <!-- RECENT VICTIMS -->
      <div>
        <h3 class="text-xs font-black uppercase text-accent tracking-widest mb-4">RECENT VICTIMS</h3>
        <div class="flex flex-col gap-2">
          <?php foreach ($recentVictims as $rv): ?>
            <div class="border border-zinc-800 p-2 flex items-center justify-between bg-black hover:border-zinc-600 transition-colors">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 border border-zinc-700 bg-[#121212]">
                  <img src="https://api.dicebear.com/7.x/pixel-art/svg?seed=<?= urlencode($rv['pseudo']) ?>" class="w-full h-full">
                </div>
                <span class="text-xs text-zinc-400 font-bold uppercase">@<?= $rv['pseudo'] ?></span>
              </div>
              <a href="/dashboard/clash/create?victim=@Yulian" class="bg-accent text-black text-[10px] font-black px-2 py-1 uppercase border border-black hover:bg-white transition-colors">COOK AGAIN</a>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </aside>
</main>

<?php
require_once __DIR__ . "../../../../Templates/footer.php";
?>