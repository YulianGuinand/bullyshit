<?php
$pageTitle = "Sign-Up - BULLYSHIT";
$public = true;
require_once __DIR__ . '/../../Templates/header.php';
?>

<section class="px-4 gap-8">
  <div class="container mx-auto h-screen flex flex-col items-center justify-center">

    <?php require_once(__DIR__ . "/../../Templates/success.php") ?>

    <?php require_once(__DIR__ . "/../../Templates/errors.php") ?>

    <div class="border border-white p-6 w-full max-w-lg space-y-5 bg-white/5 font-mono">
      <div>
        <h1 class="uppercase text-accent font-bold text-3xl italic">Enlist in the Pit.</h1>
        <p class="text-primary-light">Choose your alias. No softies allowed.</p>
      </div>

      <form class="space-y-4" action="/sign-up" method="POSt">
        <div class="space-y-1 flex flex-col">
          <label class="text-primary-light uppercase text-sm" for="pseudo">Roast Alias</label>
          <input name="pseudo" type="text" min="3" placeholder="e.g. BurnMaster69" id="pseudo" class="border border-white p-2 
          bg-white/15 outline-none focus-visible:border-primary-light text-primary-light" required value="<?php echo $_SESSION['old']['pseudo'] ?? ''; ?>">
        </div>
        <div class="space-y-1 flex flex-col">
          <label class="text-primary-light uppercase text-sm" for="email">Email Address</label>
          <input name="email" type="email" placeholder="you@roast.me" id="email" class="border border-white p-2 
          bg-white/15 outline-none focus-visible:border-primary-light text-primary-light" required value="<?php echo $_SESSION['old']['email'] ?? ''; ?>">
        </div>

        <div class="flex flex-row gap-4">
          <div class="space-y-1 flex flex-col w-full">
            <label class="text-primary-light uppercase text-sm" for="password">Password</label>
            <input name="password" type="password" placeholder="....." id="password" class="border border-white p-2 
          bg-white/15 outline-none focus-visible:border-primary-light text-primary-light" required value="<?php echo $_SESSION['old']['password'] ?? ''; ?>">
          </div>
          <div class="space-y-1 flex flex-col w-full">
            <label class="text-primary-light uppercase text-sm" for="confirm">Confirm</label>
            <input name="confirm" type="password" placeholder="....." id="confirm" class="border border-white p-2 
          bg-white/15 outline-none focus-visible:border-primary-light text-primary-light" required value="<?php echo $_SESSION['old']['confirm'] ?? ''; ?>">
          </div>
        </div>

        <button type="submit" class="btn-brutal-accent px-6 py-3 text-xl uppercase flex flex-row gap-2 w-full items-center justify-center">
          Join the carnage
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-flame-icon lucide-flame">
            <path d="M12 3q1 4 4 6.5t3 5.5a1 1 0 0 1-14 0 5 5 0 0 1 1-3 1 1 0 0 0 5 0c0-2-1.5-3-1.5-5q0-2 2.5-4" />
          </svg>
        </button>

        <div class="flex flex-row gap-2 text-primary-light text-xs items-center justify-center mt-14">
          <p>
            Already a Roaster?
          </p>
          <a href="/sign-in" class="underline">Sign in here</a>
        </div>
      </form>
    </div>
  </div>
</section>

<?php
unset($_SESSION['old']);
require_once __DIR__ . '/../../Templates/footer.php';
?>