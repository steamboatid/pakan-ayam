<?php

declare(strict_types=1);


// ------------------------------------------------------------------------
//
// INI UNTUK BABI
//
// ------------------------------------------------------------------------

global $target_fam, $target_age;
global $master_matr_arr;
global $main_pop, $sel_pop;
global $protein_min, $protein_max, $karbo_min, $karbo_max, $price_max, $kkalkg_min;
global $lemak_max, $serat_max;
global $susu_max, $roti_max, $khijau_max;
global $def_mix_cap, $suplemen_price_per_kg_mix, $suplemen_price_per_mix;
global $min_price_agent, $cheap_agents, $best_agents;
global $lowest_price;
global $suplemen_gram_tot, $sup_hpp_per_gram, $sup_hpp_noongkir_per_kg;
global $ori_master_supl_arr, $master_supl_arr;


//
$target_fam = 'BABI';

// babi: starter, grower, finisher, bunting, nyusui
// ayam: starter, finisher
$target_age = 'finisher';

// used by suplemen
$suplemen_price_per_kg_mix = 0;
$suplemen_price_per_mix = 0;
$def_mix_cap = 100; // 100 kg mixing cap
$price_max = 17000; // set this high at first, then will be adjusted by GA

$min_price_agent = null;
$cheap_agents = array();
$best_agents = array();


include __DIR__ . "/_random.php";
include __DIR__ . "/_consts.php";
include __DIR__ . "/_libs.php";
include __DIR__ . "/_data.php";
include __DIR__ . "/_mirip.php";
include __DIR__ . "/_suplemen.php";
include __DIR__ . "/_ga.php";
include __DIR__ . "/_libs-sup.php";
// print_rdie($master_matr_arr);


/*
print_rr(
  array(
    'suplemen_price_per_kg_mix' => $suplemen_price_per_kg_mix,
    'sum_price_per_mix' => $suplemen_price_per_mix,
    'def_mix_cap' => $def_mix_cap,
    'sup_gram_tot' => $suplemen_gram_tot,
    'sup_hpp_per_gram' => $sup_hpp_per_gram,
    'sup_hpp_per_kg' => $sup_hpp_noongkir_per_kg,
  )
);
//*/

// sup_klas_A_old();

// $super_ZA = sup_compute(28, array('bkopra', 'bsawit'));
// $super_ZD = sup_compute(28, array('bawang_putih', 'arang_bubuk'));
// $super_ZE = sup_compute(28, array('vanilla_flavor'));

// $dest_weight_sup_kg = 30;
// $skip_sups_A = array('bkopra', 'bsawit', 'vanilla_flavor');
// $skip_sups_B = array('vanilla_flavor', 'bawang_putih', 'arang_bubuk');
// $super_A = sup_compute($dest_weight_sup_kg, $skip_sups_A);
// $super_B = sup_compute($dest_weight_sup_kg, $skip_sups_B);

// print_rr(array(
//   'super A' => $super_A,
//   'super B' => $super_B,
//   // 'super D' => $super_D,
//   // 'super E' => $super_E,
// ));


// echo "\n\n --- Minimum order: $dest_weight_sup_kg KG \n";
// printf("Super A: %s /kg \n", number_format($super_A, 0, ',', '.'));
// printf("Super B: %s /kg \n", number_format($super_B, 0, ',', '.'));

sup_print(10);
sup_print(30);
sup_print(50);
// sup_print(100);
