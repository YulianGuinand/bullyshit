<?php
$navLinks = [
  ["label" => "The Pit", "url" => "/dashboard"],
  ["label" => "Hall of Shame", "url" => "/dashboard/hall-of-shame"],
  ["label" => "My Burns", "url" => "/dashboard/my-burns"],
  ["label" => "Settings", "url" => "/dashboard/settings"],
];

$currentUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
?>

<button
  id="sidebar-toggle-open"
  class="md:hidden fixed top-4 z-40 bg-accent text-black p-3 border-2 border-black shadow-[2px_2px_0px_0px_#000] font-mono text-xs uppercase font-bold tracking-wider cursor-pointer">
  [ Open Menu ]
</button>

<aside
  id="sidebar"
  class="fixed inset-y-0 left-0 h-full md:h-[100vh] w-72 bg-[#0d0d0d] border-r-2 border-r-primary-light pt-20 flex flex-col -translate-x-full md:translate-x-0 transition-transform duration-200 shrink-0 md:sticky md:top-0 z-0 px-4">

  <div class="flex justify-end md:hidden mb-4 mr-4">
    <button id="sidebar-toggle-close" class="text-xs font-mono border border-zinc-700 px-3 py-1 text-zinc-400 hover:text-white uppercase cursor-pointer">
      [ Close X ]
    </button>
  </div>

  <div class="ml-4 md:ml-0 my-2 md:my-4 p-4 font-mono border border-white shrink-0">
    <p class="text-accent font-bold">
      @<?= $_SESSION["user"]["pseudo"] ?? 'Savage_User' ?>
    </p>
  </div>

  <nav class="overflow-y-auto">
    <ul class="ml-4 md:ml-0 my-4 font-mono space-y-2">
      <?php foreach ($navLinks as $item): ?>
        <?php $isActive = ($currentUri === $item['url']) ?>
        <li class="flex hover:text-surface hover:bg-accent <?= $isActive ? "bg-accent text-surface" : "" ?>">
          <a href="<?= $item['url'] ?>" class="text-lg uppercase font-semibold w-full py-2 px-4">
            <?= $item['label'] ?>
          </a>
        </li>
      <?php endforeach ?>
    </ul>
  </nav>

  <div class="mt-auto flex flex-col gap-6 shrink-0 pb-4">
    <div class="ml-4 md:ml-0">
      <a href="/dashboard/clash/create" class="btn-brutal-pink bg-primary-light! w-full h-15 uppercase cursor-pointer flex items-center justify-center">
        Log a roast
      </a>
    </div>

    <form action="/log-out" method="POST" class="ml-6 md:ml-4 pb-0">
      <button type="submit" class="font-mono cursor-pointer text-xs uppercase flex flex-row items-center gap-2 hover:text-primary transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-log-out">
          <path d="m16 17 5-5-5-5" />
          <path d="M21 12H9" />
          <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
        </svg>
        Log Out
      </button>
    </form>
  </div>
</aside>

<div id="sidebar-overlay" class="fixed inset-0 bg-black/60 backdrop-blur-xs z-10 hidden md:hidden"></div>

<script>
  document.addEventListener("DOMContentLoaded", () => {
    const sidebar = document.getElementById("sidebar");
    const openBtn = document.getElementById("sidebar-toggle-open");
    const closeBtn = document.getElementById("sidebar-toggle-close");
    const overlay = document.getElementById("sidebar-overlay");

    function toggleSidebar() {
      sidebar.classList.toggle("-translate-x-full");
      overlay.classList.toggle("hidden");
      sidebar.classList.toggle("z-50")
    }

    openBtn.addEventListener("click", toggleSidebar);
    closeBtn.addEventListener("click", toggleSidebar);
    overlay.addEventListener("click", toggleSidebar);
  });
</script>