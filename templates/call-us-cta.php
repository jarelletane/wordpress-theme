<?php
$show_call_now_cta = get_field('show_call_now_cta');
if($show_call_now_cta):
?>
<div class="bg-accent py-7">
    <div class="container flex flex-col lg:flex-row justify-center items-center">
        <h3 class="text-brand">Call Now For a Free Quote</h3>
        <?php echo get_phone_link(true, true, null, 'btn btn-brand mt-5 lg:mt-0 lg:ms-10'); ?>
    </div>
</div>
<?php endif; ?>