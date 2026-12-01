<?php

declare(strict_types=1);


// ------------------------------------------------------------------------
//
// INI UNTUK AYAM
//
// ------------------------------------------------------------------------

global $target_fam, $target_age;
global $master_matr_arr;
global $main_pop, $sel_pop;
global $protein_min, $protein_max, $karbo_min, $karbo_max, $price_max, $kkalkg_min;
global $lemak_max, $serat_max;
global $susu_max, $roti_max, $khijau_max;
global $def_mix_cap, $suplemen_price_per_kg, $suplemen_price_per_mix;
global $min_price_agent, $cheap_agents, $best_agents;
global $lowest_price;


//
$target_fam = 'AYAM';

// babi: starter, grower, finisher, bunting, nyusui
// ayam: starter, finisher
$target_age = 'finisher';

// used by suplemen
$suplemen_price_per_kg = 0;
$suplemen_price_per_mix = 0;
$def_mix_cap = 100; // 100 kg mixing cap
$price_max = 17000;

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
// print_rdie($master_matr_arr);

// print_rdie($argv);
if (isset($argv[1])) $target_age = strtolower($argv[1]);

$protein_min = 0;
$protein_max = 0;
$karbo_min = 0;
$karbo_max = 0;
$lemak_max = 9; // 7-8
$serat_max = 7; // 5-6
$kkalkg_min = 3200;


// not used materials
unset($master_matr_arr['tbsawit']);  // sharp kernels
unset($master_matr_arr['tsawit']);  // sharp kernels
unset($master_matr_arr['ampkelapa']);  // lemak too much

unset($master_matr_arr['trajukerang']); // masuk suplemen
unset($master_matr_arr['tkangkung']); // masuk suplemen


//----- FOR BABI, FOR CHEAP VARIAN, PLEASE COMMENT BELOW
//----- FOR AYAM, PLEASE COMMENT BELOW
// unset($master_matr_arr['dedak']);
// unset($master_matr_arr['karak']);
// unset($master_matr_arr['kebi']);
// unset($master_matr_arr['susureject']);
// unset($master_matr_arr['tampkedelai']);
// unset($master_matr_arr['tcgf']);
// unset($master_matr_arr['troti']);

// unset($master_matr_arr['sbmsapuan']);
// unset($master_matr_arr['tbkopra']);

//----- FOR BABI
//----- FOR AYAM, PLEASE COMMENT BELOW
// unset($master_matr_arr['gamblong']);


//----- NEW LIMIT FOR AYAM BURAS PEDAGING
mod_material_max_min_perc('tgaplek', 99);
mod_material_max_min_perc('gamblong', 99);
mod_material_max_min_perc('tkedelai', 50);
mod_material_max_min_perc('tampkedelai', 15); // batasi ketat karena kadar garam tinggi, 15% max
mod_material_max_min_perc('tbkopra', 25);
mod_material_max_min_perc('jagung', 15, 5);

mod_material_max_min_perc('tikan27', 15);
mod_material_max_min_perc('tikan50', 15);
mod_material_max_min_perc('tikan60', 15);



if ($target_age == 'starter') {
  $protein_min = 17.9;
  $protein_max = 21;
  $karbo_min = 50;
  $karbo_max = 100;
  $lemak_max = 8;
  $serat_max = 5;
  // $price_max = 9000;
  // $kkalkg_min = 2900;

  // mod material
  // mod_material_max_min_perc('sbmsapuan', 60);
  // mod_material_max_min_perc('tbkopra', 60);

  // mod_material_max_min_perc('tgaplek', 50);
  // mod_material_max_min_perc('gamblong', 50);
  // mod_material_max_min_perc('tkedelai', 30);

  // not used materials
  unset($master_matr_arr['crum591']);
  unset($master_matr_arr['crum592']);
  unset($master_matr_arr['cp112']);

  // bahan serat tinggi, jangan untuk starter
  // unset($master_matr_arr['bekatul']); // bekatul, dedak, kebi are OK at low percent, 20
  // unset($master_matr_arr['dedak']);
  // unset($master_matr_arr['kebi']);
  // unset($master_matr_arr['mbmlokal']); // mbm is OK
  // unset($master_matr_arr['sbmsapuan']);
  // unset($master_matr_arr['tampkedelai']);
  // unset($master_matr_arr['tbkopra']);
  // unset($master_matr_arr['tgaplek']); // tgaplek, gamblong are OK
  // unset($master_matr_arr['gamblong']); // tgaplek, gamblong are OK
  // unset($master_matr_arr['tkedelai']); // kedelai is OK
  //

}
//--
elseif ($target_age == 'finisher') {
  // usia 4-16/24 minggu
  $protein_min = 15; // min=15
  $protein_max = 20; // max=17
  $karbo_min = 55; // 60-65
  $karbo_max = 70;
  // $lemak_max = 7;
  // $serat_max = 6;
  // $price_max = 6500;

  // not used materials
  unset($master_matr_arr['crum591']);
  unset($master_matr_arr['crum592']); // using cp112
  unset($master_matr_arr['cp112']);
  //

}
if ($protein_min < 1 || $protein_max < 1 || $karbo_min < 1 || $karbo_max < 1) print_rdie("FATAL ERROR: \$target_age $target_age");




$pop_num = 50; // maximum agents in population
$max_gen = 100; // maximum generation loop
// $max_gen_delta = (int) round($max_gen * .01);
$max_gen_delta = 1;
$lowest_price = PHP_INT_MAX;

$main_pop = array();
$sel_pop = array();

// generate random agents
$main_pop = ga_init_pop($pop_num);

// sort ascending, lowest fitness at front
ga_sort_population($main_pop);


ga_main_loop($max_gen, $max_gen_delta, $main_pop, true, true);

// reloop using cheap agents
$tmp_pop = $cheap_agents;
if (!empty($tmp_pop)) ga_merge_main_population($tmp_pop, $best_agents, false);
else $tmp_pop = $best_agents;

if (count($tmp_pop) < 5) {
  ga_sort_population($main_pop);
  $abest_pop = array_slice($main_pop, 0, 10);
  if (!empty($tmp_pop)) ga_merge_main_population($tmp_pop, $abest_pop, false);
}
// print_rdie(array('best' => count($best_agents), 'cheap' => count($cheap_agents), 'tmp' => count($tmp_pop)));


if (count($tmp_pop) >= 5) {
  $price_max += 1000;
  $main_pop = $tmp_pop;
  ga_sort_population($main_pop);
  ga_main_loop($max_gen * 2, $max_gen_delta, $main_pop, true, true);
}



echo "\n";
// print_r($main_pop[1]);
print_r($main_pop[0]);

echo "\n\n--- TARGET: $target_fam $target_age ";
ga_print_pop($main_pop, 5);
// if (!empty($cheap_agents)) ga_print_pop($cheap_agents, 3);
// ga_print_agent($main_pop[1]);
// ga_print_agent($main_pop[0]);

$best_params = ga_best_params($main_pop);
$bp_good_count = $best_params['good_count'];

echo "\n\n--- TARGET: $target_fam $target_age \tgood=$bp_good_count \n";
