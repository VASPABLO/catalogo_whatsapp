
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('whatsapp_button').click();
    // document.getElementById('homeButton').click();
});
</script>

<a id="whatsapp_button" href="https://api.whatsapp.com/send?phone=<?php echo e(helper::appdata($storeinfo->id)->contact); ?>&text=<?php echo e($whmessage); ?>"></a>
<!--<a id="homeButton" href="<?php echo e(url('')); ?>"></a>-->
<?php /**PATH /home/u806400198/domains/web-vasquez.com/public_html/resources/views/front/ordersuccess2.blade.php ENDPATH**/ ?>