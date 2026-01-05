<?php
$n = 6;
?>
<table border="1">
    <tr>
        <td colspan="10">Bảng cửu chương</td>
    </tr>
    <?php for ($i = 1; $i <= $n; $i++) { ?>
        <tr>
            <?php for ($j = 1; $j <= 10; $j++) { ?>
                <td><?php echo "$i x $j = " . ($i * $j); ?></td>
            <?php } ?>
        </tr>
    <?php } ?>
</table>
