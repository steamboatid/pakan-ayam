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
global $def_mix_cap, $suplemen_price_per_kg_mix, $suplemen_price_per_mix;
global $min_price_agent, $cheap_agents, $best_agents;
global $lowest_price;

global $kkalkg_min, $kkalkg_max;
global $protein_min, $protein_max;
global $rasio_ep_min, $rasio_ep_max;

global $serat_min, $serat_max;
global $protein_min, $protein_max;
global $rasio_sp_min, $rasio_sp_max;

global $lemak_min, $lemak_max;
global $karbo_min, $karbo_max;
global $rasio_lk_min, $rasio_lk_max;

global $kkalkg_min, $kkalkg_max;
global $protein_min, $protein_max;
global $rasio_enp_min, $rasio_enp_max;

global $serat_min, $serat_max;
global $kkalkg_min, $kkalkg_max;
global $rasio_se_min, $rasio_se_max;

// for rasio & weights
global $ep_ref, $sp_ref, $lk_ref, $enp_ref, $se_ref;
global $w_ep, $w_sp, $w_lk, $w_enp, $w_se;


//
$target_fam = 'AYAM';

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
include __DIR__ . "/_libs-rasio.php";
include __DIR__ . "/_data.php";
include __DIR__ . "/_mirip.php";
include __DIR__ . "/_suplemen.php";
include __DIR__ . "/_ga.php";
// print_rdie($master_matr_arr);

// print_rdie($argv);
$target_age = 'finisher';
if (isset($argv[1])) $target_age = strtolower($argv[1]);

$protein_min = 0;
$protein_max = 0;
$karbo_min = 0;
$karbo_max = 0;
$lemak_max = 9; // 7-8
$serat_max = 7; // 5-6
$kkalkg_min = 2600; // babi=3000, ayam=2600
$kkalkg_max = 2900; // babi=3300, ayam=3000

// rasio kkal_kg / protein
$rasio_ep_min = 150;
$rasio_ep_max = 180;

// rasio serat / protein
$rasio_sp_min = 0.25;
$rasio_sp_max = 0.45;

// rasio lemak / karbo
$rasio_lk_min = 0.06;
$rasio_lk_max = 0.12;

// rasio enp / protein
$rasio_enp_min = 110;
$rasio_enp_max = 210;

// rasio serat / energi kkalg/1000
$rasio_se_min = 1.5;
$rasio_se_max = 2.5;

// Reference centers (tune per species/phase).
$ep_ref = 165;
$sp_ref = 0.35;
$lk_ref = 0.09;
$enp_ref = 160;
$se_ref = 2;

// Weights per character.
$w_ep = 0.25;
$w_sp = 0.20;
$w_lk = 0.15;
$w_enp = 0.25;
$w_se = 0.15;



// not used materials
unset($master_matr_arr['tbsawit']);  // sharp kernels
unset($master_matr_arr['tsawit']);  // sharp kernels
unset($master_matr_arr['ampkelapa']);  // lemak too much
unset($master_matr_arr['sbmsapuan']);  // kerikil kecil

unset($master_matr_arr['trajukerang']); // masuk suplemen
unset($master_matr_arr['tkangkung']); // masuk suplemen

unset($master_matr_arr['gamblong']); // mamel
unset($master_matr_arr['tkanola']); // no supplier


//----- FOR BABI, FOR CHEAP VARIAN, PLEASE COMMENT BELOW
//----- FOR AYAM, PLEASE COMMENT BELOW
// unset($master_matr_arr['dedak']);
// unset($master_matr_arr['karak']);
// unset($master_matr_arr['kebi']);
// unset($master_matr_arr['susureject']);
// unset($master_matr_arr['tampkedelai']);
// unset($master_matr_arr['tcgf']);
// unset($master_matr_arr['troti']);
// unset($master_matr_arr['tbkopra']);
// unset($master_matr_arr['gamblong']);
// unset($master_matr_arr['tonggok']);


//----- NEW LIMIT FOR BABI & AYAM BURAS PEDAGING
mod_material_max_min_perc('tgaplek', 99);
mod_material_max_min_perc('gamblong', 99);
mod_material_max_min_perc('tonggok', 99);
mod_material_max_min_perc('tkedelai', 15); // mahal
mod_material_max_min_perc('tampkedelai', 15); // batasi ketat karena kadar garam tinggi, 15% max
mod_material_max_min_perc('tbkopra', 25);
mod_material_max_min_perc('jagung', 25, 1);
mod_material_max_min_perc('tcgf', 99, 1);

