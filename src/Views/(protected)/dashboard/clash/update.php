<?php
$public = false;
require_once __DIR__ . "../../../../../Templates/header.php";
/**
 * @var array $clash
 * @var array $roaster
 * @var array $victim
 */
?>

<main class="min-h-screen bg-[#0d0d0d] text-white grid grid-cols-1 md:grid-cols-[280px_1fr] gap-6 font-mono items-start">

  <?php require_once __DIR__ . "../../../../../Templates/dashboard/sidebar.php"; ?>

  <section class="flex flex-col gap-6 pt-24 pb-8 mr-6 h-screen items-center justify-center font-mono">
    <?php require_once(__DIR__ . "/../../../../Templates/success.php") ?>

    <?php require_once(__DIR__ . "/../../../../Templates/errors.php") ?>

    <div class="max-w-lg w-full border-2 p-8 border-primary-light rounded-sm shadow-[4px_4px_0px_0px_#ff5167]">
      <h1 class="uppercase text-primary-light text-4xl italic font-bold">Edit a Clash</h1>
      <p class="text-accent text-sm uppercase">Document the destruction</p>

      <form class="mt-8" method="POST" action="/dashboard/clash/update">
        <input type="text" readonly hidden value="<?= $clash["clash_id"] ?>" required name="clash_id" />
        <div class="flex flex-col">
          <label class="uppercase text-xs text-primary-light" for="roaster_pseudo">Who cook?</label>
          <input type="text" class="border border-white text-primary-light p-4 focus-visible:outline-none" placeholder="@username" name="roaster_pseudo" id="roaster_pseudo" required
            value="<?php echo $_SESSION['old']['roaster_pseudo'] ?? $roaster["pseudo"] ? "@" . $roaster["pseudo"] : ''; ?>">
        </div>

        <div class="flex flex-col mt-4">
          <label class="uppercase text-xs text-primary-light" for="pseudo">Who got cooked?</label>
          <input type="text" class="border border-white text-primary-light p-4 focus-visible:outline-none" placeholder="@username" name="pseudo" id="pseudo" required
            value="<?php echo $_SESSION['old']['pseudo'] ?? $victim["pseudo"] ? "@" . $victim["pseudo"] : ''; ?>">
        </div>

        <div class="flex flex-col mt-4">
          <label class="uppercase text-xs text-primary-light" for="punchline">
            What was the burn?
          </label>
          <textarea class="border border-white text-primary-light p-4 focus-visible:outline-none min-h-[100px] max-h-[200px] overflow-auto resize-y" rows="3" id="punchline" name="punchline"
            placeholder="Tell the world how you ended their career..." required><?php echo $_SESSION['old']['punchline'] ?? $clash["punchline"] ?? ''; ?></textarea>
        </div>

        <button type="submit" class="btn-brutal-pink bg-primary-light! w-full h-15 uppercase cursor-pointer flex items-center justify-center hover:bg-accent! mt-8">
          Edit burn
        </button>
      </form>
    </div>
  </section>
</main>

<?php
unset($_SESSION['old']);
require_once __DIR__ . "../../../../../Templates/footer.php";
?>