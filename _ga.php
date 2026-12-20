<?php

declare(strict_types=1);


// function ga_is_good_agent_single(array $aagent): bool
// {
//   global $protein_min, $protein_max, $karbo_min, $karbo_max, $price_max, $kkalkg_min;
//
//   $is_bad = $aagent['non_zero'] < 3 ||
//     $aagent['sum_part'] > 20 || $aagent['sum_part'] < 5;
//   // $aagent['min_percent'] < 5 ||
//   // $aagent['protein'] < $protein_min ||
//   // $aagent['karbo'] < $karbo_min ||
//   // $aagent['price_per_kg'] > $price_max;
//   return !$is_bad;
// }

function ga_check_amust_percent(array $aagent, float &$fit_mul, array &$str_mul)
{
  $amust_perc = 0.0;
  if (is_target_age_starter()) {
    // from _libs.php:
    // return $mat_name == 'crum591' || $mat_name == 'pur551';

    if (isset($aagent['mats']['crum591'])) // ayam
      $amust_perc = (float) ($aagent['mats']['crum591']['part_percent'] ?? 0.0);

    elseif (isset($aagent['mats']['pur551'])) // babi
      $amust_perc = (float) ($aagent['mats']['pur551']['part_percent'] ?? 0.0);
  }
  //--
  elseif (is_target_age_grower_finisher()) {
    // from _libs.php:
    //  return $mat_name == 'crum592' || $mat_name == 'cp112' || $mat_name == 'kons152';

    if (isset($aagent['mats']['crum592'])) // ayam
      $amust_perc = (float) ($aagent['mats']['crum592']['part_percent'] ?? 0.0);

    elseif (isset($aagent['mats']['cp112'])) // ayam
      $amust_perc = (float) ($aagent['mats']['cp112']['part_percent'] ?? 0.0);

    elseif (isset($aagent['mats']['kons152'])) // babi
      $amust_perc = (float) ($aagent['mats']['kons152']['part_percent'] ?? 0.0);
  }
  //--
  elseif (is_target_age_sow()) {
    // from _libs.php:
    // return $mat_name == 'kons157';

    if (isset($aagent['mats']['kons157'])) // babi
      $amust_perc = (float) ($aagent['mats']['kons157']['part_percent'] ?? 0.0);
  }

  // print_rdie($amust_perc);
  if (is_target_age_starter() && $amust_perc > 50) {
    $fit_mul *= 3;
    $str_mul[] = 'amust-perc-many';
  }
  //--
  elseif ($amust_perc > 20) {
    $fit_mul *= 3;
    $str_mul[] = 'amust-perc-many';
  }
}

