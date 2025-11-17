<?php
$block   = get_block_start('statistics');
echo $block['html'];
$number  = $block['number'];
$h_tag   = $block['h-tag'] ?: 'h2';
$button_styles = 'btn '.$block['button-style'];

$stats = get_field('stats');
?>

<?php if (!empty($stats)): ?>
<div class="banner-statistics">
    <div class="container">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($stats as $stat): 
                $number = trim($stat['number'] ?? '');
                $label  = $stat['label'] ?? '';

                // Matches: optional leading sign (+, -, ±), the number (ints/decimals),
                // optional trailing symbol (+ or %). Tolerates spaces.
                $pattern = '/^\s*(?<prefix>[+\-±]?)\s*(?<num>\d+(?:[.,]\d+)?)\s*(?<suffix>[+%]?)\s*$/u';

                $prefix = $num = $suffix = '';

                if (preg_match($pattern, $number, $m)) {
                    $prefix = $m['prefix'] ?? '';
                    $num    = $m['num'] ?? '';
                    $suffix = $m['suffix'] ?? '';
                } else {
                    // Fallback: strip all digits into number, keep everything else as symbols
                    preg_match('/([\d.,]+)/', $number, $nm);
                    $num = $nm[1] ?? '';
                    $symbols = trim(str_replace($num, '', $number));
                    // Try to guess prefix/suffix from leftover symbols
                    if (preg_match('/^[+\-±]/u', $symbols)) {
                        $prefix = mb_substr($symbols, 0, 1);
                        $symbols = mb_substr($symbols, 1);
                    }
                    $suffix = trim($symbols);
                }
            ?>
            <div class="stat-container text-center text-white">
                <h3 class="stat">
                    <?php if ($prefix !== ''): ?>
                    <span class="symbol prefix"><?= htmlspecialchars($prefix, ENT_QUOTES, 'UTF-8') ?></span>
                    <?php endif; ?>

                    <span class="number" data-duration="1500"><?= htmlspecialchars($num, ENT_QUOTES, 'UTF-8') ?></span>

                    <?php if ($suffix !== ''): ?>
                    <span class="symbol suffix"><?= htmlspecialchars($suffix, ENT_QUOTES, 'UTF-8') ?></span>
                    <?php endif; ?>
                </h3>
                <?php if ($label !== ''): ?>
                <p class="label mt-2">
                    <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<?php echo get_block_end(); ?>