mod_material_max_min_perc('tikan27', 15);
mod_material_max_min_perc('tikan50', 15);
mod_material_max_min_perc('tikan60', 15);



if ($target_age == 'starter') {
  $protein_min = 17.9;
  $protein_max = 21;
  $karbo_min = 50;
  $karbo_max = 100;
  // $lemak_max = 8;
  $serat_max = 6;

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
//--
elseif ($target_age == 'telur' || $target_age == 'layer') {
  $protein_min = 16; // min=15
  $protein_max = 18; // max=17
  $karbo_min = 30; // 60-65
  $karbo_max = 51;
  // $lemak_max = 7;
  $serat_max = 7;
  // $price_max = 6500;
  $kkalkg_min = 2400; // khusus layer
  $kkalkg_max = 2700; // khusus layer

  // not used materials
  unset($master_matr_arr['crum591']);
  unset($master_matr_arr['crum592']); // using cp112
  unset($master_matr_arr['cp112']);
  //

  mod_material_amust_max_min_perc('jagung', 15, 10);
  mod_material_max_min_perc('tcgf', 99, 10);

  mod_material_max_min_perc('tikan27', 10);
  mod_material_max_min_perc('tikan50', 10);
  mod_material_max_min_perc('tikan60', 10);

  mod_material_max_min_perc('tkedelai', 10);
  mod_material_max_min_perc('mbmlokal', 10);
  mod_material_max_min_perc('sbmbkk', 10);
  mod_material_max_min_perc('dedak', 5);
}
//--
elseif ($target_age == 'konsfin' || $target_age == 'konfin' || $target_age == 'kon') {
  $protein_min = 37;
  $protein_max = 50;
  $karbo_min = 2; // 60-65
  $karbo_max = 30;
  // $lemak_max = 9;
  $serat_max = 8;
  // $price_max = 6500;

  // not used materials
  unset($master_matr_arr['crum591']);
  unset($master_matr_arr['crum592']); // using cp112
  unset($master_matr_arr['cp112']);
  //

  mod_material_max_min_perc('tikan27', 30);
  mod_material_max_min_perc('tikan50', 30);
  mod_material_max_min_perc('tikan60', 30);
}

if ($protein_min < 1 || $protein_max < 1 || $karbo_min < 1 || $karbo_max < 1)
  print_rdie(array(
    "FATAL ERROR: \$target_age $target_age",
    "$protein_min < 1 || $protein_max < 1 || $karbo_min < 1 || $karbo_max < 1"
  ));


// check rasio
check_good_ep();
check_good_sp();
check_good_lk();
check_good_enp();
check_good_se();


$pop_num = 50; // maximum agents in population
$max_gen = 100; // maximum generation loop
$max_gen_delta = 1;
$lowest_price = PHP_INT_MAX;

$main_pop = array();
$sel_pop = array();

// generate random agents
$main_pop = ga_init_pop($pop_num);


ga_main_loop($max_gen, $max_gen_delta, $main_pop, true, true);

// reloop using cheap agents
$tmp_pop = $cheap_agents;
if (!empty($tmp_pop)) ga_merge_main_population($tmp_pop, $best_agents, false);
else $tmp_pop = $best_agents;

if (count($tmp_pop) < 5) {
  // setup worst agent
  $last_idx = array_key_last($main_pop);
  $tmp_pop[] = $main_pop[$last_idx];

  $abest_pop = array_slice($main_pop, 0, 5);
  if (!empty($tmp_pop)) ga_merge_main_population($tmp_pop, $abest_pop, false);
}
// print_rdie(array('best' => count($best_agents), 'cheap' => count($cheap_agents), 'tmp' => count($tmp_pop)));


if (count($tmp_pop) >= 5) {
  $price_max += 1000;
  $main_pop = $tmp_pop;
  ga_main_loop($max_gen * 2, $max_gen_delta, $main_pop, true, true);
}



echo "\n";
// print_rr($main_pop[1]);
print_rr($main_pop[0]);

echo "\n\n--- TARGET: $target_fam $target_age ";
ga_print_pop($main_pop, 5);
// if (!empty($cheap_agents)) ga_print_pop($cheap_agents, 3);
// ga_print_agent($main_pop[1]);
// ga_print_agent($main_pop[0]);

$best_params = ga_best_params($main_pop);
$bp_good_count = $best_params['good_count'];

echo "\n\n--- TARGET: $target_fam $target_age \tgood=$bp_good_count \n";