function ga_compute_agent_fitness(array &$aagent)
{
  global $protein_min, $protein_max, $karbo_min, $karbo_max, $price_max, $kkalkg_min, $kkalkg_max;
  global $lemak_max, $serat_max;
  global $master_matr_arr, $def_mix_cap;
  global $lowest_price;

  // for rasio & weights
  global $ep_ref, $sp_ref, $lk_ref, $enp_ref, $se_ref, $saa_ref;
  global $w_ep, $w_sp, $w_lk, $w_enp, $w_se, $w_saa;

  if (isset($aagent['fit_done']) && $aagent['fit_done']) return;


  $aagent['str_mul'] = '';
  $aagent['err'] = '';
  $aagent['protein'] = floatval($aagent['protein']);
  $aagent['karbo'] = floatval($aagent['karbo']);
  // print_rdie($aagent);

  $fit_mul = 1.0;
  $str_mul = array();
  $str_err = array();

  // bad agents
  $nz_lo = 2;
  $nz_hi = 7;
  if (!is_target_age_starter() && $aagent['non_zero'] <= $nz_lo) {
    // $fit_mul *= 200;
    $fit_mul *= get_fitmul_penalty_maxmin(200, $aagent['non_zero'], $nz_lo);
    $str_mul[] = "nonzero <= $nz_lo";
    $str_err[] = "non zero <= $nz_lo ";
  }
  //---
  elseif ($aagent['non_zero'] > $nz_hi) {
    // $fit_mul *= 30;
    $fit_mul *= get_fitmul_penalty_maxmin(30, $aagent['non_zero'], $nz_hi);
    $str_mul[] = "nonzero > $nz_hi";
    $str_err[] = "non zero > $nz_hi";
  }

  // $aval = $aagent['sum_part'];
  // if ($aagent['sum_part'] > TOO_MANY_PARTS) {
  //   $fit_mul *= 2;
  //   $str_mul[] = 'sumpart-many';
  //   $str_err[] = "too many parts: $aval";
  // }
  // //---
  // elseif ($aagent['sum_part'] < TOO_FEW_PARTS) {
  //   $fit_mul *= 2;
  //   $str_mul[] = 'sumpart-few';
  //   $str_err[] = "too few parts: $aval";
  // }

  // min percent too small
  if ($aagent['min_percent'] <= TOO_SMALL_PERCENT) {
    // $fit_mul *= 20;
    $fit_mul *= get_fitmul_penalty_maxmin(20, $aagent['min_percent'], TOO_SMALL_PERCENT);

    $str_mul[] = 'minperc';
    $str_err[] = 'too small percent';
  }
  // max percent too big
  elseif ($aagent['max_percent'] >= TOO_BIG_PERCENT) {
    // $fit_mul *= 30;
    $fit_mul *= get_fitmul_penalty_maxmin(30, $aagent['max_percent'], TOO_BIG_PERCENT);

    $str_mul[] = 'maxperc';
    $str_err[] = 'too big percent';
  }

  if ($aagent['lemak'] > $lemak_max) {
    // $fit_mul *= 2;
    $fit_mul *= get_fitmul_penalty_maxmin(200, $aagent['lemak'], $lemak_max);

    $str_err[] = 'lemak too high';
    $str_mul[] = 'lemak-max';
  }

  if ($aagent['serat'] > $serat_max) {
    // $fit_mul *= 2;
    $fit_mul *= get_fitmul_penalty_maxmin(200, $aagent['serat'], $serat_max);

    $str_mul[] = 'serat-max';
    $str_err[] = 'serat too high';
  }

  $ok_prote = false;
  if ($aagent['protein'] < $protein_min) {
    // $fit_mul *= 30;
    $fit_mul *= get_fitmul_penalty_maxmin(30, $aagent['protein'], $protein_min);

    $str_mul[] = 'prote-min';
    $str_err[] = 'protein too low';
  }
  //---
  elseif ($aagent['protein'] > $protein_max) {
    // $fit_mul *= 40;
    $fit_mul *= get_fitmul_penalty_maxmin(40, $aagent['protein'], $protein_max);

    $str_mul[] = 'prote-max';
    $str_err[] = 'protein too high';
  }
  //---
  else $ok_prote = true;

  $ok_karbo = false;
  if ($aagent['karbo'] < $karbo_min) {
    // $fit_mul *= 50;
    $fit_mul *= get_fitmul_penalty_maxmin(50, $aagent['karbo'], $karbo_min);

    $str_mul[] = 'karbo-min';
    $str_err[] = 'karbo too low';
  }
  //---
  elseif ($aagent['karbo'] > $karbo_max) {
    // $fit_mul *= 60;
    $fit_mul *= get_fitmul_penalty_maxmin(60, $aagent['karbo'], $karbo_max);

    $str_mul[] = 'karbo-max';
    $str_err[] = 'karbo too high';
  }
  //---
  else $ok_karbo = true;

  if ((!$ok_prote && $ok_karbo) || ($ok_prote && !$ok_karbo)) {
    $fit_mul *= 70;
    $str_err[] = 'prote-karbo-mismatch';
    $str_mul[] = 'prote-karbo-mismatch';
  }


  // if (($aagent['kkalkg'] >= $kkalkg_min) && ($aagent['kkalkg'] <= $kkalkg_max)) {
  //   $fit_mul *= 0.1;
  // }

  if ($aagent['kkalkg'] > $kkalkg_max) {
    // $fit_mul *= 9;
    $fit_mul *= get_fitmul_penalty_maxmin(2, $aagent['kkalkg'], $kkalkg_max);
    // $str_mul[] = 'kkalkg-max';
    // $str_err[] = 'kkalkg too high';
    // print_rr(array($fit_mul, $aagent['kkalkg'], $kkalkg_max));
  }

  // if ($aagent['kkalkg'] < $kkalkg_min) {
  //   // $fit_mul *= 2;
  //   $fit_mul *= get_fitmul_penalty_maxmin(1.1, $aagent['kkalkg'], $kkalkg_min);
  //   // $str_mul[] = 'kkalkg-min';
  //   // $str_err[] = 'kkalkg too low';
  // }

  // if ($aagent['price_per_kg'] > $price_max) {
  //   $fit_mul *= 80;
  //   $str_mul[] = 'price-max';
  //   $str_err[] = 'price too high';
  // }



  // check amust part percent allowance
  $matr_names = array_keys($master_matr_arr);
  foreach ($matr_names as $amat_name) {
    $apart = 0;
    $aperc = 0;
    if (isset($aagent['mats'][$amat_name]['part_percent']))
      $aperc = $aagent['mats'][$amat_name]['part_percent'];
    if (isset($aagent['mats'][$amat_name]['part']))
      $apart = $aagent['mats'][$amat_name]['part'];
    // print_rdie($aagent['mats'][$amat_name]);

    $aamust = (int) $master_matr_arr[$amat_name]['amust'];
    $amax_perc = (float) $master_matr_arr[$amat_name]['maxperc'];
    $amin_perc = (float) $master_matr_arr[$amat_name]['minperc'];
    // print_rdie($master_matr_arr[$amat_name]);

    if ($aamust < 1) {
      if (is_zero($apart) || is_zero($aperc))
        continue;
      //
      elseif ($aperc < $amin_perc && !is_zero($amin_perc)) {
        // $fit_mul *= 20;
        $fit_mul *= get_fitmul_penalty_maxmin(20, $aperc, $amin_perc);
        $str_mul[] = 'too-small-' . $amat_name;
      }
      //--
      elseif ($aperc > $amax_perc && !is_zero($amax_perc)) {
        // $fit_mul *= 30;
        $fit_mul *= get_fitmul_penalty_maxmin(30, $aperc, $amax_perc);
        $str_mul[] = 'too-big-' . $amat_name;
      }
    }
    //--
    else {
      if ($aperc < $amin_perc && !is_zero($amin_perc)) {
        // $fit_mul *= 40;
        $fit_mul *= get_fitmul_penalty_maxmin(40, $aperc, $amin_perc);
        $str_mul[] = 'amust-too-small-' . $amat_name;
        // if ($amat_name == 'kons152') print_rdie($aagent);
      }
      //--
      elseif ($aperc > $amax_perc && !is_zero($amax_perc)) {
        // $fit_mul *= 50;
        $fit_mul *= get_fitmul_penalty_maxmin(50, $aperc, $amax_perc);
        $str_mul[] = 'amust-too-big-' . $amat_name;
      }
    }
  }
  //print_rdie($aagent);





  // check amust part existance, compared with target age
  $exist_babi_growfin = is_agent_mat_part_exists($aagent, 'kons152');
  $exist_babi_sow = is_agent_mat_part_exists($aagent, 'kons157');
  $exist_babi_starter = is_agent_mat_part_exists($aagent, 'pur551');
  $exist_ayam_starter = is_agent_mat_part_exists($aagent, 'crum591');
  $exist_ayam_growfin = is_agent_mat_part_exists($aagent, 'crum592') || is_agent_mat_part_exists($aagent, 'cp112');

  $b1 = is_target_age_starter() && ($exist_babi_growfin || $exist_babi_sow || $exist_ayam_growfin);
  $b2 = is_target_age_grower_finisher() && ($exist_babi_starter || $exist_babi_sow || $exist_ayam_starter);
  $b3 = is_target_age_sow() && ($exist_babi_growfin || $exist_babi_starter || $exist_ayam_growfin || $exist_ayam_starter);
  if ($b1 || $b2 || $b3) {
    $fit_mul *= 80;
    $str_mul[] = 'amust-wrong';
    $str_err[] = 'amust-wrong';
  }

  // ga_check_amust_percent($aagent, $fit_mul, $str_mul);



  // make sure always bigger 1000 for division rounding at fitness below
  if ($aagent['price_per_kg'] < 1000) {
    $fit_mul *= 900;
    $str_mul[] = 'price-min';
    $str_err[] = 'price-min';
  }








  // /*
  if (empty($str_mul) && empty($str_err)) {
    // forcing good materials, for karbo
    if (
      // is_mat_used_by_agent($aagent, 'karak') ||
      // is_mat_used_by_agent($aagent, 'tcgf') ||
      // is_mat_used_by_agent($aagent, 'kebi') ||
      // is_mat_used_by_agent($aagent, 'dedak') ||
      is_mat_used_by_agent($aagent, 'bekatul') ||
      is_mat_used_by_agent($aagent, 'jagung') ||
      is_mat_used_by_agent($aagent, 'tgaplek')
    ) {
      $fit_mul *= 0.2;
    }
    // if (
    //   is_mat_used_by_agent($aagent, 'bekatul') &&
    //   is_mat_used_by_agent($aagent, 'jagung') &&
    //   is_mat_used_by_agent($aagent, 'tgaplek')
    // ) {
    //   $fit_mul *= 0.5;
    // }

    // forcing good materials, for protein
    if (
      // is_mat_used_by_agent($aagent, 'tampkedelai') ||
      // is_mat_used_by_agent($aagent, 'tikan60') ||
      // is_mat_used_by_agent($aagent, 'tikan50') ||
      // is_mat_used_by_agent($aagent, 'tikan27') ||
      is_mat_used_by_agent($aagent, 'tkedelai')
    ) {
      $fit_mul *= 0.1;
    }
    // if (
    //   is_mat_used_by_agent($aagent, 'tikan27') &&
    //   is_mat_used_by_agent($aagent, 'tkedelai')
    // ) {
    //   $fit_mul *= 0.1;
    // }

    $b1 = is_mat_used_by_agent($aagent, 'tikan60') && is_mat_used_by_agent($aagent, 'tikan50');
    $b2 = is_mat_used_by_agent($aagent, 'tikan60') && is_mat_used_by_agent($aagent, 'tikan27');
    $b3 = is_mat_used_by_agent($aagent, 'tikan50') && is_mat_used_by_agent($aagent, 'tikan27');
    if ($b1 || $b2 || $b3) {
      $fit_mul *= 10;
      $str_mul[] = 'tikan-too-many';
      $str_err[] = 'tikan-too-many';
    }
  }
  //*/


  $ep_act = $aagent['kkalkg'] / $aagent['protein'];
  $sp_act = $aagent['serat'] / $aagent['protein'];
  $lk_act = $aagent['lemak'] / $aagent['karbo'];
  $enp_act = ($aagent['kkalkg'] - ($aagent['protein'] * 40.0)) / $aagent['protein'];
  $se_act = $aagent['serat'] / ($aagent['kkalkg'] / 1000.0);
  $saa_act = 100.0 - ($aagent['protein'] + $aagent['karbo'] + $aagent['lemak'] + +$aagent['serat']);

  $ratio_arr = array(
    array($ep_act, $ep_ref),
    array($sp_act, $sp_ref),
    array($lk_act, $lk_ref),
    array($enp_act, $enp_ref),
    array($se_act, $se_ref),
    array($saa_act, $saa_ref),
  );
  // print_rdie(array($saa_act, $saa_ref));

  $ratio_devs = array();
  foreach ($ratio_arr as $pair) {
    $act = (float) $pair[0];
    $ref = (float) $pair[1];
    $dev = abs($act - $ref) / $ref;
    $ratio_devs[] = $dev;
  }
  $ratio_rms = calculate_rms($ratio_devs);
  if ($ratio_rms < 0.2) $fit_mul *= 0.9;
  // print_rdie(array($ratio_devs, $ratio_rms));



  // combined tikan
  $tikan27 = is_mat_used_by_agent($aagent, 'tikan27') ? $aagent['mats']['tikan27']['part_percent'] : 0;
  $tikan50 = is_mat_used_by_agent($aagent, 'tikan50') ? $aagent['mats']['tikan50']['part_percent'] : 0;
  $tikan60 = is_mat_used_by_agent($aagent, 'tikan60') ? $aagent['mats']['tikan60']['part_percent'] : 0;
  $tikan_part = max($tikan27, $tikan50, $tikan60);
  $tikan_mul = max($tikan_part, 1);
  // if ($tikan_part > 0) $fit_mul *= 10;

  // karbo protein
  $karbo_protein = 1.0;
  if (is_target_age_starter())
    $karbo_protein = (round($aagent['protein'], 0) * 5) + (round($aagent['karbo'], 0) * 1);
  elseif (is_target_age_grower())
    $karbo_protein = (round($aagent['protein'], 0) * 1) + (round($aagent['karbo'], 0) * 2);
  elseif (is_target_age_finisher())
    $karbo_protein = (round($aagent['protein'], 0) * 1) + (round($aagent['karbo'], 0) * 10);
  elseif (is_target_age_sow())
    $karbo_protein = (round($aagent['protein'], 0) * 5) + (round($aagent['karbo'], 0) * 1);

  $karbo_protein = round($karbo_protein, 0);


  // lemak serat
  $lemak_serat = $aagent['serat'] + $aagent['lemak'];
  $lemak_serat = round($lemak_serat, 0);

  // parts config
  // $parts_config = $aagent['avg_part'] * $aagent['sum_part'] * $aagent['non_zero'];
  // $parts_config = $aagent['sum_part'] * pow($aagent['non_zero'], 1.5);
  $parts_config = pow($aagent['non_zero'], 5);
  $parts_config = round($parts_config, 1);
  // print_rdie($parts_config);

  // $karbo_protein = $aagent['protein'] + ($aagent['karbo'] * 5);
  // $fitness = $aagent['price_per_kg'] * $lemak_serat / ($aagent['protein'] + 10 * $aagent['karbo'] + 100 * $aagent['non_zero']);
  // $fitness = $aagent['price_per_kg'] * $lemak_serat * $amust_part * $aagent['non_zero'] * $aagent['avg_part'] * $aagent['sum_part']  / ($aagent['protein'] + $aagent['karbo']);
  // $fitness = $aagent['price_per_kg'] / ($aagent['karbo']);

  $price_per_kg = (float) $aagent['price_per_kg'];
  $price_near = round($price_per_kg / 1000, 3);
  $price_pow = round(pow($price_near, 1.5), 1);
  // print_rdie(array($price_near, $aagent['price_per_kg']));

  $mkalkg = round($aagent['kkalkg'] / 1000, 3); // mega kalori per kg (10^6 kal /kg)
  $mkalkg_pow = round(pow($mkalkg, 1.5), 1);
  // print_rdie($mkalkg_pow);


  // // check+update lowest price
  // if ($price_per_kg < $lowest_price && empty($str_mul) && empty($str_err)) {
  //   $lowest_price = $price_per_kg;
  //   $fit_mul *= 0.1;
  // }

  $fit_mul = round($fit_mul, 3);


  // $fitness = $price_pow * $parts_config / $karbo_protein * $lemak_serat / $mkalkg_pow * $fit_mul;
  // $fitness = $price_pow * $parts_config / $mkalkg_pow * $fit_mul;
  $fitness = $price_pow / $mkalkg_pow * $fit_mul;
  $aagent['fitness'] = round($fitness, 3);

  // dbg fit_mul
  $aagent['str_mul'] = implode(', ', $str_mul);
  $aagent['err'] = implode(', ', $str_err);
  $aagent['fit_done'] = true;
  $aagent['fit_mul'] = $fit_mul;
  $aagent['hash'] = md5(serialize($aagent));

  if (is_zero($fit_mul)) print_rdie($aagent);
  // print_rdie($aagent);
}


function ga_local_search_by_agent(array $main_pop, array $aagent, int $max_loop = 1000): array
{
  global $master_matr_arr, $pop_num;
  global $cheap_agents, $price_max, $price_min, $lowest_price;
  global $min_price_agent, $cheap_agents, $best_agents;

  $matr_arr_idx = array_keys($master_matr_arr);

  $aloop = 0;
  $fails = 0;
  $loc_pop = array();
  while ($aloop < $max_loop) {
    $aloop++;

    $res_pop = array();
    foreach ($matr_arr_idx as $amat_name) {
      $apart = $aagent['mats'][$amat_name]['part'] ?? 0;
      if (is_zero($apart)) continue;

      // decrease
      $ag1 = $aagent;
      $new_part = max(0.05, $apart - (0.05 * $aloop));
      $ag1['mats'][$amat_name]['part'] = $new_part;
      $res_pop[] = $ag1;

      // increase
      $ag2 = $aagent;
      $new_part = max(0.05, $apart + (0.05 * $aloop));
      $ag2['mats'][$amat_name]['part'] = $new_part;
      $res_pop[] = $ag2;

      // // random
      // $ag3 = $aagent;
      // $new_part = max(0.05, $apart + random_float(0, $apart * 0.05 * $aloop));
      // $ag3['mats'][$amat_name]['part'] = $new_part;
      // $res_pop[] = $ag3;
    }

    ga_compute_population($res_pop);
    $good_pop = ga_get_good_agents($main_pop, $res_pop);
    $new_good = count($good_pop);

    if ($new_good < 1) {
      echo "-";
      $fails++;
      if ($fails > 50) break;
    }
    //--
    else {

      // add to cheap_agents
      $best_params = ga_best_params($good_pop);
      $bp_min_price = (float) $best_params['min_price'];
      $bp_low_price = $bp_min_price + MAX_PRICE_MAX_ALLOWANCE;

      $bp_good_agents = $best_params['good_agents'];
      $bp_good_count = $best_params['good_count'];
      $bp_min_price_agent = $best_params['min_price_agent'];
      $min_price_agent_price = is_array($min_price_agent) ? $min_price_agent['price_per_kg'] : PHP_INT_MAX;

      if ($bp_good_count > 0 && $bp_low_price < $price_max && $bp_min_price < $min_price_agent_price) {
        $price_max = $bp_low_price;
        $min_price_agent = $bp_min_price_agent;

        if (ga_is_good_agent_to_population($cheap_agents, $bp_min_price_agent)) {
          $cheap_agents[] = $bp_min_price_agent;
          // $aagent = $bp_min_price_agent; // change reference
          // $aloop = 0;
          // $fails = 0;
          echo "\n --- \tbp=$bp_min_price good=$bp_good_count \n";
        }
      }
      // print_rdie($best_params);

      $fails = 0;
      echo "+$new_good ";
      $loc_pop = array_merge($loc_pop, $good_pop);
      if (count($loc_pop) > $pop_num) break;
    }
  }


  return $loc_pop;
}


