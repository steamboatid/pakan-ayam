<?php

declare(strict_types=1);


define('TOO_SMALL_PERCENT', 5.0); // too small
define('TOO_BIG_PERCENT', 100 - TOO_SMALL_PERCENT); // too big

define('TOO_MANY_PARTS', 1000); // too many parts
define('TOO_FEW_PARTS', 1); // too few parts

define('SIMILAR_PERCENT_KARBO', 50); // similarity distance
define('SIMILAR_PERCENT_PROTEIN', 20); // similarity distance
define('SIMILAR_ABSOLUT', 5); // similarity distance
define('SIMILAR_KARBO_PROTEIN', 10); // similarity distance

define('MIN_DIST_MAT_PART', 0.5); // minimum distance between two agents in terms of material parts
define('MIN_GEN_LOOP', 300); // minimum gen_loop before stopping
define('MAX_PRICE_MAX_ALLOWANCE', 1000); // maximum price max allowance


// for suplemen
define('MIN_DIST_MAT_PORSI', 1); // minimum distance between two agents in terms of suplement porsi, grams
define('MIN_DIST_FITNESS', 1); // minimum difference on fitness
define('TOO_SMALL_GRAM_SUPL', 5); // too small gram for suplemen
