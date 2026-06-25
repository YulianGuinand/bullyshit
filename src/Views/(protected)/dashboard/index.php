<?php
$public = false;
require_once __DIR__ . "../../../../Templates/header.php";

/**
 * @var array $clashes
 * @var int $userCount
 * @var array $topSavages
 */
?>

<main class="min-h-screen bg-[#0d0d0d] text-white grid grid-cols-1 md:grid-cols-[280px_1fr] xl:grid-cols-[280px_1fr_360px] gap-6 font-mono items-start">

  <?php require_once __DIR__ . "../../../../Templates/dashboard/sidebar.php"; ?>

  <section class="flex flex-col gap-6 pt-24 pb-8 px-6 md:px-0 md:pr-6 xl:pr-0">

    <div class="flex flex-wrap gap-3 overflow-x-auto">
      <?php $filter = $_GET['filter'] ?? 'trending'; ?>
      <a href="/dashboard?filter=trending" class="<?= $filter === 'trending' ? 'bg-accent text-black font-bold px-4 py-1.5 uppercase text-xs tracking-wider border-2 border-black shadow-[2px_2px_0px_0px_#000]' : 'bg-transparent text-white border-2 border-zinc-700 px-4 py-1.5 uppercase text-xs tracking-wider hover:border-white transition-colors' ?>">Trending</a>
      <a href="/dashboard?filter=most_brutal" class="<?= $filter === 'most_brutal' ? 'bg-accent text-black font-bold px-4 py-1.5 uppercase text-xs tracking-wider border-2 border-black shadow-[2px_2px_0px_0px_#000]' : 'bg-transparent text-white border-2 border-zinc-700 px-4 py-1.5 uppercase text-xs tracking-wider hover:border-white transition-colors' ?>">Most Brutal</a>
    </div>

    <?php require_once(__DIR__ . "/../../../Templates/success.php") ?>

    <?php require_once(__DIR__ . "/../../../Templates/errors.php") ?>

    <?php foreach ($clashes as $clashe): ?>
      <?php $isMine = $clashe["roaster_id"] === $_SESSION["user"]["user_id"] ?>
      <article class="bg-black border-2 border-pink-300 rounded-sm shadow-[4px_4px_0px_0px_#ff5167] flex flex-col mx-auto w-full relative group">

        <div class="border-b-2 border-pink-300 p-4 flex items-center justify-between bg-[#121212]">
          <div class="flex items-center gap-2">
            <div class="w-8 h-8 bg-zinc-800 border border-zinc-600 rounded-sm overflow-hidden">
              <img src="https://api.dicebear.com/7.x/pixel-art/svg?seed=<?= $clashe['roaster_pseudo'] ?>" alt="Avatar" class="w-full h-full object-cover">
            </div>
            <span class="text-accent text-xs font-bold">@<?= $clashe['roaster_pseudo'] ?></span>
          </div>

          <span class="text-pink-300 font-black italic text-sm tracking-widest">VS</span>

          <div class="flex items-center gap-2">
            <span class="text-zinc-400 text-xs">@<?= $clashe['victim_pseudo'] ?></span>
            <div class="w-8 h-8 bg-zinc-800 border border-zinc-600 rounded-sm overflow-hidden">
              <img src="https://api.dicebear.com/7.x/pixel-art/svg?seed=<?= $clashe['victim_pseudo'] ?>" alt="Avatar" class="w-full h-full object-cover">
            </div>
          </div>
        </div>

        <div class="p-8 flex flex-col items-center justify-center text-center gap-4 min-h-[300px] bg-gradient-to-b from-black to-[#0a0a0a]">
          <span class="bg-accent text-black font-extrabold text-[10px] px-2 py-0.5 uppercase tracking-widest">Savage</span>
          <p class="text-xl md:text-2xl font-black uppercase tracking-tight leading-snug text-white max-w-lg">
            "<?= $clashe["punchline"] ?>"
          </p>
        </div>

        <div class="border-t-2 border-pink-300 p-4 bg-[#121212] flex flex-col gap-4">

          <div class="flex flex-col gap-2">
            <div class="flex justify-between text-xs font-bold">
              <span class="text-accent uppercase tracking-wider">Burn Intensity</span>
              <span class="text-pink-400"><?= ((int)$clashe['count'] / $userCount) * 100 ?>% FATAL</span>
            </div>

            <div class="grid grid-cols-10 gap-1 h-3">
              <?php $count = ((int)$clashe['count'] / $userCount) * 10 ?>
              <?php for ($i = 1; $i <= 10; $i++): ?>
                <?php if ($i <= $count): ?>
                  <div class="bg-accent border border-black"></div>
                <?php else: ?>
                  <div class="bg-zinc-800 border border-zinc-700"></div>
                <?php endif; ?>
              <?php endfor; ?>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-3 pt-2">

            <form action="/dashboard/clash/vote" method="POST" class="w-full">
              <input type="hidden" name="clash_id" value="<?= $clashe['clash_id'] ?>">
              <input type="hidden" name="vote_type" value="BURN">
              <button type="submit" class="w-full bg-accent text-black font-black uppercase text-xs py-3 tracking-widest flex items-center justify-center gap-2 border-2 border-black shadow-[3px_3px_0px_0px_#000] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_0px_#000] transition-all cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-flame">
                  <path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z" />
                </svg>
                <span>Burn It (<?= $clashe['burns'] ?? 0 ?>)</span>
              </button>
            </form>

            <form action="/dashboard/clash/vote" method="POST" class="w-full">
              <input type="hidden" name="clash_id" value="<?= $clashe['clash_id'] ?>">
              <input type="hidden" name="vote_type" value="BAND">
              <button type="submit" class="w-full bg-transparent text-zinc-400 font-bold uppercase text-xs py-3 tracking-widest flex items-center justify-center gap-2 border-2 border-zinc-800 hover:text-white hover:border-zinc-500 transition-colors cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-thumbs-down-icon lucide-thumbs-down">
                  <path d="M9 18.12 10 14H4.17a2 2 0 0 1-1.92-2.56l2.33-8A2 2 0 0 1 6.5 2H20a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-2.76a2 2 0 0 0-1.79 1.11L12 22a3.13 3.13 0 0 1-3-3.88Z" />
                  <path d="M17 14V2" />
                </svg>
                <span>Weak (<?= $clashe['bands'] ?? 0 ?>)</span>
              </button>
            </form>

          </div>
        </div>

        <?php if ($isMine): ?>
          <div class="absolute -right-3 -top-3 flex md:hidden md:group-hover:flex flex-row gap-2">
            <a href="/dashboard/clash/<?= $clashe["clash_id"] ?>" class="bg-accent text-surface p-1 aspect-square cursor-pointer">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-pencil-icon lucide-pencil">
                <path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                <path d="m15 5 4 4" />
              </svg>
            </a>
            <form class="bg-red-500" method="post" action="/dashboard/clash/delete">
              <input type="text" value="<?= $clashe['clash_id'] ?>" hidden readonly name="clash_id" />
              <button type="submit" class="p-1 flex items-center justify-center cursor-pointer aspect-square">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x-icon lucide-x">
                  <path d="M18 6 6 18" />
                  <path d="m6 6 12 12" />
                </svg>
              </button>
            </form>
          </div>
        <?php endif ?>
      </article>
    <?php endforeach ?>
  </section>

  <aside class="fixed top-0 right-0 hidden h-screen xl:flex flex-col gap-6 border-l border-zinc-800 pt-20 xl:w-91">

    <div class="p-4 pr-6 space-y-6">
      <div class="bg-black border-2 border-accent p-4 shadow-[4px_4px_0px_0px_#c5f400]">
        <h3 class="text-xs font-black uppercase text-zinc-400 tracking-wider mb-4">// PIT STATS</h3>
        <div class="space-y-3 font-bold text-xs">
          <div class="flex justify-between">
            <span class="text-zinc-500 uppercase">Clashes Today</span>
            <span class="text-accent"><?= number_format($pitStats['clashesToday'] ?? 0) ?></span>
          </div>
          <div class="flex justify-between">
            <span class="text-zinc-500 uppercase">Total Burns</span>
            <span class="text-pink-400"><?= number_format($pitStats['totalBurns'] ?? 0) ?></span>
          </div>
          <div class="flex justify-between">
            <span class="text-zinc-500 uppercase">Casualties</span>
            <span><?= number_format($pitStats['casualties'] ?? 0) ?></span>
          </div>
        </div>
      </div>

      <div class="bg-black border border-zinc-800 p-4 flex flex-col">
        <h3 class="text-xs font-black uppercase text-accent tracking-wider mb-4">// TOP SAVAGES</h3>

        <div class="flex flex-col gap-3 mb-4">
          <?php foreach ($topSavages as $index => $savage): ?>
            <div class="group flex items-center justify-between <?= $index < count($topSavages) - 1 ? 'border-b border-zinc-900 pb-2' : 'pb-2' ?> hover:bg-accent">
              <div class="flex items-center gap-3">
                <span class="text-xs text-zinc-600 font-bold italic"><?= str_pad($index + 1, 2, '0', STR_PAD_LEFT) ?></span>
                <div class="w-6 h-6 bg-zinc-800 border border-zinc-700 rounded-sm">
                  <img src="https://api.dicebear.com/7.x/pixel-art/svg?seed=<?= urlencode($savage['pseudo']) ?>" alt="Avatar" class="w-full h-full object-cover">
                </div>
                <div class="flex flex-col">
                  <span class="text-xs font-bold text-white group-hover:text-surface"><?= $savage['pseudo'] ?></span>
                  <span class="text-[10px] text-zinc-500">RATIO: <?= number_format($savage['ratio'], 2) ?></span>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <a href="/hall-of-shame" class="w-full border text-center border-zinc-700 py-2 text-xs uppercase hover:bg-zinc-900 transition-colors">
          View All
        </a>
      </div>
    </div>


  </aside>
</main>

<?php
require_once __DIR__ . "../../../../Templates/footer.php";
?>