function ga_compute_agent_nutrition_percent(array &$aagent)
{
  global $master_matr_arr, $def_mix_cap;

  $sum_part = 0;
  $matr_arr_idx = array_keys($master_matr_arr);
  // array_shuffle($matr_arr_idx);

  // init zeroing
  $aagent = array_replace($aagent, array(
    'protein' => 0,
    'karbo' => 0,
    'lemak' => 0,
    'serat' => 0,
    'lain' => 0,
    'kkalkg' => 0, // kilo kalori per kg

    // reset
    'fitness' => PHP_INT_MAX,
    'err' => '',
    'str_mul' => '',
    'fit_done' => false,
    'fit_mul' => 1.0,
    'hash' => '',
  ));
  // print_rdie($aagent);


  $nuts_arr = array('protein', 'karbo', 'lemak', 'serat', 'lain');

  // compute kg nutrition per material and compute total kilo kalori
  $sum_kkal_kg = 0;
  foreach ($aagent['mats'] as $amat => $apart) {
    $amat_data = $master_matr_arr[$amat];
    // print_rdie(array($amat_data, $amat, $apart));

    $sum_nut_kg = 0;
    // $apart_nuts = array();
    foreach ($nuts_arr as $anut_name) {
      $anut_kg = $amat_data[$anut_name] / 100 * $apart['part_kg'];
      // $anut_kg = round($anut_kg, 1);
      // $apart_nuts[$anut_name] = $anut_kg;

      // sum check
      $sum_nut_kg += $anut_kg;

      $idx_name = 'kg_' . $anut_name;
      $apart[$idx_name] = $anut_kg;

      // merge
      $aagent['mats'][$amat] = $apart;
    }
    // print_rdie($apart_nuts);
    // if ($amat == 'kons152' && is_zero($apart['part'])) print_rdie(array($aagent, $apart));

    // check delta
    $del_sum = abs($sum_nut_kg - $apart['part_kg']);

    // print_rdie($del_sum);
    // if (!is_zero($del_sum, 0)) print_rdie(array($del_sum, $apart_nuts));
    if (!is_zero($del_sum, 0)) print_rdie(array($del_sum, $aagent));

    // kilo kalori
    $akkal_kg = $apart['part_percent'] / 100.0 * $amat_data['kkalkg'];
    $sum_kkal_kg += $akkal_kg;
  }

  $aagent['kkalkg'] = round($sum_kkal_kg, 1);
  // print_rdie($aagent['kkalkg']);


  // compute sum kg nutrition for all material
  $all_sum = 0;
  $sum_nut_kg_all = array();
  foreach ($nuts_arr as $anut_name) {
    $sum_nut_kg = 0;
    $idx_name = 'kg_' . $anut_name;

    foreach ($aagent['mats'] as $amat => $apart) {
      // print_rdie(array($apart, $apart[$idx_name], $anut_name));
      $sum_nut_kg += $apart[$idx_name];
    }

    $sum_nut_kg_all[$anut_name] = $sum_nut_kg;
    $all_sum += $sum_nut_kg;
  }
  // print_rdie(array($sum_nut_kg_all, $all_sum));

  // check delta
  $del_sum = abs($all_sum - $def_mix_cap);
  if (!is_zero($del_sum)) print_rdie(array($aagent, $del_sum));


  // compute percent nutrition
  foreach ($nuts_arr as $anut_name) {
    $apercent = $sum_nut_kg_all[$anut_name] / $def_mix_cap * 100;
    $apercent = round($apercent, 1);
    $aagent[$anut_name] = $apercent;
  }

  // print_rdie($aagent);
}

function ga_init_agent(array $aref = array(), float $min_part = 1.0): array
{
  global $master_matr_arr, $def_mix_cap, $target_age;

  $aref_ops = isset($aref['ops']) ? $aref['ops'] : 'init';

  $aagent = array(
    // material parts
    'mats' => array(),

    // prices
    'tot_price' => 0,
    'price_per_kg' => 0,

    // nutritions, in percent
    'protein' => 0,
    'karbo' => 0,
    'lemak' => 0,
    'serat' => 0,
    'lain' => 0,

    // non zero parts
    'non_zero' => 0,
    'sum_part' => 0,
    'fitness' => PHP_INT_MAX,
    'err' => '',
    'ops' => $aref_ops,
  );

  $matr_arr_idx = array_keys($master_matr_arr);

  // init material parts
  $aagent_mats = array();
  foreach ($matr_arr_idx as $amat_name) {
    $aagent_mats[$amat_name]['part'] = 0.0;
  }


  // init part|bagian
  $max_part = 5;
  $non_zero = 0;
  $avg_part = 0;
  $sum_part = 0;
  array_shuffle($matr_arr_idx);
  // print_rdie($matr_arr_idx);

  foreach ($matr_arr_idx as $amat_name) {
    $apart = 0;
    $aagent_mats[$amat_name] = array();

    if (is_target_age_starter()) {
      // elseif (stristr($amat_name, 'crum') || stristr($amat_name, 'cp')) $apart = 0;
      // elseif (stristr($amat_name, 'kons')) $apart = 0;
      if (is_mat_for_starter($amat_name)) $apart = random_float(1, 3);
      elseif (str_contain_arr($amat_name, array('crum', 'cp', 'kons'))) $apart = 0;
      else $apart = random_float($min_part, $max_part);
    }
    //--
    elseif (is_target_age_sow()) {
      // elseif (stristr($amat_name, 'kons') || stristr($amat_name, 'pur')) $apart = 0;
      if (is_mat_for_sow($amat_name)) $apart = random_float(1, 3);
      elseif (str_contain_arr($amat_name, array('crum', 'cp', 'kons', 'pur'))) $apart = 0;
      else $apart = random_float($min_part, 3);
    }
    //--
    else { // finisher, grower
      // elseif (stristr($amat_name, 'crum')) $apart = 0;
      // elseif (stristr($amat_name, 'kons') || stristr($amat_name, 'pur')) $apart = 0;
      if (is_mat_for_grower_finisher($amat_name)) $apart = random_float(1, 3);
      elseif (str_contain_arr($amat_name, array('crum', 'cp', 'kons', 'pur'))) $apart = 0;
      else $apart = random_float($min_part, $max_part);
      //

    }

    $is_amust = str_contain_arr($amat_name, array('crum', 'cp', 'kons', 'pur'));
    if (
      !$is_amust &&
      $non_zero < 3 &&
      is_zero($apart)
    ) {
      $apart = random_float($min_part, $max_part);
    }

    // only allow 5 non-amust mats; exclude amust
    $apart = $is_amust ? 1 : ($non_zero <= 5 ? $apart : 0);
    // if ($amat_name == 'kons152' && is_zero($apart)) print_rdie(array($amat_name, $is_amust, $apart));

    $aagent_mats[$amat_name]['part'] = $apart; // part per material
    $sum_part += $apart;
    if ($apart > 0) $non_zero++;
  }
  // print_rdie($aagent_mats);


  /*
  // make sure non_zero > 3
  $aloop = 0;
  $matr_arr_idx_random = $matr_arr_idx;
  $max_loop = count($matr_arr_idx_random);
  while ($non_zero < 4 && $aloop < $max_loop) {
    $aloop++;
    array_shuffle($matr_arr_idx_random);
    $amat_name = array_pop($matr_arr_idx_random);
    // print_rdie($amat_name);

    if ($aagent_mats[$amat_name]['part'] < 1) {
      $apart = random_float(1, 3);
      $aagent_mats[$amat_name]['part'] += $apart; // part per material
      $sum_part += $apart;
      if ($apart > 0) $non_zero++;
    }
  }
  print_rdie($aagent_mats);


  // make sure sum_part > 5
  $aloop = 0;
  $matr_arr_idx_random = $matr_arr_idx;
  $max_loop = count($matr_arr_idx_random);
  while ($sum_part < 5 && $aloop < $max_loop) {
    $aloop++;
    array_shuffle($matr_arr_idx_random);
    $amat_name = array_pop($matr_arr_idx_random);
    // print_rdie($amat_name);

    if ($aagent_mats[$amat_name]['part'] < 1) {
      $apart = random_float(1, 3);
      $aagent_mats[$amat_name]['part'] += $apart; // part per material
      $sum_part += $apart;
      if ($apart > 0) $non_zero++;
    }
  }
  print_rdie($aagent_mats);
  //*/


  $avg_part = $sum_part / $non_zero;

  $aagent = array(
    'mats' => $aagent_mats,
    'non_zero' => $non_zero, // non zero parts
    'sum_part' => $sum_part,
    'avg_part' => $avg_part,
    'fitness' => PHP_INT_MAX,
  );

  return $aagent;
}

function ga_normalize_mat_parts(array &$aagent)
{
  global $master_matr_arr, $def_mix_cap;

  $matr_arr_idx = array_keys($master_matr_arr);
  $min_part = PHP_INT_MAX;

  // get min part
  foreach ($matr_arr_idx as $amat_name) {
    $apart = (float) $aagent['mats'][$amat_name]['part'];
    if (!is_zero($apart) && $apart < $min_part) $min_part = $apart;
  }

  // normalize
  $non_zero = 0;
  foreach ($matr_arr_idx as $amat_name) {
    $aagent['mats'][$amat_name]['part'] = $aagent['mats'][$amat_name]['part'] / $min_part;
    if (!is_zero($aagent['mats'][$amat_name]['part'])) $non_zero++;
  }
  // print_rdie($aagent['mats']);

  // reset
  $aagent['non_zero'] = $non_zero;
}

