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
global $master_supl_arr, $master_filler_arr;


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
// include __DIR__ . "/_ga.php";
include __DIR__ . "/_libs-sup.php";
include __DIR__ . "/_ga-sup.php";
// print_rdie($master_matr_arr);


$bundle_kind = 'B';
if (isset($argv[1])) $bundle_kind = strtoupper(trim($argv[1]));


sup_get_unset_amust_master('bawang_putih');
sup_get_unset_amust_master('arang_bubuk');

if ($bundle_kind == 'A') {
  sup_get_set_amust_master('temulawak');

  sup_get_unset_amust_master('bkopra');
  sup_get_unset_amust_master('bsawit');
}
//--
elseif ($bundle_kind == 'B') {
  sup_get_set_amust_master('bkopra');
  sup_get_set_amust_master('bsawit');
  sup_get_set_amust_master('temulawak');
}


$pop_num = 100; // maximum agents in population
$max_gen = 100; // maximum generation loop
$max_gen_delta = 1;
$lowest_price = PHP_INT_MAX;

$main_pop = array();
$sel_pop = array();

// generate random agents
$main_pop = sup_ga_init_pop($pop_num);

sup_ga_main_loop($max_gen, $max_gen_delta, $main_pop, true, true);


print_rr($main_pop[0]);
