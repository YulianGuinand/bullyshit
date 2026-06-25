<?php if (isset($_SESSION['success']) && !empty($_SESSION['success'])): ?>
  <div class="w-full max-w-md bg-black border-2 border-accent rounded-sm p-4 mb-6 shadow-[4px_4px_0px_0px_#c5f400]">
    <div class="font-mono text-xs text-accent font-bold uppercase tracking-wider mb-2">[ SUCCESS LOG ]</div>
    <ul class="font-mono text-xs text-white flex flex-col gap-1.5">
      <?php
      if (is_array($_SESSION['success'])):
        foreach ($_SESSION['success'] as $success): ?>
          <li><?php echo $success; ?></li>
        <?php endforeach;
      else: ?>
        <li><?php echo $_SESSION['success']; ?></li>
      <?php endif; ?>
    </ul>
  </div>
  <?php
  unset($_SESSION['success']);
  ?>
<?php endif; ?>