function ga_compute_agent_part_percent_price(array &$aagent)
{
  global $master_matr_arr, $def_mix_cap;
  global $suplemen_price_per_kg_mix, $suplemen_price_per_mix;

  // normalize
  ga_normalize_mat_parts($aagent);


  $sum_part = 0;
  $matr_arr_idx = array_keys($master_matr_arr);
  // array_shuffle($matr_arr_idx);
  // print_rdie($matr_arr_idx);

  $non_zero = 0;
  $aagent_mats = $aagent['mats'];
  foreach ($matr_arr_idx as $amat_name) {
    $apart = $aagent_mats[$amat_name]['part']; // part per material
    $sum_part += $apart;
    if ($apart > 0) $non_zero++;
  }
  // print_rdie($aagent_mats);


  if (is_zero($sum_part)) {
    print_rdie($aagent);
  }

  // compute prosen & kgpart
  $min_percent = PHP_INT_MAX;
  $max_percent = 0;
  $tot_price = 0;
  foreach ($matr_arr_idx as $amat_name) {
    $apercent = $aagent_mats[$amat_name]['part'] / $sum_part * 100;
    if ($apercent > 0) {
      $min_percent = min($apercent, $min_percent);
      $max_percent = max($apercent, $max_percent);
    }

    $akgpart = $apercent / 100 * $def_mix_cap;
    $aagent_mats[$amat_name]['part_percent'] = $apercent; // percent per material
    $aagent_mats[$amat_name]['part_kg'] = $akgpart; // kg per material, see $def_mix_cap
    // print_rdie($aagent_mats);

    // compute price per material
    $apart_price = $akgpart * $master_matr_arr[$amat_name]['harga'];
    //print_rdie($amat_price);
    $aagent_mats[$amat_name]['part_price'] = $apart_price;

    $tot_price += $apart_price;
  }
  // print_rdie($aagent_mats);
  // print_rdie($tot_price);

  // add suplemen price per mix to total price, if any
  if (!is_zero($suplemen_price_per_mix)) {
    $tot_price += $suplemen_price_per_mix;
  }

  $price_per_kg = $tot_price / $def_mix_cap;
  $price_per_kg = ceil($price_per_kg);

  $avg_part = $sum_part / $non_zero;

  $new_props = array(
    'mats' => $aagent_mats,
    'tot_price' => $tot_price,
    'price_per_kg' => $price_per_kg,
    'non_zero' => $non_zero, // non zero parts
    'sum_part' => $sum_part,
    'avg_part' => $avg_part,
    'min_percent' => $min_percent,
    'max_percent' => $max_percent,

    // reset
    'fitness' => PHP_INT_MAX,
    'err' => '',
    'str_mul' => '',
    'fit_done' => false,
    'fit_mul' => 1.0,
    'hash' => '',
  );

  $aagent = array_replace($aagent, $new_props);
  // print_rdie($aagent);
}

function ga_fix_agent_mat_part(array &$aagent)
{
  global $master_matr_arr, $def_mix_cap;

  // $non_zero = (int) $aagent['non_zero'];
  // if ($non_zero <= 5) return;

  $mat_names = array_keys($master_matr_arr);
  $do_mods = 0;
  foreach ($mat_names as $amat_name) {

    // unzero amust part
    $is_amust_by_name = stristr($amat_name, 'pur') ||
      stristr($amat_name, 'kons') ||
      stristr($amat_name, 'cp') ||
      stristr($amat_name, 'crum');

    if (!isset($master_matr_arr[$amat_name])) print_rdie("FATAL ERROR: $amat_name used by agent");
    $is_amust_by_master = (bool) $master_matr_arr[$amat_name]['amust'];;

    if (
      $aagent['mats'][$amat_name]['part'] < 1 &&
      ($is_amust_by_name || $is_amust_by_master)
    ) {
      $do_mods++;

      $aagent['mats'][$amat_name]['part'] = 1;
      $aagent['mats'][$amat_name]['part_percent'] = 0.0;
      $aagent['mats'][$amat_name]['part_kg'] = 0.0;
      $aagent['mats'][$amat_name]['part_price'] = 0.0;
      continue; // skip other checks for amust
    }


    // zeroing if too small
    $aperc = 0;
    if (isset($aagent['mats'][$amat_name]['part_percent']))
      $aperc = (float) $aagent['mats'][$amat_name]['part_percent'];

    if ($aperc > 0 && $aperc <= TOO_SMALL_PERCENT) { // too small
      $do_mods++;

      // print_rdie($aagent);
      $aagent['mats'][$amat_name]['part'] = 0;
      $aagent['mats'][$amat_name]['part_percent'] = 0.0;
      $aagent['mats'][$amat_name]['part_kg'] = 0.0;
      $aagent['mats'][$amat_name]['part_price'] = 0.0;

      // if ($amat_name == 'kons152') print_rdie($aagent);
    }
  }

  if ($do_mods > 0)
    ga_compute_agent_part_percent_price($aagent);
}

/**
 * init main population
 */
function ga_init_pop(int $num = 100): array
{
  $agent_arr = array();
  $nears = 0;
  // $fails = 0;

  for ($i = 0; $i < $num; $i++) {

    $aagent = ga_init_agent();
    ga_compute_agent_part_percent_price($aagent);
    ga_fix_agent_mat_part($aagent);

    ga_compute_agent_nutrition_percent($aagent);
    ga_compute_agent_fitness($aagent);
    // print_rdie($aagent);

    // $afit = (float) $aagent['fitness'];
    // $adel = (float) abs($afit - (float) PHP_INT_MAX);
    // if (is_zero($adel)) {
    //   $fails++;
    //   if ($fails < $num) $num--;
    // }

    // make sure distance is OK, not too close to other agents
    if (count($agent_arr) > 0 && $nears < $num) {
      $is_good = ga_is_good_agent_to_population($agent_arr, $aagent);
      if (!$is_good) {
        echo ".";
        $i--;
        $nears++;
        continue;
      }
    }

    $agent_arr[] = $aagent;
    // print_rdie($aagent);
  }


  // // print_rdie($agent_arr);
  // ga_sort_population($agent_arr);
  // $loc_pop = ga_local_search_by_agent($agent_arr, $agent_arr[0], 10);
  // ga_compute_population($loc_pop);
  // $new_good = ga_merge_main_population($agent_arr, $loc_pop, false);
  // if ($new_good > 0) $agent_arr = array_merge($agent_arr, $loc_pop);
  // // print_rdie(array($agent_arr, count($agent_arr)));


  /*
  // use all mats
  for ($i = 0; $i < $num; $i++) {

    $aagent = ga_init_agent(array(), 1.0);
    ga_compute_agent_part_percent_price($aagent);
    ga_fix_agent_mat_part($aagent);

    ga_compute_agent_nutrition_percent($aagent);
    ga_compute_agent_fitness($aagent);
    // print_rdie($aagent);

    // $afit = (float) $aagent['fitness'];
    // $adel = (float) abs($afit - (float) PHP_INT_MAX);
    // if (is_zero($adel)) {
    //   $fails++;
    //   if ($fails < $num) $num--;
    // }

    $agent_arr[] = $aagent;
  }
  //*/

  return $agent_arr;
}


// ascending sort
function ga_sort_population(array &$apop)
{
  $num = count($apop);

  /*
  for ($i = 0; $i < $num - 1; $i++) {
    $agent_i = $apop[$i];
    for ($j = $i + 1; $j < $num; $j++) {
      $agent_j = $apop[$j];
      if ($agent_j['fitness'] < $agent_i['fitness']) {
        $swap = $agent_i;
        $apop[$i] = $agent_j;
        $apop[$j] = $swap;

        $agent_i = $apop[$i];
        $agent_j = $apop[$j];
      }
    }
  }//*/

  usort($apop, static function (array $agent_a, array $agent_b): int {
    return $agent_a['fitness'] <=> $agent_b['fitness'];
  });

  /*
  for ($i = 0; $i < $num; $i++) {
    $agent_i = $apop[$i];
    $afit_i = $agent_i['fitness'];
    $aerr_i = $agent_i['err'];
    // echo "\n $afit_i \t$aerr_i";
  }//*/
  // print_rdie($afit_i);

  // $apop = array_values($apop);
}


function ga_sort_population_price_per_kg(array &$apop)
{
  usort($apop, static function (array $agent_a, array $agent_b): int {
    return $agent_a['price_per_kg'] <=> $agent_b['price_per_kg'];
  });
}


function ga_is_agent_better(array $ag1, array $ag2): bool
{
  $is_better = false;
  // if (empty($ag1['str_mul']) && !empty($ag2['str_mul'])) return true;
  // elseif (!empty($ag1['str_mul']) && empty($ag2['str_mul'])) return false;
  // else {
  //   $b1 = $ag1['fitness'] < $ag2['fitness'];
  //   $b2 = $ag1['price_per_kg'] < $ag2['price_per_kg'];
  //   $is_better = $b1 || $b2;
  // }
  // print_rdie($ag1);

  $b1 = $ag1['fitness'] < $ag2['fitness'];
  $b2 = $ag1['price_per_kg'] < $ag2['price_per_kg'];
  $b3 = empty($ag1['str_mul']) && !empty($ag2['str_mul']);
  // $is_better = $b1 || ($b2 && $b3);
  $is_better = $b1 || $b2;
  return $is_better;
}

function ga_select(array $apop): array
{
  global $cheap_agents;

  if (count($apop) < 5) print_rdie('FATAL ERROR');

  // init and auto append worst agent
  $agent_worst = array_pop($apop);
  $bpop = array($agent_worst);

  array_shuffle($apop);
  $ag1 = array_pop($apop);
  $ag2 = array_pop($apop);
  $aga = ga_is_agent_better($ag1, $ag2) ? $ag1 : $ag2;
  $bpop[] = $aga;

  array_shuffle($apop);
  $ag1 = array_pop($apop);
  $ag2 = array_pop($apop);
  $agb = ga_is_agent_better($ag1, $ag2) ? $ag1 : $ag2;
  $bpop[] = $agb;

  // if (count($apop) > 2) {
  //   array_shuffle($apop);
  //   $ag1 = array_pop($apop);
  //   $ag2 = array_pop($apop);
  //   $agc = ga_is_agent_better($ag1, $ag2) ? $ag1 : $ag2;
  //   $bpop[] = $agc;
  // }

  if (count($cheap_agents) > 2) {
    array_shuffle($cheap_agents);
    $ag1 = $cheap_agents[0];
    $ag2 = $cheap_agents[1];
    $agz = $ag1['price_per_kg'] < $ag2['price_per_kg'] ? $ag1 : $ag2;
    $bpop[] = $agz;
  }

  return $bpop;
}


/**
 * return array population
 */
