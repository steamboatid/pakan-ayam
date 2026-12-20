<?php

declare(strict_types=1);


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


/**
 * Check if target E:P ratio overlaps with physical ME and protein bounds.
 */
function check_good_ep()
{
  global $kkalkg_min, $kkalkg_max;
  global $protein_min, $protein_max;
  global $rasio_ep_min, $rasio_ep_max;

  if ($protein_min <= 0.0 || $protein_max <= 0.0) {
    print_rdie(array('feasible' => false, 'reason' => 'protein bounds must be > 0'));
  }

  $ep_min_fisik = $kkalkg_min / $protein_max;
  $ep_max_fisik = $kkalkg_max / $protein_min;

  $overlap_min = max($ep_min_fisik, $rasio_ep_min);
  $overlap_max = min($ep_max_fisik, $rasio_ep_max);
  $is_feasible = ($overlap_min <= $overlap_max);

  $rets = array(
    'feasible ep' => $is_feasible,
    'ep_min_fisik' => $ep_min_fisik,
    'ep_max_fisik' => $ep_max_fisik,
    'overlap_min' => $is_feasible ? $overlap_min : null,
    'overlap_max' => $is_feasible ? $overlap_max : null,
  );

  if (!$is_feasible) print_rdie($rets);
}


/**
 * Check whether fiber-to-protein bounds can overlap with fiber and protein bounds.
 */
function check_good_sp()
{
  global $serat_min, $serat_max;
  global $protein_min, $protein_max;
  global $rasio_sp_min, $rasio_sp_max;

  if ($protein_min <= 0.0 || $protein_max <= 0.0) {
    print_rdie(array('feasible' => false, 'reason' => 'protein bounds must be > 0'));
  }

  $sp_min_fisik = $serat_min / $protein_max;
  $sp_max_fisik = $serat_max / $protein_min;

  $overlap_min = max($sp_min_fisik, $rasio_sp_min);
  $overlap_max = min($sp_max_fisik, $rasio_sp_max);
  $is_feasible = ($overlap_min <= $overlap_max);

  $rets = array(
    'feasible sp' => $is_feasible,
    'sp_min_fisik' => $sp_min_fisik,
    'sp_max_fisik' => $sp_max_fisik,
    'overlap_min' => $is_feasible ? $overlap_min : null,
    'overlap_max' => $is_feasible ? $overlap_max : null,
  );
  // print_rdie($rets);

  if (!$is_feasible) print_rdie($rets);
}


/**
 * Check feasibility of Lemak:Karbo ratio against lemak and karbo bounds.
 */
function check_good_lk()
{
  global $lemak_min, $lemak_max;
  global $karbo_min, $karbo_max;
  global $rasio_lk_min, $rasio_lk_max;

  if ($karbo_min <= 0.0 || $karbo_max <= 0.0) {
    print_rdie(array('feasible' => false, 'reason' => 'karbo bounds must be > 0'));
  }

  $lk_min_fisik = $lemak_min / $karbo_max;
  $lk_max_fisik = $lemak_max / $karbo_min;

  $overlap_min = max($lk_min_fisik, $rasio_lk_min);
  $overlap_max = min($lk_max_fisik, $rasio_lk_max);
  $is_feasible = ($overlap_min <= $overlap_max);

  $rets = array(
    'feasible lk' => $is_feasible,
    'lk_min_fisik' => $lk_min_fisik,
    'lk_max_fisik' => $lk_max_fisik,
    'overlap_min' => $is_feasible ? $overlap_min : null,
    'overlap_max' => $is_feasible ? $overlap_max : null,
  );

  if (!$is_feasible) print_rdie($rets);
}


/**
 * Check feasibility of Energi Non-Protein:Protein ratio against ME and protein bounds.
 */
function check_good_enp()
{
  global $kkalkg_min, $kkalkg_max;
  global $protein_min, $protein_max;
  global $rasio_enp_min, $rasio_enp_max;

  if ($protein_min <= 0.0 || $protein_max <= 0.0) {
    print_rdie(array('feasible' => false, 'reason' => 'protein bounds must be > 0'));
  }

  $enp_min_fisik = (($kkalkg_min - ($protein_max * 40.0)) / $protein_max);
  $enp_max_fisik = (($kkalkg_max - ($protein_min * 40.0)) / $protein_min);

  $overlap_min = max($enp_min_fisik, $rasio_enp_min);
  $overlap_max = min($enp_max_fisik, $rasio_enp_max);
  $is_feasible = ($overlap_min <= $overlap_max);

  $rets = array(
    'feasible enp' => $is_feasible,
    'enp_min_fisik' => $enp_min_fisik,
    'enp_max_fisik' => $enp_max_fisik,
    'overlap_min' => $is_feasible ? $overlap_min : null,
    'overlap_max' => $is_feasible ? $overlap_max : null,
  );

  if (!$is_feasible) print_rdie($rets);
}


/**
 * Check feasibility of Serat:Energi ratio against serat and ME bounds.
 */
function check_good_se()
{
  global $serat_min, $serat_max;
  global $kkalkg_min, $kkalkg_max;
  global $rasio_se_min, $rasio_se_max;

  if ($kkalkg_min <= 0.0 || $kkalkg_max <= 0.0) {
    print_rdie(array('feasible' => false, 'reason' => 'kkalkg bounds must be > 0'));
  }

  $se_min_fisik = $serat_min / ($kkalkg_max / 1000.0);
  $se_max_fisik = $serat_max / ($kkalkg_min / 1000.0);

  $overlap_min = max($se_min_fisik, $rasio_se_min);
  $overlap_max = min($se_max_fisik, $rasio_se_max);
  $is_feasible = ($overlap_min <= $overlap_max);

  $rets = array(
    'feasible se' => $is_feasible,
    'se_min_fisik' => $se_min_fisik,
    'se_max_fisik' => $se_max_fisik,
    'overlap_min' => $is_feasible ? $overlap_min : null,
    'overlap_max' => $is_feasible ? $overlap_max : null,
  );

  if (!$is_feasible) print_rdie($rets);
}
