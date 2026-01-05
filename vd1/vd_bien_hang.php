<?php
    define("MAX_PHAN_TU", 50);

    if (defined("MAX_PHAN_TU")) {
        echo "MAX_PHAN_TU = " . MAX_PHAN_TU;
    } else {
        echo "MAX_PHAN_TU ko ton tai!";
    }