function ga_doing_crossover(array $aga, array $agb): array
{
  global $master_matr_arr, $def_mix_cap;

  $ag1 = $aga; // blx alpha
  // $ag2 = $aga; // middle
  // $ag3 = $aga; // add: A+B
  // $ag4 = $aga; // max
  // $ag5 = $aga; // min
  // $ag6 = $aga; // geo mean
  $ag7 = $aga; // 1 value of any parent
  // print_rdie($ag1);

  $matr_arr_idx = array_keys($master_matr_arr);
  // array_shuffle($matr_arr_idx);
  // print_rdie($matr_arr_idx);

  // compute part|bagian
  $alpha = 0.05; // 5%
  $amust_min = 0.9;
  foreach ($matr_arr_idx as $mat_name) {
    // print_rdie($aga['mats'][$mat_name]);

    // blx alpha
    $vala = $aga['mats'][$mat_name]['part'];
    $valb = $agb['mats'][$mat_name]['part'];
    $amax = round(max($vala, $valb), 1);
    $amin = round(min($vala, $valb), 1);
    $adel = abs($amax - $amin);
    $bmin = max(0.1, $amin - ($alpha * $adel));
    $bmax = $amax + ($alpha * $adel);
    $bmin = min($bmin, $bmax);
    $bmax = max($bmin, $bmax);
    $ag1['mats'][$mat_name]['part'] = !is_zero($adel) ? random_float($bmin, $bmax) : random_float(0.1, 2) * $vala;

    // // middle
    // $ag2['mats'][$mat_name]['part'] = ($amin + $amax) / 2;

    // // add
    // $ag3['mats'][$mat_name]['part'] = $amin + $amax;

    // // max
    // $ag4['mats'][$mat_name]['part'] = $amax;

    // // min
    // $ag5['mats'][$mat_name]['part'] = $amin;

    // // geo mean
    // $ag6['mats'][$mat_name]['part'] = is_zero($bmin) && is_zero($bmax) ? 0 : max(0.1, sqrt($bmin * $bmax));

    // 1 value of any parent
    $ag7['mats'][$mat_name]['part'] = random_integer(1, 10) <= 5 ? $vala : $valb;


    // forcing crum, pur, kons always exists
    $b1 = is_mat_for_grower_finisher($mat_name) && is_target_age_grower_finisher();
    $b2 = is_mat_for_starter($mat_name) && is_target_age_starter();
    $b3 = is_mat_for_sow($mat_name) && is_target_age_sow();
    if ($b1 || $b2 || $b3) {
      $ag1['mats'][$mat_name]['part'] = max($ag1['mats'][$mat_name]['part'], $amust_min);
      // $ag2['mats'][$mat_name]['part'] = max($ag2['mats'][$mat_name]['part'], $amust_min);
      // $ag3['mats'][$mat_name]['part'] = max($ag3['mats'][$mat_name]['part'], $amust_min);
      // $ag4['mats'][$mat_name]['part'] = max($ag4['mats'][$mat_name]['part'], $amust_min);
      // $ag5['mats'][$mat_name]['part'] = max($ag5['mats'][$mat_name]['part'], $amust_min);

      // $ag6['mats'][$mat_name]['part'] = max($ag6['mats'][$mat_name]['part'], $amust_min);
      $ag7['mats'][$mat_name]['part'] = max($ag7['mats'][$mat_name]['part'], $amust_min);
    }
  }
  // print_rdie($ag4);

  $the_pop = array();
  if (ga_update_agent_non_zero_ops($ag1, "crossover: 1")) $the_pop[] = $ag1; // 5855
  // if (ga_update_agent_non_zero_ops($ag2, "crossover: 2")) $the_pop[] = $ag2; // 6300
  // if (ga_update_agent_non_zero_ops($ag3, "crossover: 3")) $the_pop[] = $ag3; // 6300
  // if (ga_update_agent_non_zero_ops($ag4, "crossover: 4")) $the_pop[] = $ag4; // 6480
  // if (ga_update_agent_non_zero_ops($ag5, "crossover: 5")) $the_pop[] = $ag5; // 7049

  // if (ga_update_agent_non_zero_ops($ag6, "crossover: 6")) $the_pop[] = $ag6; // 6917
  if (ga_update_agent_non_zero_ops($ag7, "crossover: 7")) $the_pop[] = $ag7; // 6006

  return $the_pop;
}

function ga_crossover(array $apop): array
{
  $num = count($apop);
  if ($num < 3) print_rdie('FATAL ERROR');


  $the_pop = array();
  for ($i = 0; $i < $num - 1; $i++) {
    $aga = $apop[$i];
    for ($j = $i + 1; $j < $num; $j++) {
      $agb = $apop[$j];

      // ga_doing_crossover returning population = array of agents
      $cr_pop = ga_doing_crossover($aga, $agb);
      $the_pop = array_merge($the_pop, $cr_pop);
    }
  }

  return $the_pop;
}



function ga_merge_agent_material(array &$aagent, int $max_done_mod = 2)
{
  global $master_matr_arr, $similar_mat_arr, $relation_mat_arr;

  // skip if only 3 materials
  if ($aagent['non_zero'] <= 3) return;

  // print_rdie($aagent);
  $amats = $aagent['mats'];

  // get non amust materials
  $non_amust_mats = array();
  foreach ($amats as $amat_name => $amat_data) {
    if ($master_matr_arr[$amat_name]['amust'] > 0) continue;
    $non_amust_mats[$amat_name] = $amat_data;
  }
  // print_rdie($non_amust_mats);

  // shuffle
  $mat_names = array_keys($non_amust_mats);
  // array_shuffle($mat_names);

  // sort mat names by price
  $mat_names_prices = array();
  foreach ($master_matr_arr as $amat_name => $mdata) {
    // print_rdie($mdata);

    // check if in $non_amust_mats
    if (isset($non_amust_mats[$amat_name])) {
      $mat_names_prices[$amat_name] = $mdata['harga'];
    }
  }

  asort($mat_names_prices);
  $mat_names = array_keys($mat_names_prices);
  // print_rdie($mat_names_prices);


  $done_mod = 0;
  foreach ($mat_names as $src_mat_name) {
    // skip if no relations
    if (!isset($relation_mat_arr[$src_mat_name])) continue;

    $sim_mat_names = $relation_mat_arr[$src_mat_name];
    array_shuffle($sim_mat_names);

    foreach ($sim_mat_names as $dst_mat_name) {
      // skip if not setted
      if (!isset($amats[$dst_mat_name])) continue;

      $will_mat = $amats[$dst_mat_name];
      //print_rdie($will_mat);

      // skip if not have parts
      if (is_zero($will_mat['part'])) continue;
      // print_rdie(array($will_mat, $dst_mat_name, $src_mat_name));

      // modify source mat, add more part
      $amats[$src_mat_name]['part'] += $will_mat['part'];

      // reset
      $amats[$dst_mat_name] = array(
        'part' => 0,
        'part_percent' => 0,
        'part_kg' => 0,
        'part_price' => 0,
        'kg_protein' => 0,
        'kg_karbo' => 0,
        'kg_lemak' => 0,
        'kg_serat' => 0,
        'kg_lain' => 0,
      );

      $done_mod++;
      if ($done_mod > $max_done_mod) break 2; // max 3 mods
    }
  }

  if ($done_mod > 0) {
    // print_rdie(array($aagent, $amats));

    $aagent['mats'] = $amats;
    ga_compute_agent_part_percent_price($aagent);
    ga_fix_agent_mat_part($aagent);

    // ga_compute_agent_nutrition_percent($aagent);
    // ga_compute_agent_fitness($aagent);
    // print_rdie(array($aagent, $amats));
  }
}


function ga_mutate_by_pop(array $apop, array &$aagent)
{
  global $master_matr_arr, $def_mix_cap;

  $num = count($apop);
  $matr_arr_idx = array_keys($master_matr_arr);
  $min_part = PHP_INT_MAX;
  $non_zero = 0;

  foreach ($matr_arr_idx as $amat_name) {
    $sum_part = 0;
    // $non_zero_part = 0;
    for ($i = 0; $i < $num; $i++) {
      $ag = $apop[$i];
      $sum_part += $ag['mats'][$amat_name]['part'];
      // if (!is_zero($ag['mats'][$amat_name]['part'])) $non_zero_part++;
    }
    // print_rdie(array($sum_part, $amat_name));

    // $aagent['mats'][$amat_name]['part'] = $non_zero_part > 0 ? $sum_part / $non_zero_part : 0;
    $aagent['mats'][$amat_name]['part'] = $sum_part;
    if ($sum_part > 0) {
      if ($sum_part < $min_part) $min_part = $sum_part;
      $non_zero++;
    }
  }
  // print_rdie($min_part);

  $aagent['non_zero'] = $non_zero;
  // ga_merge_agent_material($aagent, 10);
  // print_rdie($aagent);
  // print_rdie($aagent['mats']);
}

/**
 * Aggregate Mate Pool Mutation
 */
function ga_mutate_by_pop_ampm(array $apop, string $mut_kind): array
{
  global $master_matr_arr, $def_mix_cap;

  $num = count($apop);
  if ($num < 2) return array();

  $matr_arr_idx = array_keys($master_matr_arr);

  $ag_low = $apop[0]; // lower range
  $ag_upp = $apop[0]; // upper range
  $ag_mid = $apop[0]; // middle range
  $ag_rag = $apop[0]; // full range
  $ag_sum = $apop[0];

  $alpha = 0.05; // 5%

  foreach ($matr_arr_idx as $amat_name) {
    // we can use parts for sum, but not for others.
    // we use percent as part then normalize later
    $ag_parts = array();
    $ag_percs = array();
    for ($i = 0; $i < $num; $i++) {
      $ag = $apop[$i];
      $ag_parts[] = $ag['mats'][$amat_name]['part'];
      $ag_percs[] = $ag['mats'][$amat_name]['part_percent'];
      // print_rdie($ag['mats'][$amat_name]);
    }

    $asum = array_sum($ag_parts);
    $ag_sum['mats'][$amat_name]['part'] = $asum;


    $amin = min($ag_percs);
    $amax = max($ag_percs);
    $adel = abs($amax - $amin);
    $ddel = $alpha * $adel;
    $amid = ($amax + $amin) / 2;

    // full range
    $btop = max(0.1, $amin - $ddel);
    $bbot = $amax + $ddel;
    $ag_rag['mats'][$amat_name]['part'] = random_float($btop, $bbot);

    // mid
    $mmin = max(0.1, $amid - $ddel);
    $mmax = max(0.1, $amid + $ddel);
    $ag_mid['mats'][$amat_name]['part'] = random_float($mmin, $mmax);

    // low
    $lmin = max(0.1, $amin - $ddel);
    $lmax = max(0.1, $amin + $ddel);
    $ag_low['mats'][$amat_name]['part'] = random_float($lmin, $lmax);

    // upp
    $umin = max(0.1, $amax - $ddel);
    $umax = max(0.1, $amax + $ddel);
    $ag_upp['mats'][$amat_name]['part'] = random_float($umin, $umax);
  }

  $rets = array();
  if (ga_update_agent_non_zero_ops($ag_sum, "mutate: ampm sum $mut_kind")) $rets[] = $ag_sum; // 6480
  // if (ga_update_agent_non_zero_ops($ag_low, "mutate: ampm lower $mut_kind")) $rets[] = $ag_low; // 7424
  if (ga_update_agent_non_zero_ops($ag_upp, "mutate: ampm upper $mut_kind")) $rets[] = $ag_upp; // 6480
  if (ga_update_agent_non_zero_ops($ag_mid, "mutate: ampm middle $mut_kind")) $rets[] = $ag_mid; // 6480
  if (ga_update_agent_non_zero_ops($ag_rag, "mutate: ampm full range $mut_kind")) $rets[] = $ag_rag; // 6480

  // $ag_rag2 = $ag_rag;
  // ga_merge_agent_material($ag_rag2); // 6605
  // if (ga_update_agent_non_zero_ops($ag_rag2, "mutate: merge mat ampm full range $mut_kind")) $rets[] = $ag_rag2;

  $ag_sum2 = $ag_sum;
  ga_merge_agent_material($ag_sum2); // 5059
  if (ga_update_agent_non_zero_ops($ag_sum2, "mutate: merge mat ampm sum $mut_kind")) $rets[] = $ag_sum2;

  return $rets;
}

