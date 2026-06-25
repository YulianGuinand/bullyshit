<?php if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])): ?>
  <div class="w-full max-w-md bg-black border-2 border-primary rounded-sm p-4 mb-6 shadow-[4px_4px_0px_0px_#ff5167]">
    <div class="font-mono text-xs text-primary font-bold uppercase tracking-wider mb-2">[ ERROR LOG ]</div>
    <ul class="font-mono text-xs text-primary-light flex flex-col gap-1.5">
      <?php foreach ($_SESSION['errors'] as $error): ?>
        <li><?php echo $error; ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
  <?php
  unset($_SESSION['errors']);
  ?>
<?php endif; ?>