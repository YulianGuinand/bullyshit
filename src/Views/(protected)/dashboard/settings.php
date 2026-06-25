<?php
$public = false;
require_once __DIR__ . "../../../../Templates/header.php";

$user = $_SESSION['user'];
?>

<main class="min-h-screen bg-[#0d0d0d] text-white grid grid-cols-1 md:grid-cols-[280px_1fr] gap-6 font-mono items-start">
  <?php require_once __DIR__ . "../../../../Templates/dashboard/sidebar.php"; ?>

  <section class="flex flex-col gap-6 pt-24 pb-8 px-6 md:px-0 md:pr-6 xl:pr-0 max-w-2xl">
    <h1 class="text-xl font-black tracking-widest uppercase text-white mb-6 border-b border-zinc-800 pb-4">Settings</h1>

    <?php require_once(__DIR__ . "/../../../Templates/success.php") ?>
    <?php require_once(__DIR__ . "/../../../Templates/errors.php") ?>

    <form action="/dashboard/settings" method="POST" class="bg-[#121212] border-2 border-accent p-6 shadow-[4px_4px_0px_0px_#c5f400]">
      <div class="flex flex-col gap-4">

        <div class="flex flex-col gap-2">
          <label class="text-xs font-bold uppercase text-accent tracking-widest">Pseudo</label>
          <input type="text" name="pseudo" value="<?= "@" . $user['pseudo'] ?? '' ?>" class="bg-black border border-zinc-700 text-white p-3 focus:border-accent outline-none font-sans" required placeholder="@Exemple">
        </div>

        <div class="flex flex-col gap-2">
          <label class="text-xs font-bold uppercase text-accent tracking-widest">Email Address</label>
          <input type="email" name="email" value="<?= $user['email'] ?? '' ?>" class="bg-black border border-zinc-700 text-white p-3 focus:border-accent outline-none font-sans" required>
        </div>

        <div class="flex flex-col gap-2">
          <label class="text-xs font-bold uppercase text-accent tracking-widest">New Password (leave blank to keep current)</label>
          <input type="password" name="password" placeholder="******" class="bg-black border border-zinc-700 text-white p-3 focus:border-accent outline-none font-sans">
        </div>

        <button type="submit" class="mt-4 bg-accent text-black font-black uppercase text-sm py-3 tracking-widest border-2 border-black shadow-[3px_3px_0px_0px_#000] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_0px_#000] transition-all cursor-pointer">
          SAVE CHANGES
        </button>
      </div>
    </form>
  </section>
</main>

<?php
require_once __DIR__ . "../../../../Templates/footer.php";
?>