/**
 * Update agent non zero parts and compute percent, price, etc
 *
 * return int non zero parts
 */
function ga_update_agent_non_zero_ops(array &$aagent, string $ops = ''): int
{
  global $master_matr_arr, $def_mix_cap;

  $matr_arr_idx = array_keys($master_matr_arr);
  $non_zero = 0;

  foreach ($matr_arr_idx as $mat_name) {
    if ($aagent['mats'][$mat_name]['part'] > 0) $non_zero++;
  }

  if ($non_zero > 0) {
    ga_compute_agent_part_percent_price($aagent);
    ga_fix_agent_mat_part($aagent);
  }

  $aagent['non_zero'] = $non_zero;
  $aagent['ops'] = $ops;

  return $non_zero;
}

function ga_mutation(array $apop, string $mut_kind): array
{
  global $master_matr_arr, $def_mix_cap;

  $num = count($apop);
  if ($num < 1) return array();

  $matr_arr_idx = array_keys($master_matr_arr);
  $the_pop = array();
  $amust_min = 0.9;

  for ($i = 0; $i < $num; $i++) {
    $aga = $apop[$i];
    $ag_mmat = $aga; // merge materials

    /*
    $ag1 = $aga; // add/reduce random, +/- 5%
    $ag2 = $aga; // multiply by 0.01, 0.999
    $ag3 = $aga; // multiply by 1.01-2.1
    $ag4 = $aga; // unzero
    $ag5 = $aga; // zero one material

    $done1 = 0;
    $done2 = 0;
    $done3 = 0;
    $done4 = 0;
    $done5 = 0;

    array_shuffle($matr_arr_idx);
    foreach ($matr_arr_idx as $mat_name) {

      $done_all = $done1 + $done2 + $done3 + $done4 + $done5;
      // if ($done_all > 0) break;

      // add/reduce random part
      if ($done_all < 1 && !is_zero($ag1['mats'][$mat_name]['part'])) {
        $apart = (float) $ag1['mats'][$mat_name]['part'];
        $add_perc = random_float(-5, 5); // may plus or negative, percent
        $add_part = $add_perc / 100 * $apart;
        if (abs($add_perc) > 0) {
          $ag1['mats'][$mat_name]['part'] = max($apart + $add_part, 0);
          $done1++;
        }
      }

      // multiply part by 0.01, 0.999
      if ($done_all < 1 && !is_zero($ag2['mats'][$mat_name]['part'])) {
        $small_part = random_float(0.01, 0.999);
        $ag2['mats'][$mat_name]['part'] = $ag2['mats'][$mat_name]['part'] * $small_part;
        $done2++;
      }

      // multiply by factor: 1.01-2.1
      if ($done_all < 1 && !is_zero($ag3['mats'][$mat_name]['part'])) {
        $mul_part = random_float(1.01, 2.1);
        $ag3['mats'][$mat_name]['part'] *= $mul_part;
        $done3++;
      }

      // unzero empty part
      if ($done_all < 1 && is_zero($ag4['mats'][$mat_name]['part'])) {
        $not_zero_part = random_float(0, 3);
        if ($not_zero_part > 0) {
          $ag4['mats'][$mat_name]['part'] = $not_zero_part;
          $done4++;
        }
      }

      // zero one material
      if ($done_all < 1 && !is_zero($ag5['mats'][$mat_name]['part'])) {
        $ag5['mats'][$mat_name]['part'] = 0.0;
        $done5++;
      }


      // $ag1['mats'][$mat_name]['part'] = $aga['mats'][$mat_name]['part'] + random_integer(0, 2);
      // $ag2['mats'][$mat_name]['part'] = $aga['mats'][$mat_name]['part'] / random_integer(2, 5);
      // if (is_zero($aga['mats'][$mat_name]['part'])) $ag3['mats'][$mat_name]['part'] = random_integer(0, 2);
      // else $ag3['mats'][$mat_name]['part'] = 0;

      // forcing crum, pur, kons always exists
      $b1 = is_mat_for_grower_finisher($mat_name) && is_target_age_finisher();
      $b2 = is_mat_for_starter($mat_name) && is_target_age_starter();
      $b3 = is_mat_for_sow($mat_name) && is_target_age_sow();
      if ($b1 || $b2 || $b3) {
        $ag1['mats'][$mat_name]['part'] = max($ag1['mats'][$mat_name]['part'], $amust_min);
        $ag2['mats'][$mat_name]['part'] = max($ag2['mats'][$mat_name]['part'], $amust_min);
        $ag3['mats'][$mat_name]['part'] = max($ag3['mats'][$mat_name]['part'], $amust_min);
        $ag4['mats'][$mat_name]['part'] = max($ag4['mats'][$mat_name]['part'], $amust_min);
        $ag5['mats'][$mat_name]['part'] = max($ag5['mats'][$mat_name]['part'], $amust_min);
      }
    } // foreach mat
    // print_rdie(array($done1, $done2, $done3, $done4, $done5));

    // compute non_zero
    if (ga_update_agent_non_zero_ops($ag1, "mutate: 1 $mut_kind")) $the_pop[] = $ag1;
    if (ga_update_agent_non_zero_ops($ag2, "mutate: 2 $mut_kind")) $the_pop[] = $ag2;
    if (ga_update_agent_non_zero_ops($ag3, "mutate: 3 $mut_kind")) $the_pop[] = $ag3;
    if (ga_update_agent_non_zero_ops($ag4, "mutate: 4 $mut_kind")) $the_pop[] = $ag4;
    if (ga_update_agent_non_zero_ops($ag5, "mutate: 5 $mut_kind")) $the_pop[] = $ag5;
    //*/

    // // merge similar materials
    ga_merge_agent_material($ag_mmat); //6825
    if (ga_update_agent_non_zero_ops($ag_mmat, "mutate: merge mat $mut_kind")) $the_pop[] = $ag_mmat;
  }

  // // mutate by pop
  // $ag_mpop = $apop[0]; // mutate by pop
  // ga_mutate_by_pop($apop, $ag_mpop);
  // if (ga_update_agent_non_zero_ops($ag_mpop, "mutate: by pop $mut_kind")) $the_pop[] = $ag_mpop;

  // mutate by pop, ampm: min, max, mid, range, sum
  $ampm_pop = ga_mutate_by_pop_ampm($apop, $mut_kind);
  $the_pop = array_merge($the_pop, $ampm_pop);

  return $the_pop;
}


function ga_compute_population(array &$apop)
{
  foreach ($apop as $idx => $aagent) {
    ga_compute_agent_part_percent_price($aagent);
    ga_fix_agent_mat_part($aagent);

    ga_compute_agent_nutrition_percent($aagent);
    ga_compute_agent_fitness($aagent);
    $apop[$idx] = $aagent;
    // print_rdie($aagent);
  }
}

function ga_dist_nutri(array $aga, array $agb): float
{
  $del_karbo = (float) abs($aga['karbo'] - $agb['karbo']);
  $del_protein = (float) abs($aga['protein'] - $agb['protein']);
  $del_lemak = (float) abs($aga['lemak'] - $agb['lemak']);
  $del_serat = (float) abs($aga['serat'] - $agb['serat']);
  $del_nutri = calculate_rms(array($del_karbo, $del_protein, $del_lemak, $del_serat));
  return $del_nutri;
}

function ga_dist_mat_part(array $aga, array $agb): float
{
  global $master_matr_arr, $def_mix_cap;

  // $dbg = array();
  $mat_names = array_keys($master_matr_arr);
  $mat_part_dists = array();
  foreach ($mat_names as $amat_name) {
    $mat_part_a = (float) $aga['mats'][$amat_name]['part'];
    $mat_part_b = (float) $agb['mats'][$amat_name]['part'];
    $mat_part_dists[] = abs($mat_part_a - $mat_part_b);

    // $dbg[] = array($mat_part_a, $mat_part_b);
    // if (!is_zero($mat_part_a) && is_zero($mat_perc_a)) print_rdie(array('FATAL ERROR', $aga['mats'][$amat_name]));
    // if (!is_zero($mat_part_b) && is_zero($mat_perc_b)) print_rdie(array('FATAL ERROR', $agb['mats'][$amat_name]));
  }
  // print_rdie($mat_part_dists);

  $dist_mat = calculate_rms($mat_part_dists);
  // if ($dist_mat < 0.1) print_rdie(array($mat_part_dists, $dist_mat, $dbg));

  return $dist_mat;
}


/*
Hasil 0 sampai 100 kalau part_percent dalam satuan 0 sampai 100.
Hasil 5 berarti 5% dari total pakan berbeda.
*/
function ga_dist_mat_part_l1(array $aga, array $agb): float
{
  global $master_matr_arr;

  $mat_names = array_keys($master_matr_arr);
  $sum_abs_diff = 0.0;
  foreach ($mat_names as $amat_name) {
    $mat_part_a = (float) $aga['mats'][$amat_name]['part'];
    $mat_part_b = (float) $agb['mats'][$amat_name]['part'];
    $mat_perc_a = (float) $aga['mats'][$amat_name]['part_percent'];
    $mat_perc_b = (float) $agb['mats'][$amat_name]['part_percent'];

    // Guard against stale or missing percent
    if (!is_zero($mat_part_a) && is_zero($mat_perc_a)) print_rdie(array('FATAL ERROR', $aga['mats'][$amat_name]));
    if (!is_zero($mat_part_b) && is_zero($mat_perc_b)) print_rdie(array('FATAL ERROR', $agb['mats'][$amat_name]));

    $sum_abs_diff += abs($mat_perc_a - $mat_perc_b);
  }

  // Half of the L1 distance = percent of the recipe that must be changed to match
  return $sum_abs_diff / 2.0;
}

function ga_is_good_agent_to_agent(array $aga, array $agb): bool
{
  $is_good = true;

  // check material distance
  if ($is_good) {
    $dist_mat = ga_dist_mat_part($aga, $agb);
    $is_good = $dist_mat > MIN_DIST_MAT_PART;
  }
  // if ($is_good) {
  //   $dist_mat = ga_dist_mat_part_l1($aga, $agb);
  //   $is_good = $dist_mat > 1; // in percent
  // }

  // check nutrition distance
  if ($is_good) {
    $dist_nutri = ga_dist_nutri($aga, $agb);
    $is_good = $dist_nutri > 0.5;
  }

  /*
  if ($is_good) {
    // check nutrition
    $dist_nutri = ga_dist_nutri($aga, $agb);
    $is_bad1 = $dist_nutri < 0.1;

    // check material parts
    $dist_mat = ga_dist_mat_part($aga, $agb);
    $is_bad2 = $dist_mat < 0.1;

    // check part configs
    $del_non_zero = (float) abs($aga['non_zero'] - $agb['non_zero']);
    $del_sum_part = (float) abs($aga['sum_part'] - $agb['sum_part']);
    $del_avg_part = (float) abs($aga['avg_part'] - $agb['avg_part']);
    $del_min_percent = (float) abs($aga['min_percent'] - $agb['min_percent']);
    // $is_bad3 = $del_non_zero < 1 && $del_sum_part < 0.1 && $del_avg_part < 0.1 && $del_min_percent < 1;
    // $is_bad3 = $del_sum_part < 0.01 && $del_avg_part < 0.01;

    // check price_per_kg
    $del_price = abs($aga['price_per_kg'] - $agb['price_per_kg']);

    // $is_good = !$is_bad1 && !$is_bad2 && $del_price > 100;
    // $is_good = !$is_bad1 && $del_price > 10;
    $is_good = !$is_bad1 && $is_bad2;
    $is_good = !$is_bad1;
  }
  //*/

  // if ($is_good) {
  //   // check price_per_kg
  //   $del_price = (float) abs($aga['price_per_kg'] - $agb['price_per_kg']);
  //   $max_price = (float) max($aga['price_per_kg'], $agb['price_per_kg']);
  //   $pro_price = round($del_price / $max_price * 100);
  //   $is_good = $pro_price > 1; // more than 1% difference
  // }

  if ($is_good) {
    $ba = $aga['fit_done'] ?? false;
    $bb = $agb['fit_done'] ?? false;

    // check fitness
    if ($ba && $bb) {
      $del_fitness = (float) abs($aga['fitness'] - $agb['fitness']);
      $max_fitness = (float) max($aga['fitness'], $agb['fitness']);
      if (is_zero($max_fitness)) {
        if (is_zero($aga['fitness'])) print_rdie($aga);
        if (is_zero($agb['fitness'])) print_rdie($agb);
      }
      $pro_fitness = round($del_fitness / $max_fitness * 100);
      $is_good = $pro_fitness > 5; // more than 5% difference in fitness
    }
  }

  return $is_good;
}

function ga_is_good_agent_to_population(array &$main_pop, array $aagent): bool
{
  $is_good = true; // if main_pop is empty, then it's good
  foreach ($main_pop as $pop_agent) {
    $is_good = ga_is_good_agent_to_agent($pop_agent, $aagent);
    if (!$is_good) break;
  }
  return $is_good;
}

function ga_get_good_agents(array &$main_pop, array &$res_pop): array
{
  global $pop_num;

  // sort first
  ga_sort_population($main_pop);

  // worst agent
  $last_idx = array_key_last($main_pop);
  $agent_worst = $main_pop[$last_idx];
  $worst_fitness = (float) $agent_worst['fitness'];
  $worst_price = (float) $agent_worst['price_per_kg'];

  $good_num = 0;
  $good_pop = array();
  foreach ($res_pop as $idx => $aagent) {
    $aagent_fitness = (float) $aagent['fitness'];
    $aagent_price = (float) $aagent['price_per_kg'];
    $aagent_str_mul = (string) $aagent['str_mul'];
    // print_rdie($aagent);

    // force more on cheap agents
    $b1 = $aagent_fitness < $worst_fitness;
    $b2 = ($aagent_price < $worst_price) && empty($aagent_str_mul);
    $bb = $b1 || $b2;

    if (
      $bb &&
      // ga_is_good_agent_single($aagent) &&
      ga_is_good_agent_to_population($main_pop, $aagent)
    ) {
      $good_pop[] = $aagent;
      $good_num++;
    }
    //--
    else {
      unset($aagent);
      unset($res_pop[$idx]);
    }

    // print_rdie($aagent);
  }

  return $good_pop;
}

/**
 * return int number of new good agent
 */
function ga_merge_main_population(array &$main_pop, array &$res_pop, bool $doverbose = true): int
{
  global $pop_num;

  $good_pop = ga_get_good_agents($main_pop, $res_pop);
  $good_num = count($good_pop);
  $main_pop = array_merge($main_pop, $good_pop);

  if ($good_num > 0) {
    if ($doverbose) echo "\t new=$good_num";
    else echo "$good_num ";
  }

  ga_sort_population($main_pop);
  $main_pop = array_slice($main_pop, 0, $pop_num);

  // ga_sort_population($main_pop);

  return $good_num;
}


function ga_print_agent(array $aagent, string $pre = '')
{
  global $target_fam, $target_age;

  $the_mats = array();
  foreach ($aagent['mats'] as $mat_name => $aparts) {
    if (is_zero($aparts['part'])) continue;

    /*
    $the_mats[$mat_name] = array(
      'part' => $aparts['part'],
      'perc' => $aparts['part_percent'],
    );
    //*/

    // $the_mats[] = $mat_name . "\tpart=" . round($aparts['part'],1) . "\t" . round($aparts['part_percent'], 1)."%";
    $the_mats[] = sprintf("%10s \tpart=%-.1f \tperc=%.0f%%", $mat_name, round($aparts['part'], 1), round($aparts['part_percent'], 1));
  }
  $the_mats = implode("\n", $the_mats);


  /*
  $final = array(
    'mats' => $the_mats,
    'price_per_kg' => $aagent['price_per_kg'],
    'protein' => round($aagent['protein'], 1),
    'karbo' => round($aagent['karbo'], 1),
  );
  //*/

  $the_err = (string) trim($aagent['err']);
  $the_err = !empty($the_err) ? "\tErr: $the_err" : '';
  $price_kg = number_format($aagent['price_per_kg'], 0, '.', ',');
  $ops_str = !empty($aagent['ops']) ? $aagent['ops'] : '';
  $final = sprintf(
    // "\n%s \tProtein=%-.1f%% \tKarbo=%-.1f%% \tLemak=%-.1f%% \tSerat=%-.1f%% \tKal=%-.0f kkal/kg \tPrice=%s %s Mul=%s Fit=%-.2f nz=%d ops=%s \n%s \n",
    "\n%s \tProtein=%-.1f%% \tKarbo=%-.1f%% \tLemak=%-.1f%% \tSerat=%-.1f%% \tKal=%-.0f kkal/kg \tPrice=%s %s Mul=%s,%-.3f Fit=%-.2f nz=%d \n%s \n",
    $pre,
    round($aagent['protein'], 1),
    round($aagent['karbo'], 1),
    round($aagent['lemak'], 1),
    round($aagent['serat'], 1),
    round($aagent['kkalkg'], 1),
    $price_kg,
    $the_err,
    $aagent['str_mul'],
    $aagent['fit_mul'],
    $aagent['fitness'],
    $aagent['non_zero'],
    // $ops_str,
    $the_mats
  );
  $final = "\n\n--- TARGET: $target_fam $target_age $final";

  echo $final;
}


function ga_print_pop(array $apop, int $anum = 3)
{
  global $min_price_agent, $cheap_agents;

  ga_sort_population_price_per_kg($cheap_agents);

  $num = count($cheap_agents);
  for ($i = $num - 1; $i >= 0; $i--) {
    ga_print_agent($cheap_agents[$i], 'C' . strval($i + 1) . ".");
  }


  for ($i = $anum - 1; $i >= 0; $i--) {
    ga_print_agent($apop[$i], strval($i + 1) . ".");
  }

  if (is_array($min_price_agent)) {
    ga_print_agent($min_price_agent, '0.');
  }
}


/**
 * return int number of new good agent
 */
function ga_main_loop(
  int $max_gen,
  int $max_gen_delta,
  array &$main_pop,
  bool $dolongloop,
  bool $doverbose
): int {

  global $protein_min, $protein_max, $karbo_min, $karbo_max, $price_max, $kkalkg_min;
  global $lemak_max, $serat_max;
  global $min_price_agent, $cheap_agents, $best_agents;

  // pre
  $pre_best_hash = '';
  $pre_worst_hash = '';
  $pre_best_fit = PHP_INT_MAX;
  $pre_worst_fit = PHP_INT_MAX;
  $unchanged_loop = 0;
  $all_good = 0;
  $doing_stop = false;
  $new_good = 0;
  $fails_new_good = 0;

  for ($gen_loop = 0; $gen_loop < $max_gen; $gen_loop++) {

    // init array
    $mu_pop_a = array();
    $mu_pop_b = array();
    $mu_pop_c = array();
    $cr_pop_a = array();
    $cr_pop_b = array();
    $cr_pop_c = array();
    $loc_pop1 = array();
    $loc_pop2 = array();
    $loc_pop3 = array();
    $loc_pop_best = array();
    $loc_pop_worst = array();

    // sort ascending, lowest fitness at front
    ga_sort_population($main_pop);

    // select + tournament
    $mate_pop = ga_select($main_pop);

    // A
    $cr_pop_a = ga_crossover($mate_pop);
    $mu_pop_a = ga_mutation($cr_pop_a, 'cr');

    // B
    $mu_pop_b = ga_mutation($mate_pop, 'mate');
    if (count($mu_pop_b) >= 3) $cr_pop_b = ga_crossover($mu_pop_b);

    // cheaps
    $mu_pop_c = ga_mutation($cheap_agents, 'cheaps');
    if (count($mu_pop_c) >= 3) $cr_pop_c = ga_crossover($mu_pop_c);

    $do_more_local = true;
    // $last_idx = array_key_last($main_pop);
    // if (strcasecmp($pre_best_hash, $main_pop[0]['hash']) !== 0) {
    //   $pre_best_hash = $main_pop[0]['hash'];
    //   // $loc_pop_best = ga_local_search_by_agent($mate_pop, $main_pop[0], 100);
    //   $do_more_local = false;
    // }
    // if (strcasecmp($pre_worst_hash, $main_pop[$last_idx]['hash']) !== 0) {
    //   $pre_worst_hash = $main_pop[$last_idx]['hash'];
    //   // $loc_pop_worst = ga_local_search_by_agent($mate_pop, $main_pop[$last_idx], 100);
    //   $do_more_local = false;
    // }

    // local
    if ($fails_new_good > 10 && $gen_loop > 1 && $do_more_local) {
      $fails_new_good = 0;

      // $last_idx = array_key_last($main_pop);
      // $loc_pop1 = ga_local_search_by_agent($main_pop, $main_pop[$last_idx], $gen_loop);

      // $last_idx = array_key_last($mate_pop);
      $loc_pop1 = ga_local_search_by_agent($mate_pop, $mate_pop[0], $gen_loop); // worst agent
      $loc_pop2 = ga_local_search_by_agent($mate_pop, $mate_pop[1], $gen_loop);
      $loc_pop3 = ga_local_search_by_agent($mate_pop, $mate_pop[2], $gen_loop);
      // $loc_pop4 = ga_local_search_by_agent($mate_pop, $mate_pop[3], $gen_loop);

      // $rand_idx = random_integer(1, $last_idx - 1);
      // $loc_pop2 = ga_local_search_by_agent($main_pop, $main_pop[$rand_idx], $gen_loop);

      // $loc_pop3 = ga_local_search_by_agent($main_pop, $main_pop[0], $gen_loop);
    }


    // merge all ops
    $res_pop = array_merge($cr_pop_a, $mu_pop_a, $cr_pop_b, $mu_pop_b, $cr_pop_c, $mu_pop_c, $loc_pop1, $loc_pop2, $loc_pop3, $loc_pop_best, $loc_pop_worst);
    ga_compute_population($res_pop);

    // merge main pop, delete bad agents
    $new_good = ga_merge_main_population($main_pop, $res_pop, $doverbose);
    $all_good += $new_good;
    // print_rdie($main_pop[0]);

    // auto extend loop
    // if ($new_good > 0) $max_gen = (int) round($max_gen * 1.05);
    if ($new_good > 0) {
      $inc_good = min(2, $new_good);
      if ($dolongloop && $gen_loop < MIN_GEN_LOOP) {
        $max_gen += $max_gen_delta * $inc_good;
        $unchanged_loop -= 100;
        $doing_stop = false;
        $fails_new_good = 0;
      }
    }

    // ga_sort_population($main_pop);

    // best agent
    $agent_best = $main_pop[0];
    $best_fitness = round((float) $agent_best['fitness'], 5);
    $best_price = (float) $agent_best['price_per_kg'];
    $best_price = round($best_price);
    $best_ops = $agent_best['ops'] ?? '';

    // worst agent
    $last_idx = array_key_last($main_pop);
    $agent_worst = $main_pop[$last_idx];
    $worst_fitness = round((float) $agent_worst['fitness'], 5);
    $worst_price = (float) $agent_worst['price_per_kg'];
    $worst_price = round($worst_price);
    $ccheap = count($cheap_agents);
    $mut_cheap = count($mu_pop_c);

    if ($doverbose)
      echo "\n LOOP=$gen_loop of $max_gen \tbest=$best_price,$best_fitness \tworst=$worst_price,$worst_fitness \tcheap=$ccheap,$mut_cheap \tf=$fails_new_good";
    // print_rr(array_keys($main_pop));

    //----- LOOP control
    $del_price = abs($best_price - $worst_price);
    $del_fitness = abs($best_fitness - $worst_fitness);
    // if (is_zero($del_fitness)) break;
    if (is_zero($del_fitness)) $doing_stop = true;

    if (!is_zero($worst_fitness)) {
      $pro_fitness = (float) abs($del_fitness / $worst_fitness * 100);
      // if ($pro_fitness < 5) break;
      if ($pro_fitness < 5) $doing_stop = true;
      else {
        $doing_stop = false;
      }
    }

    // check if best fitness not changed after N loop
    $del_fit_pre_best = abs($pre_best_fit - $best_fitness);
    if (!is_zero($del_fit_pre_best)) {
      $pre_best_fit = $best_fitness;
      $unchanged_loop = 0;
      $doing_stop = false;
    }
    //--
    else {
      $unchanged_loop++;
      // if ($unchanged_loop > 1000) break;
      if ($unchanged_loop > 1000) $doing_stop = true;
    }

    // check if worst fitness not changed after N loop
    $del_fit_pre_worst = abs($pre_worst_fit - $worst_fitness);
    if (!is_zero($del_fit_pre_worst)) {
      $pre_worst_fit = $worst_fitness;
      $unchanged_loop = 0;
      $doing_stop = false;
    }



    $best_params = ga_best_params($main_pop);
    $bp_min_price = (float) $best_params['min_price'];
    $bp_low_price = $bp_min_price + MAX_PRICE_MAX_ALLOWANCE;

    $bp_good_agents = $best_params['good_agents'];
    $bp_good_count = $best_params['good_count'];
    $bp_min_price_agent = $best_params['min_price_agent'];
    $min_price_agent_price = is_array($min_price_agent) ? $min_price_agent['price_per_kg'] : PHP_INT_MAX;
    $loc_new_good = 0;

    if ($bp_good_count > 0 && $bp_low_price < $price_max && $bp_min_price < $min_price_agent_price) {
      $price_max = $bp_low_price;
      $min_price_agent = $bp_min_price_agent;

      if (ga_is_good_agent_to_population($cheap_agents, $bp_min_price_agent)) {
        $cheap_agents[] = $bp_min_price_agent;

        // do local search
        $loc_pop = ga_local_search_by_agent($main_pop, $bp_min_price_agent, $gen_loop);
        ga_compute_population($loc_pop);

        // merge main pop, delete bad agents
        $loc_new_good = ga_merge_main_population($main_pop, $loc_pop, $doverbose);
        $all_good += $loc_new_good;
      }

      $ccount = count($cheap_agents);
      if ($gen_loop < MIN_GEN_LOOP && ($ccount <= 6 || $loc_new_good > 0)) {
        $max_gen += $max_gen_delta;
        $unchanged_loop -= 100;
        $doing_stop = false;
        if ($loc_new_good > 0) $fails_new_good = 0;
      }

      echo "\t\t bp=$bp_min_price, good=$bp_good_count, cc=$ccount, loc=$loc_new_good \n";
    }
    // if ($bp_good_count > 0) print_rdie(array($bp_good_count, $bp_low_price, $price_max));

    echo "\tng=$new_good";
    if ($new_good < 1) $fails_new_good++;


    /*
    $bp_max_protein = (float) $best_params['max_protein'];
    $bp_low_protein = $bp_max_protein;

    if ($bp_good_count > 0 && $bp_low_protein > $protein_min) {
      // print_rdie(array($bp_low_protein, $protein_min));
      $protein_min = $bp_low_protein;
      $protein_max = min(23, max($protein_max, $bp_low_protein + 20));
      echo "\t bprote=$protein_min ";
    }//*/



    if (ga_is_good_agent_to_population($best_agents, $agent_best))
      $best_agents[] = $agent_best;

    //----- stopping
    if ($doing_stop) break;
  }


  return $all_good;
}



function ga_best_params(array $main_pop): array
{

  $min_price = PHP_INT_MAX;
  $max_price = 0;
  $min_protein = PHP_INT_MAX;
  $max_protein = 0;
  $min_karbo = PHP_INT_MAX;
  $max_karbo = 0;

  $amin_price_agent = null;
  $amax_price_agent = null;

  $good_agents = array();
  foreach ($main_pop as $idx => $aagent) {
    if (!empty($aagent['str_mul'])) continue;

    $good_agents[] = $aagent;

    // get minimum price
    if ($aagent['price_per_kg'] < $min_price) {
      $min_price = (float) $aagent['price_per_kg'];
      $amin_price_agent = $aagent;
    }
    if ($aagent['price_per_kg'] > $max_price) {
      $max_price = (float) $aagent['price_per_kg'];
      $amax_price_agent = $aagent;
    }

    // get maximum & minimum protein
    if ($aagent['protein'] > $max_protein) {
      $max_protein = (float) $aagent['protein'];
    }
    if ($aagent['protein'] < $min_protein) {
      $min_protein = (float) $aagent['protein'];
    }

    // get maximum & minimum karbo
    if ($aagent['karbo'] > $max_karbo) {
      $max_karbo = (float) $aagent['karbo'];
    }
    if ($aagent['karbo'] < $min_karbo) {
      $min_karbo = (float) $aagent['karbo'];
    }
  }

  // $min_price = (float) round_near($min_price, 100);
  // $max_price = (float) round_near($max_price, 100);
  $min_protein = (float) floor($min_protein);
  $max_protein = (float) ceil($max_protein);
  $min_karbo = (float) floor($min_karbo);
  $max_karbo = (float) ceil($max_karbo);

  $rets = array(
    'good_agents' => $good_agents,
    'good_count' => count($good_agents),
    'min_price' => $min_price,
    'min_price_agent' => $amin_price_agent,
    'max_price' => $max_price,
    'max_price_agent' => $amax_price_agent,
    'min_protein' => $min_protein,
    'max_protein' => $max_protein,
    'min_karbo' => $min_karbo,
    'max_karbo' => $max_karbo,
  );
  // if (count($good_agents) > 0) print_rdie($rets);

  return $rets;
}



function ga_more_loop(int $max_gen, int $max_gen_delta, int $pop_num, array &$main_pop)
{
  global $protein_min, $protein_max, $karbo_min, $karbo_max, $price_max, $kkalkg_min;
  global $lemak_max, $serat_max;

  $half_gen = (int) ($max_gen / 2);
  $new_strs = array();
  $small_loop = 0;

  while ($small_loop < 10) {
    $small_loop++;

    $rets = ga_best_params($main_pop);
    $good_count = $rets['good_count'];
    echo "\t goodc= $good_count ";
    if ($good_count < 4) {
      ga_main_loop($half_gen, $max_gen_delta, $main_pop, false, false);
      continue;
    }

    $cur_min_price = $rets['min_price'];
    $cur_max_price = $rets['max_price'];
    $cur_min_protein = $rets['min_protein'];
    $cur_max_protein = $rets['max_protein'];
    $cur_min_karbo = $rets['min_karbo'];
    $cur_max_karbo = $rets['max_karbo'];
    $cur_good_agents = $rets['good_agents'];

    $new_strs = array();
    if ($cur_max_price < $price_max) {
      $price_max = $cur_max_price + MAX_PRICE_MAX_ALLOWANCE;
      $new_strs[] = "NEW PRICE MAX: $price_max";
    }

    // if ($cur_max_protein > $protein_min) {
    //   $protein_min = $cur_max_protein;
    //   $protein_max = max($protein_max, $cur_max_protein + 5);
    //   $new_strs[] = "NEW PROTEIN MIN: $protein_min";
    // }

    // if ($cur_min_karbo > $karbo_min) {
    //   $karbo_min = $cur_max_karbo;
    //   $karbo_max = max($karbo_max, $cur_max_karbo + 10);
    //   $new_strs[] = "NEW KARBO MIN: $karbo_min";
    // }
    // print_rdie($new_strs);

    if (!empty($new_strs)) {
      echo "\n\n--- " . implode("\n--- ", $new_strs) . "\n\n";

      // $new_pop = ga_init_pop($pop_num);
      // $main_pop = array_merge($main_pop, $new_pop);

      $main_pop = ga_init_pop($pop_num);
      $main_pop = array_merge($main_pop, $cur_good_agents);
      ga_sort_population($main_pop);

      ga_main_loop($max_gen, $max_gen_delta, $main_pop, true, true);
      echo "\n\n--- " . implode("\n--- ", $new_strs) . "\n";
      break;
    }
  }
}
